<?php

namespace App\Services;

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
use App\Models\SeoActivityLog;
use App\Models\SeoSetting;
use App\Models\SeoUrl;
use App\Models\SiteSetting;
use App\Models\WhyUsSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class SeoSitemapService
{
    public const CACHE_KEY_XML = 'seo.sitemap.xml';
    public const CACHE_KEY_PAGE_PREFIX = 'seo.sitemap.page.';
    public const MAX_URLS_PER_SITEMAP = 50000;

    public function getSettings(): SeoSetting
    {
        return SeoSetting::firstOrCreate([], [
            'sitemap_enabled' => true,
            'auto_refresh' => true,
            'default_changefreq' => 'weekly',
            'default_priority' => 0.7,
            'include_static_pages' => true,
            'include_programmes' => true,
            'include_blogs' => true,
            'include_directors' => true,
            'excluded_paths' => [],
            'sitemap_status' => 'ready',
        ]);
    }

    public function syncUrls(bool $logActivity = false): int
    {
        if (! Schema::hasTable('seo_urls') || ! Schema::hasTable('seo_settings')) {
            return 0;
        }

        $settings = $this->getSettings();
        $discovered = $this->discoverEligibleUrls($settings);
        $keptIds = [];

        foreach ($discovered as $entry) {
            $path = $this->normalizePath($entry['path']);
            if ($this->isForbiddenPath($path)) {
                continue;
            }

            $existing = null;
            if (! empty($entry['source_id'])) {
                $existing = SeoUrl::where('source_type', $entry['source_type'])
                    ->where('source_id', $entry['source_id'])
                    ->first();
            }
            if (! $existing) {
                $existing = SeoUrl::where('path', $path)->first();
            }

            if ($existing) {
                $existing->update([
                    'source_type' => $entry['source_type'],
                    'source_id' => $entry['source_id'],
                    'path' => $path,
                    'title' => $entry['title'],
                    'last_modified_at' => $entry['last_modified_at'],
                ]);
                $keptIds[] = $existing->id;
            } else {
                $created = SeoUrl::create([
                    'source_type' => $entry['source_type'],
                    'source_id' => $entry['source_id'],
                    'path' => $path,
                    'title' => $entry['title'],
                    'include_in_sitemap' => true,
                    'is_indexable' => true,
                    'priority' => $entry['priority'] ?? $settings->default_priority,
                    'changefreq' => $entry['changefreq'] ?? $settings->default_changefreq,
                    'last_modified_at' => $entry['last_modified_at'],
                    'is_custom' => false,
                ]);
                $keptIds[] = $created->id;
            }
        }

        // Remove stale auto-discovered URLs (unpublished/deleted blogs, directors, old slugs)
        SeoUrl::where('is_custom', false)
            ->whereNotIn('id', $keptIds)
            ->delete();

        $eligibleCount = $this->eligibleUrlsQuery($settings)->count();

        $settings->update([
            'last_generated_at' => now(),
            'last_generated_count' => $eligibleCount,
            'sitemap_status' => $settings->sitemap_enabled ? 'active' : 'disabled',
        ]);

        $this->invalidateCache();

        if ($logActivity) {
            SeoActivityLog::record('sitemap_regenerated', "Sitemap synchronized ({$eligibleCount} eligible URLs).", [
                'eligible_count' => $eligibleCount,
            ]);
        }

        return $eligibleCount;
    }

    public function invalidateCache(): void
    {
        Cache::forget(self::CACHE_KEY_XML);
        for ($i = 1; $i <= 20; $i++) {
            Cache::forget(self::CACHE_KEY_PAGE_PREFIX.$i);
        }
    }

    public function getSitemapXml(?int $page = null): string
    {
        $cacheKey = $page ? self::CACHE_KEY_PAGE_PREFIX.$page : self::CACHE_KEY_XML;

        return Cache::remember($cacheKey, now()->addHours(24), function () use ($page) {
            $settings = $this->getSettings();
            if (! $settings->sitemap_enabled) {
                return $this->renderUrlSet(collect());
            }

            if (SeoUrl::count() === 0) {
                $this->syncUrls(false);
            }

            $urls = $this->eligibleUrls($settings);
            $total = $urls->count();

            if ($page === null && $total > self::MAX_URLS_PER_SITEMAP) {
                $chunks = (int) ceil($total / self::MAX_URLS_PER_SITEMAP);

                return $this->renderSitemapIndex($chunks);
            }

            if ($page !== null) {
                $offset = max(0, ($page - 1) * self::MAX_URLS_PER_SITEMAP);
                $urls = $urls->slice($offset, self::MAX_URLS_PER_SITEMAP);
            }

            return $this->renderUrlSet($urls);
        });
    }

    public function eligibleUrls(?SeoSetting $settings = null): Collection
    {
        $settings ??= $this->getSettings();

        $rows = $this->eligibleUrlsQuery($settings)
            ->orderByDesc('priority')
            ->orderBy('path')
            ->get();

        $seenLocs = [];

        return $rows->filter(function (SeoUrl $url) use (&$seenLocs) {
            if ($this->isForbiddenPath($url->path)) {
                return false;
            }
            $loc = $url->resolvedUrl();
            if (! filter_var($loc, FILTER_VALIDATE_URL)) {
                return false;
            }
            if (isset($seenLocs[$loc])) {
                return false;
            }
            $seenLocs[$loc] = true;

            return true;
        })->values();
    }

    private function eligibleUrlsQuery(SeoSetting $settings)
    {
        $excluded = array_map(fn ($p) => $this->normalizePath((string) $p), $settings->excluded_paths ?? []);

        return SeoUrl::query()
            ->where('include_in_sitemap', true)
            ->where('is_indexable', true)
            ->when(! empty($excluded), fn ($q) => $q->whereNotIn('path', $excluded));
    }

    private function discoverEligibleUrls(SeoSetting $settings): array
    {
        $entries = [];
        $now = now();

        if ($settings->include_static_pages) {
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 1,
                'path' => '/',
                'title' => 'Home',
                'priority' => 1.0,
                'changefreq' => 'daily',
                'last_modified_at' => $now,
            ];

            $about = Schema::hasTable('about_contents') ? AboutContent::first() : null;
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 2,
                'path' => '/'.($about?->slug ?: 'about'),
                'title' => 'About Us',
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'last_modified_at' => $about?->updated_at ?? $now,
            ];

            $whyUs = Schema::hasTable('why_us_settings') ? WhyUsSetting::first() : null;
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 3,
                'path' => '/'.($whyUs?->slug ?: 'why-us'),
                'title' => 'Why Us',
                'priority' => 0.8,
                'changefreq' => 'weekly',
                'last_modified_at' => $whyUs?->updated_at ?? $now,
            ];

            $gallery = Schema::hasTable('gallery_settings') ? GallerySetting::first() : null;
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 4,
                'path' => '/'.($gallery?->slug ?: 'gallery'),
                'title' => 'Gallery',
                'priority' => 0.7,
                'changefreq' => 'weekly',
                'last_modified_at' => $gallery?->updated_at ?? $now,
            ];

            $contactSlug = Schema::hasTable('site_settings')
                ? (SiteSetting::where('key', 'contact_slug')->value('value') ?: 'contact')
                : 'contact';
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 5,
                'path' => '/'.$contactSlug,
                'title' => 'Contact Us',
                'priority' => 0.7,
                'changefreq' => 'monthly',
                'last_modified_at' => $now,
            ];

            $landing = Schema::hasTable('landing_settings') ? LandingSetting::first() : null;
            $entries[] = [
                'source_type' => 'static',
                'source_id' => 6,
                'path' => '/'.($landing?->slug ?: 'landing'),
                'title' => 'Admissions Landing Page',
                'priority' => 0.6,
                'changefreq' => 'monthly',
                'last_modified_at' => $landing?->updated_at ?? $now,
            ];
        }

        if ($settings->include_programmes) {
            $progSetting = Schema::hasTable('programme_settings') ? ProgrammeSetting::first() : null;
            $latestCourseUpdate = Schema::hasTable('programme_courses')
                ? ProgrammeCourse::max('updated_at')
                : null;
            $progLastMod = $this->maxCarbon($progSetting?->updated_at, $latestCourseUpdate) ?? $now;

            $entries[] = [
                'source_type' => 'programme',
                'source_id' => 1,
                'path' => '/'.($progSetting?->slug ?: 'programmes'),
                'title' => 'Programmes',
                'priority' => 0.9,
                'changefreq' => 'weekly',
                'last_modified_at' => $progLastMod,
            ];

            if (Schema::hasTable('programme_specialisations')) {
                foreach (ProgrammeSpecialisation::all() as $spec) {
                    $entries[] = [
                        'source_type' => 'specialisation',
                        'source_id' => $spec->id,
                        'path' => '/'.$spec->slug,
                        'title' => $spec->menu_label ?: ucfirst($spec->key).' Design',
                        'priority' => 0.9,
                        'changefreq' => 'weekly',
                        'last_modified_at' => $this->maxCarbon($spec->updated_at, $latestCourseUpdate) ?? $now,
                    ];
                }
            }

            if (Schema::hasTable('programme_cards')) {
                $existingPaths = array_column($entries, 'path');
                foreach (ProgrammeCard::where('is_active', true)->get() as $card) {
                    $link = trim((string) $card->link_url);
                    if (str_starts_with($link, '/') && ! str_contains($link, '#')) {
                        $norm = $this->normalizePath($link);
                        if (! in_array($norm, $existingPaths, true) && ! $this->isForbiddenPath($norm)) {
                            $entries[] = [
                                'source_type' => 'programme_card',
                                'source_id' => $card->id,
                                'path' => $norm,
                                'title' => $card->title,
                                'priority' => 0.8,
                                'changefreq' => 'weekly',
                                'last_modified_at' => $card->updated_at ?? $now,
                            ];
                            $existingPaths[] = $norm;
                        }
                    }
                }
            }
        }

        if ($settings->include_blogs && Schema::hasTable('blogs')) {
            $blogSetting = Schema::hasTable('blog_settings') ? BlogSetting::first() : null;
            $blogsSlug = $blogSetting?->slug ?: 'blogs';
            $latestBlogUpdate = Blog::where('is_active', true)->max('updated_at');

            $entries[] = [
                'source_type' => 'static',
                'source_id' => 7,
                'path' => '/'.$blogsSlug,
                'title' => 'Blogs',
                'priority' => 0.8,
                'changefreq' => 'daily',
                'last_modified_at' => $this->maxCarbon($blogSetting?->updated_at, $latestBlogUpdate) ?? $now,
            ];

            foreach (Blog::where('is_active', true)->get() as $blog) {
                $entries[] = [
                    'source_type' => 'blog',
                    'source_id' => $blog->id,
                    'path' => '/'.$blogsSlug.'/'.$blog->slug,
                    'title' => $blog->title,
                    'priority' => 0.8,
                    'changefreq' => 'weekly',
                    'last_modified_at' => $blog->updated_at ?? $blog->published_at ?? $now,
                ];
            }
        }

        if ($settings->include_directors && Schema::hasTable('about_directors')) {
            foreach (AboutDirector::where('is_active', true)->whereNotNull('slug')->get() as $director) {
                if (trim((string) $director->slug) === '') {
                    continue;
                }
                $entries[] = [
                    'source_type' => 'director',
                    'source_id' => $director->id,
                    'path' => '/'.$director->slug,
                    'title' => $director->name.' – '.$director->role,
                    'priority' => 0.6,
                    'changefreq' => 'monthly',
                    'last_modified_at' => $director->updated_at ?? $now,
                ];
            }
        }

        return $entries;
    }

    public function normalizePath(string $path): string
    {
        $trimmed = trim($path);
        if ($trimmed === '' || $trimmed === '/') {
            return '/';
        }

        return '/'.ltrim($trimmed, '/');
    }

    public function isForbiddenPath(string $path): bool
    {
        $lower = strtolower($this->normalizePath($path));

        foreach (['/admin', '/login', '/logout', '/enquiries', '/up', '/robots.txt', '/sitemap'] as $prefix) {
            if ($lower === $prefix || str_starts_with($lower, $prefix.'/')) {
                return true;
            }
        }

        return false;
    }

    private function maxCarbon($a, $b): ?Carbon
    {
        $ca = $a ? Carbon::parse($a) : null;
        $cb = $b ? Carbon::parse($b) : null;
        if (! $ca) {
            return $cb;
        }
        if (! $cb) {
            return $ca;
        }

        return $ca->greaterThan($cb) ? $ca : $cb;
    }

    private function renderUrlSet(Collection $urls): string
    {
        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($urls as $url) {
            $loc = htmlspecialchars($url->resolvedUrl(), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $lastmod = ($url->last_modified_at ?? $url->updated_at ?? now())->toAtomString();
            $changefreq = htmlspecialchars($url->changefreq ?: 'weekly', ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $priority = number_format((float) $url->priority, 1, '.', '');

            $xml[] = '  <url>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            $xml[] = "    <changefreq>{$changefreq}</changefreq>";
            $xml[] = "    <priority>{$priority}</priority>";
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml);
    }

    private function renderSitemapIndex(int $chunks): string
    {
        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        $lastmod = now()->toAtomString();

        for ($i = 1; $i <= $chunks; $i++) {
            $loc = htmlspecialchars(url("/sitemap-{$i}.xml"), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $xml[] = '  <sitemap>';
            $xml[] = "    <loc>{$loc}</loc>";
            $xml[] = "    <lastmod>{$lastmod}</lastmod>";
            $xml[] = '  </sitemap>';
        }

        $xml[] = '</sitemapindex>';

        return implode("\n", $xml);
    }
}
