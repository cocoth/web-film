<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\User;
use App\Models\Comment;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_films' => Film::count(),
            'total_users' => User::where('role_id', '!=', 1)->count(),
            'total_views' => Film::sum('views'),
            'total_comments' => Comment::count(),
        ];

        $recentFilms = Film::latest()->take(5)->get();
        $popularFilms = Film::orderBy('views', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentFilms', 'popularFilms'));
    }
}
