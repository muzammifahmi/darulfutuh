<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, \App\Models\Article $article)
    {
        $request->validate([
            'content' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id',
            'name' => auth()->check() ? 'nullable' : 'required|string|max:50',
        ]);

        $article->allComments()->create([
            'user_id' => auth()->id(),
            'name' => auth()->check() ? auth()->user()->name : $request->name,
            'content' => $request->content,
            'parent_id' => $request->parent_id
        ]);
        
        $article->increment('comments');

        return back()->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function destroy(\App\Models\Comment $comment)
    {
        if ($comment->user_id !== auth()->id() && $comment->article->user_id !== auth()->id()) {
            abort(403);
        }

        $article = $comment->article;
        $comment->delete();
        $article->decrement('comments');

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
