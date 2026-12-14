<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\BlogSetting;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        if (! BlogSetting::query()->exists()) {
            BlogSetting::create([
                'slug' => 'blogs',
                'meta_title' => 'The Design Journal – Blogs | NIF Global Ghatkopar',
                'meta_description' => 'Insights, trends, tips and stories from the world of Fashion, Interior and Design at NIF Global Ghatkopar.',
                'meta_keywords' => 'Fashion Design Blog Mumbai, Interior Design Tips, NIF Global Ghatkopar Journal',
                'home_eyebrow' => 'OUR BLOGS',
                'home_title' => 'Latest Articles &amp; <em>Insights</em>',
                'home_subtitle' => 'Explore design trends, career tips, admission guides and more from the world of Fashion, Interior and Design Management.',
                'home_btn_text' => 'View All Blogs',
                'page_eyebrow' => 'BLOGS',
                'page_title' => 'The Design<br><em>Journal</em>',
                'page_subtitle' => 'Insights, trends, tips and stories from the world of Fashion, Interior and Design.',
                'page_hero_image' => 'images/programmes/fashion-hero-flatlay.jpg',
            ]);
        }

        if (! Blog::query()->exists()) {
            $posts = [
                [
                    'title' => 'Top Fashion Design Colleges in Mumbai: Courses, Fees & Placements',
                    'slug' => 'top-fashion-design-colleges-in-mumbai-courses-fees-placements',
                    'category' => 'fashion',
                    'category_label' => 'FASHION DESIGN',
                    'excerpt' => 'Explore the best fashion design colleges in Mumbai, including course options, fee structure, admission process and placement opportunities to kickstart your creative career.',
                    'content' => '<p>Choosing the right fashion design institute in Mumbai is the first step toward a rewarding career in apparel design, styling, merchandising, and luxury retail.</p><h3>What to Look for in a Fashion Design Institute</h3><ul><li>Industry-aligned curriculum covering garment construction, pattern making, illustration, and CAD.</li><li>Mentorship from leading designers and hands-on studio workshops.</li><li>Global runway exposure including Lakmé Fashion Week, London Fashion Week, and New York Fashion Week.</li><li>Dedicated placement assistance with top fashion houses and brands.</li></ul>',
                    'image_path' => 'images/why-choose/wu-hero-studio.jpg',
                    'published_at' => '2025-01-22',
                    'is_featured' => true,
                    'show_on_home' => true,
                ],
                [
                    'title' => 'Best Interior Design Course in Ghatkopar: Diploma vs Degree',
                    'slug' => 'best-interior-design-course-in-ghatkopar-diploma-vs-degree',
                    'category' => 'interior',
                    'category_label' => 'INTERIOR DESIGN',
                    'excerpt' => 'Diploma or degree — which interior design course is right for you? Compare, explore and pick the best path for your career goals.',
                    'content' => '<p>Whether you want to enter the interior design industry quickly with a focused diploma or pursue a comprehensive B.Des / B.Voc degree, understanding the difference helps you choose the right programme.</p><p>At NIF Global Ghatkopar, both pathways offer studio training, AutoCAD / 3D visualisation, material sourcing, and live residential and commercial projects.</p>',
                    'image_path' => 'images/nif-img-27.jpg',
                    'published_at' => '2025-01-20',
                    'is_featured' => false,
                    'show_on_home' => true,
                ],
                [
                    'title' => 'What is Design Management? Career Scope, Courses and Opportunities',
                    'slug' => 'what-is-design-management-career-scope-courses-opportunities',
                    'category' => 'retail',
                    'category_label' => 'DESIGN MANAGEMENT',
                    'excerpt' => 'Discover how design management blends creativity with business, and explore the career opportunities it opens up in today’s design industry.',
                    'content' => '<p>Design Management bridges creative direction with brand strategy, retail merchandising, and luxury business leadership.</p><p>Graduates step into roles such as Brand Manager, Visual Merchandiser, Fashion Buyer, and Creative Strategist across leading lifestyle brands.</p>',
                    'image_path' => 'images/nif-img-28.jpg',
                    'published_at' => '2025-01-19',
                    'is_featured' => false,
                    'show_on_home' => true,
                ],
                [
                    'title' => 'How to Build a Fashion Design Portfolio That Stands Out',
                    'slug' => 'how-to-build-a-fashion-design-portfolio-that-stands-out',
                    'category' => 'fashion',
                    'category_label' => 'FASHION DESIGN',
                    'excerpt' => 'A step-by-step guide to creating a strong industry-ready fashion design portfolio.',
                    'content' => '<p>Your portfolio is your creative signature. Include mood boards, fabric swatches, flat sketches, garment construction photos, and styled editorial looks that reflect your design identity.</p>',
                    'image_path' => 'images/why-choose/designer-desk.jpg',
                    'published_at' => '2025-01-18',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
                [
                    'title' => 'Top Interior Design Trends for Modern Homes in 2025',
                    'slug' => 'top-interior-design-trends-for-modern-homes-in-2025',
                    'category' => 'interior',
                    'category_label' => 'INTERIOR DESIGN',
                    'excerpt' => 'Discover the latest interior design trends, colour palettes and space ideas for 2025.',
                    'content' => '<p>Warm minimalism, sustainable materials, biophilic accents, and multifunctional urban layouts are shaping modern interiors across Mumbai homes and studios.</p>',
                    'image_path' => 'images/nif-img-07.jpg',
                    'published_at' => '2025-01-10',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
                [
                    'title' => 'Exploring Career Opportunities in Fashion Design',
                    'slug' => 'exploring-career-opportunities-in-fashion-design',
                    'category' => 'fashion',
                    'category_label' => 'CAREER & INDUSTRY',
                    'excerpt' => 'From apparel and styling to merchandising and design management — discover diverse career paths in fashion.',
                    'content' => '<p>Fashion design extends far beyond runway couture — explore careers in celebrity styling, costume design, textile innovation, fashion journalism, and e-commerce merchandising.</p>',
                    'image_path' => 'images/about-page/runway-hero.jpg',
                    'published_at' => '2025-01-05',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
                [
                    'title' => 'The Growing Scope of Design & Retail Management',
                    'slug' => 'the-growing-scope-of-design-and-retail-management',
                    'category' => 'retail',
                    'category_label' => 'DESIGN & RETAIL',
                    'excerpt' => 'Learn how design and retail management bridges creativity and business in today’s fashion and lifestyle industry.',
                    'content' => '<p>As India’s luxury and retail market expands rapidly, brands are actively hiring professionals who understand both aesthetic curation and retail analytics.</p>',
                    'image_path' => 'images/nif-img-08.jpg',
                    'published_at' => '2024-12-28',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
                [
                    'title' => 'A Day in the Life of a Design Student at NIF Global, Ghatkopar',
                    'slug' => 'day-in-the-life-of-a-design-student-at-nif-global-ghatkopar',
                    'category' => 'student',
                    'category_label' => 'STUDENT LIFE',
                    'excerpt' => 'Get a glimpse of the learning, creativity and hands-on experiences at our Mumbai campus.',
                    'content' => '<p>From morning pattern-drafting studios and fabric workshops to afternoon mentor sessions and portfolio critiques, every day at NIF Global Ghatkopar blends craft with creativity.</p>',
                    'image_path' => 'images/nif-img-22.jpg',
                    'published_at' => '2024-12-20',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
                [
                    'title' => 'How to Prepare for a Successful Design Career',
                    'slug' => 'how-to-prepare-for-a-successful-design-career',
                    'category' => 'career',
                    'category_label' => 'TIPS & GUIDES',
                    'excerpt' => 'Essential skills, tools and mindset tips to help you build a rewarding career in design.',
                    'content' => '<p>Build strong observation habits, master digital design tools alongside traditional sketching, seek real internships, and stay curious about materials and culture.</p>',
                    'image_path' => 'images/programmes/interior-studio-drafting.jpg',
                    'published_at' => '2024-12-12',
                    'is_featured' => false,
                    'show_on_home' => false,
                ],
            ];

            foreach ($posts as $i => $post) {
                Blog::create([
                    'title' => $post['title'],
                    'slug' => $post['slug'],
                    'category' => $post['category'],
                    'category_label' => $post['category_label'],
                    'excerpt' => $post['excerpt'],
                    'content' => $post['content'],
                    'image_path' => $post['image_path'],
                    'published_at' => $post['published_at'],
                    'is_featured' => $post['is_featured'],
                    'show_on_home' => $post['show_on_home'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                    'meta_title' => $post['title'].' | NIF Global Ghatkopar',
                    'meta_description' => $post['excerpt'],
                ]);
            }
        }

        $dataFiles = glob(__DIR__.'/data/*.json') ?: [];
        foreach ($dataFiles as $extraFile) {
            if (! is_file($extraFile)) {
                continue;
            }
            $extra = json_decode((string) file_get_contents($extraFile), true);
            if (! is_array($extra) || empty($extra['slug'])) {
                continue;
            }
            Blog::updateOrCreate(
                ['slug' => $extra['slug']],
                [
                    'title' => $extra['title'],
                    'category' => $extra['category'] ?? 'fashion',
                    'category_label' => $extra['category_label'] ?? 'FASHION DESIGN',
                    'excerpt' => $extra['excerpt'] ?? '',
                    'content' => $extra['content'] ?? '',
                    'image_path' => $extra['image_path'] ?? 'images/why-choose/wu-hero-studio.jpg',
                    'published_at' => $extra['published_at'] ?? now()->toDateString(),
                    'is_featured' => false,
                    'show_on_home' => false,
                    'sort_order' => 0,
                    'is_active' => true,
                    'meta_title' => $extra['meta_title'] ?? $extra['title'],
                    'meta_description' => $extra['meta_description'] ?? ($extra['excerpt'] ?? ''),
                    'meta_keywords' => $extra['meta_keywords'] ?? '',
                ]
            );
        }
    }
}
