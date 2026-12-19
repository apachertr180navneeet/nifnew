<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $heroSlidesCount = HeroSlide::where('is_active', true)->count();

        $modules = [
            [
                'title' => 'Hero Section & Slider',
                'description' => 'Home page hero heading, CTA buttons aur mentor slider cards manage karein.',
                'status' => 'Active',
                'url' => route('admin.hero.edit'),
            ],
            [
                'title' => 'About Page & Home About',
                'description' => 'Home About section, About page content, Directors, SEO & URL slug manage karein.',
                'status' => 'Active',
                'url' => route('admin.about.edit'),
            ],
            [
                'title' => 'Programmes & Courses',
                'description' => 'Home Programmes cards, Certificate/Degree table, Programmes page & SEO manage karein.',
                'status' => 'Active',
                'url' => route('admin.programmes.edit'),
            ],
            [
                'title' => 'Why Choose / Why Us',
                'description' => 'Home Why Choose section, Why Us page highlights, stats, FAQs & SEO manage karein.',
                'status' => 'Active',
                'url' => route('admin.why-us.edit'),
            ],
            [
                'title' => 'Mentors',
                'description' => 'Home page ke Celebrity & Industry Mentors aur section intro manage karein.',
                'status' => 'Active',
                'url' => route('admin.mentors.edit'),
            ],
            [
                'title' => 'Partners & Global Exposure',
                'description' => 'Home page ka Fashion Weeks exposure bar aur Partners & Associations cards manage karein.',
                'status' => 'Active',
                'url' => route('admin.partners.edit'),
            ],
            [
                'title' => 'Gallery & Home Showcase',
                'description' => 'Home Gallery showcase, Gallery page photos, categories & SEO URL manage karein.',
                'status' => 'Active',
                'url' => route('admin.gallery.edit'),
            ],
            [
                'title' => 'SEO Management (Sitemap & Robots)',
                'description' => 'WordPress-style dynamic XML Sitemap, Robots.txt editor, URL control aur SEO audit logs manage karein.',
                'status' => 'Active',
                'url' => route('admin.seo.dashboard'),
            ],
            [
                'title' => 'Site Settings',
                'description' => 'Global stats (Students, Placement, Satisfaction) jo multiple pages par show hote hain.',
                'status' => 'Active',
                'url' => route('admin.settings.edit'),
            ],
            [
                'title' => 'Blogs & Design Journal',
                'description' => 'Blog articles (CKEditor), SEO slugs & meta details manage karein.',
                'status' => 'Active',
                'url' => route('admin.blogs.index'),
            ],
            [
                'title' => 'FAQs',
                'description' => 'Home page ke Frequently Asked Questions aur Section Header manage karein.',
                'status' => 'Active',
                'url' => route('admin.faqs.index'),
            ],
            [
                'title' => 'Landing Page',
                'description' => 'Landing page hero, partners, highlights, programmes, mentors & SEO manage karein.',
                'status' => 'Active',
                'url' => route('admin.landing.edit'),
            ],
            [
                'title' => 'Enquiries & Leads',
                'description' => 'Home, Contact aur Landing page forms ki enquiries manage karein.',
                'status' => 'Active',
                'url' => route('admin.enquiries.index'),
            ],
            [
                'title' => 'Programmes',
                'description' => 'Certificate & Degree courses aur eligibility table update karein.',
                'status' => 'Planned',
                'url' => null,
            ],
            [
                'title' => 'Gallery & Blogs',
                'description' => 'Campus gallery photos aur blog articles publish karein.',
                'status' => 'Planned',
                'url' => null,
            ],
        ];

        return view('admin.dashboard', compact('modules', 'heroSlidesCount'));
    }
}
