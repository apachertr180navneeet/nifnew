<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(): View
    {
        $settings = SiteSetting::allAsArray();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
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
        ]);

        SiteSetting::setMany($data);

        return redirect()->route('admin.settings.edit')->with('status', 'Site settings updated successfully.');
    }
}
