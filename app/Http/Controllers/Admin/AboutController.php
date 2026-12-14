<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutContent;
use App\Models\AboutDirector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AboutController extends Controller
{
    private const RESERVED_SLUGS = [
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'why-us',
        'gallery',
        'blogs',
        'contact',
        'landing',
        'admin',
        'up',
    ];

    public function edit(): View
    {
        $about = AboutContent::first();
        $directors = AboutDirector::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.about.edit', compact('about', 'directors'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'about',
        ]);

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],

            'home_eyebrow' => ['required', 'string', 'max:255'],
            'home_title' => ['required', 'string', 'max:255'],
            'home_lead' => ['required', 'string', 'max:1000'],
            'home_caption' => ['required', 'string', 'max:255'],
            'home_item1_title' => ['required', 'string', 'max:150'],
            'home_item1_desc' => ['required', 'string', 'max:255'],
            'home_item2_title' => ['required', 'string', 'max:150'],
            'home_item2_desc' => ['required', 'string', 'max:255'],
            'home_item3_title' => ['required', 'string', 'max:150'],
            'home_item3_desc' => ['required', 'string', 'max:255'],
            'home_item4_title' => ['required', 'string', 'max:150'],
            'home_item4_desc' => ['required', 'string', 'max:255'],
            'home_cta_text' => ['required', 'string', 'max:100'],

            'page_eyebrow' => ['required', 'string', 'max:100'],
            'page_title' => ['required', 'string', 'max:255'],
            'page_subtitle' => ['required', 'string', 'max:255'],
            'page_description' => ['required', 'string', 'max:1500'],
            'page_cta_text' => ['required', 'string', 'max:100'],
            'page_cta_url' => ['required', 'string', 'max:255'],

            'journey_title' => ['required', 'string', 'max:150'],
            'journey_subtitle' => ['required', 'string', 'max:255'],
            'journey_years' => ['nullable', 'array'],
            'journey_texts' => ['nullable', 'array'],

            'mv_title' => ['required', 'string', 'max:150'],
            'mission_title' => ['required', 'string', 'max:100'],
            'mission_text' => ['required', 'string', 'max:1000'],
            'vision_title' => ['required', 'string', 'max:100'],
            'vision_text' => ['required', 'string', 'max:1000'],

            'diversity_title' => ['required', 'string', 'max:150'],
            'diversity_text' => ['required', 'string', 'max:1000'],

            'collab_title' => ['required', 'string', 'max:255'],
            'collab_points_text' => ['nullable', 'string', 'max:2500'],

            'home_award_image_file' => ['nullable', 'image', 'max:4096'],
            'home_gov_image_file' => ['nullable', 'image', 'max:4096'],
            'page_hero_image_file' => ['nullable', 'image', 'max:4096'],
            'mv_image_file' => ['nullable', 'image', 'max:4096'],
            'diversity_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $about = AboutContent::first();

        $journeyItems = [];
        $years = $request->input('journey_years', []);
        $texts = $request->input('journey_texts', []);
        foreach ($years as $i => $year) {
            $y = trim((string) $year);
            $t = trim((string) ($texts[$i] ?? ''));
            if ($y !== '' && $t !== '') {
                $journeyItems[] = ['year' => $y, 'text' => $t];
            }
        }

        $collabPoints = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $request->input('collab_points_text', ''))),
            fn (string $line) => $line !== ''
        ));

        $payload = collect($data)->except([
            'journey_years',
            'journey_texts',
            'collab_points_text',
            'home_award_image_file',
            'home_gov_image_file',
            'page_hero_image_file',
            'mv_image_file',
            'diversity_image_file',
        ])->toArray();

        $payload['journey_items'] = $journeyItems;
        $payload['collab_points'] = $collabPoints;

        $imageMap = [
            'home_award_image_file' => 'home_award_image',
            'home_gov_image_file' => 'home_gov_image',
            'page_hero_image_file' => 'page_hero_image',
            'mv_image_file' => 'mv_image',
            'diversity_image_file' => 'diversity_image',
        ];

        foreach ($imageMap as $input => $column) {
            if ($request->hasFile($input)) {
                $this->deleteUploadedImage($about?->{$column});
                $payload[$column] = $this->uploadImage($request->file($input));
            }
        }

        if ($about) {
            $about->update($payload);
        } else {
            AboutContent::create($payload);
        }

        return redirect()->route('admin.about.edit')->with('status', 'About page, Home section & SEO settings updated successfully.');
    }

    public function createDirector(): View
    {
        $nextOrder = (AboutDirector::max('sort_order') ?? 0) + 1;

        return view('admin.about.director-form', [
            'director' => null,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function storeDirector(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('about_directors', 'slug'), Rule::notIn(self::RESERVED_SLUGS)],
            'role' => ['required', 'string', 'max:100'],
            'bio' => ['required', 'string', 'max:1000'],
            'full_message' => ['nullable', 'string'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
        ]);

        AboutDirector::create([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'role' => $data['role'],
            'bio' => $data['bio'],
            'full_message' => $data['full_message'] ?? null,
            'image_path' => $this->uploadImage($request->file('image')),
            'sort_order' => $data['sort_order'] ?? (AboutDirector::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
            'meta_title' => ($data['meta_title'] ?? null) ?: $data['name'].' – '.$data['role'].' | NIF Global Ghatkopar',
            'meta_description' => ($data['meta_description'] ?? null) ?: Str::limit($data['bio'], 155, ''),
            'meta_keywords' => $data['meta_keywords'] ?? '',
        ]);

        return redirect()->route('admin.about.edit')->with('status', 'Director added successfully.');
    }

    public function editDirector(AboutDirector $director): View
    {
        return view('admin.about.director-form', [
            'director' => $director,
            'nextOrder' => $director->sort_order,
        ]);
    }

    public function updateDirector(Request $request, AboutDirector $director): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('name'))),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:160', Rule::unique('about_directors', 'slug')->ignore($director->id), Rule::notIn(self::RESERVED_SLUGS)],
            'role' => ['required', 'string', 'max:100'],
            'bio' => ['required', 'string', 'max:1000'],
            'full_message' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
        ]);

        $imagePath = $director->image_path;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($director->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $director->update([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'role' => $data['role'],
            'bio' => $data['bio'],
            'full_message' => $data['full_message'] ?? $director->full_message,
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? $director->sort_order,
            'is_active' => $request->boolean('is_active'),
            'meta_title' => ($data['meta_title'] ?? null) ?: $data['name'].' – '.$data['role'].' | NIF Global Ghatkopar',
            'meta_description' => ($data['meta_description'] ?? null) ?: Str::limit($data['bio'], 155, ''),
            'meta_keywords' => $data['meta_keywords'] ?? '',
        ]);

        return redirect()->route('admin.about.edit')->with('status', 'Director updated successfully.');
    }

    public function destroyDirector(AboutDirector $director): RedirectResponse
    {
        $this->deleteUploadedImage($director->image_path);
        $director->delete();

        return redirect()->route('admin.about.edit')->with('status', 'Director deleted successfully.');
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/about');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/about/'.$filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/about/')) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
