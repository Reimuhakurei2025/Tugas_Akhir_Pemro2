@extends('layouts.main')

@section('content')
<div class="container">
    <h1>Moderasi Komentar</h1>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @forelse ($comments as $comment)
    <article style="border:1px solid #ddd; padding:16px; margin-bottom:16px;">
        <p><strong>{{ $comment->user->name ?? 'Pengguna' }}</strong></p>
        <p>Artikel: {{ $comment->article->title ?? 'Artikel tidak tersedia' }}</p>
        <p>{{ $comment->body }}</p>

        <form
            action="{{ route('admin.comments.approve', $comment) }}"
            method="POST"
            style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit">Setujui</button>
        </form>

        <form
            action="{{ route('admin.comments.reject', $comment) }}"
            method="POST"
            style="display:inline;">
            @csrf
            @method('PATCH')
            <button type="submit">Tolak</button>
        </form>
    </article>
    @empty
    <p>Tidak ada komentar yang menunggu moderasi.</p>
    @endforelse

    {{ $comments->links() }}
</div>
@endsection