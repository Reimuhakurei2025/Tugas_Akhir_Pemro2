<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'articles' => Article::count(),
            'published' => Article::where('status', 'published')->count(),
            'pending' => Article::where('status', 'pending')->count(),
            'pending_comments' => Comment::where('status', 'pending')->count(),
        ];

        $articles = Article::with(['user', 'category'])
            ->latest()
            ->take(10)
            ->get();

        $users = User::latest()
            ->take(10)
            ->get();

        return view('dashboards.admin', compact(
            'stats',
            'articles',
            'users'
        ));
    }

    public function moderation()
    {
        $articles = Article::with(['user', 'category'])
            ->whereIn('status', ['pending', 'published', 'rejected'])
            ->latest()
            ->paginate(15);

        return view('admin.moderation.index', compact('articles'));
    }

    public function publish(Article $article)
    {
        abort_unless(
            $article->status === 'pending',
            403,
            'Hanya artikel yang menunggu peninjauan yang dapat diterbitkan.'
        );

        $article->status = 'published';
        $article->published_at = now();
        $article->rejection_reason = null;
        $article->save();

        return redirect()
            ->route('admin.moderation')
            ->with('success', 'Artikel berhasil diterbitkan.');
    }

    public function reject(
        \Illuminate\Http\Request $request,
        Article $article
    ) {
        abort_unless(
            $article->status === 'pending',
            403,
            'Hanya artikel yang menunggu peninjauan yang dapat ditolak.'
        );

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $article->status = 'rejected';
        $article->rejection_reason = $validated['rejection_reason'];
        $article->published_at = null;
        $article->save();

        return redirect()
            ->route('admin.moderation')
            ->with('success', 'Artikel ditolak dan alasan penolakan disimpan.');
    }
}