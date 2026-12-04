<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NyawitSpot</title>
</head>

<body>
    <h1>NyawitSpot</h1>
    <p>Portal berita dan informasi.</p>

    @auth
    <p>Selamat datang, {{ auth()->user()->name }}!</p>
    <a href="{{ route('dashboard') }}">Buka Dashboard</a>
    @else
    <a href="{{ route('login') }}">Login</a>
    |
    <a href="{{ route('register') }}">Registrasi</a>
    @endauth
</body>

</html>