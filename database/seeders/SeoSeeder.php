<?php

namespace Database\Seeders;

use App\Services\RobotsTxtService;
use App\Services\SeoSitemapService;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    public function run(): void
    {
        app(SeoSitemapService::class)->syncUrls(false);
        $robots = app(RobotsTxtService::class);
        $setting = $robots->getSetting();
        $robots->publishPhysicalFile($setting->content);
    }
}
