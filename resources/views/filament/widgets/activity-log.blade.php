<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Log Aktivitas
        </x-slot>

        <x-slot name="description">
            Riwayat perubahan terbaru yang dilakukan di panel admin.
        </x-slot>

        <div class="divide-y divide-gray-200 dark:divide-gray-800">
            @forelse ($activities as $activity)
                <article class="flex flex-wrap items-start justify-between gap-3 py-4 first:pt-0 last:pb-0">
                    <div class="min-w-0">
                        <p class="m-0 text-sm text-gray-700 dark:text-gray-200">
                            <span class="font-semibold">{{ $activity->actor_name }}</span>
                            {{ $activity->actionLabel() }} {{ $activity->subjectTypeLabel() }}
                            <span class="font-semibold">“{{ $activity->subject_label }}”</span>
                        </p>
                        @if ($activity->changes)
                            <p class="mb-0 mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Perubahan: {{ implode(', ', $activity->changes) }}
                            </p>
                        @endif
                    </div>
                    <time
                        class="shrink-0 text-xs text-gray-500 dark:text-gray-400"
                        datetime="{{ $activity->created_at->toIso8601String() }}"
                    >
                        {{ $activity->created_at->diffForHumans() }}
                    </time>
                </article>
            @empty
                <p class="m-0 py-4 text-sm text-gray-500 dark:text-gray-400">
                    Belum ada aktivitas admin.
                </p>
            @endforelse
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
