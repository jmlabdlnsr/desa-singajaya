@props(['title', 'breadcrumbs', 'subtitle' => null])

<header class="relative isolate overflow-hidden bg-[#163d2b] pb-16 pt-28 text-left text-white max-[640px]:pb-12 max-[640px]:pt-20">
    <img class="absolute inset-0 z-0 h-full w-full object-cover object-[center_45%]" src="{{ asset('images/header-kantor-desa-singajaya.webp') }}" alt="" aria-hidden="true" fetchpriority="high">
    <div class="absolute inset-0 z-10 bg-[linear-gradient(90deg,rgba(18,75,39,0.92)_0%,rgba(24,101,48,0.76)_40%,rgba(31,105,50,0.42)_76%,rgba(31,105,50,0.18)_100%),linear-gradient(0deg,rgba(15,48,28,0.35),transparent_70%)]" aria-hidden="true"></div>
    <div class="relative z-20 mx-auto w-[calc(100%-96px)] max-w-[1280px] max-[1100px]:w-[calc(100%-40px)] max-[640px]:w-[calc(100%-32px)]">
        <nav class="mb-2 text-sm text-white/75" aria-label="Breadcrumb">
            <ol class="m-0 flex list-none flex-wrap items-center gap-2 p-0">
                @foreach ($breadcrumbs as $breadcrumb)
                    <li>
                        @if (isset($breadcrumb['url']))
                            <a class="transition-colors hover:text-white" href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                        @else
                            <span aria-current="page" class="break-words text-white">{{ $breadcrumb['label'] }}</span>
                        @endif
                    </li>
                    @if (! $loop->last)
                        <li aria-hidden="true">/</li>
                    @endif
                @endforeach
            </ol>
        </nav>
        <h1 class="m-0 text-[clamp(2rem,5vw,3rem)] font-bold leading-tight tracking-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mb-0 mt-3 max-w-2xl text-base leading-relaxed text-white/85">{{ $subtitle }}</p>
        @endif
    </div>
</header>
