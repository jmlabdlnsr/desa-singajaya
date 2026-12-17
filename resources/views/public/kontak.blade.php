@extends('layouts.public')

@section('title', 'Kontak ' . $villageProfile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Kontak'],
        ];
        $administrativeRegion = collect([
            $villageProfile->district,
            $villageProfile->regency,
            $villageProfile->province,
        ])->filter()->implode(', ');
        $cleanPhone = $villageProfile->phone ? preg_replace('/\D+/', '', $villageProfile->phone) : null;
        $mapAddress = $villageProfile->address ?: 'Desa Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya';
    @endphp

    <x-public.page-heading
        :title="'Kontak ' . $villageProfile->name"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Alamat kantor dan informasi kontak resmi ' . $villageProfile->name . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-14 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <div class="grid grid-cols-12 items-stretch gap-6 max-[960px]:grid-cols-1">
            {{-- Kolom Kiri: Kartu Utama Kantor Desa --}}
            <aside class="relative col-span-5 flex flex-col justify-between overflow-hidden rounded-2xl bg-[linear-gradient(155deg,#163d2b_0%,#1b5835_55%,#21683d_100%)] p-7 text-white shadow-[0_16px_38px_rgba(19,53,35,0.16)] max-[960px]:col-span-full max-[640px]:p-5">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#44b26b]/20 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 h-52 w-52 rounded-full bg-[#c9f4d2]/10 blur-2xl" aria-hidden="true"></div>

                <div class="relative z-10 flex flex-1 flex-col justify-between gap-6">
                    <div>
                        <span class="inline-flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold tracking-wide text-[#c9f4d2]">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <span>Layanan Informasi Resmi</span>
                        </span>

                        <h2 class="mb-2 mt-4 text-2xl font-bold leading-snug text-white max-[640px]:text-xl">
                            Kantor Pemerintah {{ $villageProfile->name }}
                        </h2>
                        <p class="m-0 text-sm leading-relaxed text-white/80">
                            Kunjungi kantor desa atau hubungi saluran resmi di bawah ini untuk keperluan administrasi, surat-menyurat, dan layanan masyarakat.
                        </p>
                    </div>

                    <div class="grid gap-3.5">
                        <article class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/15 text-[#c9f4d2]" aria-hidden="true">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                                            <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.8"/>
                                            <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                    </span>
                                    <h3 class="m-0 text-xs font-bold uppercase tracking-[.08em] text-[#c9f4d2]">Alamat Kantor Desa</h3>
                                </div>

                                @if ($villageProfile->address)
                                    <button
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1 rounded-md border border-white/20 bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-white transition-colors hover:bg-white/20"
                                        type="button"
                                        data-copy-text="{{ $villageProfile->address }}"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                            <rect x="9" y="9" width="11" height="11" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                        <span data-copy-label>Salin</span>
                                    </button>
                                @endif
                            </div>
                            <p class="mb-0 mt-2.5 text-sm leading-relaxed text-white/95">
                                {{ $villageProfile->address ?: 'Alamat kantor belum tersedia.' }}
                            </p>
                        </article>

                        <article class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/15 text-[#c9f4d2]" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M12 7v5l3.5 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <h3 class="m-0 text-xs font-bold uppercase tracking-[.08em] text-[#c9f4d2]">Jam Pelayanan</h3>
                            </div>
                            <p class="mb-0 mt-2.5 whitespace-pre-line text-sm leading-relaxed text-white/95">{{ $villageProfile->service_hours ?: 'Informasi jam pelayanan belum tersedia.' }}</p>
                        </article>

                        <article class="rounded-xl border border-white/15 bg-white/10 p-4">
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white/15 text-[#c9f4d2]" aria-hidden="true">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M3.6 9h16.8M3.6 15h16.8M12 3a13 13 0 0 1 0 18M12 3a13 13 0 0 0 0 18" stroke="currentColor" stroke-width="1.6"/>
                                    </svg>
                                </span>
                                <h3 class="m-0 text-xs font-bold uppercase tracking-[.08em] text-[#c9f4d2]">Wilayah Administratif</h3>
                            </div>
                            <p class="mb-0 mt-2.5 text-sm leading-relaxed text-white/95">
                                {{ $administrativeRegion ?: 'Informasi wilayah belum tersedia.' }}
                            </p>
                        </article>
                    </div>

                    @if ($villageProfile->map_url)
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <a
                                class="inline-flex min-h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-white px-4 text-sm font-semibold text-[#17432a] transition-colors hover:bg-[#eaf4eb]"
                                href="{{ $villageProfile->map_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span>Petunjuk Arah</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 17 17 7M9 7h8v8" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                            <a
                                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-white/25 bg-white/10 px-4 text-sm font-semibold text-white transition-colors hover:bg-white/20"
                                href="{{ route('profile.index') }}"
                            >
                                Profil Wilayah
                            </a>
                        </div>
                    @endif
                </div>
            </aside>

            {{-- Kolom Kanan: Saluran Kontak & Peta Lokasi --}}
            <div class="col-span-7 flex flex-col gap-6 max-[960px]:col-span-full">
                <div class="grid grid-cols-2 gap-5 max-[640px]:grid-cols-1">
                    {{-- Kartu Telepon --}}
                    <article class="flex flex-col justify-between rounded-2xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] transition duration-200 hover:-translate-y-0.5 hover:border-[#b8d2bb] max-[640px]:p-5">
                        <div>
                            <div class="flex items-center gap-3.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#effaf2] text-[#16763a]" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase tracking-[.08em] text-[#4c8a58]">Sambungan Telepon</span>
                                    <h2 class="m-0 text-base font-bold text-[#26352b]">Telepon Kantor Desa</h2>
                                </div>
                            </div>

                            @if ($villageProfile->phone)
                                <a class="mt-4 inline-block text-xl font-bold tracking-tight text-[#176238] transition-colors hover:text-[#2e663c]" href="tel:{{ $cleanPhone }}">
                                    {{ $villageProfile->phone }}
                                </a>
                                <p class="mb-0 mt-1 text-xs leading-relaxed text-[#7a8490]">
                                    Tersedia untuk panggilan resmi selama jam pelayanan kantor.
                                </p>
                            @else
                                <p class="mb-0 mt-4 text-sm leading-relaxed text-[#59645d]">Telepon belum tersedia.</p>
                            @endif
                        </div>

                        @if ($villageProfile->phone)
                            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-[#edf1ed] pt-4">
                                <a class="inline-flex items-center gap-1.5 rounded-lg bg-[#eaf4eb] px-3.5 py-2 text-xs font-semibold text-[#176238] transition-colors hover:bg-[#d8ecd9]" href="tel:{{ $cleanPhone }}">
                                    <span>Hubungi Sekarang</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                                <button
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-[#e2e8e3] bg-white px-3 py-2 text-xs font-semibold text-[#47544b] transition-colors hover:border-[#b8d2bb] hover:text-[#176238]"
                                    type="button"
                                    data-copy-text="{{ $villageProfile->phone }}"
                                >
                                    <span data-copy-label>Salin</span>
                                </button>
                            </div>
                        @endif
                    </article>

                    {{-- Kartu Email --}}
                    <article class="flex flex-col justify-between rounded-2xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] transition duration-200 hover:-translate-y-0.5 hover:border-[#b8d2bb] max-[640px]:p-5">
                        <div>
                            <div class="flex items-center gap-3.5">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-[#effaf2] text-[#16763a]" aria-hidden="true">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                        <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <div>
                                    <span class="block text-[11px] font-bold uppercase tracking-[.08em] text-[#4c8a58]">Surat Elektronik</span>
                                    <h2 class="m-0 text-base font-bold text-[#26352b]">Email Desa</h2>
                                </div>
                            </div>

                            @if ($villageProfile->email)
                                <a class="mt-4 block break-all text-lg font-bold text-[#176238] transition-colors hover:text-[#2e663c]" href="mailto:{{ $villageProfile->email }}">
                                    {{ $villageProfile->email }}
                                </a>
                                <p class="mb-0 mt-1 text-xs leading-relaxed text-[#7a8490]">
                                    Untuk pengiriman surat resmi, permohonan informasi, dan aspirasi warga.
                                </p>
                            @else
                                <p class="mb-0 mt-4 text-sm leading-relaxed text-[#59645d]">Email belum tersedia.</p>
                            @endif
                        </div>

                        @if ($villageProfile->email)
                            <div class="mt-5 flex flex-wrap items-center gap-2 border-t border-[#edf1ed] pt-4">
                                <a class="inline-flex items-center gap-1.5 rounded-lg bg-[#eaf4eb] px-3.5 py-2 text-xs font-semibold text-[#176238] transition-colors hover:bg-[#d8ecd9]" href="mailto:{{ $villageProfile->email }}">
                                    <span>Kirim Email</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                                <button
                                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border border-[#e2e8e3] bg-white px-3 py-2 text-xs font-semibold text-[#47544b] transition-colors hover:border-[#b8d2bb] hover:text-[#176238]"
                                    type="button"
                                    data-copy-text="{{ $villageProfile->email }}"
                                >
                                    <span data-copy-label>Salin</span>
                                </button>
                            </div>
                        @endif
                    </article>
                </div>

                {{-- Kartu Peta Lokasi --}}
                <article class="flex flex-1 flex-col rounded-2xl border border-[#e2e8e3] bg-white p-6 shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[640px]:p-5">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-[#effaf2] text-[#16763a]" aria-hidden="true">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                                    <path d="M3 6.5 9 4l6 2.5L21 4v13.5L15 20l-6-2.5L3 20V6.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                    <path d="M9 4v13.5M15 6.5V20" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                            </span>
                            <div>
                                <h2 class="m-0 text-lg font-bold text-[#26352b]">Peta Lokasi</h2>
                                <p class="mb-0 mt-0.5 text-xs leading-relaxed text-[#667269]">
                                    {{ $villageProfile->address ?: 'Lokasi Kantor Desa Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya.' }}
                                </p>
                            </div>
                        </div>

                        @if ($villageProfile->map_url)
                            <a
                                class="inline-flex min-h-10 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-[#397a48] px-4 text-xs font-semibold text-white transition-colors hover:bg-[#2e663c]"
                                href="{{ $villageProfile->map_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                <span>Buka Google Maps</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <path d="M7 17 17 7M9 7h8v8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        @endif
                    </div>

                    @if ($villageProfile->map_url)
                        <div class="flex-1 overflow-hidden rounded-xl border border-[#e2e8e3] bg-[#edf5ee]">
                            <iframe
                                class="block h-full min-h-[340px] w-full border-0 max-[640px]:min-h-[260px]"
                                src="https://www.google.com/maps?q={{ urlencode($mapAddress) }}&amp;output=embed"
                                title="Peta lokasi Kantor {{ $villageProfile->name }}"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                allowfullscreen>
                            </iframe>
                        </div>
                    @else
                        <div class="grid min-h-[240px] flex-1 place-items-center rounded-xl border border-dashed border-[#dce5dc] bg-[#f7faf7] p-6 text-center">
                            <p class="m-0 leading-relaxed text-[#59645d]">Link peta belum tersedia.</p>
                        </div>
                    @endif
                </article>
            </div>
        </div>

        {{-- Bagian Tautan Cepat Informasi Terkait --}}
        <div class="mt-8 rounded-2xl border border-[#e2e8e3] bg-[#f7faf7] p-7 max-[640px]:p-5">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <span class="block text-xs font-bold uppercase tracking-[.08em] text-[#4c8a58]">Jelajahi Portal Desa</span>
                    <h2 class="mb-0 mt-1 text-xl font-bold text-[#26352b]">Informasi Terkait {{ $villageProfile->name }}</h2>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 max-[800px]:grid-cols-1">
                <a class="group flex items-start gap-3.5 rounded-xl border border-[#e2e8e3] bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-[#397a48] hover:shadow-[0_8px_20px_rgba(35,72,56,0.06)]" href="{{ route('profile.index') }}">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#effaf2] text-[#16763a] transition-colors group-hover:bg-[#176238] group-hover:text-white" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                            <path d="M19.5 4.5c-7.5 0-13 3.6-13 9.1a5.9 5.9 0 0 0 5.9 5.9c5.5 0 7.1-7.5 7.1-15Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M4.5 20c2.6-4 5.5-6.7 9.7-9.2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <strong class="text-sm font-bold text-[#26352b] group-hover:text-[#176238]">Profil &amp; Wilayah Desa</strong>
                            <span class="text-sm text-[#4c8a58] transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                        </div>
                        <p class="mb-0 mt-1 text-xs leading-relaxed text-[#667269]">Sejarah, visi misi, demografi, dan batas wilayah desa.</p>
                    </div>
                </a>

                <a class="group flex items-start gap-3.5 rounded-xl border border-[#e2e8e3] bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-[#397a48] hover:shadow-[0_8px_20px_rgba(35,72,56,0.06)]" href="{{ route('government.index') }}">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#effaf2] text-[#16763a] transition-colors group-hover:bg-[#176238] group-hover:text-white" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                            <circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20M16 5.5a3 3 0 0 1 0 5.8M17 14a4 4 0 0 1 3.5 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <strong class="text-sm font-bold text-[#26352b] group-hover:text-[#176238]">Pemerintahan Desa</strong>
                            <span class="text-sm text-[#4c8a58] transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                        </div>
                        <p class="mb-0 mt-1 text-xs leading-relaxed text-[#667269]">Susunan perangkat desa dan struktur organisasi resmi.</p>
                    </div>
                </a>

                <a class="group flex items-start gap-3.5 rounded-xl border border-[#e2e8e3] bg-white p-4 transition duration-200 hover:-translate-y-0.5 hover:border-[#397a48] hover:shadow-[0_8px_20px_rgba(35,72,56,0.06)]" href="{{ route('posts.index') }}">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-[#effaf2] text-[#16763a] transition-colors group-hover:bg-[#176238] group-hover:text-white" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                            <path d="M4 5h16a1 1 0 0 1 1 1v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M7 9h10M7 13h6M7 17h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <strong class="text-sm font-bold text-[#26352b] group-hover:text-[#176238]">Berita &amp; Kegiatan</strong>
                            <span class="text-sm text-[#4c8a58] transition-transform group-hover:translate-x-0.5" aria-hidden="true">→</span>
                        </div>
                        <p class="mb-0 mt-1 text-xs leading-relaxed text-[#667269]">Kabar terbaru dan agenda kegiatan warga desa.</p>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
