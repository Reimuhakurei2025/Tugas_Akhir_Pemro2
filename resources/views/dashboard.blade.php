<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | NyawitSpot</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #20252b;
        }

        header {
            background: #18794e;
            color: white;
            padding: 20px 6%;
        }

        main {
            max-width: 850px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 8px 30px #0000000d;
        }

        .role {
            display: inline-block;
            background: #e8f5ee;
            color: #18794e;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: bold;
        }

        button {
            background: #b42318;
            color: white;
            padding: 10px 16px;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }

        a {
            color: #18794e;
        }
    </style>
</head>

<body>
    <header>
        <h1>NyawitSpot</h1>
        <p>Dashboard pengguna</p>
    </header>

    <main>
        <section class="card">
            @if (session('success'))
            <p>{{ session('success') }}</p>
            @endif

            <h2>Selamat datang, {{ Auth::user()->name }}!</h2>

            <p>Email: {{ Auth::user()->email }}</p>

            <p>Role akun:</p>
            <span class="role">
                {{ ucfirst(Auth::user()->role) }}
            </span>

            <p>Anda sudah berhasil login ke NyawitSpot.</p>
            <p><a href="{{ route('home') }}">Kembali ke beranda</a></p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Logout</button>
            </form>
        </section>
    </main>
</body>

</html>