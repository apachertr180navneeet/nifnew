<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgrammeCard;
use App\Models\ProgrammeCourse;
use App\Models\ProgrammeSetting;
use App\Models\ProgrammeSpecialisation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgrammeController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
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
        $setting = ProgrammeSetting::first();
        $cards = ProgrammeCard::orderBy('sort_order')->orderBy('id')->get();
        $courses = ProgrammeCourse::orderBy('category')->orderBy('sort_order')->orderBy('id')->get();
        $specialisations = ProgrammeSpecialisation::orderBy('id')->get();

        return view('admin.programmes.edit', compact('setting', 'cards', 'courses', 'specialisations'));
    }

    public function updateSetting(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'programmes',
        ]);

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'home_eyebrow' => ['required', 'string', 'max:100'],
            'home_heading' => ['required', 'string', 'max:150'],
            'home_subtitle' => ['required', 'string', 'max:500'],
            'home_cta_text' => ['required', 'string', 'max:100'],
            'home_cta_url' => ['required', 'string', 'max:255'],
            'detail_title' => ['required', 'string', 'max:150'],
            'note_bold' => ['required', 'string', 'max:255'],
            'note_text' => ['required', 'string', 'max:255'],
            'page_breadcrumb' => ['required', 'string', 'max:100'],
            'page_heading' => ['required', 'string', 'max:255'],
            'page_subtitle' => ['required', 'string', 'max:500'],
            'page_cards_eyebrow' => ['required', 'string', 'max:100'],
            'page_cards_heading' => ['required', 'string', 'max:255'],
            'cta_heading' => ['required', 'string', 'max:255'],
            'cta_text' => ['required', 'string', 'max:500'],
            'cta_btn_text' => ['required', 'string', 'max:100'],
            'cta_btn_url' => ['required', 'string', 'max:255'],
        ]);

        $setting = ProgrammeSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            ProgrammeSetting::create($data);
        }

        return redirect()->route('admin.programmes.edit')->with('status', 'Programmes settings & SEO updated successfully.');
    }

    public function createCard(): View
    {
        $nextOrder = (ProgrammeCard::max('sort_order') ?? 0) + 1;

        return view('admin.programmes.card-form', [
            'card' => null,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function storeCard(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'link_url' => ['required', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:60'],
            'icon_key' => ['required', Rule::in(['fashion', 'interior', 'management', 'beauty'])],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        ProgrammeCard::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'link_url' => $data['link_url'],
            'tag' => $data['tag'],
            'icon_key' => $data['icon_key'],
            'image_path' => $this->uploadImage($request->file('image')),
            'sort_order' => $data['sort_order'] ?? (ProgrammeCard::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme card added successfully.');
    }

    public function editCard(ProgrammeCard $card): View
    {
        return view('admin.programmes.card-form', [
            'card' => $card,
            'nextOrder' => $card->sort_order,
        ]);
    }

    public function updateCard(Request $request, ProgrammeCard $card): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'link_url' => ['required', 'string', 'max:255'],
            'tag' => ['nullable', 'string', 'max:60'],
            'icon_key' => ['required', Rule::in(['fashion', 'interior', 'management', 'beauty'])],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $card->image_path;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($card->image_path);
            $imagePath = $this->uploadImage($request->file('image'));
        }

        $card->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'link_url' => $data['link_url'],
            'tag' => $data['tag'],
            'icon_key' => $data['icon_key'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? $card->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme card updated successfully.');
    }

    public function destroyCard(ProgrammeCard $card): RedirectResponse
    {
        $this->deleteUploadedImage($card->image_path);
        $card->delete();

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme card deleted successfully.');
    }

    public function createCourse(): View
    {
        $nextOrder = (ProgrammeCourse::max('sort_order') ?? 0) + 1;

        return view('admin.programmes.course-form', [
            'course' => null,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function storeCourse(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(['fashion', 'interior'])],
            'group_type' => ['required', Rule::in(['certificate', 'degree'])],
            'title' => ['required', 'string', 'max:200'],
            'eligibility' => ['required', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        ProgrammeCourse::create([
            'category' => $data['category'],
            'group_type' => $data['group_type'],
            'title' => $data['title'],
            'eligibility' => $data['eligibility'],
            'sort_order' => $data['sort_order'] ?? (ProgrammeCourse::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme course added successfully.');
    }

    public function editCourse(ProgrammeCourse $course): View
    {
        return view('admin.programmes.course-form', [
            'course' => $course,
            'nextOrder' => $course->sort_order,
        ]);
    }

    public function updateCourse(Request $request, ProgrammeCourse $course): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(['fashion', 'interior'])],
            'group_type' => ['required', Rule::in(['certificate', 'degree'])],
            'title' => ['required', 'string', 'max:200'],
            'eligibility' => ['required', 'string', 'max:200'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $course->update([
            'category' => $data['category'],
            'group_type' => $data['group_type'],
            'title' => $data['title'],
            'eligibility' => $data['eligibility'],
            'sort_order' => $data['sort_order'] ?? $course->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme course updated successfully.');
    }

    public function destroyCourse(ProgrammeCourse $course): RedirectResponse
    {
        $course->delete();

        return redirect()->route('admin.programmes.edit')->with('status', 'Programme course deleted successfully.');
    }

    public function editSpecialisation(ProgrammeSpecialisation $specialisation): View
    {
        return view('admin.programmes.specialisation-form', compact('specialisation'));
    }

    public function updateSpecialisation(Request $request, ProgrammeSpecialisation $specialisation): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: $specialisation->slug,
        ]);

        $data = $request->validate([
            'menu_label' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:160',
                Rule::notIn(['about', 'programmes', 'why-us', 'gallery', 'blogs', 'contact', 'landing', 'admin', 'up']),
                Rule::unique('programme_specialisations', 'slug')->ignore($specialisation->id),
            ],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'main_heading' => ['required', 'string', 'max:255'],
            'banner_heading' => ['required', 'string', 'max:255'],
            'banner_text' => ['required', 'string', 'max:1500'],
            'sub_heading' => ['required', 'string', 'max:255'],
            'cert_heading' => ['required', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'max:4096'],
            'banner_image_file' => ['nullable', 'image', 'max:4096'],
            'pathway_labels' => ['nullable', 'array'],
            'pathway_bolds' => ['nullable', 'array'],
            'faq_questions' => ['nullable', 'array'],
            'faq_answers' => ['nullable', 'array'],
        ]);

        $pathways = [];
        $labels = $request->input('pathway_labels', []);
        $bolds = $request->input('pathway_bolds', []);
        foreach ($labels as $i => $label) {
            $l = trim((string) $label);
            $b = trim((string) ($bolds[$i] ?? ''));
            if ($l !== '' || $b !== '') {
                $pathways[] = ['label' => $l, 'bold' => $b];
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

        $payload = [
            'menu_label' => $data['menu_label'],
            'slug' => $data['slug'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'meta_keywords' => $data['meta_keywords'] ?? null,
            'main_heading' => $data['main_heading'],
            'banner_heading' => $data['banner_heading'],
            'banner_text' => $data['banner_text'],
            'sub_heading' => $data['sub_heading'],
            'cert_heading' => $data['cert_heading'],
            'pathways' => $pathways,
            'faqs' => $faqs,
        ];

        if ($request->hasFile('hero_image_file')) {
            $this->deleteUploadedImage($specialisation->hero_image);
            $payload['hero_image'] = $this->uploadImage($request->file('hero_image_file'));
        }

        if ($request->hasFile('banner_image_file')) {
            $this->deleteUploadedImage($specialisation->banner_image);
            $payload['banner_image'] = $this->uploadImage($request->file('banner_image_file'));
        }

        $specialisation->update($payload);

        return redirect()->route('admin.programmes.specialisations.edit', $specialisation)
            ->with('status', 'Specialisation page, Menu label & SEO URL updated successfully.');
    }

    private function uploadImage($file): string
    {
        $dir = public_path('uploads/programmes');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/programmes/'.$filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/programmes/')) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
