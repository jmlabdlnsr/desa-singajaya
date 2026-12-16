<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->decimal('area_hectares', 10, 2)->default(1558);
            $table->unsignedInteger('hamlet_count')->default(3);
            $table->unsignedInteger('population_count')->default(3287);
            $table->unsignedInteger('family_count')->default(832);
        });
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'area_hectares',
                'hamlet_count',
                'population_count',
                'family_count',
            ]);
        });
    }
};
