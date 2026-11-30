<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $recommendedGames = Game::with('categories')
            ->where('is_featured', true)
            ->latest()
            ->orderByDesc('id')
            ->take(3)
            ->get();

        if ($recommendedGames->count() < 3) {
            $fallback = Game::with('categories')
                ->whereNotIn('id', $recommendedGames->pluck('id'))
                ->latest()
                ->orderByDesc('id')
                ->take(3 - $recommendedGames->count())
                ->get();

            $recommendedGames = $recommendedGames->concat($fallback);
        }

        $latestGames = Game::with('categories')
            ->latest()
            ->orderByDesc('id')
            ->take(3)
            ->get();

        return view('home', [
            'recommendedGames' => $recommendedGames,
            'latestGames' => $latestGames,
        ]);
    }
}
