<x-filament-widgets::widget class="fi-welcome-widget">
    <x-filament::section>
        <h1 class="m-0 text-xl font-semibold text-gray-950 dark:text-white">
            Selamat datang, {{ auth()->user()->name }}!
        </h1>
    </x-filament::section>
</x-filament-widgets::widget>
