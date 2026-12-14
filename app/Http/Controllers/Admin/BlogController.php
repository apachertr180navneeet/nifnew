<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const RESERVED_SLUGS = [
        'about',
        'programmes',
        'best-fashion-design-institute-in-mumbai',
        'interior-design-institute-in-mumbai',
        'why-us',
        'gallery',
        'contact',
        'landing',
        'enquiries',
        'admin',
        'up',
    ];

    public const CATEGORIES = [
        'fashion' => 'Fashion Design',
        'interior' => 'Interior Design',
        'retail' => 'Design & Retail Management',
        'career' => 'Career & Industry',
        'student' => 'Student Life',
    ];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $blogs = Blog::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%'.$search.'%')
                        ->orWhere('slug', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $totalBlogsCount = Blog::count();
        $blogSetting = BlogSetting::first();
        $categories = self::CATEGORIES;

        return view('admin.blogs.index', compact('blogs', 'totalBlogsCount', 'search', 'blogSetting', 'categories'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) $request->input('slug')) ?: 'blogs',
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
            'page_hero_image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $setting = BlogSetting::first();
        $heroImage = $setting?->page_hero_image ?? 'images/programmes/fashion-hero-flatlay.jpg';
        if ($request->hasFile('page_hero_image_file')) {
            $heroImage = $this->storeUploadedImage($request->file('page_hero_image_file'), $heroImage, 'hero');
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
            'page_hero_image' => $heroImage,
        ];

        if ($setting) {
            $setting->update($payload);
        } else {
            BlogSetting::create($payload);
        }

        return redirect()
            ->route('admin.blogs.index', ['tab' => 'seo'])
            ->with('status', 'Blog page settings & SEO updated successfully.');
    }

    public function create(): View
    {
        $blog = new Blog([
            'category' => 'fashion',
            'published_at' => now()->toDateString(),
            'sort_order' => ((int) Blog::max('sort_order')) + 1,
            'is_active' => true,
        ]);
        $categories = self::CATEGORIES;

        return view('admin.blogs.form', compact('blog', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title'))),
        ]);

        $data = $this->validateBlog($request, null, true);
        $imagePath = $this->storeUploadedImage($request->file('image_file'), null, $data['category']);

        Blog::create([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'],
            'category_label' => $data['category_label'] ?: strtoupper(self::CATEGORIES[$data['category']] ?? $data['category']),
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? now()->toDateString(),
            'is_featured' => $request->boolean('is_featured'),
            'show_on_home' => $request->boolean('show_on_home'),
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
            'meta_title' => ($data['meta_title'] ?? null) ?: $data['title'],
            'meta_description' => ($data['meta_description'] ?? null) ?: $data['excerpt'],
            'meta_keywords' => $data['meta_keywords'] ?? '',
        ]);

        return redirect()
            ->route('admin.blogs.index', ['tab' => 'posts'])
            ->with('status', 'Blog post created successfully.');
    }

    public function edit(Blog $blog): View
    {
        $categories = self::CATEGORIES;

        return view('admin.blogs.form', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog): RedirectResponse
    {
        $request->merge([
            'slug' => Str::slug((string) ($request->input('slug') ?: $request->input('title'))),
        ]);

        $data = $this->validateBlog($request, $blog, false);

        $imagePath = $blog->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage($request->file('image_file'), $blog->image_path, $data['category']);
        }

        $blog->update([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'category' => $data['category'],
            'category_label' => $data['category_label'] ?: strtoupper(self::CATEGORIES[$data['category']] ?? $data['category']),
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'image_path' => $imagePath,
            'published_at' => $data['published_at'] ?? $blog->published_at,
            'is_featured' => $request->boolean('is_featured'),
            'show_on_home' => $request->boolean('show_on_home'),
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
            'meta_title' => ($data['meta_title'] ?? null) ?: $data['title'],
            'meta_description' => ($data['meta_description'] ?? null) ?: $data['excerpt'],
            'meta_keywords' => $data['meta_keywords'] ?? '',
        ]);

        return redirect()
            ->route('admin.blogs.index', ['tab' => 'posts'])
            ->with('status', 'Blog post updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        $this->deleteUploadedFile($blog->image_path);
        $blog->delete();

        return redirect()
            ->route('admin.blogs.index', ['tab' => 'posts'])
            ->with('status', 'Blog post deleted successfully.');
    }

    private function validateBlog(Request $request, ?Blog $blog, bool $requireImage): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blogs', 'slug')->ignore($blog?->id)],
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'category_label' => ['nullable', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image_file' => [$requireImage ? 'required' : 'nullable', 'image', 'max:5120'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
        ]);
    }

    private function storeUploadedImage(UploadedFile $file, ?string $oldPath, string $prefix): string
    {
        $dir = public_path('uploads/blogs');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $this->deleteUploadedFile($oldPath);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'blog-'.$prefix.'-'.time().'-'.Str::random(6).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/blogs/'.$filename;
    }

    private function deleteUploadedFile(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/blogs/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
