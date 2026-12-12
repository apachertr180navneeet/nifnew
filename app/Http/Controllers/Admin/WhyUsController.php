<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhyUsHighlight;
use App\Models\WhyUsSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WhyUsController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'gallery',
        'blogs',
        'contact',
        'landing',
        'admin',
        'up',
    ];

    public function edit(): View
    {
        $whyUs = WhyUsSetting::first();
        $highlights = WhyUsHighlight::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.why-us.edit', compact('whyUs', 'highlights'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'why-us',
        ]);

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],

            'home_eyebrow' => ['required', 'string', 'max:100'],
            'home_title' => ['required', 'string', 'max:255'],
            'home_lead' => ['required', 'string', 'max:1000'],
            'home_cta_text' => ['required', 'string', 'max:100'],
            'home_cta_url' => ['required', 'string', 'max:255'],
            'home_card_titles' => ['nullable', 'array'],
            'home_card_descs' => ['nullable', 'array'],

            'page_eyebrow' => ['required', 'string', 'max:100'],
            'page_title' => ['required', 'string', 'max:255'],
            'page_subtitle' => ['required', 'string', 'max:1000'],
            'page_cta_text' => ['required', 'string', 'max:100'],
            'page_cta_url' => ['required', 'string', 'max:255'],
            'highlights_heading' => ['required', 'string', 'max:150'],
            'stats_heading' => ['required', 'string', 'max:255'],
            'stat_values' => ['nullable', 'array'],
            'stat_labels' => ['nullable', 'array'],
            'faq_questions' => ['nullable', 'array'],
            'faq_answers' => ['nullable', 'array'],

            'page_hero_image_file' => ['nullable', 'image', 'max:4096'],
            'stats_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $whyUs = WhyUsSetting::first();

        $homeCards = [];
        $cardTitles = $request->input('home_card_titles', []);
        $cardDescs = $request->input('home_card_descs', []);
        foreach ($cardTitles as $i => $t) {
            $title = trim((string) $t);
            $desc = trim((string) ($cardDescs[$i] ?? ''));
            if ($title !== '' && $desc !== '') {
                $homeCards[] = ['title' => $title, 'desc' => $desc];
            }
        }

        $statsItems = [];
        $statValues = $request->input('stat_values', []);
        $statLabels = $request->input('stat_labels', []);
        foreach ($statValues as $i => $v) {
            $val = trim((string) $v);
            $lbl = trim((string) ($statLabels[$i] ?? ''));
            if ($val !== '' && $lbl !== '') {
                $statsItems[] = ['value' => $val, 'label' => $lbl];
            }
        }

        $faqs = [];
        $qs = $request->input('faq_questions', []);
        $as = $request->input('faq_answers', []);
        foreach ($qs as $i => $q) {
            $question = trim((string) $q);
            $answer = trim((string) ($as[$i] ?? ''));
            if ($question !== '' && $answer !== '') {
                $faqs[] = ['q' => $question, 'a' => $answer];
            }
        }

        $payload = collect($data)->except([
            'home_card_titles',
            'home_card_descs',
            'stat_values',
            'stat_labels',
            'faq_questions',
            'faq_answers',
            'page_hero_image_file',
            'stats_image_file',
        ])->toArray();

        $payload['home_cards'] = $homeCards;
        $payload['stats_items'] = $statsItems;
        $payload['faqs'] = $faqs;

        if ($request->hasFile('page_hero_image_file')) {
            $this->deleteUploadedImage($whyUs?->page_hero_image);
            $payload['page_hero_image'] = $this->uploadImage($request->file('page_hero_image_file'));
        }

        if ($request->hasFile('stats_image_file')) {
            $this->deleteUploadedImage($whyUs?->stats_image);
            $payload['stats_image'] = $this->uploadImage($request->file('stats_image_file'));
        }

        if ($whyUs) {
            $whyUs->update($payload);
        } else {
            WhyUsSetting::create($payload);
        }

        return redirect()->route('admin.why-us.edit')->with('status', 'Why Choose / Why Us settings & SEO updated successfully.');
    }

    public function createHighlight(): View
    {
        $nextOrder = (WhyUsHighlight::max('sort_order') ?? 0) + 1;

        return view('admin.why-us.highlight-form', [
            'highlight' => null,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function storeHighlight(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'icon_key' => ['required', Rule::in(['fashion', 'award', 'placement', 'location', 'infra', 'collab'])],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        WhyUsHighlight::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_key' => $data['icon_key'],
            'image_path' => $this->uploadImage($request->file('image')),
            'sort_order' => $data['sort_order'] ?? (WhyUsHighlight::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.why-us.edit')->with('status', 'Highlight card added successfully.');
    }

    public function editHighlight(WhyUsHighlight $highlight): View
    {
        return view('admin.why-us.highlight-form', [
            'highlight' => $highlight,
            'nextOrder' => $highlight->sort_order,
        ]);
    }

    public function updateHighlight(Request $request, WhyUsHighlight $highlight): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'icon_key' => ['required', Rule::in(['fashion', 'award', 'placement', 'location', 'infra', 'collab'])],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $highlight->image_path;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($highlight->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $highlight->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'icon_key' => $data['icon_key'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? $highlight->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.why-us.edit')->with('status', 'Highlight card updated successfully.');
    }

    public function destroyHighlight(WhyUsHighlight $highlight): RedirectResponse
    {
        $this->deleteUploadedImage($highlight->image_path);
        $highlight->delete();

        return redirect()->route('admin.why-us.edit')->with('status', 'Highlight card deleted successfully.');
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/why-us');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/why-us/'.$filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/why-us/')) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
