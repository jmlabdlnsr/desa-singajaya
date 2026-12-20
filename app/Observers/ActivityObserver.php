<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\User;
use App\Models\VillageProfile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityObserver
{
    private const FIELD_LABELS = [
        'name' => 'nama',
        'slug' => 'slug',
        'title' => 'judul',
        'excerpt' => 'ringkasan',
        'content' => 'isi berita',
        'image' => 'foto',
        'status' => 'status',
        'published_at' => 'jadwal publikasi',
        'description' => 'deskripsi',
        'is_published' => 'status tayang',
        'sort_order' => 'urutan',
        'district' => 'kecamatan',
        'regency' => 'kabupaten',
        'province' => 'provinsi',
        'address' => 'alamat',
        'phone' => 'telepon',
        'email' => 'email',
        'map_url' => 'tautan peta',
        'service_hours' => 'jam pelayanan',
        'history' => 'sejarah',
        'vision' => 'visi',
        'mission' => 'misi',
        'geography' => 'kondisi geografis',
        'potential' => 'potensi desa',
        'potentials' => 'potensi desa',
        'area_hectares' => 'luas wilayah',
        'hamlet_count' => 'jumlah dusun',
        'population_count' => 'jumlah penduduk',
        'family_count' => 'jumlah kepala keluarga',
        'headman_name' => 'nama kepala desa',
        'headman_position' => 'jabatan kepala desa',
        'headman_period' => 'periode kepala desa',
        'headman_greeting' => 'sambutan kepala desa',
        'headman_photo' => 'foto kepala desa',
        'hero_background' => 'latar beranda',
        'secretary' => 'sekretaris desa',
        'secretariat_officials' => 'perangkat sekretariat',
        'technical_officials' => 'perangkat teknis',
        'hamlet_heads' => 'kepala dusun',
    ];

    public function created(Model $model): void
    {
        if ($model instanceof VillageProfile || ! $this->shouldTrack($model)) {
            return;
        }

        $this->record($model, 'created');
    }

    public function updated(Model $model): void
    {
        if (! $this->shouldTrack($model)) {
            return;
        }

        $changes = collect(array_keys($model->getChanges()))
            ->filter(fn (string $field): bool => isset(self::FIELD_LABELS[$field]))
            ->map(fn (string $field): string => self::FIELD_LABELS[$field])
            ->unique()
            ->values()
            ->all();

        if ($changes === []) {
            return;
        }

        $this->record($model, 'updated', $changes);
    }

    public function deleted(Model $model): void
    {
        if (! $this->shouldTrack($model)) {
            return;
        }

        $this->record($model, 'deleted');
    }

    private function shouldTrack(Model $model): bool
    {
        return $model instanceof Post
            || $model instanceof GalleryItem
            || $model instanceof VillageProfile
            || ($model instanceof User && $model->role === 'admin');
    }

    private function record(Model $model, string $event, ?array $changes = null): void
    {
        $actor = Auth::user();

        ActivityLog::create([
            'actor_id' => Auth::id(),
            'actor_name' => $actor?->name ?? 'Sistem',
            'event' => $event,
            'subject_type' => match (true) {
                $model instanceof Post => 'news',
                $model instanceof GalleryItem => 'gallery',
                $model instanceof VillageProfile => 'profile',
                $model instanceof User => 'administrator',
                default => 'data',
            },
            'subject_id' => $model->getKey(),
            'subject_label' => match (true) {
                $model instanceof Post, $model instanceof GalleryItem => (string) $model->title,
                $model instanceof VillageProfile => (string) $model->name,
                $model instanceof User => (string) $model->name,
                default => class_basename($model),
            },
            'changes' => $changes,
        ]);
    }
}
