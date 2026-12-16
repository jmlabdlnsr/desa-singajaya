<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('village_profiles')
            ->where('id', 1)
            ->update([
                'area_hectares' => 531.26,
                'hamlet_count' => 5,
                'population_count' => 5405,
                'family_count' => 1989,
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        DB::table('village_profiles')
            ->where('id', 1)
            ->where('area_hectares', 531.26)
            ->where('hamlet_count', 5)
            ->where('population_count', 5405)
            ->where('family_count', 1989)
            ->update([
                'area_hectares' => 1558,
                'hamlet_count' => 3,
                'population_count' => 3287,
                'family_count' => 832,
                'updated_at' => now(),
            ]);
    }
};
