<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'user_id' => $request->user()->id,
            'body' => $validated['content'],
            'status' => 'pending',
        ]);

        return back()->with(
            'success',
            'Komentar berhasil dikirim dan menunggu moderasi.'
        );
    }
}