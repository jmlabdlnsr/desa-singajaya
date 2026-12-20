<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Konten Terbaru
        </x-slot>

        <x-slot name="description">
            Pantau berita dan foto yang terakhir ditambahkan atau diperbarui.
        </x-slot>

        <div class="mb-6 flex flex-wrap gap-3">
            <a
                href="{{ $createPostUrl }}"
                class="inline-flex items-center rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600"
            >
                Tulis Berita
            </a>
            <a
                href="{{ $createGalleryItemUrl }}"
                class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm ring-1 ring-gray-300 transition hover:bg-gray-50 dark:bg-gray-900 dark:text-gray-200 dark:ring-gray-700 dark:hover:bg-gray-800"
            >
                Tambah Foto Galeri
            </a>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between gap-4 border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                    <h3 class="text-sm font-semibold text-gray-950 dark:text-white">Berita Terbaru</h3>
                    <a href="{{ $postsUrl }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                        Lihat semua
                    </a>
                </div>

                <div class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($recentPosts as $post)
                        @php
                            $isScheduled = $post->status === 'published' && $post->published_at?->isFuture();
                            $statusLabel = $post->status !== 'published' ? 'Draf' : ($isScheduled ? 'Terjadwal' : 'Tayang');
                        @endphp
                        <a
                            href="{{ \App\Filament\Resources\PostResource::getUrl('edit', ['record' => $post]) }}"
                            class="flex items-start justify-between gap-4 px-4 py-3 transition hover:bg-gray-50 dark:hover:bg-gray-900"
                        >
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-950 dark:text-white">{{ $post->title }}</span>
                                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">
                                    Diubah {{ $post->updated_at?->format('d M Y') ?? '-' }}
                                </span>
                            </span>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-1 text-xs font-medium',
                                'bg-green-50 text-green-700 dark:bg-green-400/10 dark:text-green-400' => $statusLabel === 'Tayang',
                                'bg-blue-50 text-blue-700 dark:bg-blue-400/10 dark:text-blue-400' => $statusLabel === 'Terjadwal',
                                'bg-amber-50 text-amber-700 dark:bg-amber-400/10 dark:text-amber-400' => $statusLabel === 'Draf',
                            ])>
                                {{ $statusLabel }}
                            </span>
                        </a>
                    @empty
                        <p class="px-4 py-6 text-sm text-gray-500 dark:text-gray-400">
                            Belum ada berita. Berita yang dibuat akan tampil di sini.
                        </p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl border border-gray-200 dark:border-gray-800">
                <div class="flex items-center justify-between gap-4 border-b border-gray-200 px-4 py-3 dark:border-gray-800">
                    <h3 class="text-sm font-semibold text-gray-950 dark:text-white">Foto Galeri Terbaru</h3>
                    <a href="{{ $galleryUrl }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">
                        Lihat semua
                    </a>
                </div>

                <div class="divide-y divide-gray-200 dark:divide-gray-800">
                    @forelse ($recentGalleryItems as $galleryItem)
                        <a
                            href="{{ \App\Filament\Resources\GalleryItemResource::getUrl('edit', ['record' => $galleryItem]) }}"
                            class="flex items-start justify-between gap-4 px-4 py-3 transition hover:bg-gray-50 dark:hover:bg-gray-900"
                        >
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-medium text-gray-950 dark:text-white">{{ $galleryItem->title }}</span>
                                <span class="mt-1 block text-xs text-gray-500 dark:text-gray-400">
                                    Diubah {{ $galleryItem->updated_at?->format('d M Y') ?? '-' }}
                                </span>
                            </span>
                            <span @class([
                                'shrink-0 rounded-full px-2.5 py-1 text-xs font-medium',
                                'bg-green-50 text-green-700 dark:bg-green-400/10 dark:text-green-400' => $galleryItem->is_published,
                                'bg-amber-50 text-amber-700 dark:bg-amber-400/10 dark:text-amber-400' => ! $galleryItem->is_published,
                            ])>
                                {{ $galleryItem->is_published ? 'Tayang' : 'Draf' }}
                            </span>
                        </a>
                    @empty
                        <p class="px-4 py-6 text-sm text-gray-500 dark:text-gray-400">
                            Belum ada foto galeri. Foto yang ditambahkan akan tampil di sini.
                        </p>
                    @endforelse
                </div>
            </section>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
