<?php

namespace App\Providers;

use App\Models\GalleryItem;
use App\Models\Post;
use App\Models\User;
use App\Models\VillageProfile;
use App\Observers\ActivityObserver;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        Post::observe(ActivityObserver::class);
        GalleryItem::observe(ActivityObserver::class);
        User::observe(ActivityObserver::class);
        VillageProfile::observe(ActivityObserver::class);

        View::composer(['layouts.public', 'public.*'], function ($view) {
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
