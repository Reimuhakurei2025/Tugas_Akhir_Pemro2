@extends('layouts.main')

@section('title', 'NyawitSpot - Portal Berita Terkini')

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="section-heading">
            <span class="eyebrow">PORTAL BERITA</span>
            <h1>Informasi terkini untuk wawasan hari ini.</h1>
            <p>Ikuti perkembangan berita dan temukan informasi yang relevan untukmu.</p>
        </div>

        @if ($featured)
        <div class="featured-grid">
            <a href="{{ route('articles.show', $featured->slug) }}"
                class="featured-card">
                @if ($featured->featured_image)
                <img src="{{ asset('storage/' . $featured->featured_image) }}"
                    alt="{{ $featured->title }}">
                @endif

                <div class="featured-overlay">
                    <span class="category-tag">
                        {{ $featured->category->name }}
                    </span>
                    <h2>{{ $featured->title }}</h2>
                    <p>{{ $featured->excerpt }}</p>
                    <span class="article-meta">
                        {{ $featured->user->name }} ·
                        {{ $featured->published_at?->format('d M Y') }}
                    </span>
                </div>
            </a>

            <div class="featured-side">
                @foreach ($sideArticles as $article)
                <a href="{{ route('articles.show', $article->slug) }}"
                    class="side-card">
                    @if ($article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}"
                        alt="{{ $article->title }}">
                    @endif

                    <div>
                        <span class="category-text">
                            {{ $article->category->name }}
                        </span>
                        <h3>{{ $article->title }}</h3>
                        <span class="article-meta">
                            {{ $article->published_at?->format('d M Y') }}
                        </span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @else
        <div class="empty-state">
            <h2>Belum ada berita yang dipublikasikan</h2>
            <p>Berita terbaru akan tampil di sini setelah diterbitkan.</p>
        </div>
        @endif
    </div>
</section>

<section class="category-section" id="kategori">
    <div class="container">
        <div class="section-title-row">
            <h2>Jelajahi Kategori</h2>
        </div>

        <div class="category-list">
            @foreach ($categories as $category)
            <a href="{{ route('home') }}?category={{ $category->slug }}#terbaru"
                class="category-pill">
                {{ $category->name }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<section class="latest-section" id="terbaru">
    <div class="container">
        <div class="section-title-row">
            <div>
                <span class="eyebrow">JANGAN LEWATKAN</span>
                <h2>Berita Terbaru</h2>
            </div>
        </div>

        <div class="article-grid">
            @forelse ($latestArticles as $article)
            <article class="article-card">
                <a href="{{ route('articles.show', $article->slug) }}"
                    class="article-image">
                    @if ($article->featured_image)
                    <img src="{{ asset('storage/' . $article->featured_image) }}"
                        alt="{{ $article->title }}">
                    @endif
                </a>

                <div class="article-card-body">
                    <span class="category-text">
                        {{ $article->category->name }}
                    </span>

                    <h3>
                        <a href="{{ route('articles.show', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h3>

                    <p>{{ $article->excerpt }}</p>

                    <span class="article-meta">
                        {{ $article->user->name }} ·
                        {{ $article->published_at?->format('d M Y') }}
                    </span>
                </div>
            </article>
            @empty
            <p>Belum ada berita terbaru untuk ditampilkan.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection