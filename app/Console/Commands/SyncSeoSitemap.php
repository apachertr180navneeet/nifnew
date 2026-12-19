<?php

namespace App\Console\Commands;

use App\Services\SeoSitemapService;
use Illuminate\Console\Command;

class SyncSeoSitemap extends Command
{
    protected $signature = 'seo:sync {--log : Record sync in SEO activity logs}';

    protected $description = 'Discover eligible public URLs and refresh the dynamic XML sitemap cache';

    public function handle(SeoSitemapService $service): int
    {
        $count = $service->syncUrls((bool) $this->option('log'));
        $this->info("SEO sitemap synced successfully ({$count} eligible URLs).");

        return self::SUCCESS;
    }
}
