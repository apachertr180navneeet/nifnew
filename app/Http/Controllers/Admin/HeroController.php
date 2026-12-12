<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HeroController extends Controller
{
    public function edit(): View
    {
        $hero = HeroSection::first();
        $slides = HeroSlide::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.hero.edit', compact('hero', 'slides'));
    }

    public function updateContent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['required', 'string', 'max:255'],
            'heading' => ['required', 'string', 'max:255'],
            'subtitle' => ['required', 'string', 'max:1000'],
            'primary_cta_text' => ['required', 'string', 'max:100'],
            'primary_cta_url' => ['required', 'string', 'max:255'],
            'secondary_cta_text' => ['required', 'string', 'max:100'],
            'secondary_cta_url' => ['required', 'string', 'max:255'],
        ]);

        $hero = HeroSection::first();
        if ($hero) {
            $hero->update($data);
        } else {
            HeroSection::create($data + [
                'stat1_value' => '970+',
                'stat1_label' => 'Students',
                'stat2_value' => '94%',
                'stat2_label' => 'Placement',
                'stat3_value' => '97%',
                'stat3_label' => 'Satisfaction',
            ]);
        }

        return redirect()->route('admin.hero.edit')->with('status', 'Hero section content updated successfully.');
    }

    public function createSlide(): View
    {
        $nextOrder = (HeroSlide::max('sort_order') ?? 0) + 1;

        return view('admin.hero.slide-form', [
            'slide' => null,
            'nextOrder' => $nextOrder,
        ]);
    }

    public function editSlide(HeroSlide $slide): View
    {
        return view('admin.hero.slide-form', [
            'slide' => $slide,
            'nextOrder' => $slide->sort_order,
        ]);
    }

    public function storeSlide(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'image' => ['required', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $this->uploadSlideImage($request->file('image'));

        HeroSlide::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? (HeroSlide::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.hero.edit')->with('status', 'Hero slide added successfully.');
    }

    public function updateSlide(Request $request, HeroSlide $slide): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:150'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $imagePath = $slide->image_path;
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($slide->image_path);
            $imagePath = $this->uploadSlideImage($request->file('image'));
        }

        $slide->update([
            'name' => $data['name'],
            'role' => $data['role'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'] ?? $slide->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.hero.edit')->with('status', 'Hero slide updated successfully.');
    }

    public function destroySlide(HeroSlide $slide): RedirectResponse
    {
        $this->deleteUploadedImage($slide->image_path);
        $slide->delete();

        return redirect()->route('admin.hero.edit')->with('status', 'Hero slide deleted successfully.');
    }

    private function uploadSlideImage($file): string
    {
        $dir = public_path('uploads/hero');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();
        $file->move($dir, $filename);

        return 'uploads/hero/'.$filename;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/hero/')) {
            return;
        }

        $fullPath = public_path($path);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
