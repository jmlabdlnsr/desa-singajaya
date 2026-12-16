<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->string('headman_name')->nullable();
            $table->string('headman_position')->nullable();
            $table->text('headman_greeting')->nullable();
            $table->string('headman_photo')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn([
                'headman_name',
                'headman_position',
                'headman_greeting',
                'headman_photo',
            ]);
        });
    }
};
