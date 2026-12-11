<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin Desa Singajaya</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-page">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('admin.dashboard') }}">
            <span class="auth-brand-mark">DS</span>
            <span>
                <strong>Desa Singajaya</strong>
                <small>Administrator</small>
            </span>
        </a>

        <nav class="admin-nav" aria-label="Menu administrasi">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="admin-logout">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </aside>

    <main class="admin-main">
        <header class="admin-topbar">
            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>Administrator</small>
            </div>
        </header>

        <div class="admin-content">
            @yield('content')
        </div>
    </main>
</body>
</html>
