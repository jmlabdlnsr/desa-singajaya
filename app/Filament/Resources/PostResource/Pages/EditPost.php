<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected ?string $previousImage = null;

    protected function beforeSave(): void
    {
        $this->previousImage = $this->record->image;
    }

    protected function afterSave(): void
    {
        if (
            filled($this->previousImage) &&
            $this->previousImage !== $this->record->image &&
            str_starts_with($this->previousImage, 'posts/')
        ) {
            Storage::disk('public')->delete($this->previousImage);
        }
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        unset($data['author_id']);

        return PostResource::normalizePublicationData($data);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
