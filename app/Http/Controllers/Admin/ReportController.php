<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $categoriesWithCount = Category::withCount('games')
            ->orderByDesc('games_count')
            ->orderBy('name')
            ->get();

        $maxCount = max(1, (int) $categoriesWithCount->max('games_count'));

        return view('admin.reports.index', [
            'totalGames' => Game::count(),
            'totalCategories' => Category::count(),
            'categoriesWithCount' => $categoriesWithCount,
            'maxCount' => $maxCount,
            'latestGames' => Game::with('categories')->latest()->orderByDesc('id')->take(5)->get(),
        ]);
    }
}
