<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profile.index', [
            'profile' => $this->profile(),
            'foundingYear' => 1980,
            'originVillage' => 'Desa Parung',
            'hamlets' => [
                'Tarunajaya',
                'Parungjaya',
                'Gempol',
                'Singalancap',
                'Sindanghurip',
            ],
            'boundaries' => [
                ['direction' => 'Utara', 'description' => 'Desa Sirnajaya, Kecamatan Sukaraja'],
                ['direction' => 'Timur', 'description' => 'Desa Ciwarak, Kecamatan Jatiwaras'],
                ['direction' => 'Selatan', 'description' => 'Desa Cibalong, Kecamatan Cibalong'],
                ['direction' => 'Barat', 'description' => 'Desa Barumekar, Kecamatan Parungponteng'],
            ],
            'vision' => 'Mewujudkan masyarakat yang kreatif dan inovatif sehingga menjadi masyarakat maju dan mandiri pada tahun 2027.',
            'missions' => [
                'Meningkatkan pelayanan publik yang cepat, tepat, dan sesuai peraturan serta profesionalisme aparatur desa.',
                'Memperkuat kebersamaan dan budaya gotong royong di masyarakat.',
                'Mengembangkan potensi sumber daya alam secara berkelanjutan dan berwawasan lingkungan.',
                'Meningkatkan kualitas pendidikan madrasah diniyah dan akhlak generasi muda.',
                'Memeratakan pembangunan fisik dan nonfisik serta mengembangkan BUMDes Karya Mukti.',
            ],
            'potentials' => [
                [
                    'name' => 'Buah manggis',
                    'description' => 'Salah satu hasil alam lokal yang menjadi potensi unggulan desa.',
                ],
                [
                    'name' => 'Produksi opak',
                    'description' => 'Olahan pangan yang menjadi salah satu potensi usaha masyarakat.',
                ],
                [
                    'name' => 'Kesenian Degung dan Sisingaan',
                    'description' => 'Bagian dari kekayaan budaya masyarakat Desa Singajaya.',
                ],
            ],
            'populationByGender' => [
                ['label' => 'Laki-laki', 'count' => 2762],
                ['label' => 'Perempuan', 'count' => 2643],
            ],
            'topography' => 'Wilayah Desa Singajaya berupa dataran rendah dan perbukitan dengan hamparan sawah serta perkebunan.',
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

    public function region(): View
    {
        return view('public.region.index', ['profile' => $this->profile()]);
    }

    private function profile(): VillageProfile
    {
        return VillageProfile::firstOrCreate(['id' => 1], [
            'name' => 'Desa Singajaya',
            'district' => 'Cibalong',
            'regency' => 'Kabupaten Tasikmalaya',
            'province' => 'Jawa Barat',
            'address' => 'Dummy dulu',
            'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
            'service_hours' => 'Dummy dulu',
            'area_hectares' => 531.26,
            'hamlet_count' => 5,
            'population_count' => 5405,
            'family_count' => 1989,
            'headman_name' => 'Jamal Abdul Nasir',
            'headman_period' => '2021–2027',
        ]);
    }
}
