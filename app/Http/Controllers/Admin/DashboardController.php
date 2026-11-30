<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalGames' => Game::count(),
            'totalCategories' => Category::count(),
            'totalVisitors' => User::where('role', 'pengunjung')->count(),
            'latestGames' => Game::with('categories')->latest()->orderByDesc('id')->take(5)->get(),
        ]);
    }
}
