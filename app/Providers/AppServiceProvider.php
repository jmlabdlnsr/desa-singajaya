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
                ]);
            }

            request()->attributes->set('villageProfile', $profile);
            $view->with('villageProfile', $profile);
        });
    }
}
