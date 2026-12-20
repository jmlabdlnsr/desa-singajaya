<article class="flex min-w-0 items-center gap-3 rounded-xl border border-[#e6ece6] bg-[#fbfcfb] px-3 py-3 transition-colors hover:border-[#b8d0bb] hover:bg-white">
    <div class="grid h-12 w-12 shrink-0 place-items-center overflow-hidden rounded-full bg-[#eaf4eb] text-[#78a87c]" aria-label="Foto {{ $name }}">
        @if (! empty($photo))
            <img class="h-full w-full object-cover object-[center_30%]" src="{{ asset('storage/' . $photo) }}" alt="Foto {{ $name }}">
        @else
            <svg class="w-8" viewBox="0 0 160 160" aria-hidden="true">
                <circle cx="80" cy="58" r="29" fill="currentColor"/>
                <path d="M25 145c4-34 25-53 55-53s51 19 55 53" fill="currentColor"/>
            </svg>
        @endif
    </div>
    <div class="min-w-0 flex-1">
        <h4 class="mb-0.5 break-words text-xs font-bold leading-snug text-[#26352b]">{{ $name }}</h4>
        <p class="m-0 text-[11px] leading-snug text-[#59645d]">{{ $position }}</p>
    </div>
</article>
