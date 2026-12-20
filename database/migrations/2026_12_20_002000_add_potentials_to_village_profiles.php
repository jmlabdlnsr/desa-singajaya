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
            $table->json('potentials')->nullable();
        });

        foreach (DB::table('village_profiles')->select('id', 'potential')->get() as $profile) {
            $potentials = collect(preg_split('/\R/u', $profile->potential ?? '') ?: [])
                ->map(function (string $line): array {
                    [$name, $description] = array_pad(explode(':', trim($line), 2), 2, '');

                    return [
                        'name' => trim(preg_replace('/^\d+[\.)]\s*/u', '', $name) ?? $name),
                        'description' => trim($description),
                        'image' => null,
                    ];
                })
                ->filter(fn (array $potential): bool => $potential['name'] !== '')
                ->values()
                ->all();

            DB::table('village_profiles')
                ->where('id', $profile->id)
                ->update([
                    'potentials' => json_encode(
                        $potentials,
                        JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
                    ),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('village_profiles', function (Blueprint $table) {
            $table->dropColumn('potentials');
        });
    }
};
