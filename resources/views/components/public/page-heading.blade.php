@props(['title', 'breadcrumbs', 'subtitle' => null])

<header class="bg-[linear-gradient(110deg,#163d2b_0%,#21683d_55%,#2f874c_100%)] pb-16 pt-28 text-left text-white max-[640px]:pb-12 max-[640px]:pt-20">
    <div class="mx-auto w-[calc(100%-96px)] max-w-[1280px] max-[1100px]:w-[calc(100%-40px)] max-[640px]:w-[calc(100%-32px)]">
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
