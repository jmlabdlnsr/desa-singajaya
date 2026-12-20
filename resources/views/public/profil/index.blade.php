@extends('layouts.public')

@section('title', 'Profil ' . $profile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Profil'],
        ];
    @endphp
    <x-public.page-heading
        title="Profil Desa"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Mengenal lebih dekat ' . $profile->name . '.'"
    />

    @php
        $profileSections = [
            ['id' => 'sejarah', 'label' => 'Sejarah Desa', 'description' => 'Awal perkembangan Desa Singajaya.'],
            ['id' => 'visi-misi', 'label' => 'Visi dan Misi', 'description' => 'Arah dan tujuan pembangunan Desa Singajaya.'],
            ['id' => 'geografi', 'label' => 'Wilayah', 'description' => 'Gambaran wilayah, dusun, dan batas administratif desa.'],
            ['id' => 'demografi', 'label' => 'Demografi Desa', 'description' => 'Ringkasan jumlah penduduk dan kepala keluarga.'],
            ['id' => 'sarana', 'label' => 'Sarana dan Prasarana', 'description' => 'Fasilitas umum yang mendukung kehidupan masyarakat.'],
        ];
    @endphp

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-12 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <div class="grid grid-cols-[230px_minmax(0,1fr)] items-start gap-7 max-[900px]:grid-cols-1 max-[640px]:gap-5">
            <aside class="sticky top-[calc(50vh_-_150px)] z-20 self-start overflow-hidden rounded-xl border border-[#e2e8e3] bg-white shadow-[0_8px_24px_rgba(35,72,56,0.06)] max-[900px]:hidden">
                <div class="flex items-center gap-2.5 bg-[#176238] px-4 py-3.5 text-sm font-semibold text-white">
                    <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M19.5 4.5c-7.5 0-13 3.6-13 9.1a5.9 5.9 0 0 0 5.9 5.9c5.5 0 7.1-7.5 7.1-15Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M4.5 20c2.6-4 5.5-6.7 9.7-9.2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                    <span>Profil Desa</span>
                </div>

                <nav class="grid gap-1 p-2 max-[900px]:flex max-[900px]:overflow-x-auto max-[900px]:overscroll-x-contain" data-profile-navigation aria-label="Bagian profil desa">
                    @foreach ($profileSections as $section)
                        <a
                            @class([
                                'flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-left text-sm transition-colors max-[900px]:w-max max-[900px]:shrink-0 max-[900px]:whitespace-nowrap',
                                'bg-[#eaf4eb] font-semibold text-[#176238]' => $loop->first,
                                'text-[#59645d] hover:bg-[#f4f7f4] hover:text-[#176238]' => ! $loop->first,
                            ])
                            href="#profile-section-{{ $section['id'] }}"
                            @if ($loop->first) aria-current="location" @endif
                        >
                            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-md bg-white/80 text-[#397244]" aria-hidden="true">
                                @switch($section['id'])
                                    @case('sejarah')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M12 8v4l2.5 1.5M21 12a9 9 0 1 1-2.64-6.36M21 3v5h-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                    @case('visi-misi')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="8" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/><path d="m14.5 9.5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        @break
                                    @case('geografi')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.8"/><circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.8"/></svg>
                                        @break
                                    @case('demografi')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20M16 5.5a3 3 0 0 1 0 5.8M17 14a4 4 0 0 1 3.5 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        @break
                                    @case('sarana')
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"><path d="M3 21h18M5 21V8l7-5 7 5v13M9 21v-6h6v6M9 10h.01M15 10h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        @break
                                @endswitch
                            </span>
                            <span>{{ $section['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </aside>

            <div class="grid min-w-0 gap-6">
                @foreach ($profileSections as $section)
                    <section
                        id="profile-section-{{ $section['id'] }}"
                        class="scroll-mt-28 rounded-xl border border-[#e2e8e3] bg-white p-7 shadow-[0_8px_24px_rgba(35,72,56,0.04)] max-[640px]:p-5"
                    >
                        <header class="mb-6">
                            <h2 class="m-0 text-2xl font-bold text-[#176238]">{{ $section['label'] }}</h2>
                            <div class="mt-2 h-1 w-12 rounded-full bg-[#168345]"></div>
                            <p class="mb-0 mt-2 text-sm text-[#4c8a58]">{{ $section['description'] }}</p>
                        </header>

                        @switch($section['id'])
                            @case('sejarah')
                                <div class="grid grid-cols-[0.9fr_1.1fr] items-start gap-6 max-[700px]:grid-cols-1">
                                    <img class="h-[280px] w-full rounded-xl object-cover max-[700px]:h-[220px]" src="{{ asset('images/hero-singajaya.jpg') }}" alt="Pemandangan Desa Singajaya">
                                    <div>
                                        <p class="mb-0 whitespace-pre-line leading-[1.8] text-[#47544b]">
                                            {{ $history ?: 'Informasi sejarah desa belum tersedia.' }}
                                        </p>
                                        <div class="mt-5 grid grid-cols-2 gap-3">
                                            <div class="rounded-lg bg-[#f3f7f3] p-3">
                                                <span class="block text-xs text-[#7a8490]">Tahun berdiri</span>
                                                <strong class="mt-1 block text-lg text-[#17432a]">{{ $foundingYear }}</strong>
                                            </div>
                                            <div class="rounded-lg bg-[#f3f7f3] p-3">
                                                <span class="block text-xs text-[#7a8490]">Pemekaran dari</span>
                                                <strong class="mt-1 block text-lg text-[#17432a]">{{ $originVillage }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6">
                                    @if (count($potentials))
                                        <h3 class="mb-3 mt-0 text-base font-semibold text-[#26352b]">Potensi Unggulan</h3>
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                            @foreach ($potentials as $potential)
                                                <article class="potential-card group overflow-hidden rounded-xl border border-[#e2e8e3] bg-white shadow-[0_6px_18px_rgba(35,72,56,0.05)] transition duration-200 hover:-translate-y-0.5 hover:border-[#b8d2bb] hover:shadow-[0_10px_24px_rgba(35,72,56,0.1)]">
                                                    <div class="relative h-32 overflow-hidden bg-[#e8f2e9]">
                                                        <img
                                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                                            src="{{ filled($potential['image']) ? \Illuminate\Support\Facades\Storage::disk('public')->url($potential['image']) : asset('images/hero-singajaya.jpg') }}"
                                                            alt="{{ filled($potential['image']) ? 'Foto '.$potential['name'] : 'Pemandangan Desa Singajaya' }}"
                                                            loading="lazy"
                                                            decoding="async"
                                                        >
                                                        <div class="absolute inset-0 bg-gradient-to-t from-[#123c27]/80 via-[#123c27]/5 to-transparent"></div>
                                                        <span class="absolute left-3 top-3 rounded-full border border-white/50 bg-white/90 px-2 py-0.5 text-[10px] font-semibold text-[#176238]">
                                                            Potensi Desa
                                                        </span>
                                                        <h4 class="absolute bottom-3 left-3 right-3 m-0 text-base font-semibold leading-snug text-white drop-shadow">{{ $potential['name'] }}</h4>
                                                    </div>
                                                    <div class="p-3">
                                                        @if ($potential['description'])
                                                            <p class="mb-0 text-sm leading-relaxed text-[#59645d]">{{ $potential['description'] }}</p>
                                                        @endif
                                                    </div>
                                                </article>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                @break

                            @case('visi-misi')
                                <div class="grid grid-cols-[0.8fr_1.2fr] gap-5 max-[700px]:grid-cols-1">
                                    <div class="flex min-h-[220px] flex-col justify-center rounded-xl bg-[#17432a] p-6 text-white">
                                        <span class="text-xs font-bold uppercase tracking-[.12em] text-white/70">Visi Desa Singajaya</span>
                                        <blockquote class="mb-0 mt-4 whitespace-pre-line border-l-2 border-[#9bc99d] pl-4 text-lg leading-[1.75]">{{ $vision ?: 'Visi desa belum tersedia.' }}</blockquote>
                                    </div>
                                    <div class="rounded-xl bg-[#f6f8f6] p-6">
                                        <h3 class="mb-4 mt-0 text-lg font-semibold text-[#26352b]">Misi Desa</h3>
                                        <ol class="m-0 grid list-none gap-3 p-0">
                                            @forelse ($missions as $mission)
                                                <li class="flex items-start gap-3">
                                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-[#e5f0e6] text-xs font-bold text-[#397244]">{{ $loop->iteration }}</span>
                                                    <span class="pt-0.5 leading-relaxed text-[#59645d]">{{ $mission }}</span>
                                                </li>
                                            @empty
                                                <li class="text-sm text-[#7a8490]">Misi desa belum tersedia.</li>
                                            @endforelse
                                        </ol>
                                    </div>
                                </div>
                                @break

                            @case('geografi')
                                <div class="grid grid-cols-[minmax(180px,0.7fr)_minmax(0,1.3fr)] gap-4 max-[600px]:grid-cols-1">
                                    <div class="rounded-xl bg-[#f3f7f3] p-5">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-[#7a8490]">Luas Wilayah</span>
                                        <strong class="mt-2 block text-2xl text-[#17432a]">{{ $profile->formattedAreaHectares() }} ha</strong>
                                    </div>
                                    <div class="rounded-xl bg-[#f3f7f3] p-5">
                                        <span class="text-xs font-semibold uppercase tracking-wide text-[#7a8490]">Gambaran Geografis dan Batas Wilayah</span>
                                        <p class="mb-0 mt-2 whitespace-pre-line leading-relaxed text-[#47544b]">{{ $geography ?: 'Informasi geografis belum tersedia.' }}</p>
                                    </div>
                                </div>
                                <div class="mt-6 grid grid-cols-[1fr_1fr] gap-6 max-[600px]:grid-cols-1">
                                    <div>
                                        <h3 class="mb-3 mt-0 text-base font-semibold text-[#26352b]">Lima Dusun</h3>
                                        <ul class="m-0 flex list-none flex-wrap gap-2 p-0">
                                            @foreach ($hamlets as $hamlet)
                                                <li class="rounded-full bg-[#edf5ee] px-3 py-1.5 text-sm font-medium text-[#315a3b]">{{ $hamlet }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div>
                                        <h3 class="mb-3 mt-0 text-base font-semibold text-[#26352b]">Jarak Tempuh</h3>
                                        <ul class="m-0 grid list-none gap-2 p-0">
                                            @foreach ($distances as $distance)
                                                <li class="flex items-center justify-between gap-3 rounded-lg bg-[#f6f8f6] px-3 py-2 text-sm">
                                                    <span class="text-[#59645d]">{{ $distance['place'] }}</span>
                                                    <strong class="shrink-0 text-[#315a3b]">{{ $distance['distance'] }} · {{ $distance['duration'] }}</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @break

                            @case('demografi')
                                <div class="grid grid-cols-2 gap-4 max-[600px]:grid-cols-1">
                                    <div class="rounded-xl bg-[#17432a] p-5 text-white">
                                        <span class="text-sm text-white/75">Jumlah Penduduk</span>
                                        <strong class="mt-2 block text-3xl">{{ number_format($profile->population_count, 0, ',', '.') }} <span class="text-base font-medium">jiwa</span></strong>
                                    </div>
                                    <div class="rounded-xl bg-[#f3f7f3] p-5">
                                        <span class="text-sm text-[#7a8490]">Kepala Keluarga</span>
                                        <strong class="mt-2 block text-3xl text-[#17432a]">{{ number_format($profile->family_count, 0, ',', '.') }} <span class="text-base font-medium">KK</span></strong>
                                    </div>
                                </div>
                                <div class="mt-6 rounded-xl border border-[#e2e8e3] p-5">
                                    <h3 class="mb-5 mt-0 text-base font-semibold text-[#26352b]">Penduduk Menurut Jenis Kelamin</h3>
                                    @foreach ($populationByGender as $population)
                                        @php($percentage = round($population['count'] / max($profile->population_count, 1) * 100, 1))
                                        <div class="mb-4 last:mb-0">
                                            <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                                <span class="text-[#59645d]">{{ $population['label'] }}</span>
                                                <strong class="text-[#315a3b]">{{ number_format($population['count'], 0, ',', '.') }} jiwa · {{ number_format($percentage, 1, ',', '.') }}%</strong>
                                            </div>
                                            <div class="h-2 overflow-hidden rounded-full bg-[#edf1ed]" role="progressbar" aria-label="{{ $population['label'] }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percentage }}">
                                                <div class="h-full rounded-full bg-[#3e8b52]" style="width: {{ $percentage }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @break

                            @case('sarana')
                                <div class="grid grid-cols-2 gap-4 max-[700px]:grid-cols-1">
                                    @foreach ($facilities as $facility)
                                        <section class="rounded-xl border border-[#e2e8e3] p-5">
                                            <h3 class="mb-4 mt-0 text-base font-semibold text-[#176238]">{{ $facility['category'] }}</h3>
                                            <dl class="m-0 grid gap-3">
                                                @foreach ($facility['items'] as $item)
                                                    <div class="flex items-center justify-between gap-3 border-b border-[#edf1ed] pb-2 last:border-b-0 last:pb-0">
                                                        <dt class="text-sm text-[#59645d]">{{ $item['name'] }}</dt>
                                                        <dd class="mb-0 shrink-0 text-sm font-semibold text-[#315a3b]">{{ $item['amount'] }}</dd>
                                                    </div>
                                                @endforeach
                                            </dl>
                                        </section>
                                    @endforeach
                                </div>
                                @break
                        @endswitch
                    </section>
                @endforeach
            </div>
        </div>

    </section>
@endsection
