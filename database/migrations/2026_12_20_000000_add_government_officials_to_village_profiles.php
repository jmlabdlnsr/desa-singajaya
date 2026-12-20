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
            $table->json('secretary')->nullable();
            $table->json('secretariat_officials')->nullable();
            $table->json('technical_officials')->nullable();
            $table->json('hamlet_heads')->nullable();
        });

        $defaults = [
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
                ['position' => 'Kasi Pemerintahan', 'name' => 'Gesdian', 'supporting_officials' => [
                    ['position' => 'Operator Desa', 'name' => 'Pranama F Fatwa'],
                ]],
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

        $profile = DB::table('village_profiles')->where('id', 1)->first();

        if ($profile) {
            $attributes = [];

            foreach ($defaults as $column => $value) {
                if (empty($profile->{$column})) {
                    $attributes[$column] = json_encode($value);
                }
            }

            if ($attributes !== []) {
                $attributes['updated_at'] = now();
                DB::table('village_profiles')->where('id', 1)->update($attributes);
            }
        }
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'secretary',
                'secretariat_officials',
                'technical_officials',
                'hamlet_heads',
            ]);
        });
    }
};
