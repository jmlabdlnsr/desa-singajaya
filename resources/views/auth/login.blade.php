<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Desa Singajaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-card">
            <a class="auth-brand" href="{{ route('login') }}">
                <span class="auth-brand-mark">DS</span>
                <span>
                    <strong>Desa Singajaya</strong>
                    <small>Portal Administrasi</small>
                </span>
            </a>

            <h1>Masuk ke akun</h1>
            <p class="auth-subtitle">Gunakan akun yang terdaftar untuk melanjutkan.</p>

            @if ($errors->any())
                <div class="admin-alert admin-alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                @csrf
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>

                <label class="remember-label">
                    <input type="checkbox" name="remember" value="1">
                    Ingat saya
                </label>

                <button type="submit" class="admin-button admin-button-primary">Masuk</button>
            </form>

            <a class="auth-back" href="{{ url('/') }}">Kembali ke website desa</a>
        </section>
    </main>
</body>
</html>
