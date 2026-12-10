<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Situs resmi Pemerintah Desa Singajaya, Kecamatan Cibalong.">
    <title>Desa Singajaya</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="#" aria-label="Beranda Desa Singajaya">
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
                <a class="active" href="#">Home</a>
                <a href="#layanan">Infografis</a>
                <a href="#profil">Profil Desa</a>
                <a href="#berita">Berita</a>
                <a href="#kontak">Kontak</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero" aria-labelledby="hero-title">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="hero-location">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3a7 7 0 0 0-7 7c0 5 7 11 7 11s7-6 7-11a7 7 0 0 0-7-7Zm0 9.5A2.5 2.5 0 1 1 12 7a2.5 2.5 0 0 1 0 5.5Z"/>
                    </svg>
                    <span>Desa aman dan indah tentram damai</span>
                </div>
                <h1 id="hero-title">Selamat Datang di<br>Desa Singajaya</h1>
                <p>Situs resmi desa kami untuk memberikan informasi dan layanan terbaik bagi seluruh masyarakat.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="#layanan">Akses Layanan</a>
                    <a class="button button-secondary" href="#lapor">
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M7 3a4 4 0 0 0-4 4v11h2.5l1.5 3 1.5-3H20V7a4 4 0 0 0-4-4H7Z"/>
                            <path d="M8 8.5h8M8 12h5" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        Lapor Pak Kades
                    </a>
                </div>
            </div>
        </section>

        <section class="services" id="layanan">
            <div class="services-inner">
                <header class="section-heading">
                    <h2>Layanan &amp; Informasi</h2>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit.</p>
                </header>

                <div class="service-grid">
                    <a class="service-card" href="#informasi-desa">
                        <span class="service-icon gold" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="M10 20h28M12 20v18M18 20v18M24 20v18M30 20v18M36 20v18M8 38h32M12 20l12-8 12 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <strong>Informasi Desa</strong>
                        <small>Lorem ipsum dolor</small>
                    </a>
                    <a class="service-card" href="#profil">
                        <span class="service-icon green" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <circle cx="24" cy="24" r="17" stroke="currentColor" stroke-width="2"/>
                                <path d="M24 15v11M24 32v1" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <strong>Tentang Desa</strong>
                        <small>Lorem ipsum dolor</small>
                    </a>
                    <a class="service-card" href="#cek-bansos">
                        <span class="service-icon red" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <path d="m24 7 14 8v17l-14 8-14-8V15l14-8Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                                <path d="m10 15 14 8 14-8M24 23v17" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </span>
                        <strong>Cek Bansos</strong>
                        <small>Lorem ipsum dolor</small>
                    </a>
                    <a class="service-card" href="#penduduk">
                        <span class="service-icon blue" aria-hidden="true">
                            <svg viewBox="0 0 48 48" fill="none">
                                <circle cx="19" cy="17" r="7" stroke="currentColor" stroke-width="2"/>
                                <path d="M7 38c1-8 5-12 12-12s11 4 12 12M32 15v10M27 20h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </span>
                        <strong>Cek Penduduk</strong>
                        <small>Lorem ipsum dolor</small>
                    </a>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
