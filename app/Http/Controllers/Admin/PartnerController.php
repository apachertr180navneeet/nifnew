<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function edit(): View
    {
        $partnerSetting = PartnerSetting::first();

        return view('admin.partners.edit', compact('partnerSetting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'exposure_tagline' => ['required', 'string', 'max:255'],
            'exposure_lines' => ['nullable', 'string', 'max:1000'],
            'partners_heading' => ['required', 'string', 'max:255'],
            'partner_titles' => ['nullable', 'array'],
            'partner_subtitles' => ['nullable', 'array'],
        ]);

        $exposureItems = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($data['exposure_lines'] ?? '')) ?: []),
            fn ($line) => $line !== ''
        ));

        $partnersItems = [];
        foreach ($request->input('partner_titles', []) as $i => $t) {
            $title = trim((string) $t);
            $subtitle = trim((string) ($request->input('partner_subtitles')[$i] ?? ''));
            if ($title !== '') {
                $partnersItems[] = [
                    'title' => $title,
                    'subtitle' => $subtitle,
                ];
            }
        }

        $payload = [
            'exposure_tagline' => $data['exposure_tagline'],
            'exposure_items' => $exposureItems,
            'partners_heading' => $data['partners_heading'],
            'partners_items' => $partnersItems,
        ];

        $partnerSetting = PartnerSetting::first();
        if ($partnerSetting) {
            $partnerSetting->update($payload);
        } else {
            PartnerSetting::create($payload);
        }

        return redirect()
            ->route('admin.partners.edit')
            ->with('status', 'Partners & Global Exposure section updated successfully.');
    }
}
