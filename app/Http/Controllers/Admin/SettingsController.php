<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

        SiteSetting::setMany($data);

        $redirectParams = $request->filled('active_tab')
            ? ['tab' => $request->input('active_tab')]
            : [];

        return redirect()
            ->route('admin.settings.edit', $redirectParams)
            ->with('status', 'Site settings updated successfully.');
    }
}
