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
        <div class="grid grid-cols-3 gap-5 max-[800px]:grid-cols-1">
            @forelse ($galleryItems as $galleryItem)
                <article class="overflow-hidden rounded-lg border border-[#e2e8e3] bg-white">
                    <img class="h-[220px] w-full object-cover" src="{{ asset('storage/' . $galleryItem->image) }}" alt="{{ $galleryItem->title }}">
                    <div class="p-4">
                        <h2 class="m-0 text-[17px] text-[#26352b]">{{ $galleryItem->title }}</h2>
                        @if ($galleryItem->description)
                            <p class="mb-0 mt-1.5 text-[13px] text-[#667269]">{{ $galleryItem->description }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#7e8981]">Belum ada foto yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="mt-7">{{ $galleryItems->links() }}</div>
    </section>
@endsection
