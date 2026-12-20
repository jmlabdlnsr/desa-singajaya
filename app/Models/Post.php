<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['author_id', 'title', 'slug', 'excerpt', 'content', 'image', 'status', 'published_at'])]
class Post extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::deleted(function (Post $post): void {
            if (filled($post->image) && str_starts_with($post->image, 'posts/')) {
                Storage::disk('public')->delete($post->image);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
