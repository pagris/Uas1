<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\GameMedia;
use App\Models\GameRequirement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class GameController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $gamesQuery = Game::with('categories')->latest('updated_at')->orderByDesc('id');

        if ($search !== '') {
            $needle = '%'.mb_strtolower($search).'%';
            $gamesQuery->whereRaw('LOWER(title) LIKE ?', [$needle]);
        }

        $games = $gamesQuery->paginate(10)->withQueryString();

        return view('admin.games.index', [
            'games' => $games,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.games.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateGame($request);
        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, &$storedPaths): void {
                $coverPath = null;
                if ($request->hasFile('cover_image')) {
                    $coverPath = $this->storeUploadedFile($request->file('cover_image'), 'covers', $storedPaths);
                }

                $game = Game::create([
                    'user_id' => $request->user()->id,
                    'title' => $validated['title'],
                    'slug' => $this->generateUniqueSlug($validated['title']),
                    'description' => $validated['description'],
                    'cover_image' => $coverPath,
                    'game_url' => $validated['game_url'],
                    'is_featured' => $request->boolean('is_featured'),
                ]);

                $game->categories()->sync($validated['categories'] ?? []);

                $this->storeMediaFiles($request, $game, $storedPaths);
                $this->syncRequirements($validated, $game);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredFilesAfterFailure($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('admin.games.index')
            ->with('status', 'Game berhasil ditambahkan.');
    }

    public function edit(Game $game): View
    {
        $game->load(['categories', 'media', 'requirement']);

        return view('admin.games.edit', [
            'game' => $game,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $validated = $this->validateGame($request);
        $oldCoverPath = $game->cover_image;
        $storedPaths = [];
        $removedPaths = [];

        try {
            DB::transaction(function () use ($request, $validated, $game, &$storedPaths, &$removedPaths): void {
                $coverPath = $game->cover_image;
                if ($request->hasFile('cover_image')) {
                    $coverPath = $this->storeUploadedFile($request->file('cover_image'), 'covers', $storedPaths);
                }

                $slug = $game->title === $validated['title']
                    ? $game->slug
                    : $this->generateUniqueSlug($validated['title'], $game->id);

                $game->update([
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'],
                    'cover_image' => $coverPath,
                    'game_url' => $validated['game_url'],
                    'is_featured' => $request->boolean('is_featured'),
                ]);

                $game->categories()->sync($validated['categories'] ?? []);

                $removeMediaIds = $request->input('remove_media', []);
                if (is_array($removeMediaIds) && count($removeMediaIds) > 0) {
                    $mediaToRemove = $game->media()->whereIn('id', $removeMediaIds)->get();
                    foreach ($mediaToRemove as $media) {
                        $removedPaths[] = $media->file_path;
                        $media->delete();
                    }
                }

                $this->storeMediaFiles($request, $game, $storedPaths);
                $this->syncRequirements($validated, $game);
            });
        } catch (Throwable $exception) {
            $this->cleanupStoredFilesAfterFailure($storedPaths);

            throw $exception;
        }

        if ($oldCoverPath !== null && $game->cover_image !== $oldCoverPath) {
            $removedPaths[] = $oldCoverPath;
        }

        $this->deleteStoredFiles($removedPaths);

        return redirect()
            ->route('admin.games.index')
            ->with('status', 'Perubahan game berhasil disimpan.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $removedPaths = [];

        DB::transaction(function () use ($game, &$removedPaths): void {
            if ($game->cover_image) {
                $removedPaths[] = $game->cover_image;
            }

            $removedPaths = array_merge($removedPaths, $game->media()->pluck('file_path')->all());
            $game->delete();
        });

        $this->deleteStoredFiles($removedPaths);

        return redirect()
            ->route('admin.games.index')
            ->with('status', 'Game berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateGame(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'game_url' => ['required', 'url', 'max:255'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'exists:categories,id'],
            'is_featured' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:5120'],
            'media_files' => ['nullable', 'array'],
            'media_files.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:51200'],
            'os' => ['nullable', 'string', 'max:100'],
            'processor' => ['nullable', 'string', 'max:150'],
            'gpu' => ['nullable', 'string', 'max:150'],
            'memory' => ['nullable', 'string', 'max:50'],
            'storage' => ['nullable', 'string', 'max:50'],
        ], [
            'title.required' => 'Judul game wajib diisi.',
            'description.required' => 'Deskripsi game wajib diisi.',
            'game_url.required' => 'Link itch.io wajib diisi.',
            'game_url.url' => 'Link itch.io harus berupa URL yang valid (contoh: https://...).',
            'cover_image.mimes' => 'Cover harus berupa file gambar (JPG, PNG, WEBP, SVG).',
            'cover_image.max' => 'Ukuran cover maksimal 5 MB.',
            'media_files.*.mimes' => 'Gambar tambahan harus berupa JPG, JPEG, PNG, atau WEBP.',
            'media_files.*.max' => 'Ukuran setiap gambar tambahan maksimal 50 MB.',
        ]);
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'game';
        $slug = $base;
        $counter = 2;

        while (
            Game::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    private function storeMediaFiles(Request $request, Game $game, array &$storedPaths): void
    {
        if (! $request->hasFile('media_files')) {
            return;
        }

        foreach ($request->file('media_files') as $file) {
            $path = $this->storeUploadedFile($file, 'game-media', $storedPaths);

            GameMedia::create([
                'game_id' => $game->id,
                'type' => 'image',
                'file_path' => $path,
            ]);
        }
    }

    private function storeUploadedFile(UploadedFile $file, string $directory, array &$storedPaths): string
    {
        $path = $file->store($directory, 'public');
        if (! is_string($path) || $path === '') {
            throw new RuntimeException('Failed to store an uploaded game file.');
        }

        $storedPaths[] = $path;

        return $path;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredFiles(array $paths): void
    {
        $disk = Storage::disk('public');

        foreach (array_unique($paths) as $path) {
            if (Str::startsWith($path, ['http://', 'https://']) || ! $disk->exists($path)) {
                continue;
            }

            if (! $disk->delete($path)) {
                throw new RuntimeException('Failed to delete a stored game file.');
            }
        }
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function cleanupStoredFilesAfterFailure(array $paths): void
    {
        foreach ($paths as $path) {
            try {
                $this->deleteStoredFiles([$path]);
            } catch (Throwable $exception) {
                report($exception);
            }
        }
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncRequirements(array $validated, Game $game): void
    {
        $os = trim((string) ($validated['os'] ?? ''));
        $processor = trim((string) ($validated['processor'] ?? ''));
        $gpu = trim((string) ($validated['gpu'] ?? ''));
        $memory = trim((string) ($validated['memory'] ?? ''));
        $storage = trim((string) ($validated['storage'] ?? ''));

        if ($os === '' && $processor === '' && $gpu === '' && $memory === '' && $storage === '') {
            $game->requirement()->delete();

            return;
        }

        GameRequirement::updateOrCreate(
            ['game_id' => $game->id],
            [
                'os' => $os !== '' ? $os : 'Windows 10 / Browser',
                'processor' => $processor !== '' ? $processor : null,
                'gpu' => $gpu !== '' ? $gpu : null,
                'memory' => $memory !== '' ? $memory : null,
                'storage' => $storage !== '' ? $storage : null,
            ]
        );
    }
}
