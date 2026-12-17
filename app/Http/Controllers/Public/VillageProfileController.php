<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\View\View;

class VillageProfileController extends Controller
{
    public function index(): View
    {
        return view('public.profil.index', [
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
            'vision' => 'Mewujudkan masyarakat yang kreatif dan inovatif sehingga menjadikan masyarakat maju dan mandiri di tahun 2027.',
            'missions' => [
                'Meningkatkan pelayanan publik kepada masyarakat Desa Singajaya yang cepat, tepat, dan benar sesuai peraturan yang berlaku.',
                'Meningkatkan profesionalisme dan wawasan Aparatur Pemerintah Desa.',
                'Meningkatkan kesadaran semua lapisan masyarakat akan pentingnya kebersamaan dan kerja sama melalui budaya gotong royong.',
                'Menggali potensi sumber daya alam guna mendukung pembangunan yang selaras, berkesinambungan, dan berwawasan lingkungan.',
                'Meningkatkan kualitas pendidikan madrasah diniyah untuk membentuk generasi muda yang berakhlakul karimah.',
                'Memeratakan program pembangunan fisik maupun nonfisik di wilayah Desa Singajaya.',
                'Menumbuhkembangkan BUMDes Karya Mukti sebagai penunjang perekonomian perdesaan.',
            ],
            'potentials' => [
                [
                    'name' => 'Buah manggis',
                    'description' => 'Hasil bumi unggulan yang banyak dihasilkan di Desa Singajaya.',
                ],
                [
                    'name' => 'Produksi opak',
                    'description' => 'Diproduksi warga dan dijual secara mandiri.',
                ],
                [
                    'name' => 'Kesenian Degung dan Sisingaan',
                    'description' => 'Kesenian yang menjadi bagian dari budaya Desa Singajaya.',
                ],
            ],
            'populationByGender' => [
                ['label' => 'Laki-laki', 'count' => 2762],
                ['label' => 'Perempuan', 'count' => 2643],
            ],
            'topography' => 'Wilayah Desa Singajaya berupa dataran rendah dengan bentangan sawah dan perkebunan serta kontur datar dan berbukit.',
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
}
