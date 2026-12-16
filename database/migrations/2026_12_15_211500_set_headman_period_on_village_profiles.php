<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('village_profiles')
            ->whereNull('headman_period')
            ->orWhere('headman_period', '')
            ->update(['headman_period' => '2021–2027']);
    }

    public function down(): void
    {
    }
};
