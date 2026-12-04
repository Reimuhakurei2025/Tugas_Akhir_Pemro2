@extends('layouts.main')

@section('title', 'Dashboard Admin - NyawitSpot')

@section('content')
<section class="admin-section">
    <div class="container">
        <div class="admin-heading">
            <div>
                <span class="eyebrow">PANEL ADMINISTRATOR</span>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, {{ auth()->user()->name }}.</p>
                <a href="{{ route('admin.moderation') }}">Moderasi Artikel</a> |
                <a href="{{ route('admin.comments.index') }}">Moderasi Komentar</a>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn-primary" type="submit">Logout</button>
            </form>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <span>Total Pengguna</span>
                <strong>{{ $stats['users'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Total Artikel</span>
                <strong>{{ $stats['articles'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Artikel Terbit</span>
                <strong>{{ $stats['published'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Menunggu Moderasi</span>
                <strong>{{ $stats['pending'] }}</strong>
            </div>
            <div class="stat-card">
                <span>Komentar Menunggu Moderasi</span>
                <strong>{{ $stats['pending_comments'] }}</strong>
            </div>
        </div>

        <div class="admin-panel">
            <h2>Artikel Terbaru</h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($articles as $article)
                        <tr>
                            <td>{{ $article->title }}</td>
                            <td>{{ $article->user->name }}</td>
                            <td>{{ $article->category->name }}</td>
                            <td>
                                <span class="status-label status-{{ $article->status }}">
                                    {{ ucfirst($article->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">Belum ada artikel.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-panel">
            <h2>Pengguna Terbaru</h2>

            <div class="table-wrapper">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3">Belum ada pengguna.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection