<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'NyawitSpot - Portal Berita')</title>
    <meta name="description" content="@yield('description', 'Baca berita terbaru di NyawitSpot.')">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header class="site-header">
        <div class="container navbar">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon">N</span>
                <span>Nyawit<span class="brand-accent">Spot</span></span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}">Beranda</a>
                <a href="{{ route('home') }}#terbaru">Berita Terbaru</a>
                <a href="{{ route('home') }}#kategori">Kategori</a>
            </nav>

            <form class="search-form" action="{{ route('home') }}" method="GET">
                <input
                    type="search"
                    name="q"
                    placeholder="Cari berita..."
                    aria-label="Cari berita"
                    value="{{ request('q') }}">
                <button type="submit" aria-label="Cari">⌕</button>
            </form>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <div>
                <a href="{{ route('home') }}" class="brand footer-brand">
                    <span class="brand-icon">N</span>
                    <span>Nyawit<span class="brand-accent">Spot</span></span>
                </a>
                <p>Informasi aktual, wawasan luas, setiap hari.</p>
            </div>

            <p class="copyright">
                &copy; {{ date('Y') }} NyawitSpot. Hak cipta dilindungi.
            </p>
        </div>
    </footer>
</body>

</html>