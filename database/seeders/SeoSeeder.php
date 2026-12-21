<?php

namespace Database\Seeders;

use App\Services\LlmsTxtService;
use App\Services\RobotsTxtService;
use App\Services\SeoSitemapService;
use Illuminate\Database\Seeder;

class SeoSeeder extends Seeder
{
    public function run(): void
    {
        app(SeoSitemapService::class)->syncUrls(false);

        $robots = app(RobotsTxtService::class);
        $robotsSetting = $robots->getSetting();
        $robots->publishPhysicalFile($robotsSetting->content);

        $llms = app(LlmsTxtService::class);
        $llmsSetting = $llms->getSetting();
        if ($llmsSetting->is_active) {
            $llms->publishPhysicalFile($llmsSetting->content);
        }
    }
}
