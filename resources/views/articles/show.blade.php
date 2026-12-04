@extends('layouts.main')

@section('title', $article->title . ' - NyawitSpot')
@section('description', $article->excerpt)

@section('content')
<section class="detail-section">
    <div class="container detail-container">
        <a href="{{ route('home') }}" class="back-link">
            ← Kembali ke Beranda
        </a>

        <article class="article-detail">
            <span class="category-tag detail-category">
                {{ $article->category->name }}
            </span>

            <h1>{{ $article->title }}</h1>
            <p class="detail-excerpt">{{ $article->excerpt }}</p>

            <div class="detail-meta">
                <span>Oleh <strong>{{ $article->user->name }}</strong></span>
                <span>
                    {{ $article->published_at?->format('d F Y') }}
                </span>
            </div>

            @if ($article->featured_image)
            <img class="detail-image"
                src="{{ asset('storage/' . $article->featured_image) }}"
                alt="{{ $article->title }}">
            @endif

            <div class="article-content">
                {!! nl2br(e($article->content)) !!}
            </div>
        </article>
        <section class="comments-section">
            <h2>Komentar</h2>

            @if (session('success'))
            <p>{{ session('success') }}</p>
            @endif

            @if ($errors->any())
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
            @endif

            @forelse ($article->comments as $comment)
            <article class="comment">
                <strong>{{ $comment->user->name ?? 'Pengguna' }}</strong>
                <p>{{ $comment->body }}</p>
                <small>{{ $comment->created_at->format('d M Y, H:i') }}</small>
            </article>
            @empty
            <p>Belum ada komentar yang ditampilkan.</p>
            @endforelse

            @auth
            <form
                action="{{ route('comments.store', $article) }}"
                method="POST">
                @csrf

                <label for="content">Tulis komentar</label>
                <textarea
                    id="content"
                    name="content"
                    rows="4"
                    minlength="3"
                    maxlength="2000"
                    required>{{ old('content') }}</textarea>

                <button type="submit">Kirim Komentar</button>
            </form>
            @else
            <p>
                <a href="{{ route('login') }}">Login</a>
                untuk menulis komentar.
            </p>
            @endauth
        </section>
    </div>
</section>
@endsection