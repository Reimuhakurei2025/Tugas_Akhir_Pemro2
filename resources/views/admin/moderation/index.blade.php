<x-slot></x-slot>
@extends('layouts.main')

@section('content')
<div class="container">
    <h1>Moderasi Artikel</h1>

    @if (session('success'))
    <p>{{ session('success') }}</p>
    @endif

    @if ($errors->any())
    <div>
        @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
        @endforeach
    </div>
    @endif

    @forelse ($articles as $article)
    <article style="border: 1px solid #ddd; padding: 16px; margin-bottom: 16px;">
        <h2>{{ $article->title }}</h2>

        <p>
            Penulis: {{ $article->user->name ?? 'Tidak diketahui' }} |
            Kategori: {{ $article->category->name ?? 'Tanpa kategori' }}
        </p>

        <p>
            Status: <strong>{{ strtoupper($article->status) }}</strong>
        </p>

        <p>{{ $article->excerpt }}</p>

        @if ($article->status === 'rejected')
        <p>
            <strong>Alasan penolakan:</strong>
            {{ $article->rejection_reason }}
        </p>
        @endif

        @if ($article->status === 'pending')
        <form
            action="{{ route('admin.articles.publish', $article) }}"
            method="POST"
            style="display: inline;">
            @csrf
            @method('PATCH')
            <button type="submit">Terbitkan</button>
        </form>

        <form
            action="{{ route('admin.articles.reject', $article) }}"
            method="POST"
            style="margin-top: 10px;">
            @csrf
            @method('PATCH')

            <label for="reason-{{ $article->id }}">
                Alasan penolakan
            </label>

            <textarea
                id="reason-{{ $article->id }}"
                name="rejection_reason"
                required
                minlength="5"
                maxlength="1000"
                rows="3"></textarea>

            <button type="submit">Tolak Artikel</button>
        </form>
        @endif
    </article>
    @empty
    <p>Belum ada artikel yang perlu ditinjau.</p>
    @endforelse

    {{ $articles->links() }}
</div>
@endsection