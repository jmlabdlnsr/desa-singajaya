@extends('layouts.public')

@section('title', $profile->name)

@section('content')
        <section class="relative h-[clamp(500px,calc(100svh-120px),820px)] overflow-hidden bg-[#87969a] max-[640px]:h-[100svh] max-[640px]:min-h-[560px]" aria-labelledby="hero-title">
            <img class="absolute inset-0 z-0 h-full w-full object-cover object-bottom max-[640px]:object-[58%_center]" src="{{ asset('images/hero-singajaya.jpg') }}" alt="Pemandangan sawah Desa Singajaya">
            <div class="absolute inset-0 z-[1] bg-[linear-gradient(90deg,rgba(18,75,39,0.9)_0%,rgba(24,101,48,0.62)_40%,rgba(31,105,50,0.2)_76%,rgba(31,105,50,0)_100%),linear-gradient(0deg,rgba(15,48,28,0.2),transparent_58%)]"></div>
            <div class="relative z-[2] mx-auto flex h-full w-[calc(100%-96px)] max-w-[1280px] translate-y-4 flex-col items-start justify-center pb-5 text-white max-[1100px]:w-[calc(100%-40px)] max-[640px]:w-[calc(100%-32px)] max-[640px]:-translate-y-20">
                <div class="mb-5 flex h-10 w-fit items-center gap-1.5 rounded-[18px] border border-white/40 bg-[rgba(26,54,63,0.42)] px-4 pl-3 text-[clamp(11px,0.9vw,13px)] shadow-[inset_0_0_12px_rgba(255,255,255,0.08)] max-[640px]:h-9 max-[640px]:px-3">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 9h18M5 9v10m4-10v10m6-10v10m4-10v10M3 21h18M12 3 3 9h18l-9-6Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span>Website resmi {{ $profile->name }}</span>
                </div>
                <h1 class="m-0 text-[clamp(2.25rem,5.5vw,4.5rem)] font-semibold leading-[1.02] tracking-[-2.5px] drop-shadow-[0_2px_14px_rgba(0,0,0,0.18)]" id="hero-title">Selamat Datang di<br>{{ $profile->name }}</h1>
                <p class="mb-6 mt-5 max-w-[620px] text-[clamp(0.875rem,1.65vw,1.0625rem)] leading-[1.6] max-[640px]:max-w-[350px]">Portal informasi resmi yang menghadirkan kabar dan perkembangan terkini {{ $profile->name }}.</p>
                <div class="flex gap-3 max-[640px]:gap-2">
                    <a class="inline-flex h-11 w-[150px] items-center justify-center rounded-md bg-[#56a052] text-[clamp(12px,0.82vw,13px)] font-semibold text-white transition-colors hover:bg-[#438746] max-[640px]:w-[min(150px,calc((100vw-64px)/2))]" href="{{ route('posts.index') }}">Lihat berita</a>
                    <a class="inline-flex h-11 w-40 items-center justify-center gap-[5px] rounded-md border border-white/25 bg-[rgba(27,38,42,0.78)] text-[clamp(12px,0.82vw,13px)] font-semibold text-white max-[640px]:w-[min(160px,calc((100vw-64px)/2))]" href="{{ route('profile.index') }}">Profil desa</a>
            </div>
        </section>

        <section class="relative z-[4] mx-auto mt-[-52px] w-[calc(100%-64px)] max-w-[1240px] pb-8 max-[640px]:mt-[-106px] max-[640px]:w-[calc(100%-32px)] max-[640px]:pb-6" aria-label="Statistik Desa {{ $profile->name }}">
            <div class="grid grid-cols-4 overflow-hidden rounded-[18px] bg-white shadow-[0_16px_38px_rgba(19,53,35,0.13)] max-[760px]:grid-cols-2 max-[640px]:rounded-[14px]">
                <div class="flex min-h-32 min-w-0 items-center gap-[18px] px-[26px] py-[22px] max-[1100px]:gap-2 max-[1100px]:px-3 max-[1100px]:py-4 max-[900px]:min-h-28 max-[760px]:min-h-0 max-[760px]:gap-[7px] max-[760px]:px-2.5 max-[760px]:py-3 max-[380px]:gap-1.5 max-[380px]:px-2 max-[380px]:py-2">
                    <span class="grid h-[clamp(2.25rem,4.25vw,4.25rem)] w-[clamp(2.25rem,4.25vw,4.25rem)] shrink-0 place-items-center rounded-2xl bg-[#effaf2] text-[#16763a]">
                        <svg class="h-[38px] w-[38px]" viewBox="0 0 32 32" fill="none">
                            <path d="M5 5h8v8H5zM19 5h8v8h-8zM5 19h8v8H5zM19 19h8v8h-8zM13 9h6M9 13v6M23 13v6M13 23h6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="grid min-w-0 gap-1">
                        <strong class="whitespace-nowrap text-[clamp(0.875rem,1.6vw,1.375rem)] font-bold leading-[1.15] text-[#17432a]">± {{ $profile->formattedAreaHectares() }} ha</strong>
                        <span class="text-[clamp(0.6875rem,1.1vw,0.875rem)] leading-[1.3] text-[#7a8490]">Luas Wilayah</span>
                    </span>
                </div>
                <div class="flex min-h-32 min-w-0 items-center gap-[18px] border-l border-[#e8eee9] px-[26px] py-[22px] max-[1100px]:gap-2 max-[1100px]:px-3 max-[1100px]:py-4 max-[900px]:min-h-28 max-[760px]:min-h-0 max-[760px]:gap-[7px] max-[760px]:px-2.5 max-[760px]:py-3 max-[380px]:gap-1.5 max-[380px]:px-2 max-[380px]:py-2">
                    <span class="grid h-[clamp(2.25rem,4.25vw,4.25rem)] w-[clamp(2.25rem,4.25vw,4.25rem)] shrink-0 place-items-center rounded-2xl bg-[#effaf2] text-[#16763a]">
                        <svg class="h-[38px] w-[38px]" viewBox="0 0 32 32" fill="none">
                            <path d="M6 8h20M6 16h20M6 24h20M10 5v6M22 13v6M12 21v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            <rect x="13" y="6" width="6" height="4" rx="1" fill="currentColor"/>
                            <rect x="8" y="14" width="6" height="4" rx="1" fill="currentColor"/>
                            <rect x="18" y="22" width="6" height="4" rx="1" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="grid min-w-0 gap-1">
                        <strong class="whitespace-nowrap text-[clamp(0.875rem,1.6vw,1.375rem)] font-bold leading-[1.15] text-[#17432a]">{{ number_format($profile->hamlet_count, 0, ',', '.') }} dusun</strong>
                        <span class="text-[clamp(0.6875rem,1.1vw,0.875rem)] leading-[1.3] text-[#7a8490]">Jumlah Dusun</span>
                    </span>
                </div>
                <div class="flex min-h-32 min-w-0 items-center gap-[18px] border-l border-[#e8eee9] px-[26px] py-[22px] max-[1100px]:gap-2 max-[1100px]:px-3 max-[1100px]:py-4 max-[900px]:min-h-28 max-[760px]:min-h-0 max-[760px]:gap-[7px] max-[760px]:border-l-0 max-[760px]:border-t max-[760px]:px-2.5 max-[760px]:py-3 max-[380px]:gap-1.5 max-[380px]:px-2 max-[380px]:py-2">
                    <span class="grid h-[clamp(2.25rem,4.25vw,4.25rem)] w-[clamp(2.25rem,4.25vw,4.25rem)] shrink-0 place-items-center rounded-2xl bg-[#effaf2] text-[#16763a]">
                        <svg class="h-[38px] w-[38px]" viewBox="0 0 32 32" fill="none">
                            <circle cx="12" cy="11" r="4" stroke="currentColor" stroke-width="1.8"/>
                            <circle cx="22" cy="12" r="3.3" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M4.5 25c.6-4.1 3.1-6.5 7.5-6.5s6.9 2.4 7.5 6.5H4.5ZM19 19.2c3.9-.5 7.2 1.5 8.2 5.8h-5.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="grid min-w-0 gap-1">
                        <strong class="whitespace-nowrap text-[clamp(0.875rem,1.6vw,1.375rem)] font-bold leading-[1.15] text-[#17432a]">{{ number_format($profile->population_count, 0, ',', '.') }} jiwa</strong>
                        <span class="text-[clamp(0.6875rem,1.1vw,0.875rem)] leading-[1.3] text-[#7a8490]">Penduduk</span>
                    </span>
                </div>
                <div class="flex min-h-32 min-w-0 items-center gap-[18px] border-l border-[#e8eee9] px-[26px] py-[22px] max-[1100px]:gap-2 max-[1100px]:px-3 max-[1100px]:py-4 max-[900px]:min-h-28 max-[760px]:min-h-0 max-[760px]:gap-[7px] max-[760px]:border-t max-[760px]:px-2.5 max-[760px]:py-3 max-[380px]:gap-1.5 max-[380px]:px-2 max-[380px]:py-2">
                    <span class="grid h-[clamp(2.25rem,4.25vw,4.25rem)] w-[clamp(2.25rem,4.25vw,4.25rem)] shrink-0 place-items-center rounded-2xl bg-[#effaf2] text-[#16763a]">
                        <svg class="h-[38px] w-[38px]" viewBox="0 0 32 32" fill="none">
                            <path d="m4 14 12-10 12 10M8 12v15h16V12M13 27v-8h6v8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20.5 10.5c-1.6-2-4.7-.5-2.7 2l2.7 2.5 2.7-2.5c2-2-1.1-4-2.7-2Z" fill="currentColor"/>
                        </svg>
                    </span>
                    <span class="grid min-w-0 gap-1">
                        <strong class="whitespace-nowrap text-[clamp(0.875rem,1.6vw,1.375rem)] font-bold leading-[1.15] text-[#17432a]">{{ number_format($profile->family_count, 0, ',', '.') }} KK</strong>
                        <span class="text-[clamp(0.6875rem,1.1vw,0.875rem)] leading-[1.3] text-[#7a8490]">Kepala Keluarga</span>
                    </span>
                </div>
            </div>
        </section>

        <section class="flex w-full items-center bg-white px-8 py-12 max-[640px]:px-4 max-[640px]:py-8" aria-labelledby="headman-welcome-title">
            <div class="mx-auto grid min-h-[380px] w-full max-w-[1240px] grid-cols-[minmax(280px,390px)_1fr] items-stretch gap-12 overflow-hidden rounded-[18px] border border-[#e8eee9] bg-white shadow-[0_12px_36px_rgba(35,72,56,0.06)] max-[760px]:grid-cols-1 max-[760px]:gap-0 max-[640px]:rounded-[14px]">
                <div class="relative grid min-h-[380px] place-items-center overflow-hidden bg-[linear-gradient(145deg,#e8f2e9,#c8dfca)] text-[#78a87c] max-[760px]:min-h-[300px] max-[760px]:max-h-[360px] max-[640px]:min-h-[260px] max-[640px]:max-h-[320px]">
                    @if ($profile->headman_photo)
                        <img class="h-full min-h-[380px] w-full object-cover object-[center_30%] max-[760px]:min-h-[300px] max-[640px]:min-h-[260px]" src="{{ asset('storage/' . $profile->headman_photo) }}" alt="Foto {{ $profile->headman_name ?: 'Kepala Desa' }}">
                    @else
                        <svg class="w-[52%] max-w-[190px]" viewBox="0 0 160 160" aria-hidden="true">
                            <circle cx="80" cy="58" r="29" fill="currentColor"/>
                            <path d="M25 145c4-34 25-53 55-53s51 19 55 53" fill="currentColor"/>
                        </svg>
                    @endif
                    <div class="absolute inset-x-0 bottom-0 grid gap-[5px] bg-[linear-gradient(0deg,rgba(14,35,22,0.88),rgba(14,35,22,0))] px-6 pb-[22px] pt-[54px] text-white [text-shadow:0_1px_5px_rgba(0,0,0,0.35)]">
                        <div class="block text-[21px] leading-[1.25]">{{ $profile->headman_name ?: 'Daden Alek Solihin' }}</div>
                        <div class="block text-[13px] leading-[1.4]">
                            {{ $profile->headman_position ?: 'Kepala Desa ' . str_replace('Desa ', '', $profile->name) }}@if ($profile->headman_period) · {{ $profile->headman_period }}@endif
                        </div>
                    </div>
                </div>
                <div class="self-center py-[42px] pr-12 max-[760px]:p-8 max-[640px]:px-[22px] max-[640px]:pb-7 max-[640px]:pt-[26px]">
                    <span class="mb-[14px] inline-block text-[13px] font-bold uppercase tracking-[.08em] text-[#4c8a58] max-[640px]:mb-2.5 max-[640px]:text-[11px]">Sambutan Kepala Desa</span>
                    <h2 class="m-0 text-[clamp(24px,2.4vw,32px)] leading-[1.2] text-[#263d2d] max-[640px]:text-2xl" id="headman-welcome-title">Wilujeng Sumping, Warga Desa Singajaya</h2>
                    @if ($profile->headman_greeting)
                        <p class="mb-[26px] mt-4 max-w-[650px] text-base leading-[1.8] text-[#59645d] max-[640px]:mb-5 max-[640px]:text-sm max-[640px]:leading-[1.7]">{{ $profile->headman_greeting }}</p>
                    @else
                        <p class="mb-2 mt-5 text-[15px] font-semibold text-[#59645d] max-[640px]:mt-4 max-[640px]:text-sm">Assalamu’alaikum warahmatullahi wabarakatuh.</p>
                        <p class="mb-[26px] mt-0 max-w-[650px] text-base leading-[1.8] text-[#59645d] max-[640px]:mb-5 max-[640px]:text-sm max-[640px]:leading-[1.7]">Selamat datang di situs resmi {{ $profile->name }}. Mari menjaga kebersamaan dan bergotong royong mewujudkan desa yang maju, sejahtera, dan nyaman bagi seluruh warga.</p>
                    @endif
                    <a class="inline-flex min-h-11 items-center gap-2.5 rounded-md bg-[#397a48] px-[18px] text-sm font-semibold text-white transition duration-200 hover:-translate-y-px hover:bg-[#2e663c]" href="{{ route('profile.index') }}">
                        Selengkapnya
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
        </section>

        <section class="min-h-[400px] bg-[#d0e8d2] px-8 py-16 max-[800px]:px-5 max-[800px]:py-10 max-[640px]:min-h-[360px]" aria-labelledby="latest-news-title">
            <div class="mx-auto max-w-[1240px]">
                <header class="mb-8 flex items-end justify-between gap-5 max-[640px]:items-start max-[640px]:flex-col">
                    <div>
                        <p class="mb-2 mt-0 text-[13px] font-bold uppercase tracking-[.08em] text-[#4c8a58]">Kabar Desa</p>
                        <h2 class="m-0 text-[clamp(26px,3vw,34px)] font-semibold text-[#263d2d]" id="latest-news-title">Berita Terbaru</h2>
                    </div>
                    <a class="text-sm font-semibold text-[#397a48] hover:text-[#2e663c] max-[640px]:text-xs" href="{{ route('posts.index') }}">Lihat semua</a>
                </header>

                <section aria-labelledby="latest-news-title">
                    <div class="grid grid-cols-3 gap-3 max-[800px]:grid-cols-1">
                        @forelse ($latestPosts as $post)
                            <article class="rounded-lg border border-[#e2e8e3] bg-white p-4 transition-colors hover:border-[#b8d2bb]">
                                <time class="text-xs text-[#7e8981]" datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('d M Y') }}</time>
                                <h4 class="mb-1 mt-2 text-base font-semibold"><a class="text-[#26352b] hover:text-[#397244]" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h4>
                                @if ($post->excerpt)
                                    <p class="m-0 text-sm leading-relaxed text-[#667269]">{{ $post->excerpt }}</p>
                                @endif
                            </article>
                        @empty
                            <div class="col-span-full grid min-h-[240px] place-items-center rounded-lg border border-dashed border-[#dce5dc] bg-white">
                                <p class="m-0 p-5 text-center text-sm text-[#7e8981]">Belum ada berita terbaru.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-[#f7faf7] px-8 py-14 max-[800px]:px-5 max-[800px]:py-10" aria-labelledby="service-summary-title">
            <div class="mx-auto grid max-w-[1240px] grid-cols-[1fr_auto] items-center gap-8 rounded-[18px] border border-[#e2e8e3] bg-white p-8 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:grid-cols-1 max-[640px]:gap-5 max-[640px]:p-5">
                <div>
                    <p class="mb-2 mt-0 text-[13px] font-bold uppercase tracking-[.08em] text-[#4c8a58]">Layanan Masyarakat</p>
                    <h2 class="mb-5 mt-0 text-[clamp(24px,3vw,32px)] font-semibold text-[#263d2d]" id="service-summary-title">Informasi Layanan Desa</h2>
                    <div class="grid grid-cols-2 gap-5 max-[480px]:grid-cols-1 max-[480px]:gap-3">
                        <div>
                            <h3 class="mb-1 mt-0 text-sm font-semibold text-[#315a3b]">Alamat</h3>
                            <p class="m-0 text-sm leading-relaxed text-[#59645d]">{{ $profile->address ?: 'Alamat kantor belum tersedia.' }}</p>
                        </div>
                        <div>
                            <h3 class="mb-1 mt-0 text-sm font-semibold text-[#315a3b]">Jam Pelayanan</h3>
                            <p class="m-0 whitespace-pre-line text-sm leading-relaxed text-[#59645d]">{{ $profile->service_hours ?: 'Informasi jam pelayanan belum tersedia.' }}</p>
                        </div>
                        <div>
                            <h3 class="mb-1 mt-0 text-sm font-semibold text-[#315a3b]">Telepon</h3>
                            @if ($profile->phone)
                                <a class="text-sm text-[#397a48] hover:text-[#2e663c]" href="tel:{{ preg_replace('/\D+/', '', $profile->phone) }}">{{ $profile->phone }}</a>
                            @else
                                <p class="m-0 text-sm text-[#59645d]">Telepon belum tersedia.</p>
                            @endif
                        </div>
                        <div>
                            <h3 class="mb-1 mt-0 text-sm font-semibold text-[#315a3b]">Email</h3>
                            @if ($profile->email)
                                <a class="break-all text-sm text-[#397a48] hover:text-[#2e663c]" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                            @else
                                <p class="m-0 text-sm text-[#59645d]">Email belum tersedia.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <a class="inline-flex min-h-11 items-center justify-center gap-2 rounded-md bg-[#397a48] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#2e663c] max-[640px]:w-fit" href="{{ route('contact.index') }}">
                    Detail layanan
                    <span aria-hidden="true">→</span>
                </a>
                @if ($profile->map_url)
                    <div class="col-span-full border-t border-[#e8eee9] pt-6">
                        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
                            <div>
                                <h3 class="mb-1 mt-0 text-lg font-semibold text-[#315a3b]">Peta Lokasi Desa</h3>
                                <p class="m-0 text-sm text-[#667269]">Kantor Desa Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya.</p>
                            </div>
                            <a class="text-sm font-semibold text-[#397a48] hover:text-[#2e663c]" href="{{ $profile->map_url }}" target="_blank" rel="noopener noreferrer">Buka Google Maps</a>
                        </div>
                        <div
                            class="grid h-[400px] place-items-center overflow-hidden rounded-lg bg-[#edf5ee] text-center max-[640px]:h-[280px]"
                            data-map-container
                            data-map-src="https://www.google.com/maps?q={{ urlencode($profile->address ?: 'Desa Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya') }}&amp;output=embed">
                            <p class="m-0 text-sm text-[#59645d]" role="status">Peta lokasi sedang dimuat...</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
@endsection
