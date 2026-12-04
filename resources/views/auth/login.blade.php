<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | NyawitSpot</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #20252b;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 20px;
        }

        .card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 30px #0000000d;
        }

        h1 {
            margin: 0 0 8px;
            color: #18794e;
        }

        .muted {
            color: #667085;
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            border: 0;
            border-radius: 8px;
            background: #18794e;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        a {
            color: #18794e;
        }

        .notice {
            padding: 10px;
            border-radius: 8px;
            background: #ecfdf3;
            color: #067647;
            margin-bottom: 12px;
        }

        .error {
            color: #b42318;
            font-size: 14px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 15px;
        }

        .remember input {
            width: auto;
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>NyawitSpot</h1>
        <p class="muted">Login untuk melanjutkan ke portal berita.</p>

        @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required
                autofocus>

            <label for="password">Kata sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya
            </label>

            <button type="submit">Login</button>
        </form>

        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
        <p><a href="{{ url('/') }}">Kembali ke beranda</a></p>
    </main>
</body>

</html>