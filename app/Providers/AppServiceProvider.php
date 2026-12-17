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
                $profile = VillageProfile::firstOrCreate(
                    ['id' => 1],
                    VillageProfile::defaultProfileAttributes(),
                );
            }

            request()->attributes->set('villageProfile', $profile);
            $view->with('villageProfile', $profile);
        });
    }
}
