<?php

namespace App\Filament\Widgets;

use App\Models\GalleryItem;
use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentSummaryWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Ringkasan Konten Situs';

    protected ?string $description = 'Jumlah berita dan foto galeri yang dikelola melalui panel admin.';

    protected function getStats(): array
    {
        return [
            Stat::make('Berita Aktif', Post::published()->count())
                ->icon('heroicon-m-newspaper')
                ->color('success'),
            Stat::make('Draf Berita', Post::query()->where('status', 'draft')->count())
                ->icon('heroicon-m-pencil-square')
                ->color('warning'),
            Stat::make('Galeri Tayang', GalleryItem::published()->count())
                ->icon('heroicon-m-photo')
                ->color('primary'),
            Stat::make('Draf Foto', GalleryItem::query()->where('is_published', false)->count())
                ->icon('heroicon-m-eye-slash')
                ->color('gray'),
        ];
    }
}
