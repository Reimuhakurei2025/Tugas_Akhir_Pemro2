<?php

namespace App\Http\Controllers;

use App\Models\Article;

class ArticleController extends Controller
{
    public function show(string $slug)
    {
        $article = Article::with([
            'user',
            'category',
            'comments' => function ($query) {
                $query->where('status', 'approved')
                    ->with('user')
                    ->latest();
            },
        ])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('articles.show', compact('article'));
    }
}