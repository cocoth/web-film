<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    public function index(Request $request)
    {
        $query = Film::with('genres');

        // Filter by genre
        if ($request->has('genre')) {
            $query->whereHas('genres', function($q) use ($request) {
                $q->where('slug', $request->genre);
            });
        }

        // Search
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            case 'rating':
                $query->orderBy('average_rating', 'desc');
                break;
            default:
                $query->latest();
        }

        $films = $query->paginate(12);
        $genres = Genre::all();

        return view('films.index', compact('films', 'genres'));
    }

    public function show($slug)
    {
        $film = Film::with(['genres', 'comments.user', 'ratings'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Increment views
        $film->incrementViews();

        // Get user's rating if authenticated
        $userRating = null;
        if (auth()->check()) {
            $userRating = $film->ratings()->where('user_id', auth()->id())->first();
        }

        return view('films.show', compact('film', 'userRating'));
    }
}
