<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Carbon\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        // Force HTTPS URL generation in production
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        // Indonesian locale for Carbon date formatting
        Carbon::setLocale('id');

        // Share site settings to all Blade views
        View::composer('*', function ($view) {
            if (Schema::hasTable('site_settings')) {
                $view->with('settings', SiteSetting::allKeyed());
            } else {
                $view->with('settings', []);
            }
        });
    }
}
