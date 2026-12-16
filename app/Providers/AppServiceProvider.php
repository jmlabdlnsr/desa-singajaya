<?php

namespace App\Providers;

use App\Models\VillageProfile;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.public', 'layouts.admin', 'public.*'], function ($view) {
            $profile = request()->attributes->get('villageProfile');

            if (! ($profile instanceof VillageProfile)) {
                $profile = $view->getData()['profile'] ?? null;
            }

            if (! ($profile instanceof VillageProfile)) {
                $profile = VillageProfile::firstOrCreate(['id' => 1], [
                    'name' => 'Desa Singajaya',
                    'district' => 'Cibalong',
                    'regency' => 'Kabupaten Tasikmalaya',
                    'province' => 'Jawa Barat',
                    'address' => 'Dummy dulu',
                    'map_url' => 'https://maps.app.goo.gl/G6mfGfeVgJM3dWrJ9',
                    'service_hours' => 'Dummy dulu',
                    'area_hectares' => 531.26,
                    'hamlet_count' => 5,
                    'population_count' => 5405,
                    'family_count' => 1989,
                ]);
            }

            request()->attributes->set('villageProfile', $profile);
            $view->with('villageProfile', $profile);
        });
    }
}
