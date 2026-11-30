<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Middleware\ValidatePostSize;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeiunStoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_can_view_home_catalog_and_game_detail(): void
    {
        $this->seed();

        $this->get('/')
            ->assertOk()
            ->assertSee('Game kami')
            ->assertSee('Lembah Awan')
            ->assertSee('Buat Akun');

        $this->get('/katalog')
            ->assertOk()
            ->assertSee('Semua game')
            ->assertSee('Simpul Waktu');

        $this->get('/katalog?q=Simpul')
            ->assertOk()
            ->assertSee('Hasil pencarian')
            ->assertSee('Simpul Waktu')
            ->assertDontSee('Lorong Senyap');

        $this->get('/katalog?kategori=horror')
            ->assertOk()
            ->assertSee('Lorong Senyap');

        $this->get('/games/lembah-awan')
            ->assertOk()
            ->assertSee('Lembah Awan')
            ->assertSee('Masuk dulu untuk membuka link game.');
    }

    public function test_visitor_can_register_login_and_access_game_link(): void
    {
        $this->seed();

        $this->post('/register', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect('/login');

        $this->assertDatabaseHas('users', [
            'email' => 'siti@example.com',
            'role' => 'pengunjung',
        ]);

        $this->get('/games/lembah-awan/play')
            ->assertRedirect('/login');

        $this->post('/login', [
            'email' => 'siti@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/games/lembah-awan/play');

        $this->get('/games/lembah-awan')
            ->assertOk()
            ->assertDontSee('Masuk dulu untuk membuka link game.');

        $this->get('/games/lembah-awan/play')
            ->assertRedirect('https://itch.io');
    }

    public function test_login_ignores_javascript_redirect_targets(): void
    {
        User::create([
            'name' => 'Pengunjung',
            'email' => 'redirect@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'pengunjung',
        ]);

        $this->get('/login?redirect='.urlencode('javascript://localhost/alert(1)'))
            ->assertOk();

        $this->post('/login', [
            'email' => 'redirect@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));
    }

    public function test_login_honors_safe_relative_redirect_targets(): void
    {
        $this->seed();
        User::create([
            'name' => 'Pengunjung',
            'email' => 'safe-redirect@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'pengunjung',
        ]);

        $this->get('/login?redirect=%2Fgames%2Flembah-awan')
            ->assertOk();

        $this->post('/login', [
            'email' => 'safe-redirect@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/games/lembah-awan');
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '198.51.100.77']);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from('/login')
                ->post('/login', [
                    'email' => 'unknown@example.com',
                    'password' => 'wrong-password',
                ])
                ->assertRedirect('/login');
        }

        $this->from('/login')
            ->post('/login', [
                'email' => 'unknown@example.com',
                'password' => 'wrong-password',
            ])
            ->assertTooManyRequests();
    }

    public function test_non_admin_cannot_login_to_admin_panel(): void
    {
        User::create([
            'name' => 'Pengunjung Biasa',
            'email' => 'user@SeiunStore.test',
            'password' => Hash::make('password'),
            'role' => 'pengunjung',
        ]);

        $this->post('/admin/login', [
            'email' => 'user@SeiunStore.test',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_cannot_login_through_visitor_form(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin-login@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $this->from('/login')
            ->post('/login', [
                'email' => 'admin-login@example.com',
                'password' => 'secret123',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_admin_can_login_through_admin_form(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin-form@example.com',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);

        $this->post('/admin/login', [
            'email' => 'admin-form@example.com',
            'password' => 'secret123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_can_manage_games_categories_and_view_reports(): void
    {
        Storage::fake('public');
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('Total game');

        $category = Category::where('slug', 'action')->firstOrFail();

        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($admin)
            ->post('/admin/games', [
                'title' => 'Langit Senja',
                'description' => 'Game petualangan aksi terbaru.',
                'game_url' => 'https://SeiunStore.itch.io/langit-senja',
                'categories' => [$category->id],
                'is_featured' => '1',
                'cover_image' => UploadedFile::fake()->createWithContent('cover.png', $pngBytes),
                'os' => 'Windows 11',
                'processor' => 'Intel Core i5',
                'gpu' => 'NVIDIA GeForce GTX 1060',
                'memory' => '8 GB',
                'storage' => '1 GB',
            ])
            ->assertRedirect('/admin/games');

        $game = Game::where('slug', 'langit-senja')->firstOrFail();
        $this->assertNotNull($game->cover_image);
        Storage::disk('public')->assertExists($game->cover_image);
        $this->assertDatabaseHas('game_requirements', [
            'game_id' => $game->id,
            'os' => 'Windows 11',
            'gpu' => 'NVIDIA GeForce GTX 1060',
        ]);

        $oldCoverPath = $game->cover_image;
        $this->actingAs($admin)
            ->put("/admin/games/{$game->id}", [
                'title' => 'Langit Senja',
                'description' => 'Game petualangan aksi terbaru.',
                'game_url' => 'https://SeiunStore.itch.io/langit-senja',
                'categories' => [$category->id],
                'is_featured' => '1',
                'cover_image' => UploadedFile::fake()->createWithContent('cover-baru.png', $pngBytes),
                'os' => 'Windows 11',
                'processor' => 'Intel Core i5',
                'gpu' => 'NVIDIA GeForce GTX 1060',
                'memory' => '8 GB',
                'storage' => '1 GB',
            ])
            ->assertRedirect('/admin/games');

        $game->refresh();
        $this->assertNotSame($oldCoverPath, $game->cover_image);
        Storage::disk('public')->assertMissing($oldCoverPath);
        Storage::disk('public')->assertExists($game->cover_image);

        $this->get("/games/{$game->slug}")
            ->assertOk()
            ->assertSee('NVIDIA GeForce GTX 1060');

        $this->actingAs($admin)
            ->post('/admin/categories', [
                'name' => 'Strategy',
                'description' => 'Taktik dan strategi.',
            ])
            ->assertRedirect('/admin/categories');

        $strategy = Category::where('slug', 'strategy')->firstOrFail();

        $this->actingAs($admin)
            ->put("/admin/categories/{$strategy->id}", [
                'name' => 'Tactical Strategy',
                'description' => 'Update deskripsi',
            ])
            ->assertRedirect('/admin/categories');

        $this->actingAs($admin)
            ->delete("/admin/categories/{$strategy->id}")
            ->assertRedirect('/admin/categories');

        $this->actingAs($admin)
            ->get('/admin/reports')
            ->assertOk()
            ->assertSee('Game per kategori')
            ->assertSee('Langit Senja');

        $this->actingAs($admin)
            ->delete("/admin/games/{$game->id}")
            ->assertRedirect('/admin/games');

        $this->assertDatabaseMissing('games', ['id' => $game->id]);
        Storage::disk('public')->assertMissing($game->cover_image);
    }

    public function test_admin_can_upload_additional_images(): void
    {
        Storage::fake('public');
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $this->actingAs($admin)
            ->post('/admin/games', [
                'title' => 'Game Dengan Screenshot',
                'description' => 'Game dengan gambar tambahan.',
                'game_url' => 'https://SeiunStore.itch.io/game-dengan-screenshot',
                'media_files' => [
                    UploadedFile::fake()->createWithContent('screenshot.png', $pngBytes),
                ],
            ])
            ->assertRedirect('/admin/games');

        $game = Game::where('slug', 'game-dengan-screenshot')->firstOrFail();
        $this->assertDatabaseHas('game_media', [
            'game_id' => $game->id,
            'type' => 'image',
        ]);

        $media = $game->media()->firstOrFail();
        Storage::disk('public')->assertExists($media->file_path);

        $this->actingAs($admin)
            ->put("/admin/games/{$game->id}", [
                'title' => $game->title,
                'description' => $game->description,
                'game_url' => $game->game_url,
                'remove_media' => [$media->id],
            ])
            ->assertRedirect('/admin/games');

        $this->assertDatabaseMissing('game_media', ['id' => $media->id]);
        Storage::disk('public')->assertMissing($media->file_path);

        $this->actingAs($admin)
            ->delete("/admin/games/{$game->id}")
            ->assertRedirect('/admin/games');

        Storage::disk('public')->assertMissing($media->file_path);
    }

    public function test_admin_cannot_upload_a_video_as_additional_media(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)
            ->from('/admin/games/create')
            ->post('/admin/games', [
                'title' => 'Video Tidak Didukung',
                'description' => 'Trailer game.',
                'game_url' => 'https://SeiunStore.itch.io/video-tidak-didukung',
                'media_files' => [
                    UploadedFile::fake()->create('trailer.mp4', 1, 'video/mp4'),
                ],
            ])
            ->assertRedirect('/admin/games/create')
            ->assertSessionHasErrors('media_files.0');
    }

    public function test_oversized_post_is_rejected_by_post_size_middleware(): void
    {
        $request = Request::create(
            '/admin/games',
            'POST',
            [],
            [],
            [],
            ['CONTENT_LENGTH' => 999999999],
        );

        $this->expectException(PostTooLargeException::class);

        app(ValidatePostSize::class)->handle($request, static fn () => null);
    }
}
