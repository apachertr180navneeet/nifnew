<?php

namespace App\Providers;

use App\Models\AboutContent;
use App\Models\AboutDirector;
use App\Models\Blog;
use App\Models\BlogSetting;
use App\Models\GallerySetting;
use App\Models\LandingSetting;
use App\Models\ProgrammeCard;
use App\Models\ProgrammeCourse;
use App\Models\ProgrammeSetting;
use App\Models\ProgrammeSpecialisation;
use App\Models\SeoSetting;
use App\Models\SeoUrl;
use App\Models\SiteSetting;
use App\Models\WhyUsSetting;
use App\Services\SeoSitemapService;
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

            $navSpecialisations = Schema::hasTable('programme_specialisations')
                ? ProgrammeSpecialisation::query()->get()->keyBy('key')
                : collect();

            $seoPageRule = null;
            if (Schema::hasTable('seo_urls')) {
                $path = '/' . ltrim(request()->path(), '/');
                $path = $path === '//' ? '/' : $path;
                $seoPageRule = SeoUrl::where('path', $path)->first();
            }

            $view->with('siteSettings', $settings);
            $view->with('navSpecialisations', $navSpecialisations);
            $view->with('seoPageRule', $seoPageRule);
        });

        $this->registerSeoAutoSyncListeners();
    }

    private function registerSeoAutoSyncListeners(): void
    {
        $syncHandler = static function (): void {
            try {
                if (! Schema::hasTable('seo_settings') || ! Schema::hasTable('seo_urls')) {
                    return;
                }
                $settings = SeoSetting::first();
                if ($settings && ! $settings->auto_refresh) {
                    return;
                }
                app(SeoSitemapService::class)->syncUrls(false);
            } catch (\Throwable) {
                // Avoid breaking writes if SEO tables are not migrated yet.
            }
        };

        $models = [
            Blog::class,
            BlogSetting::class,
            ProgrammeCard::class,
            ProgrammeCourse::class,
            ProgrammeSetting::class,
            ProgrammeSpecialisation::class,
            AboutContent::class,
            AboutDirector::class,
            WhyUsSetting::class,
            GallerySetting::class,
            LandingSetting::class,
            SiteSetting::class,
        ];

        foreach ($models as $model) {
            $model::saved($syncHandler);
            $model::deleted($syncHandler);
        }
    }
}
