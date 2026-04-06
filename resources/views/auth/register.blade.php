<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .page { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { background: white; padding: 2rem; border-radius: 16px; box-shadow: 0 16px 40px rgba(0,0,0,0.08); width: min(420px, 90%); }
        .card h1 { margin-top: 0; font-size: 1.75rem; }
        .form-group { margin-bottom: 1rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; }
        .form-group input { width: 100%; padding: 0.9rem 1rem; border: 1px solid #d2d6dc; border-radius: 0.75rem; }
        .button { width: 100%; padding: 0.95rem 1rem; background: #059669; color: white; border: none; border-radius: 0.75rem; font-weight: 700; cursor: pointer; }
        .button:hover { background: #047857; }
        .text-center { text-align: center; }
        .text-muted { color: #6b7280; }
        .alert { background: #fee2e2; color: #991b1b; padding: 0.9rem 1rem; border-radius: 0.75rem; margin-bottom: 1rem; }
        .link { color: #1d4ed8; text-decoration: none; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="page">
    <div class="card">
        <h1>Daftar</h1>
        <p class="text-muted">Buat akun baru untuk mengakses dashboard.</p>

        @if ($errors->any())
            <div class="alert">
                <ul style="margin:0; padding-left:1.2rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="form-group">
                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="button">Daftar</button>
        </form>

        <p class="text-center" style="margin-top: 1rem;">
            Sudah punya akun? <a class="link" href="{{ route('login') }}">Masuk</a>
        </p>
        <p class="text-center" style="margin-top: 0.5rem;">
            <a class="link" href="{{ route('home') }}">Kembali ke Beranda</a>
        </p>
    </div>
</div>
</body>
</html>
