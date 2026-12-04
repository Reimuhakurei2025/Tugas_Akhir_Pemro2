<?php

namespace App\Http\Controllers;

use App\Models\Comment;

class CommentModerationController extends Controller
{
    public function index()
    {
        $comments = Comment::with(['user', 'article'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.moderation.comments', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        abort_unless($comment->status === 'pending', 403);

        $comment->status = 'approved';
        $comment->save();

        return back()->with('success', 'Komentar disetujui.');
    }

    public function reject(Comment $comment)
    {
        abort_unless($comment->status === 'pending', 403);

        $comment->status = 'rejected';
        $comment->save();

        return back()->with('success', 'Komentar ditolak.');
    }
}