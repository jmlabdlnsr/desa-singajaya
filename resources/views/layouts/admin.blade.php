<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin {{ $villageProfile->name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 min-h-screen bg-[#f3f6f2] font-[Segoe_UI,Arial,sans-serif] text-[#252c28] antialiased">
    <aside class="fixed inset-y-0 left-0 z-30 flex w-60 flex-col border-r border-[#e2e8e3] bg-white px-4 py-5 max-[800px]:static max-[800px]:h-auto max-[800px]:w-full">
        <a class="flex items-center gap-2.5 px-2 pb-6 pt-1" href="{{ route('admin.dashboard') }}">
            <span class="grid h-[42px] w-[42px] shrink-0 place-items-center rounded-full bg-[#4c8a58] text-[13px] font-bold text-white">DS</span>
            <span>
                <strong class="block text-[#315a3b]">{{ $villageProfile->name }}</strong>
                <small class="mt-0.5 block text-[#849087]">Administrator</small>
            </span>
        </a>

        <nav class="grid gap-1.5 max-[800px]:grid-cols-2" aria-label="Menu administrasi">
            <a class="{{ request()->routeIs('admin.dashboard') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="{{ request()->routeIs('admin.posts.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.posts.index') }}">Berita</a>
            <a class="{{ request()->routeIs('admin.announcements.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.announcements.index') }}">Pengumuman</a>
            <a class="{{ request()->routeIs('admin.gallery.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.gallery.index') }}">Galeri</a>
            <a class="{{ request()->routeIs('admin.agendas.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.agendas.index') }}">Agenda</a>
            <a class="{{ request()->routeIs('admin.profile.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.profile.edit') }}">Profil Desa</a>
            <a class="{{ request()->routeIs('admin.users.*') ? 'bg-[#edf5ee] text-[#397244]' : 'text-[#667269] hover:bg-[#edf5ee] hover:text-[#397244]' }} rounded-md px-3 py-[11px] text-sm" href="{{ route('admin.users.index') }}">Pengguna</a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto max-[800px]:mt-3">
            @csrf
            <button class="w-full cursor-pointer rounded-md border-0 bg-[#fff1ee] p-[11px] text-[#b35e4e] hover:bg-[#ffe6e0]" type="submit">Keluar</button>
        </form>
    </aside>

    <main class="min-h-screen ml-60 max-[800px]:ml-0">
        <header class="flex h-[72px] items-center justify-end border-b border-[#e2e8e3] bg-white px-8 max-[800px]:hidden">
            <div class="grid text-right">
                <strong>{{ auth()->user()->name }}</strong>
                <small class="text-[#89958c]">Administrator</small>
            </div>
        </header>

        <div class="mx-auto max-w-[1180px] p-8 max-[800px]:p-5">
            @yield('content')
        </div>
    </main>
</body>
</html>
