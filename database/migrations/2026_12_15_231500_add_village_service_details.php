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
            $table->string('map_url', 2048)->nullable();
            $table->text('service_hours')->nullable();
        });

        $profile = DB::table('village_profiles')->where('id', 1)->first();

        if ($profile) {
            DB::table('village_profiles')
                ->where('id', 1)
                ->update([
                    'address' => $profile->address ?: 'Dummy dulu',
                    'map_url' => $profile->map_url ?: 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
                    'service_hours' => $profile->service_hours ?: 'Dummy dulu',
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn(['map_url', 'service_hours']);
        });
    }
};
