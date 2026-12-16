<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('village_profiles')
            ->whereNull('headman_name')
            ->orWhere('headman_name', '')
            ->update(['headman_name' => 'Jamal Abdul Nasir']);
    }

    public function down(): void
    {
    }
};
