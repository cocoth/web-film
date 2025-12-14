<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminFilmController extends Controller
{
    public function index()
    {
        $films = Film::with('genres')->latest()->paginate(10);
        return view('admin.films.index', compact('films'));
    }

    public function create()
    {
        $genres = Genre::all();
        return view('admin.films.create', compact('genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'thumbnail' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'video' => 'required|mimetypes:video/mp4,video/mpeg,video/quicktime', // No size limit
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id'
        ]);

        // Upload thumbnail
        $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');

        // Upload video
        $videoPath = $request->file('video')->store('videos', 'public');

        // Create film
        $film = Film::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'synopsis' => $validated['synopsis'],
            'release_year' => $validated['release_year'],
            'thumbnail' => $thumbnailPath,
            'video_path' => $videoPath,
            'uploaded_by' => auth()->id(),
        ]);

        // Attach genres
        $film->genres()->attach($validated['genres']);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil ditambahkan!');
    }

    public function edit(Film $film)
    {
        $genres = Genre::all();
        return view('admin.films.edit', compact('film', 'genres'));
    }

    public function update(Request $request, Film $film)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'synopsis' => 'required|string',
            'release_year' => 'required|integer|min:1900|max:' . (date('Y') + 5),
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'video' => 'nullable|mimetypes:video/mp4,video/mpeg,video/quicktime', // No size limit
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id'
        ]);

        // Update thumbnail if provided
        if ($request->hasFile('thumbnail')) {
            // Delete old thumbnail
            if ($film->thumbnail) {
                Storage::disk('public')->delete($film->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // Update video if provided
        if ($request->hasFile('video')) {
            // Delete old video
            if ($film->video_path) {
                Storage::disk('public')->delete($film->video_path);
            }
            $validated['video_path'] = $request->file('video')->store('videos', 'public');
        }

        // Update film
        $film->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'synopsis' => $validated['synopsis'],
            'release_year' => $validated['release_year'],
            'thumbnail' => $validated['thumbnail'] ?? $film->thumbnail,
            'video_path' => $validated['video_path'] ?? $film->video_path,
        ]);

        // Sync genres
        $film->genres()->sync($validated['genres']);

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil diupdate!');
    }

    public function destroy(Film $film)
    {
        // Delete files
        if ($film->thumbnail) {
            Storage::disk('public')->delete($film->thumbnail);
        }
        if ($film->video_path) {
            Storage::disk('public')->delete($film->video_path);
        }

        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', 'Film berhasil dihapus!');
    }
}
