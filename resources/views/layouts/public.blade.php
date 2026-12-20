<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="Situs resmi Pemerintah {{ $villageProfile->name }}, {{ $villageProfile->district ?: 'Cibalong' }}.">
    <title>@yield('title', $villageProfile->name)</title>
    <link rel="icon" type="image/webp" href="{{ asset('images/logo-kabupaten.webp') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 bg-white font-[Segoe_UI,Arial,sans-serif] text-[#252c28] antialiased">
    <header class="fixed inset-x-0 top-0 z-50 h-[72px] bg-[linear-gradient(110deg,#163d2b_0%,#21683d_55%,#2f874c_100%)] shadow-[0_4px_18px_rgba(12,40,25,0.22)] transition-[background,box-shadow] duration-300 max-[640px]:h-16">
        <div class="mx-auto flex h-full w-[calc(100%-64px)] max-w-[1280px] items-center justify-between px-3 max-[1100px]:w-[calc(100%-40px)] max-[1100px]:px-5 max-[640px]:w-[calc(100%-32px)] max-[640px]:px-0">
            <a class="inline-flex items-center gap-[9px]" href="{{ route('home') }}" aria-label="Beranda {{ $villageProfile->name }}">
                <span class="grid h-[52px] w-10 shrink-0 place-items-center max-[640px]:h-10">
                    <img class="block h-full w-full object-contain" src="{{ asset('images/logo-kabupaten.webp') }}" alt="">
                </span>
                <span class="grid leading-[1.05]">
                    <strong class="text-base font-bold text-white max-[640px]:text-[15px]">{{ $villageProfile->name }}</strong>
                    <small class="mt-1 text-[10px] text-white/80">{{ $villageProfile->regency ?: 'Kabupaten Tasikmalaya' }}</small>
                </span>
            </a>

            <button class="peer relative z-[70] hidden h-10 w-10 flex-col items-center justify-center gap-[5px] rounded-[5px] border border-white/35 bg-white/15 max-[900px]:flex" type="button" data-menu-toggle aria-label="Buka menu" aria-controls="primary-navigation" aria-expanded="false">
                <span class="h-[1.5px] w-[17px] bg-white"></span><span class="h-[1.5px] w-[17px] bg-white"></span><span class="h-[1.5px] w-[17px] bg-white"></span>
            </button>

            <nav class="hidden items-center gap-[22px] min-[901px]:flex max-[1100px]:gap-[10px] max-[900px]:absolute max-[900px]:inset-x-0 max-[900px]:top-[72px] max-[900px]:max-h-[calc(100vh-72px)] max-[900px]:hidden max-[900px]:flex-col max-[900px]:items-stretch max-[900px]:gap-0 max-[900px]:overflow-y-auto max-[900px]:border-0 max-[900px]:bg-[linear-gradient(110deg,#163d2b_0%,#21683d_55%,#2f874c_100%)] max-[900px]:px-2 max-[900px]:py-1 max-[900px]:shadow-[0_12px_30px_rgba(27,50,37,0.12)] max-[900px]:peer-aria-expanded:flex max-[640px]:top-[64px] max-[640px]:max-h-[calc(100vh-64px)]" id="primary-navigation" aria-label="Navigasi utama">
                <a class="{{ request()->routeIs('home') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('home') }}">Beranda</a>
                <a class="{{ request()->routeIs('profile.*') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('profile.index') }}">Profil Desa</a>
                <a class="{{ request()->routeIs('government.*') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('government.index') }}">Pemerintahan</a>
                <a class="{{ request()->routeIs('posts.*') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('posts.index') }}">Berita</a>
                <a class="{{ request()->routeIs('gallery.*') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('gallery.index') }}">Galeri</a>
                <a class="{{ request()->routeIs('contact.*') ? 'after:scale-x-100 max-[900px]:underline max-[900px]:decoration-[#c9f4d2] max-[900px]:decoration-2 max-[900px]:underline-offset-4' : '' }} relative inline-flex min-h-[72px] items-center whitespace-nowrap text-sm font-semibold text-white/90 after:absolute after:inset-x-0 after:bottom-[18px] after:h-0.5 after:scale-x-0 after:rounded-full after:bg-[#c9f4d2] after:transition-transform hover:text-white hover:after:scale-x-100 max-[1100px]:text-[13px] max-[900px]:w-full max-[900px]:min-h-10 max-[900px]:justify-between max-[900px]:px-1 max-[900px]:py-2 max-[900px]:text-sm max-[900px]:after:hidden max-[640px]:py-2" href="{{ route('contact.index') }}">Kontak</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#183d2b] px-5 pt-9 text-white/80 sm:px-8 sm:pt-12">
        <div class="mx-auto grid w-full max-w-[1280px] grid-cols-1 gap-7 pb-7 sm:grid-cols-2 sm:gap-9 md:grid-cols-[1.4fr_.7fr_1fr] md:gap-16 md:pb-9">
            <div class="sm:col-span-2 md:col-span-1">
                <a class="inline-flex items-center gap-3" href="{{ route('home') }}">
                    <img class="h-[54px] w-11 object-contain" src="{{ asset('images/logo-kabupaten.webp') }}" alt="">
                    <span class="grid gap-[5px]">
                        <strong class="text-[17px] font-bold text-white">{{ $villageProfile->name }}</strong>
                        <small class="text-xs text-white/70">Website Resmi Pemerintah Desa</small>
                    </span>
                </a>
                <p class="mt-[18px] max-w-[360px] text-sm leading-[1.7] text-white/70">Media informasi resmi untuk warga dan masyarakat Desa {{ str_replace('Desa ', '', $villageProfile->name) }}.</p>
            </div>

            <nav class="flex flex-col items-start gap-[11px]" aria-label="Navigasi footer">
                <h2 class="mt-1 mb-[7px] text-[15px] font-semibold text-white">Jelajahi</h2>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('home') }}">Beranda</a>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('profile.index') }}">Profil Desa</a>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('government.index') }}">Pemerintahan</a>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('posts.index') }}">Berita</a>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('gallery.index') }}">Galeri</a>
                <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="{{ route('contact.index') }}">Kontak</a>
            </nav>

            <div class="flex flex-col items-start gap-[11px]">
                <h2 class="mt-1 mb-[7px] text-[15px] font-semibold text-white">Wilayah &amp; Kontak</h2>
                <p class="m-0 text-[13px] leading-relaxed text-white/70">{{ collect([$villageProfile->district, $villageProfile->regency, $villageProfile->province])->filter()->implode(', ') }}</p>
                @if ($villageProfile->address)
                    <p class="m-0 text-[13px] leading-relaxed text-white/70">{{ $villageProfile->address }}</p>
                @endif
                @if ($villageProfile->phone)
                    <a class="text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="tel:{{ preg_replace('/\D+/', '', $villageProfile->phone) }}">Telepon: {{ $villageProfile->phone }}</a>
                @endif
                @if ($villageProfile->email)
                    <a class="break-all text-[13px] leading-relaxed text-white/70 transition-colors hover:text-white" href="mailto:{{ $villageProfile->email }}">Email: {{ $villageProfile->email }}</a>
                @endif
            </div>
        </div>

        <div class="mx-auto flex w-full max-w-[1280px] flex-col items-center gap-1 border-t border-white/15 py-4 text-center text-[11px] text-white/60 sm:flex-row sm:justify-center sm:text-xs">
            <p class="m-0">© {{ now()->year }} Pemerintah {{ $villageProfile->name }}</p>
        </div>
    </footer>
</body>
</html>
