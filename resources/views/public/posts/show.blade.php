@extends('layouts.public')

@section('title', $post->title)

@section('content')
    @php
        $breadcrumbs = [
            ['label' => 'Beranda', 'url' => route('home')],
            ['label' => 'Berita', 'url' => route('posts.index')],
            ['label' => $post->title],
        ];
    @endphp
    <x-public.page-heading
        :title="$post->title"
        :breadcrumbs="$breadcrumbs"
        :subtitle="'Berita dan informasi terkini ' . $villageProfile->name . '.'"
    />

    <article class="mx-auto w-[calc(100%-96px)] max-w-[820px] py-12 max-[1100px]:w-[calc(100%-40px)] max-[640px]:w-[calc(100%-32px)]">
        <header class="mb-6">
            <time class="text-xs text-[#7e8981]" datetime="{{ $post->published_at->toIso8601String() }}">{{ $post->published_at->format('d M Y') }}</time>
            @if ($post->excerpt)
                <p class="mb-0 mt-2 text-lg text-[#667269]">{{ $post->excerpt }}</p>
            @endif
        </header>

        @if ($post->image)
            <img class="max-h-[480px] w-full rounded-lg object-cover" src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}">
        @endif

        <div class="mt-7 leading-[1.8] text-[#47544b]">{!! nl2br(e($post->content)) !!}</div>
    </article>

    @if ($relatedPosts->isNotEmpty())
        <section class="mx-auto w-[calc(100%-96px)] max-w-[1280px] py-16 max-[1100px]:w-[calc(100%-40px)] max-[800px]:py-10 max-[640px]:w-[calc(100%-32px)]">
            <h2 class="mb-6 text-2xl text-[#26352b]">Berita Lainnya</h2>
            <div class="grid grid-cols-3 gap-6 max-[800px]:grid-cols-1">
                @foreach ($relatedPosts as $relatedPost)
                    <article class="overflow-hidden rounded-lg border border-[#e2e8e3] bg-white">
                        @if ($relatedPost->image)
                            <img class="h-[200px] w-full object-cover" src="{{ asset('storage/' . $relatedPost->image) }}" alt="{{ $relatedPost->title }}">
                        @else
                            <div class="grid h-[200px] w-full place-items-center bg-[#edf5ee] font-bold text-[#397244]">{{ $villageProfile->name }}</div>
                        @endif
                        <div class="grid gap-2 p-[18px]">
                            <time class="text-xs text-[#7e8981]" datetime="{{ $relatedPost->published_at->toIso8601String() }}">{{ $relatedPost->published_at->format('d M Y') }}</time>
                            <h3 class="m-0 text-lg"><a class="text-[#26352b] hover:text-[#397244]" href="{{ route('posts.show', $relatedPost) }}">{{ $relatedPost->title }}</a></h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
