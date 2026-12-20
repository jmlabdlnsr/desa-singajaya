<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['author_id', 'title', 'description', 'image', 'is_published', 'sort_order'])]
class GalleryItem extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (GalleryItem $galleryItem): void {
            if (filled($galleryItem->image) && str_starts_with($galleryItem->image, 'gallery/')) {
                Storage::disk('public')->delete($galleryItem->image);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
}
