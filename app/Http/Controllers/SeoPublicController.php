<?php

namespace App\Http\Controllers;

use App\Services\LlmsTxtService;
use App\Services\RobotsTxtService;
use App\Services\SeoSitemapService;
use Illuminate\Http\Response;

class SeoPublicController extends Controller
{
    public function sitemap(SeoSitemapService $sitemapService, ?int $page = null): Response
    {
        $xml = $sitemapService->getSitemapXml($page);

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }

    public function robots(RobotsTxtService $robotsService): Response
    {
        $content = $robotsService->getContent();

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'X-LiteSpeed-Cache-Control' => 'no-cache',
        ]);
    }

    public function llms(LlmsTxtService $llmsService): Response
    {
        $setting = $llmsService->getSetting();
        if (! $setting->is_active) {
            abort(404);
        }

        $content = $llmsService->getContent();

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'X-LiteSpeed-Cache-Control' => 'no-cache',
        ]);
    }
}
