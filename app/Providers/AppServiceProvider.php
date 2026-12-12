<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Schema;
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
        View::composer(['home', 'pages.*', 'partials.*', 'layouts.*'], function ($view): void {
            $settings = Schema::hasTable('site_settings')
                ? SiteSetting::allAsArray()
                : [];

            $view->with('siteSettings', $settings);
        });
    }
}
