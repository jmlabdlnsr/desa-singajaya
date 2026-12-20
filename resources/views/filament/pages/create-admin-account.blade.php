<x-filament-panels::page>
    <div
        class="space-y-6"
        x-data="{ createFormOpen: false }"
        x-on:admin-account-created.window="createFormOpen = false"
    >
        <x-filament::section>
            <x-slot name="heading">
                Daftar administrator
            </x-slot>

            <x-slot name="description">
                Rincian akun yang saat ini memiliki akses admin.
            </x-slot>

            <x-slot name="afterHeader">
                <x-filament::badge color="primary">
                    {{ $adminUsers->count() }} admin aktif
                </x-filament::badge>
            </x-slot>

            @if ($adminUsers->isNotEmpty())
                <div class="divide-y divide-gray-200 dark:divide-gray-800">
                    @foreach ($adminUsers as $adminUser)
                        <div class="flex flex-wrap items-center justify-between gap-4 py-4 first:pt-0 last:pb-0">
                            <div class="flex min-w-0 items-center gap-4">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gray-100 text-sm font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-primary-50 text-base font-bold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">
                                    {{ strtoupper(substr($adminUser->name, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="m-0 truncate text-sm font-semibold text-gray-950 dark:text-white">{{ $adminUser->name }}</p>
                                    <p class="mb-0 mt-1 break-all text-sm text-gray-500 dark:text-gray-400">{{ $adminUser->email }}</p>
                                </div>
                            </div>

                            <div class="flex shrink-0 items-center gap-4">
                                <x-filament::badge color="success">Aktif</x-filament::badge>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    Dibuat {{ $adminUser->created_at?->format('d M Y') ?? '-' }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-gray-300 bg-gray-50 px-6 py-10 text-center dark:border-gray-700 dark:bg-gray-900">
                    <p class="m-0 text-sm font-medium text-gray-700 dark:text-gray-200">Belum ada akun administrator.</p>
                    <p class="mb-0 mt-1 text-sm text-gray-500 dark:text-gray-400">Buat akun admin untuk memberikan akses ke panel.</p>
                </div>
            @endif
        </x-filament::section>

        <div x-show="createFormOpen" x-cloak>
            <x-filament::section id="buat-akun-admin">
                <x-slot name="heading">
                    Buat akun admin
                </x-slot>

                <x-slot name="description">
                    Masukkan identitas dan password untuk administrator baru.
                </x-slot>

                <form wire:submit="createAccount" class="space-y-6">
                    {{ $this->form }}

                    <div class="flex flex-wrap justify-end gap-3">
                        <x-filament::button type="button" color="gray" x-on:click="createFormOpen = false">
                            Batal
                        </x-filament::button>
                        <x-filament::button type="submit" icon="heroicon-m-user-plus">
                            Buat akun administrator
                        </x-filament::button>
                    </div>
                </form>
            </x-filament::section>
        </div>

        <div x-show="! createFormOpen" x-cloak>
            <x-filament::section class="border-dashed">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="m-0 text-sm font-semibold text-gray-950 dark:text-white">Perlu menambahkan admin?</h2>
                        <p class="mb-0 mt-1 text-sm text-gray-500 dark:text-gray-400">Buat akun baru untuk memberikan akses ke panel admin.</p>
                    </div>

                    <x-filament::button type="button" x-on:click="createFormOpen = true" icon="heroicon-m-user-plus">
                        Buat akun admin
                    </x-filament::button>
                </div>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
