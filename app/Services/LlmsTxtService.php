<?php

namespace App\Services;

use App\Models\LlmsTxtSetting;
use App\Models\SeoActivityLog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\ValidationException;

class LlmsTxtService
{
    public const CACHE_KEY = 'seo.llms.txt';

    public function defaultContent(): string
    {
        $base = rtrim((string) url('/'), '/');

        return implode("\n", [
            '# NIF Global Ghatkopar',
            '',
            '> Premier Fashion Design, Interior Design, Beauty, and Design & Retail Management Institute in Ghatkopar West, Mumbai, Maharashtra.',
            '',
            '## Key Pages',
            "- [Home]({$base}/): Overview of programmes, celebrity mentors, placements, and admissions.",
            "- [About Us]({$base}/about): Institute journey, leadership, mission, vision, and industry collaborations.",
            "- [Programmes]({$base}/programmes): Certificate, Diploma, B.Des, B.Voc, M.Voc, and BBA programmes.",
            "- [Fashion Design]({$base}/best-fashion-design-institute-in-mumbai): Fashion Design courses, curriculum, and global runway exposure.",
            "- [Interior Design]({$base}/interior-design-institute-in-mumbai): Interior Design courses, studio training, and career scope.",
            "- [Why Us]({$base}/why-us): Campus highlights, infrastructure, and placement support.",
            "- [Gallery]({$base}/gallery): Student creations, fashion showcases, workshops, and events.",
            "- [Blogs]({$base}/blogs): The Design Journal – articles and admission guides.",
            "- [Contact Us]({$base}/contact): Campus address, phone numbers, and enquiry form.",
            '',
            '## Sitemap',
            "- [XML Sitemap]({$base}/sitemap.xml)",
        ])."\n";
    }

    public function getSetting(): LlmsTxtSetting
    {
        return LlmsTxtSetting::firstOrCreate([], [
            'content' => $this->defaultContent(),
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

    public function saveContent(string $content, bool $isActive = true, bool $writePhysicalFile = true): LlmsTxtSetting
    {
        $normalized = str_replace(["\r\n", "\r"], "\n", trim($content))."\n";
        if (trim($normalized) === '') {
            throw ValidationException::withMessages([
                'content' => 'LLMs.txt content cannot be empty.',
            ]);
        }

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
            'is_active' => $isActive,
            'previous_versions' => $history,
            'published_at' => now(),
        ]);

        Cache::forget(self::CACHE_KEY);

        if ($writePhysicalFile) {
            if ($isActive) {
                $this->publishPhysicalFile($normalized);
            } else {
                $this->removePhysicalFile();
            }
        }

        SeoActivityLog::record('llms_updated', 'LLMs.txt configuration updated and published.');

        return $setting->fresh();
    }

    public function restoreDefault(): LlmsTxtSetting
    {
        $setting = $this->saveContent($this->defaultContent(), true, true);
        SeoActivityLog::record('llms_restored', 'LLMs.txt restored to default configuration.');

        return $setting;
    }

    public function publishPhysicalFile(string $content): void
    {
        $path = public_path('llms.txt');
        File::put($path, $content);
        @chmod($path, 0644);
    }

    public function removePhysicalFile(): void
    {
        $path = public_path('llms.txt');
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
