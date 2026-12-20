<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['actor_id', 'actor_name', 'event', 'subject_type', 'subject_id', 'subject_label', 'changes'])]
class ActivityLog extends Model
{
    protected function casts(): array
    {
        return [
            'changes' => 'array',
        ];
    }

    public function actionLabel(): string
    {
        return match ($this->event) {
            'created' => 'menambahkan',
            'updated' => 'mengubah',
            'deleted' => 'menghapus',
            default => 'memperbarui',
        };
    }

    public function subjectTypeLabel(): string
    {
        return match ($this->subject_type) {
            'news' => 'berita',
            'gallery' => 'foto galeri',
            'profile' => 'profil desa',
            'administrator' => 'akun administrator',
            default => 'data',
        };
    }
}
