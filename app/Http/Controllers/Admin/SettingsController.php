<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'why-us',
        'gallery',
        'blogs',
        'landing',
        'enquiries',
        'admin',
        'up',
    ];

    public function edit(): View
    {
        $settings = SiteSetting::allAsArray();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        if ($request->has('contact_slug')) {
            $request->merge([
                'contact_slug' => Str::slug((string) $request->input('contact_slug')) ?: 'contact',
            ]);
        }

        $data = $request->validate([
            'stat1_value' => ['required', 'string', 'max:40'],
            'stat1_label' => ['required', 'string', 'max:60'],
            'stat2_value' => ['required', 'string', 'max:40'],
            'stat2_label' => ['required', 'string', 'max:60'],
            'stat3_value' => ['required', 'string', 'max:40'],
            'stat3_label' => ['required', 'string', 'max:60'],
            'home_meta_title' => ['required', 'string', 'max:255'],
            'home_meta_description' => ['required', 'string', 'max:500'],
            'home_meta_keywords' => ['nullable', 'string', 'max:500'],

            'site_logo_file' => ['nullable', 'image', 'max:4096'],
            'site_favicon_file' => ['nullable', 'mimes:png,jpg,jpeg,webp,ico,svg', 'max:2048'],

            'contact_address' => ['sometimes', 'required', 'string', 'max:1000'],
            'contact_phone_1' => ['sometimes', 'required', 'string', 'max:40'],
            'contact_phone_2' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['sometimes', 'required', 'email', 'max:150'],
            'contact_hours' => ['sometimes', 'required', 'string', 'max:150'],
            'contact_map_url' => ['sometimes', 'required', 'string', 'max:1000'],

            'contact_slug' => ['sometimes', 'required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'contact_meta_title' => ['sometimes', 'required', 'string', 'max:255'],
            'contact_meta_description' => ['sometimes', 'required', 'string', 'max:500'],
            'contact_meta_keywords' => ['nullable', 'string', 'max:500'],
            'contact_eyebrow' => ['sometimes', 'required', 'string', 'max:100'],
            'contact_title' => ['sometimes', 'required', 'string', 'max:255'],
            'contact_subtitle' => ['sometimes', 'required', 'string', 'max:500'],
        ]);

        unset($data['site_logo_file'], $data['site_favicon_file']);

        $current = SiteSetting::allAsArray();
        if ($request->hasFile('site_logo_file')) {
            $data['site_logo'] = $this->storeUploadedBranding(
                $request->file('site_logo_file'),
                $current['site_logo'] ?? null,
                'logo'
            );
        }
        if ($request->hasFile('site_favicon_file')) {
            $data['site_favicon'] = $this->storeUploadedBranding(
                $request->file('site_favicon_file'),
                $current['site_favicon'] ?? null,
                'favicon'
            );
        }

        SiteSetting::setMany($data);

        $redirectParams = $request->filled('active_tab')
            ? ['tab' => $request->input('active_tab')]
            : [];

        return redirect()
            ->route('admin.settings.edit', $redirectParams)
            ->with('status', 'Site settings updated successfully.');
    }

    private function storeUploadedBranding(UploadedFile $file, ?string $oldPath, string $prefix): string
    {
        $dir = public_path('uploads/settings');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if ($oldPath && Str::startsWith($oldPath, 'uploads/settings/')) {
            $oldFull = public_path($oldPath);
            if (File::exists($oldFull)) {
                File::delete($oldFull);
            }
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'site-'.$prefix.'-'.time().'-'.Str::random(5).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/settings/'.$filename;
    }
}
