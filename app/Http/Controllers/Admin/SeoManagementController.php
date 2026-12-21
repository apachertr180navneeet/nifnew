<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoActivityLog;
use App\Models\SeoUrl;
use App\Services\LlmsTxtService;
use App\Services\RobotsTxtService;
use App\Services\SeoSitemapService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoManagementController extends Controller
{
    public function dashboard(SeoSitemapService $sitemapService, RobotsTxtService $robotsService, LlmsTxtService $llmsService): View
    {
        $settings = $sitemapService->getSettings();
        if (SeoUrl::count() === 0) {
            $sitemapService->syncUrls(false);
            $settings->refresh();
        }

        $totalDiscovered = SeoUrl::count();
        $sitemapUrls = $sitemapService->eligibleUrls($settings)->count();
        $indexEligible = SeoUrl::where('is_indexable', true)->count();
        $excludedUrls = max(0, $totalDiscovered - $sitemapUrls);

        $robotsSetting = $robotsService->getSetting();
        $llmsSetting = $llmsService->getSetting();
        $recentLogs = SeoActivityLog::orderByDesc('id')->limit(12)->get();

        return view('admin.seo.dashboard', compact(
            'settings',
            'totalDiscovered',
            'sitemapUrls',
            'indexEligible',
            'excludedUrls',
            'robotsSetting',
            'llmsSetting',
            'recentLogs'
        ));
    }

    public function sitemap(SeoSitemapService $sitemapService): View
    {
        $settings = $sitemapService->getSettings();
        if (SeoUrl::count() === 0) {
            $sitemapService->syncUrls(false);
            $settings->refresh();
        }

        $xmlPreview = $sitemapService->getSitemapXml();
        $eligibleUrls = $sitemapService->eligibleUrls($settings);

        return view('admin.seo.sitemap', compact('settings', 'xmlPreview', 'eligibleUrls'));
    }

    public function regenerateSitemap(SeoSitemapService $sitemapService): RedirectResponse
    {
        $count = $sitemapService->syncUrls(true);

        return redirect()
            ->back()
            ->with('status', "Sitemap regenerated successfully ({$count} eligible URLs).");
    }

    public function robots(RobotsTxtService $robotsService): View
    {
        $robots = $robotsService->getSetting();
        $defaultContent = $robotsService->defaultContent();

        return view('admin.seo.robots', compact('robots', 'defaultContent'));
    }

    public function updateRobots(Request $request, RobotsTxtService $robotsService): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:20000'],
            'rule_directives' => ['nullable', 'array'],
            'rule_paths' => ['nullable', 'array'],
            'rule_enabled' => ['nullable', 'array'],
        ]);

        $rules = [];
        $directives = $request->input('rule_directives', []);
        $paths = $request->input('rule_paths', []);
        $enabledMap = $request->input('rule_enabled', []);

        foreach ($directives as $i => $dir) {
            $path = trim((string) ($paths[$i] ?? ''));
            if ($path !== '') {
                $rules[] = [
                    'directive' => in_array($dir, ['Allow', 'Disallow'], true) ? $dir : 'Disallow',
                    'path' => $path,
                    'enabled' => isset($enabledMap[$i]) && (bool) $enabledMap[$i],
                ];
            }
        }

        $robotsService->saveContent(
            $data['content'],
            ! empty($rules) ? $rules : null,
            $request->boolean('include_sitemap', true),
            true
        );

        return redirect()
            ->route('admin.seo.robots')
            ->with('status', 'Robots.txt saved and published to /robots.txt.');
    }

    public function restoreRobots(RobotsTxtService $robotsService): RedirectResponse
    {
        $robotsService->restoreDefault();

        return redirect()
            ->route('admin.seo.robots')
            ->with('status', 'Robots.txt restored to default configuration.');
    }

    public function restoreRobotsVersion(Request $request, RobotsTxtService $robotsService): RedirectResponse
    {
        $index = (int) $request->input('version_index', -1);
        $setting = $robotsService->getSetting();
        $versions = $setting->previous_versions ?? [];

        if (! isset($versions[$index]['content'])) {
            return redirect()->route('admin.seo.robots')->withErrors(['content' => 'Selected backup version not found.']);
        }

        $robotsService->saveContent((string) $versions[$index]['content'], $setting->rules, $setting->include_sitemap, true);

        return redirect()
            ->route('admin.seo.robots')
            ->with('status', 'Previous robots.txt backup restored.');
    }

    public function llms(LlmsTxtService $llmsService): View
    {
        $llms = $llmsService->getSetting();

        return view('admin.seo.llms', compact('llms'));
    }

    public function updateLlms(Request $request, LlmsTxtService $llmsService): RedirectResponse
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:50000'],
        ]);

        $llmsService->saveContent(
            $data['content'],
            $request->boolean('is_active'),
            true
        );

        return redirect()
            ->route('admin.seo.llms')
            ->with('status', 'LLMs.txt saved and published to /llms.txt.');
    }

    public function restoreLlms(LlmsTxtService $llmsService): RedirectResponse
    {
        $llmsService->restoreDefault();

        return redirect()
            ->route('admin.seo.llms')
            ->with('status', 'LLMs.txt restored to default content.');
    }

    public function restoreLlmsVersion(Request $request, LlmsTxtService $llmsService): RedirectResponse
    {
        $index = (int) $request->input('version_index', -1);
        $setting = $llmsService->getSetting();
        $versions = $setting->previous_versions ?? [];

        if (! isset($versions[$index]['content'])) {
            return redirect()->route('admin.seo.llms')->withErrors(['content' => 'Selected backup version not found.']);
        }

        $llmsService->saveContent((string) $versions[$index]['content'], $setting->is_active, true);

        return redirect()
            ->route('admin.seo.llms')
            ->with('status', 'Previous llms.txt backup restored.');
    }

    public function urls(Request $request, SeoSitemapService $sitemapService): View
    {
        $settings = $sitemapService->getSettings();
        if (SeoUrl::count() === 0) {
            $sitemapService->syncUrls(false);
        }

        $q = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', 'all'));
        $status = trim((string) $request->query('status', 'all'));

        $urls = SeoUrl::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('path', 'like', '%'.$q.'%')
                        ->orWhere('title', 'like', '%'.$q.'%')
                        ->orWhere('canonical_url', 'like', '%'.$q.'%');
                });
            })
            ->when($type !== 'all' && $type !== '', fn ($query) => $query->where('source_type', $type))
            ->when($status === 'included', fn ($query) => $query->where('include_in_sitemap', true)->where('is_indexable', true))
            ->when($status === 'excluded', fn ($query) => $query->where('include_in_sitemap', false))
            ->when($status === 'noindex', fn ($query) => $query->where('is_indexable', false))
            ->orderByDesc('priority')
            ->orderBy('path')
            ->get();

        $excludedPaths = array_map(fn ($p) => $sitemapService->normalizePath((string) $p), $settings->excluded_paths ?? []);

        return view('admin.seo.urls', compact('urls', 'q', 'type', 'status', 'excludedPaths'));
    }

    public function storeUrl(Request $request, SeoSitemapService $sitemapService): RedirectResponse
    {
        $rawPath = $sitemapService->normalizePath((string) $request->input('path'));
        $request->merge(['path' => $rawPath]);

        $data = $request->validate([
            'path' => ['required', 'string', 'max:255', Rule::unique('seo_urls', 'path')],
            'title' => ['nullable', 'string', 'max:255'],
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'priority' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'changefreq' => ['required', Rule::in(['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'])],
        ]);

        if ($sitemapService->isForbiddenPath($data['path'])) {
            return redirect()->back()->withErrors(['path' => 'Admin, login, and system paths cannot be added to the public sitemap.']);
        }

        SeoUrl::create([
            'source_type' => 'custom',
            'path' => $data['path'],
            'title' => $data['title'] ?: $data['path'],
            'canonical_url' => $data['canonical_url'] ?? null,
            'priority' => $data['priority'],
            'changefreq' => $data['changefreq'],
            'include_in_sitemap' => $request->boolean('include_in_sitemap', true),
            'is_indexable' => $request->boolean('is_indexable', true),
            'last_modified_at' => now(),
            'is_custom' => true,
        ]);

        $sitemapService->invalidateCache();
        SeoActivityLog::record('url_created', "Custom URL {$data['path']} added to SEO Manager.");

        return redirect()
            ->route('admin.seo.urls')
            ->with('status', "Custom URL {$data['path']} added.");
    }

    public function updateUrl(Request $request, SeoUrl $seoUrl, SeoSitemapService $sitemapService): RedirectResponse
    {
        $data = $request->validate([
            'canonical_url' => ['nullable', 'url', 'max:500'],
            'priority' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'changefreq' => ['required', Rule::in(['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'])],
        ]);

        $seoUrl->update([
            'canonical_url' => $data['canonical_url'] ?? null,
            'priority' => $data['priority'],
            'changefreq' => $data['changefreq'],
            'include_in_sitemap' => $request->boolean('include_in_sitemap'),
            'is_indexable' => $request->boolean('is_indexable'),
        ]);

        $sitemapService->invalidateCache();
        $sitemapService->getSettings()->update([
            'last_generated_at' => now(),
            'last_generated_count' => $sitemapService->eligibleUrls()->count(),
        ]);

        SeoActivityLog::record('url_updated', "Updated SEO configuration for {$seoUrl->path}.", [
            'include_in_sitemap' => $seoUrl->include_in_sitemap,
            'is_indexable' => $seoUrl->is_indexable,
            'canonical_url' => $seoUrl->canonical_url,
            'priority' => $seoUrl->priority,
        ]);

        return redirect()
            ->back()
            ->with('status', "SEO settings updated for {$seoUrl->path}.");
    }

    public function destroyUrl(SeoUrl $seoUrl, SeoSitemapService $sitemapService): RedirectResponse
    {
        $path = $seoUrl->path;
        $seoUrl->delete();
        $sitemapService->invalidateCache();

        SeoActivityLog::record('url_deleted', "Removed URL {$path} from SEO Manager.");

        return redirect()
            ->route('admin.seo.urls')
            ->with('status', "URL {$path} removed.");
    }

    public function settings(SeoSitemapService $sitemapService): View
    {
        $settings = $sitemapService->getSettings();
        $excludedText = implode("\n", $settings->excluded_paths ?? []);

        return view('admin.seo.settings', compact('settings', 'excludedText'));
    }

    public function updateSettings(Request $request, SeoSitemapService $sitemapService): RedirectResponse
    {
        $data = $request->validate([
            'default_changefreq' => ['required', Rule::in(['always', 'hourly', 'daily', 'weekly', 'monthly', 'yearly', 'never'])],
            'default_priority' => ['required', 'numeric', 'min:0.1', 'max:1.0'],
            'excluded_paths_text' => ['nullable', 'string', 'max:4000'],
        ]);

        $excludedPaths = array_values(array_unique(array_filter(array_map(
            fn ($line) => $sitemapService->normalizePath((string) $line),
            preg_split('/\r\n|\r|\n/', (string) ($data['excluded_paths_text'] ?? '')) ?: []
        ), fn ($path) => $path !== '/')));

        $settings = $sitemapService->getSettings();
        $settings->update([
            'sitemap_enabled' => $request->boolean('sitemap_enabled'),
            'auto_refresh' => $request->boolean('auto_refresh'),
            'default_changefreq' => $data['default_changefreq'],
            'default_priority' => $data['default_priority'],
            'include_static_pages' => $request->boolean('include_static_pages'),
            'include_programmes' => $request->boolean('include_programmes'),
            'include_blogs' => $request->boolean('include_blogs'),
            'include_directors' => $request->boolean('include_directors'),
            'excluded_paths' => $excludedPaths,
        ]);

        $count = $sitemapService->syncUrls(false);
        SeoActivityLog::record('seo_settings_updated', "Global SEO & Sitemap settings updated ({$count} eligible URLs).");

        return redirect()
            ->route('admin.seo.settings')
            ->with('status', 'SEO settings updated and sitemap refreshed.');
    }
}
