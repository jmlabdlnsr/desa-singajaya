<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'district', 'regency', 'province', 'address', 'phone', 'email', 'map_url', 'service_hours', 'history', 'vision', 'mission', 'geography', 'potential', 'potentials', 'area_hectares', 'hamlet_count', 'population_count', 'family_count', 'headman_name', 'headman_position', 'headman_period', 'headman_greeting', 'headman_photo', 'hero_background', 'secretary', 'secretariat_officials', 'technical_officials', 'hamlet_heads'])]
class VillageProfile extends Model
{
    protected function casts(): array
    {
        return [
            'secretary' => 'array',
            'secretariat_officials' => 'array',
            'technical_officials' => 'array',
            'hamlet_heads' => 'array',
            'potentials' => 'array',
        ];
    }

    public static function defaultGovernmentOfficials(): array
    {
        return [
            'secretary' => [
                'position' => 'Sekretaris Desa',
                'name' => 'Jajang Suhendar, A.Md',
            ],
            'secretariat_officials' => [
                ['position' => 'Kaur Keuangan', 'name' => 'Tuti Ruhaeti'],
                ['position' => 'Staf Keuangan', 'name' => 'Seni Pratiwi'],
                ['position' => 'Kaur Perencanaan', 'name' => 'Alvi Mukti Maulana'],
                ['position' => 'Kaur Umum Penata Usaha', 'name' => 'Nurlela'],
            ],
            'technical_officials' => [
                [
                    'position' => 'Kasi Pemerintahan',
                    'name' => 'Gesdian',
                    'supporting_officials' => [
                        ['position' => 'Operator Desa', 'name' => 'Pranama F Fatwa'],
                    ],
                ],
                ['position' => 'Kasi Kesejahteraan', 'name' => 'Samsudin', 'supporting_officials' => []],
                ['position' => 'Kasi Pelayanan', 'name' => 'Dodi Rohendi, SE', 'supporting_officials' => []],
            ],
            'hamlet_heads' => [
                ['position' => 'Kadus Tarunajaya', 'name' => 'Ayi Shofiana'],
                ['position' => 'Kadus Parungjaya', 'name' => 'Ekawati'],
                ['position' => 'Kadus Gempol', 'name' => 'Eli Sutanto'],
                ['position' => 'Kadus Singalancap', 'name' => 'Neni'],
                ['position' => 'Kadus Sindanghurip', 'name' => 'Ani Nuraini'],
            ],
        ];
    }

    public static function defaultProfileAttributes(): array
    {
        return [
            'name' => 'Desa Singajaya',
            'district' => 'Cibalong',
            'regency' => 'Kabupaten Tasikmalaya',
            'province' => 'Jawa Barat',
            'address' => 'Jalan Raya Karangnunggal No. 73, Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya, Jawa Barat 46485',
            'phone' => '(0265) 566274',
            'email' => 'desasingajaya9@gmail.com',
            'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
            'service_hours' => null,
            'history' => 'Desa Singajaya merupakan salah satu dari enam desa di Kecamatan Cibalong, Kabupaten Tasikmalaya, Provinsi Jawa Barat. Desa ini berdiri sejak tahun 1980 sebagai hasil pemekaran dari Desa Parung.',
            'vision' => 'Mewujudkan masyarakat yang kreatif dan inovatif sehingga menjadikan masyarakat maju dan mandiri di tahun 2027.',
            'mission' => implode("\n", [
                'Meningkatkan pelayanan publik kepada masyarakat Desa Singajaya yang cepat, tepat, dan benar sesuai peraturan yang berlaku.',
                'Meningkatkan profesionalisme dan wawasan Aparatur Pemerintah Desa.',
                'Meningkatkan kesadaran semua lapisan masyarakat akan pentingnya kebersamaan dan kerja sama melalui budaya gotong royong.',
                'Menggali potensi sumber daya alam guna mendukung pembangunan yang selaras, berkesinambungan, dan berwawasan lingkungan.',
                'Meningkatkan kualitas pendidikan madrasah diniyah untuk membentuk generasi muda yang berakhlakul karimah.',
                'Memeratakan program pembangunan fisik maupun nonfisik di wilayah Desa Singajaya.',
                'Menumbuhkembangkan BUMDes Karya Mukti sebagai penunjang perekonomian perdesaan.',
            ]),
            'geography' => 'Desa Singajaya memiliki luas wilayah 531,260 hektare. Batas wilayahnya adalah Desa Sirnajaya, Kecamatan Sukaraja di sebelah utara; Desa Ciwarak, Kecamatan Jatiwaras di sebelah timur; Desa Cibalong, Kecamatan Cibalong di sebelah selatan; dan Desa Barumekar, Kecamatan Parungponteng di sebelah barat. Topografinya berupa dataran rendah dengan bentangan sawah dan perkebunan serta kontur datar dan berbukit.',
            'potential' => implode("\n", [
                'Buah manggis: hasil bumi unggulan yang banyak dihasilkan di Desa Singajaya.',
                'Produksi opak: diproduksi warga dan dijual secara mandiri.',
                'Kesenian: Degung dan Sisingaan.',
            ]),
            'potentials' => [
                [
                    'name' => 'Buah manggis',
                    'description' => 'hasil bumi unggulan yang banyak dihasilkan di Desa Singajaya.',
                    'image' => null,
                ],
                [
                    'name' => 'Produksi opak',
                    'description' => 'diproduksi warga dan dijual secara mandiri.',
                    'image' => null,
                ],
                [
                    'name' => 'Kesenian',
                    'description' => 'Degung dan Sisingaan.',
                    'image' => null,
                ],
            ],
            'area_hectares' => 531.26,
            'hamlet_count' => 5,
            'population_count' => 5405,
            'family_count' => 1989,
            'headman_name' => 'Daden Alek Solihin',
            'headman_position' => 'Kepala Desa Singajaya',
            'headman_period' => null,
            'hero_background' => null,
            ...self::defaultGovernmentOfficials(),
        ];
    }

    public function formattedAreaHectares(): string
    {
        return rtrim(rtrim(number_format((float) $this->area_hectares, 2, ',', '.'), '0'), ',');
    }
}
