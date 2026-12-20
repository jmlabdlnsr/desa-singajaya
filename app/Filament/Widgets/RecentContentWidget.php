<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\GalleryItemResource;
use App\Filament\Resources\PostResource;
use App\Models\GalleryItem;
use App\Models\Post;
use Filament\Widgets\Widget;

class RecentContentWidget extends Widget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected string $view = 'filament.widgets.recent-content';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'recentPosts' => Post::query()->latest('updated_at')->limit(3)->get(),
            'recentGalleryItems' => GalleryItem::query()->latest('updated_at')->limit(3)->get(),
            'postsUrl' => PostResource::getUrl('index'),
            'createPostUrl' => PostResource::getUrl('create'),
            'galleryUrl' => GalleryItemResource::getUrl('index'),
            'createGalleryItemUrl' => GalleryItemResource::getUrl('create'),
        ];
    }
}
