<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function index(): View
    {
        $profile = $this->profile();

        return view('public.profil.index', [
            'profile' => $profile,
            'foundingYear' => 1980,
            'originVillage' => 'Desa Parung',
            'hamlets' => [
                'Tarunajaya',
                'Parungjaya',
                'Gempol',
                'Singalancap',
                'Sindanghurip',
            ],
            'history' => $profile->history,
            'vision' => $profile->vision,
            'missions' => $this->missions($profile->mission),
            'potentials' => $this->potentials($profile->potentials, $profile->potential),
            'populationByGender' => [
                ['label' => 'Laki-laki', 'count' => 2762],
                ['label' => 'Perempuan', 'count' => 2643],
            ],
            'geography' => $profile->geography,
            'distances' => [
                ['place' => 'Ibu kota kecamatan', 'distance' => '2 km', 'duration' => '5 menit'],
                ['place' => 'Ibu kota kabupaten', 'distance' => '25 km', 'duration' => '45 menit'],
            ],
            'facilities' => [
                [
                    'category' => 'Perhubungan',
                    'items' => [
                        ['name' => 'Jalan kabupaten', 'amount' => '1.800 m'],
                        ['name' => 'Jalan desa', 'amount' => '4.400 m'],
                        ['name' => 'Jalan dusun', 'amount' => '6.200 m'],
                    ],
                ],
                [
                    'category' => 'Pendidikan',
                    'items' => [
                        ['name' => 'TK umum', 'amount' => '2 unit'],
                        ['name' => 'TK PAUD', 'amount' => '4 unit'],
                        ['name' => 'PDT', 'amount' => '12 unit'],
                        ['name' => 'SD/MI', 'amount' => '5 unit'],
                        ['name' => 'SMP sederajat', 'amount' => '1 unit'],
                        ['name' => 'SMA/SMK sederajat', 'amount' => '1 unit'],
                    ],
                ],
                [
                    'category' => 'Kesehatan',
                    'items' => [
                        ['name' => 'Poliklinik/balai pengobatan', 'amount' => '2 unit'],
                        ['name' => 'Posyandu', 'amount' => '8 unit'],
                        ['name' => 'Poskesdes', 'amount' => '1 unit'],
                    ],
                ],
                [
                    'category' => 'Peribadatan',
                    'items' => [
                        ['name' => 'Masjid', 'amount' => '13 unit'],
                        ['name' => 'Langgar/musholla', 'amount' => '20 unit'],
                    ],
                ],
            ],
        ]);
    }

    private function profile(): VillageProfile
    {
        return VillageProfile::firstOrCreate(
            ['id' => 1],
            VillageProfile::defaultProfileAttributes(),
        );
    }

    /**
     * @return array<int, string>
     */
    private function lines(?string $content): array
    {
        return collect(preg_split('/\R/u', $content ?? '') ?: [])
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, string>
     */
    private function missions(?string $content): array
    {
        return collect($this->lines($content))
            ->map(fn (string $line): string => trim(preg_replace('/^\d+[\.)]\s*/u', '', $line) ?? $line))
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{name: string, description: string}>
     */
    private function potentials(?array $potentials, ?string $legacyContent): array
    {
        if ($potentials !== null) {
            return collect($potentials)
                ->filter(fn (mixed $potential): bool => is_array($potential))
                ->map(fn (array $potential): array => [
                    'name' => trim($potential['name'] ?? ''),
                    'description' => trim($potential['description'] ?? ''),
                    'image' => $potential['image'] ?? null,
                ])
                ->filter(fn (array $potential): bool => $potential['name'] !== '')
                ->values()
                ->all();
        }

        return collect($this->lines($legacyContent))
            ->map(function (string $line): array {
                [$name, $description] = array_pad(explode(':', $line, 2), 2, '');

                return [
                    'name' => trim(preg_replace('/^\d+[\.)]\s*/u', '', $name) ?? $name),
                    'description' => trim($description),
                    'image' => null,
                ];
            })
            ->filter(fn (array $potential): bool => $potential['name'] !== '')
            ->values()
            ->all();
    }
}
