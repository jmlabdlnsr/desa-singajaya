@extends('layouts.public')

@section('title', 'Berita ' . $villageProfile->name)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita'],
        ];
    @endphp
    <x-public.page-heading
        title="Berita Desa"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Informasi dan kegiatan terkini ' . $villageProfile->name . '.'"
    />

    <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
        <div class="grid grid-cols-3 gap-6 max-[800px]:grid-cols-1">
            @forelse ($posts as $post)
                <article class="overflow-hidden rounded-lg border border-[#e2e8e3] bg-white">
                    @if ($post->image)
                        <img class="h-[200px] w-full object-cover" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
                    @else
                        <div class="grid h-[200px] w-full place-items-center bg-[#edf5ee] font-bold text-[#397244]">{{ $villageProfile->name }}</div>
                    @endif
                    <div class="grid gap-2 p-[18px]">
                        <time class="text-xs text-[#7e8981]" datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('d M Y') }}</time>
                        <h2 class="m-0 text-lg"><a class="text-[#26352b] hover:text-[#397244]" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                        @if ($post->excerpt)
                            <p class="m-0 text-sm text-[#667269]">{{ $post->excerpt }}</p>
                        @endif
                    </div>
                </article>
            @empty
                <p class="col-span-full text-center text-[#7e8981]">Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="mt-7">{{ $posts->links() }}</div>
    </section>
@endsection
