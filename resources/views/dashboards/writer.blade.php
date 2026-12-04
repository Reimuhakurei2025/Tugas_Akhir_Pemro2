@extends('layouts.main')

@section('title', 'Dashboard Writer - NyawitSpot')

@section('content')
<section class="writer-section">
    <div class="container">
        <div class="writer-heading">
            <div>
                <span class="eyebrow">RUANG PENULIS</span>
                <h1>Dashboard Writer</h1>
                <p>Selamat datang, {{ auth()->user()->name }}.</p>
            </div>

            <div class="action-group">
                <a href="{{ route('writer.articles.create') }}" class="btn-primary">
                    + Tulis Artikel
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary">Logout</button>
                </form>
            </div>
        </div>

        <nav>
            <a href="{{ route('writer.dashboard') }}">Dashboard Writer</a>
            <a href="{{ route('writer.articles.create') }}">Tulis Artikel</a>
        </nav>

        @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="writer-panel">
            <h2>Artikel Saya</h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($articles as $article)
                        route('writer.articles.submit', $article)
                        <tr>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->category->name }}</td>
                            <td>
                                <span class="status-label status-{{ $article->status }}">
                                    {{ ucfirst($article->status) }}
                                </span>

                                @if ($article->rejection_reason)
                                <p class="rejection-note">
                                    Alasan: {{ $article->rejection_reason }}
                                </p>
                                @endif
                            </td>
                            <td>{{ $article->created_at->format('d-m-Y') }}</td>
                            <td>
                                @if (in_array($article->status, ['draft', 'rejected'], true))
                                <form
                                    action="{{ route('writer.articles.submit', $article) }}"
                                    method="POST"
                                    onsubmit="return confirm('Ajukan artikel ini untuk ditinjau Admin?')">
                                    @csrf
                                    <button type="submit">Ajukan untuk Ditinjau</button>
                                </form>
                                @endif

                                <p>
                                    Status:
                                    <strong>{{ strtoupper($article->status) }}</strong>
                                </p>

                                @if ($article->status === 'rejected' && $article->rejection_reason)
                                <p>
                                    <strong>Alasan penolakan:</strong>
                                    {{ $article->rejection_reason }}
                                </p>
                                @endif

                                @if (in_array($article->status, ['draft', 'rejected'], true))
                                <a href="{{ route('writer.articles.edit', $article) }}">Edit</a>
                                
                                <form
                                    action="{{ route('writer.articles.destroy', $article) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="table-action danger" type="submit">
                                        Hapus
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                Kamu belum memiliki artikel.
                                Klik Tulis Artikel untuk memulai.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $articles->links() }}
        </div>
    </div>
</section>
@endsection