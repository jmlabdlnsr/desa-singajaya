<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
        });

        $profile = DB::table('village_profiles')->where('id', 1)->first();

        if (! $profile) {
            return;
        }

        $attributes = [];
        $defaultAttributes = [
            'address' => 'Jalan Raya Karangnunggal No. 73, Singajaya, Kecamatan Cibalong, Kabupaten Tasikmalaya, Jawa Barat 46485',
            'phone' => '(0265) 566274',
            'email' => 'desasingajaya9@gmail.com',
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
        ];

        foreach ($defaultAttributes as $attribute => $value) {
            $currentValue = $profile->{$attribute} ?? null;

            if (empty($currentValue) || ($attribute === 'address' && $currentValue === 'Dummy dulu')) {
                $attributes[$attribute] = $value;
            }
        }

        if (empty($profile->service_hours) || $profile->service_hours === 'Dummy dulu') {
            $attributes['service_hours'] = null;
        }

        if (empty($profile->headman_name) || $profile->headman_name === 'Jamal Abdul Nasir') {
            $attributes['headman_name'] = 'Daden Alek Solihin';
            $attributes['headman_position'] = $profile->headman_position ?: 'Kepala Desa Singajaya';

            if (in_array($profile->headman_period, ['2021–2027', '2021-2027'], true)) {
                $attributes['headman_period'] = null;
            }
        }

        if ($attributes !== []) {
            $attributes['updated_at'] = now();

            DB::table('village_profiles')
                ->where('id', 1)
                ->update($attributes);
        }
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn(['phone', 'email']);
        });
    }
};
