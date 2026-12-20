@extends('layouts.public')

@section('title', 'Galeri ' . $villageProfile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Galeri'],
        ];
    @endphp
    <x-public.page-heading
        title="Galeri Desa"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Dokumentasi kegiatan dan keindahan ' . $villageProfile->name . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <form class="mb-6 flex w-full gap-2" action="{{ route('gallery.index') }}" method="GET" role="search">
            <label class="sr-only" for="gallery-search">Cari foto galeri</label>
            <input
                class="min-h-12 min-w-0 flex-1 rounded-lg border border-[#d8e1da] bg-white px-4 text-sm text-[#26352b] placeholder:text-[#89958c] focus:border-[#397244] focus:outline-none focus:ring-2 focus:ring-[#397244]/20"
                id="gallery-search"
                name="q"
                type="search"
                value="{{ $search }}"
                placeholder="Cari foto..."
            >
            <button class="min-h-12 rounded-lg bg-[#176238] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#12512e] focus:outline-none focus:ring-2 focus:ring-[#397244]/30" type="submit">Cari</button>
        </form>

        @if ($search !== '')
            <p class="mb-5 text-sm text-[#667269]">Hasil pencarian untuk “{{ $search }}”</p>
        @endif

        <div class="rounded-2xl border border-[#e2e8e3] bg-[#f7faf7] p-6 max-[640px]:p-4">
            <div class="grid grid-cols-3 gap-6 max-[800px]:grid-cols-1">
                @forelse ($galleryItems as $galleryItem)
                    <article class="overflow-hidden rounded-lg border border-[#e2e8e3] bg-white">
                        <img class="h-[200px] w-full object-cover" src="{{ asset('storage/' . $galleryItem->image) }}" alt="{{ $galleryItem->title }}" loading="lazy" decoding="async">
                        <div class="grid gap-2 p-[18px]">
                            <h2 class="m-0 text-lg text-[#26352b]">{{ $galleryItem->title }}</h2>
                            @if ($galleryItem->description)
                                <p class="m-0 text-sm text-[#667269]">{{ $galleryItem->description }}</p>
                            @endif
                        </div>
                    </article>
                @empty
                    <div class="col-span-full grid min-h-[240px] place-items-center">
                        <p class="mb-0 text-center text-[#7e8981]">
                            {{ $search !== '' ? 'Tidak ada foto galeri yang cocok dengan pencarian Anda.' : 'Belum ada foto yang dipublikasikan.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-7">{{ $galleryItems->links() }}</div>
        </div>
    </section>
@endsection
