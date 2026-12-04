<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Reader | NyawitSpot</title>
</head>

<body>
    <h1>NyawitSpot — Dashboard Reader</h1>
    <a href="{{ route('home') }}">Kembali ke Beranda</a>
    <p>Selamat datang, {{ auth()->user()->name }}.</p>
    <p>Role: <strong>Reader</strong></p>

    <h2>Menu Pembaca</h2>
    <ul>
        <li>Baca artikel — tahap berikutnya</li>
        <li>Komentar artikel — tahap berikutnya</li>
    </ul>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>

</html>