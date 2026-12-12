<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\GallerySetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GalleryController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'why-us',
        'blogs',
        'contact',
        'landing',
        'admin',
        'up',
    ];

    public const CATEGORIES = [
        'fashion' => 'Fashion',
        'workshops' => 'Workshops',
        'events' => 'Events',
        'achievements' => 'Achievements',
    ];

    public function edit(): View
    {
        $gallery = GallerySetting::first();
        $items = GalleryItem::orderBy('sort_order')->orderBy('id')->get();
        $categories = self::CATEGORIES;

        return view('admin.gallery.edit', compact('gallery', 'items', 'categories'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'gallery',
        ]);

        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120', Rule::notIn(self::RESERVED_SLUGS)],
            'meta_title' => ['required', 'string', 'max:255'],
            'meta_description' => ['required', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],

            'home_eyebrow' => ['required', 'string', 'max:100'],
            'home_title' => ['required', 'string', 'max:255'],
            'home_subtitle' => ['required', 'string', 'max:1000'],
            'home_btn_text' => ['required', 'string', 'max:100'],

            'page_eyebrow' => ['required', 'string', 'max:100'],
            'page_title' => ['required', 'string', 'max:255'],
            'page_subtitle' => ['required', 'string', 'max:1000'],
            'section_title' => ['required', 'string', 'max:255'],
            'section_subtitle' => ['required', 'string', 'max:500'],
            'page_hero_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $gallery = GallerySetting::first();
        $heroImagePath = $gallery?->page_hero_image ?? 'images/gallery/gallery-hero-collage.png';

        if ($request->hasFile('page_hero_image_file')) {
            $heroImagePath = $this->storeUploadedImage(
                $request->file('page_hero_image_file'),
                $gallery?->page_hero_image,
                'hero'
            );
        }

        $payload = [
            'slug' => $data['slug'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description'],
            'meta_keywords' => $data['meta_keywords'] ?? '',
            'home_eyebrow' => $data['home_eyebrow'],
            'home_title' => $data['home_title'],
            'home_subtitle' => $data['home_subtitle'],
            'home_btn_text' => $data['home_btn_text'],
            'page_eyebrow' => $data['page_eyebrow'],
            'page_title' => $data['page_title'],
            'page_subtitle' => $data['page_subtitle'],
            'page_hero_image' => $heroImagePath,
            'section_title' => $data['section_title'],
            'section_subtitle' => $data['section_subtitle'],
        ];

        if ($gallery) {
            $gallery->update($payload);
        } else {
            GallerySetting::create($payload);
        }

        return redirect()
            ->route('admin.gallery.edit', ['tab' => $request->input('active_tab', 'content')])
            ->with('status', 'Gallery settings & SEO updated successfully.');
    }

    public function createItem(): View
    {
        $item = new GalleryItem([
            'category' => 'fashion',
            'sort_order' => ((int) GalleryItem::max('sort_order')) + 1,
            'show_on_home' => false,
            'is_active' => true,
        ]);
        $categories = self::CATEGORIES;

        return view('admin.gallery.item-form', compact('item', 'categories'));
    }

    public function storeItem(Request $request): RedirectResponse
    {
        $data = $this->validateItem($request, true);

        $imagePath = $this->storeUploadedImage($request->file('image_file'), null, $data['category']);

        GalleryItem::create([
            'category' => $data['category'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? '',
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'image_path' => $imagePath,
            'show_on_home' => $request->boolean('show_on_home'),
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.gallery.edit', ['tab' => 'items'])
            ->with('status', 'Gallery photo added successfully.');
    }

    public function editItem(GalleryItem $item): View
    {
        $categories = self::CATEGORIES;

        return view('admin.gallery.item-form', compact('item', 'categories'));
    }

    public function updateItem(Request $request, GalleryItem $item): RedirectResponse
    {
        $data = $this->validateItem($request, false);

        $imagePath = $item->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage(
                $request->file('image_file'),
                $item->image_path,
                $data['category']
            );
        }

        $item->update([
            'category' => $data['category'],
            'title' => $data['title'],
            'subtitle' => $data['subtitle'] ?? '',
            'alt_text' => $data['alt_text'] ?: $data['title'],
            'image_path' => $imagePath,
            'show_on_home' => $request->boolean('show_on_home'),
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.gallery.edit', ['tab' => 'items'])
            ->with('status', 'Gallery photo updated successfully.');
    }

    public function destroyItem(GalleryItem $item): RedirectResponse
    {
        $this->deleteUploadedFile($item->image_path);
        $item->delete();

        return redirect()
            ->route('admin.gallery.edit', ['tab' => 'items'])
            ->with('status', 'Gallery photo deleted successfully.');
    }

    private function validateItem(Request $request, bool $requireImage): array
    {
        return $request->validate([
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image_file' => [$requireImage ? 'required' : 'nullable', 'image', 'max:5120'],
        ]);
    }

    private function storeUploadedImage(UploadedFile $file, ?string $oldPath, string $prefix): string
    {
        $dir = public_path('uploads/gallery');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $this->deleteUploadedFile($oldPath);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'gallery-'.$prefix.'-'.time().'-'.Str::random(6).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/gallery/'.$filename;
    }

    private function deleteUploadedFile(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/gallery/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
