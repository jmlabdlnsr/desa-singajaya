<?php

namespace App\Filament\Pages\Concerns;

use App\Models\VillageProfile;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;

trait InteractsWithVillageProfile
{
    protected function profile(): VillageProfile
    {
        return VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );
    }

    public function save(): void
    {
        $profile = $this->profile();
        $previousPhoto = $profile->headman_photo;
        $previousHeroBackground = $profile->hero_background;
        $previousGovernmentPhotoPaths = $this->governmentPhotoPaths([
            'secretary' => $profile->secretary,
            'secretariat_officials' => $profile->secretariat_officials,
            'technical_officials' => $profile->technical_officials,
            'hamlet_heads' => $profile->hamlet_heads,
        ]);
        $previousPotentialPhotoPaths = $this->potentialPhotoPaths($profile->potentials);
        $data = $this->form->getState();

        if (array_key_exists('potentials', $data)) {
            $data['potential'] = collect($data['potentials'] ?? [])
                ->map(fn (array $potential): string => trim($potential['name'] ?? '').': '.trim($potential['description'] ?? ''))
                ->implode("\n");
        }

        $profile->update($data);

        if (
            array_key_exists('headman_photo', $data) &&
            filled($previousPhoto) &&
            $previousPhoto !== $profile->headman_photo &&
            str_starts_with($previousPhoto, 'village-profile/')
        ) {
            Storage::disk('public')->delete($previousPhoto);
        }

        if (
            array_key_exists('hero_background', $data) &&
            filled($previousHeroBackground) &&
            $previousHeroBackground !== $profile->hero_background &&
            str_starts_with($previousHeroBackground, 'homepage/hero/')
        ) {
            Storage::disk('public')->delete($previousHeroBackground);
        }

        $currentGovernmentPhotoPaths = $this->governmentPhotoPaths([
            'secretary' => $profile->secretary,
            'secretariat_officials' => $profile->secretariat_officials,
            'technical_officials' => $profile->technical_officials,
            'hamlet_heads' => $profile->hamlet_heads,
        ]);

        foreach (array_diff($previousGovernmentPhotoPaths, $currentGovernmentPhotoPaths) as $removedPhoto) {
            if (str_starts_with($removedPhoto, 'government/officials/')) {
                Storage::disk('public')->delete($removedPhoto);
            }
        }

        foreach (array_diff($previousPotentialPhotoPaths, $this->potentialPhotoPaths($profile->potentials)) as $removedPhoto) {
            if (str_starts_with($removedPhoto, 'village-profile/potentials/')) {
                Storage::disk('public')->delete($removedPhoto);
            }
        }

        Notification::make()
            ->success()
            ->title('Perubahan berhasil disimpan')
            ->send();
    }

    private function governmentPhotoPaths(array $government): array
    {
        $paths = [];

        $addPhoto = function (?array $official) use (&$paths): void {
            if (! empty($official['photo'])) {
                $paths[] = $official['photo'];
            }

            foreach ($official['supporting_officials'] ?? [] as $supportingOfficial) {
                if (! empty($supportingOfficial['photo'])) {
                    $paths[] = $supportingOfficial['photo'];
                }
            }
        };

        $addPhoto(is_array($government['secretary']) ? $government['secretary'] : null);

        foreach (['secretariat_officials', 'technical_officials', 'hamlet_heads'] as $group) {
            foreach (is_array($government[$group]) ? $government[$group] : [] as $official) {
                $addPhoto(is_array($official) ? $official : null);
            }
        }

        return array_values(array_unique($paths));
    }

    private function potentialPhotoPaths(?array $potentials): array
    {
        return collect($potentials ?? [])
            ->pluck('image')
            ->filter(fn (mixed $path): bool => is_string($path) && $path !== '')
            ->unique()
            ->values()
            ->all();
    }
}
