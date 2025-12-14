<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Film;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Film $film)
    {
        $validated = $request->validate([
            'comment' => 'required|string|max:1000'
        ]);

        Comment::create([
            'user_id' => auth()->id(),
            'film_id' => $film->id,
            'comment' => $validated['comment']
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy(Comment $comment)
    {
        // Only allow users to delete their own comments or admins
        if ($comment->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus!');
    }
}
