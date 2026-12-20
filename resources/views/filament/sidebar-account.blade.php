@php($user = filament()->auth()->user())
@php($userName = filament()->getUserName($user))
@php($initials = collect(explode(' ', trim($userName)))->filter()->take(3)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode(''))

<div class="fi-sidebar-footer gap-y-4 border-t border-white/20 px-3 pb-3 pt-4">
    <div class="flex min-w-0 items-center gap-5 rounded-xl border border-white/20 bg-white/10 p-4">
        <div
            class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-[#09090b] text-[13px] font-semibold tracking-wide text-white ring-2 ring-white/30"
            role="img"
            aria-label="Avatar {{ $userName }}"
        >
            {{ $initials }}
        </div>

        <div class="flex min-w-0 flex-1 flex-col gap-1">
            <p class="m-0 truncate text-sm font-semibold leading-5 text-white">
                {{ $userName }}
            </p>
            <p class="m-0 text-xs leading-4 text-white/70">Administrator</p>
        </div>
    </div>

    <form action="{{ filament()->getLogoutUrl() }}" method="post">
        @csrf

        <button
            class="flex min-h-10 w-full items-center justify-center gap-2 rounded-lg border border-white/25 bg-white/10 px-3 py-2 text-sm font-semibold text-white transition hover:bg-white/20 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white"
            type="submit"
        >
            <x-filament::icon icon="heroicon-m-arrow-left-on-rectangle" class="h-4 w-4" />
            <span>Keluar</span>
        </button>
    </form>
</div>
