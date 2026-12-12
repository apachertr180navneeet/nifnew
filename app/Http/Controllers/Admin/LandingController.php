<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LandingController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'why-us',
        'gallery',
        'blogs',
        'contact',
        'enquiries',
        'admin',
        'up',
    ];

    public function edit(): View
    {
        $landing = LandingSetting::first();

        return view('admin.landing.edit', compact('landing'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'landing',
        ]);

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],

            'call_number' => ['required', 'string', 'max:40'],
            'hero_eyebrow' => ['required', 'string', 'max:120'],
            'hero_title' => ['required', 'string', 'max:255'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'hero_btn_text' => ['required', 'string', 'max:100'],
            'hero_btn_url' => ['required', 'string', 'max:255'],
            'form_title' => ['required', 'string', 'max:100'],
            'hero_image_file' => ['nullable', 'image', 'max:5120'],

            'exposure_tagline' => ['required', 'string', 'max:255'],
            'exposure_lines' => ['nullable', 'string', 'max:1000'],
            'partners_heading' => ['required', 'string', 'max:255'],
            'partner_titles' => ['nullable', 'array'],
            'partner_subtitles' => ['nullable', 'array'],
            'highlights_lines' => ['nullable', 'string', 'max:2000'],

            'programmes_heading' => ['required', 'string', 'max:255'],
            'programmes_subtitle' => ['required', 'string', 'max:500'],
            'prog_titles' => ['nullable', 'array'],
            'prog_durations' => ['nullable', 'array'],
            'prog_urls' => ['nullable', 'array'],

            'mentors_eyebrow' => ['required', 'string', 'max:100'],
            'mentors_heading' => ['required', 'string', 'max:255'],
            'mentors_subtitle' => ['required', 'string', 'max:500'],
            'mentor_names' => ['nullable', 'array'],
            'mentor_roles' => ['nullable', 'array'],
            'mentor_images' => ['nullable', 'array'],
            'mentor_files' => ['nullable', 'array'],
            'mentor_files.*' => ['nullable', 'image', 'max:4096'],
        ]);

        $landing = LandingSetting::first();
        $heroImage = $landing?->hero_image ?? 'images/why-choose/wu-hero-studio.jpg';
        if ($request->hasFile('hero_image_file')) {
            $heroImage = $this->storeUploadedImage($request->file('hero_image_file'), $heroImage, 'hero');
        }

        $exposureItems = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($data['exposure_lines'] ?? '')) ?: []),
            fn ($line) => $line !== ''
        ));

        $partnersItems = [];
        foreach ($request->input('partner_titles', []) as $i => $t) {
            $title = trim((string) $t);
            $subtitle = trim((string) ($request->input('partner_subtitles')[$i] ?? ''));
            if ($title !== '') {
                $partnersItems[] = ['title' => $title, 'subtitle' => $subtitle];
            }
        }

        $highlightsItems = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($data['highlights_lines'] ?? '')) ?: []),
            fn ($line) => $line !== ''
        ));

        $programmesItems = [];
        foreach ($request->input('prog_titles', []) as $i => $t) {
            $title = trim((string) $t);
            $duration = trim((string) ($request->input('prog_durations')[$i] ?? ''));
            $url = trim((string) ($request->input('prog_urls')[$i] ?? '/programmes')) ?: '/programmes';
            if ($title !== '') {
                $programmesItems[] = ['title' => $title, 'duration' => $duration, 'url' => $url];
            }
        }

        $mentorsItems = [];
        $mentorFiles = $request->file('mentor_files', []);
        foreach ($request->input('mentor_names', []) as $i => $n) {
            $name = trim((string) $n);
            $role = trim((string) ($request->input('mentor_roles')[$i] ?? ''));
            $img = trim((string) ($request->input('mentor_images')[$i] ?? ''));
            if (isset($mentorFiles[$i]) && $mentorFiles[$i] instanceof UploadedFile) {
                $img = $this->storeUploadedImage($mentorFiles[$i], $img, 'mentor-'.$i);
            }
            if ($name !== '' && $img !== '') {
                $mentorsItems[] = ['name' => $name, 'role' => $role, 'image' => $img];
            }
        }

        $payload = [
            'slug' => $data['slug'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'meta_keywords' => $data['meta_keywords'] ?? '',
            'call_number' => $data['call_number'],
            'hero_eyebrow' => $data['hero_eyebrow'],
            'hero_title' => $data['hero_title'],
            'hero_subtitle' => $data['hero_subtitle'],
            'hero_btn_text' => $data['hero_btn_text'],
            'hero_btn_url' => $data['hero_btn_url'],
            'hero_image' => $heroImage,
            'form_title' => $data['form_title'],
            'popup_enabled' => $request->boolean('popup_enabled'),
            'exposure_tagline' => $data['exposure_tagline'],
            'exposure_items' => $exposureItems,
            'partners_heading' => $data['partners_heading'],
            'partners_items' => $partnersItems,
            'highlights_items' => $highlightsItems,
            'programmes_heading' => $data['programmes_heading'],
            'programmes_subtitle' => $data['programmes_subtitle'],
            'programmes_items' => $programmesItems,
            'mentors_eyebrow' => $data['mentors_eyebrow'],
            'mentors_heading' => $data['mentors_heading'],
            'mentors_subtitle' => $data['mentors_subtitle'],
            'mentors_items' => $mentorsItems,
        ];

        if ($landing) {
            $landing->update($payload);
        } else {
            LandingSetting::create($payload);
        }

        return redirect()
            ->route('admin.landing.edit', ['tab' => $request->input('active_tab', 'hero')])
            ->with('status', 'Landing page settings updated successfully.');
    }

    private function storeUploadedImage(UploadedFile $file, ?string $oldPath, string $prefix): string
    {
        $dir = public_path('uploads/landing');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        if ($oldPath && Str::startsWith($oldPath, 'uploads/landing/')) {
            $oldFull = public_path($oldPath);
            if (File::exists($oldFull)) {
                File::delete($oldFull);
            }
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'landing-'.$prefix.'-'.time().'-'.Str::random(5).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/landing/'.$filename;
    }
}
