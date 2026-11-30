<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categorySlug = trim((string) $request->query('kategori', ''));

        $categories = Category::orderBy('name')->get();
        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $gamesQuery = Game::with('categories')->latest()->orderByDesc('id');

        if ($search !== '') {
            $needle = '%'.mb_strtolower($search).'%';
            $gamesQuery->where(function ($query) use ($needle): void {
                $query->whereRaw('LOWER(title) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(description) LIKE ?', [$needle]);
            });
        }

        if ($activeCategory) {
            $gamesQuery->whereHas('categories', function ($query) use ($activeCategory): void {
                $query->where('categories.id', $activeCategory->id);
            });
        }

        $games = $gamesQuery->paginate(9)->withQueryString();
        $isFiltered = $search !== '' || $activeCategory !== null;

        return view('catalog.index', [
            'games' => $games,
            'categories' => $categories,
            'search' => $search,
            'activeCategory' => $activeCategory,
            'isFiltered' => $isFiltered,
        ]);
    }

    public function show(Game $game): View
    {
        $game->load(['categories', 'media', 'requirement']);

        return view('games.show', [
            'game' => $game,
        ]);
    }

    public function play(Game $game): RedirectResponse
    {
        return redirect()->away($game->game_url);
    }
}
