<?php

namespace App\Services;

use App\Models\RobotsTxtSetting;
use App\Models\SeoActivityLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class RobotsTxtService
{
    public const CACHE_KEY = 'seo.robots.txt';

    public function defaultRules(): array
    {
        return [
            ['directive' => 'Disallow', 'path' => '/admin', 'enabled' => true],
            ['directive' => 'Disallow', 'path' => '/admin/', 'enabled' => true],
            ['directive' => 'Allow', 'path' => '/', 'enabled' => true],
        ];
    }

    public function defaultContent(): string
    {
        $sitemapUrl = rtrim((string) url('/'), '/').'/sitemap.xml';

        return implode("\n", [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Allow: /',
            '',
            'Sitemap: '.$sitemapUrl,
        ])."\n";
    }

    public function getSetting(): RobotsTxtSetting
    {
        return RobotsTxtSetting::firstOrCreate([], [
            'content' => $this->defaultContent(),
            'rules' => $this->defaultRules(),
            'include_sitemap' => true,
            'is_active' => true,
            'previous_versions' => [],
            'published_at' => now(),
        ]);
    }

    public function getContent(): string
    {
        return Cache::remember(self::CACHE_KEY, now()->addHours(24), function () {
            $setting = $this->getSetting();

            return $setting->content ?: $this->defaultContent();
        });
    }

    public function validateContent(string $content): void
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($content)) ?: [];
        if (empty($lines) || trim($content) === '') {
            throw ValidationException::withMessages([
                'content' => 'Robots.txt content cannot be empty.',
            ]);
        }

        $currentAgent = null;
        $hasWildcardDisallowAll = false;
        $hasWildcardAllowRoot = false;

        foreach ($lines as $index => $rawLine) {
            $line = trim($rawLine);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            if (! preg_match('/^(user-agent|allow|disallow|sitemap|crawl-delay|host)\s*:/i', $line)) {
                throw ValidationException::withMessages([
                    'content' => 'Invalid robots.txt directive on line '.($index + 1).': '.$line,
                ]);
            }

            if (preg_match('/^user-agent\s*:\s*(.+)$/i', $line, $m)) {
                $currentAgent = trim($m[1]);
                continue;
            }

            if ($currentAgent === '*' && preg_match('/^disallow\s*:\s*\/\s*$/i', $line)) {
                $hasWildcardDisallowAll = true;
            }

            if ($currentAgent === '*' && preg_match('/^allow\s*:\s*\/\s*$/i', $line)) {
                $hasWildcardAllowRoot = true;
            }
        }

        if ($hasWildcardDisallowAll && ! $hasWildcardAllowRoot) {
            throw ValidationException::withMessages([
                'content' => 'Safety check: "Disallow: /" under "User-agent: *" would block the entire public website from search engines.',
            ]);
        }
    }

    public function saveContent(string $content, ?array $rules = null, bool $includeSitemap = true, bool $writePhysicalFile = true): RobotsTxtSetting
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim($content))."\n";

        if ($includeSitemap && ! preg_match('/^sitemap\s*:/im', $normalized)) {
            $sitemapUrl = rtrim((string) url('/'), '/').'/sitemap.xml';
            $normalized .= "\nSitemap: ".$sitemapUrl."\n";
        }

        $this->validateContent($normalized);

        $setting = $this->getSetting();
        $history = $setting->previous_versions ?? [];
        if (trim((string) $setting->content) !== '') {
            array_unshift($history, [
                'content' => $setting->content,
                'saved_at' => now()->toDateTimeString(),
                'saved_by' => auth()->user()?->name ?? 'System',
            ]);
            $history = array_slice($history, 0, 10);
        }

        $setting->update([
            'content' => $normalized,
            'rules' => $rules ?? $setting->rules,
            'include_sitemap' => $includeSitemap,
            'previous_versions' => $history,
            'published_at' => now(),
        ]);

        Cache::forget(self::CACHE_KEY);

        if ($writePhysicalFile) {
            $this->publishPhysicalFile($normalized);
        }

        SeoActivityLog::record('robots_updated', 'Robots.txt configuration updated and published.');

        return $setting->fresh();
    }

    public function restoreDefault(): RobotsTxtSetting
    {
        $setting = $this->saveContent(
            $this->defaultContent(),
            $this->defaultRules(),
            true,
            true
        );

        SeoActivityLog::record('robots_restored', 'Robots.txt restored to default configuration.');

        return $setting;
    }

    public function publishPhysicalFile(string $content): void
    {
        $path = public_path('robots.txt');
        File::put($path, $content);
        @chmod($path, 0644);
    }
}
