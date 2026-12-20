@extends('layouts.public')

@section('title', 'Pemerintahan Desa ' . str_replace('Desa ', '', $profile->name))

@section('content')
    @php
        $villageName = str_replace('Desa ', '', $profile->name);
        $headmanName = $profile->headman_name ?: 'Nama Kepala Desa belum tersedia';
        $headmanPosition = $profile->headman_position ?: 'Kepala Desa ' . $villageName;
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Pemerintahan'],
        ];
    @endphp

    <x-public.page-heading
        title="Pemerintahan Desa"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Informasi struktur organisasi dan perangkat Desa ' . $villageName . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <div class="mx-auto max-w-[1000px]">
            <div class="mb-9 text-center">
                <h2 class="m-0 text-2xl font-bold text-[#26352b]">Struktur Pemerintahan</h2>
            </div>

            <div class="flex flex-col items-center" role="group" aria-label="Bagan struktur Pemerintahan Desa">
                <article class="grid w-full max-w-[460px] grid-cols-[104px_minmax(0,1fr)] items-center gap-5 rounded-2xl border border-[#cfe0d1] bg-white p-4 shadow-[0_16px_40px_rgba(35,72,56,0.1)] max-[480px]:grid-cols-[76px_minmax(0,1fr)] max-[480px]:gap-3 max-[480px]:p-3">
                    <div class="grid aspect-square place-items-center overflow-hidden rounded-xl bg-[linear-gradient(145deg,#e8f2e9,#c8dfca)] text-[#78a87c]">
                        @if ($profile->headman_photo)
                            <img class="h-full w-full object-cover object-[center_30%]" src="{{ asset('storage/' . $profile->headman_photo) }}" alt="Foto {{ $headmanName }}">
                        @else
                            <svg class="w-[58%]" viewBox="0 0 160 160" aria-hidden="true">
                                <circle cx="80" cy="58" r="29" fill="currentColor"/>
                                <path d="M25 145c4-34 25-53 55-53s51 19 55 53" fill="currentColor"/>
                            </svg>
                        @endif
                    </div>
                    <div class="min-w-0 py-1">
                        <span class="inline-flex rounded-full bg-[#eaf4eb] px-2.5 py-1 text-[10px] font-bold uppercase tracking-[.1em] text-[#397244]">Pimpinan</span>
                        <h3 class="mb-1 mt-2 break-words text-lg font-bold leading-snug text-[#26352b] max-[480px]:text-base">{{ $headmanName }}</h3>
                        <p class="m-0 text-sm font-medium leading-snug text-[#59645d]">{{ $headmanPosition }}</p>
                        @if ($profile->headman_period)
                            <p class="mb-0 mt-2 text-xs text-[#7a8490]">Masa jabatan {{ $profile->headman_period }}</p>
                        @endif
                    </div>
                </article>

                <div class="mt-8 h-8 w-px bg-[#8eb997]" aria-hidden="true"></div>
                <div class="hidden w-full md:block" aria-hidden="true">
                    <div class="mx-auto w-[calc(66.6667%_+_0.833rem)] border-t border-[#8eb997]"></div>
                </div>

                <div class="grid w-full gap-5 md:grid-cols-3">
                    <section class="flex flex-col items-center">
                        <div class="h-6 w-px bg-[#8eb997]" aria-hidden="true"></div>
                        <div class="h-full rounded-2xl border border-[#e2e9e2] bg-white p-4 shadow-[0_8px_24px_rgba(35,72,56,0.05)] sm:p-5">
                            <header class="mb-4 flex items-center gap-3 border-b border-[#edf1ed] pb-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#eaf4eb] text-sm font-bold text-[#397244]">01</span>
                                <div>
                                    <h3 class="m-0 text-sm font-bold text-[#315a3b]">Sekretariat Desa</h3>
                                    <p class="mb-0 mt-0.5 text-[11px] text-[#7a8490]">Urusan administrasi desa</p>
                                </div>
                            </header>
                            <div class="grid gap-3">
                                @include('public.pemerintahan.partials.official-card', $secretary)
                                <div class="ml-4 grid gap-2 border-l border-[#b8d0bb] pl-3">
                                    @foreach ($secretariatOfficials as $official)
                                        @include('public.pemerintahan.partials.official-card', $official)
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="flex flex-col items-center">
                        <div class="h-6 w-px bg-[#8eb997]" aria-hidden="true"></div>
                        <div class="h-full rounded-2xl border border-[#e2e9e2] bg-white p-4 shadow-[0_8px_24px_rgba(35,72,56,0.05)] sm:p-5">
                            <header class="mb-4 flex items-center gap-3 border-b border-[#edf1ed] pb-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#eaf4eb] text-sm font-bold text-[#397244]">02</span>
                                <div>
                                    <h3 class="m-0 text-sm font-bold text-[#315a3b]">Pelaksana Teknis</h3>
                                    <p class="mb-0 mt-0.5 text-[11px] text-[#7a8490]">Pelayanan dan pelaksanaan program</p>
                                </div>
                            </header>
                            <div class="grid gap-2">
                                @foreach ($technicalOfficials as $official)
                                    <div class="grid gap-2">
                                        @include('public.pemerintahan.partials.official-card', $official)
                                        @foreach ($official['supporting_officials'] ?? $official['supportingOfficials'] ?? [] as $supportingOfficial)
                                            <div class="ml-4 border-l border-[#b8d0bb] pl-3">
                                                @include('public.pemerintahan.partials.official-card', $supportingOfficial)
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </section>

                    <section class="flex flex-col items-center">
                        <div class="h-6 w-px bg-[#8eb997]" aria-hidden="true"></div>
                        <div class="h-full rounded-2xl border border-[#e2e9e2] bg-white p-4 shadow-[0_8px_24px_rgba(35,72,56,0.05)] sm:p-5">
                            <header class="mb-4 flex items-center gap-3 border-b border-[#edf1ed] pb-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-[#eaf4eb] text-sm font-bold text-[#397244]">03</span>
                                <div>
                                    <h3 class="m-0 text-sm font-bold text-[#315a3b]">Pelaksana Kewilayahan</h3>
                                    <p class="mb-0 mt-0.5 text-[11px] text-[#7a8490]">Koordinasi wilayah dusun</p>
                                </div>
                            </header>
                            <div class="grid gap-2">
                                @foreach ($hamletHeads as $official)
                                    @include('public.pemerintahan.partials.official-card', $official)
                                @endforeach
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </section>
@endsection
