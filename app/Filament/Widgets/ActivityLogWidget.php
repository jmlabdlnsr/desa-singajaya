<?php

namespace App\Filament\Widgets;

use App\Models\ActivityLog;
use Filament\Widgets\Widget;

class ActivityLogWidget extends Widget
{
    protected static ?int $sort = 4;

    protected static ?bool $isLazyLoaded = false;

    protected string $view = 'filament.widgets.activity-log';

    protected int|string|array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'activities' => ActivityLog::query()
                ->latest('created_at')
                ->latest('id')
                ->limit(10)
                ->get(),
        ];
    }
}
