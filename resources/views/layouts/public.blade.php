<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Situs resmi Pemerintah Desa Singajaya, Kecamatan Cibalong.">
    <title>@yield('title', 'Desa Singajaya')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Beranda Desa Singajaya">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 48 48" fill="none">
                        <circle cx="24" cy="24" r="21" fill="#64A33A"/>
                        <path d="M24 42V21" stroke="#5A3A1D" stroke-width="2"/>
                        <path d="M23 25C15 24 10 20 8 13c7-1 13 2 15 12Z" fill="#D6E5A4" stroke="#5A3A1D" stroke-width="1.5"/>
                        <path d="M25 31c7-1 13-5 16-12-8-1-14 3-16 12Z" fill="#AFCF74" stroke="#5A3A1D" stroke-width="1.5"/>
                        <path d="M24 17c-4-5-4-9-2-13 5 4 6 8 2 13Z" fill="#E9DFA5" stroke="#5A3A1D" stroke-width="1.5"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>Desa Singajaya</strong>
                    <small>Kabupaten Tasikmalaya</small>
                </span>
            </a>

            <button class="menu-toggle" type="button" aria-label="Buka menu" aria-controls="primary-navigation" aria-expanded="false">
                <span></span><span></span><span></span>
            </button>

            <nav class="site-nav" id="primary-navigation" aria-label="Navigasi utama">
                <a class="active" href="{{ route('home') }}">Beranda</a>

                <div class="nav-dropdown">
                    <button class="nav-dropdown-toggle" type="button" aria-expanded="false" aria-controls="profil-menu">
                        Profil Desa <span class="dropdown-chevron" aria-hidden="true"></span>
                    </button>
                    <div class="nav-dropdown-menu" id="profil-menu" hidden>
                        <a href="{{ route('home') }}#sejarah">Sejarah Desa</a>
                        <a href="{{ route('home') }}#visi-misi">Visi &amp; Misi</a>
                        <a href="{{ route('home') }}#geografis">Kondisi Geografis</a>
                    </div>
                </div>

                <div class="nav-dropdown">
                    <button class="nav-dropdown-toggle" type="button" aria-expanded="false" aria-controls="pemerintahan-menu">
                        Pemerintahan <span class="dropdown-chevron" aria-hidden="true"></span>
                    </button>
                    <div class="nav-dropdown-menu" id="pemerintahan-menu" hidden>
                        <a href="{{ route('home') }}#struktur-organisasi">Struktur Organisasi</a>
                        <a href="{{ route('home') }}#perangkat-desa">Perangkat Desa</a>
                    </div>
                </div>

                <div class="nav-dropdown">
                    <button class="nav-dropdown-toggle" type="button" aria-expanded="false" aria-controls="data-desa-menu">
                        Data Desa <span class="dropdown-chevron" aria-hidden="true"></span>
                    </button>
                    <div class="nav-dropdown-menu" id="data-desa-menu" hidden>
                        <a href="{{ route('home') }}#kependudukan">Kependudukan</a>
                        <a href="{{ route('home') }}#statistik">Statistik</a>
                    </div>
                </div>

                <a href="{{ route('home') }}#potensi-desa">Potensi Desa</a>

                <div class="nav-dropdown">
                    <button class="nav-dropdown-toggle" type="button" aria-expanded="false" aria-controls="informasi-menu">
                        Informasi <span class="dropdown-chevron" aria-hidden="true"></span>
                    </button>
                    <div class="nav-dropdown-menu" id="informasi-menu" hidden>
                        <a href="{{ route('home') }}#berita">Berita</a>
                        <a href="{{ route('home') }}#pengumuman">Pengumuman</a>
                        <a href="{{ route('home') }}#agenda">Agenda</a>
                    </div>
                </div>

                <a href="{{ route('home') }}#pelayanan">Pelayanan</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>
