<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $search = request('q');
        $categorySlug = request('category');

        $publicArticles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('excerpt', 'like', '%' . $search . '%');
                });
            })
            ->when($categorySlug, function ($query, $categorySlug) {
                $query->whereHas('category', function ($categoryQuery) use ($categorySlug) {
                    $categoryQuery->where('slug', $categorySlug);
                });
            });
        $featured = (clone $publicArticles)
            ->with(['user', 'category'])
            ->orderByDesc('published_at')
            ->first();

        $sideArticles = (clone $publicArticles)
            ->with(['user', 'category'])
            ->when($featured, fn($query) => $query->where('id', '!=', $featured->id))
            ->orderByDesc('published_at')
            ->take(2)
            ->get();

        $latestArticles = (clone $publicArticles)
            ->with(['user', 'category'])
            ->orderByDesc('published_at')
            ->take(9)
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('home', compact(
            'featured',
            'sideArticles',
            'latestArticles',
            'categories',
            'search',
            'categorySlug'
        ));
    }
}