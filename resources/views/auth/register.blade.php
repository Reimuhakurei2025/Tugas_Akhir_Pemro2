<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi | NyawitSpot</title>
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

        .error {
            color: #b42318;
            font-size: 14px;
        }

        .notice {
            padding: 10px;
            border-radius: 8px;
            background: #fff1f0;
            color: #b42318;
            margin-bottom: 12px;
        }
    </style>
</head>

<body>
    <main class="card">
        <h1>NyawitSpot</h1>
        <p class="muted">Buat akun untuk bergabung dengan komunitas pembaca.</p>

        @if ($errors->any())
        <div class="notice">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <label for="name">Nama</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                maxlength="100"
                autocomplete="name"
                required>

            <label for="email">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                autocomplete="email"
                required>

            <label for="password">Kata sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required>

            <label for="password_confirmation">Konfirmasi kata sandi</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="8"
                autocomplete="new-password"
                required>

            <button type="submit">Daftar</button>
        </form>

        <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
        <p><a href="{{ url('/') }}">Kembali ke beranda</a></p>
    </main>
</body>

</html>