<?php

namespace Database\Seeders;

use App\Models\WhyUsHighlight;
use App\Models\WhyUsSetting;
use Illuminate\Database\Seeder;

class WhyUsSeeder extends Seeder
{
    public function run(): void
    {
        if (WhyUsSetting::count() === 0) {
            WhyUsSetting::create([
                'slug' => 'why-us',
                'meta_title' => 'Why Us – NIF Global Ghatkopar',
                'meta_description' => 'Why Choose NIF Global Ghatkopar? Explore our key highlights: Fashion Weeks, Govt. Recognised courses, 100% Placement Assistance, World Class Infrastructure, and Industry Collaborations.',
                'meta_keywords' => 'Why Choose NIF Global, Design Institute Ghatkopar, Fashion Design Placement Mumbai',
                'home_eyebrow' => 'WHY CHOOSE',
                'home_title' => 'Why Choose NIF Global, Ghatkopar?',
                'home_lead' => 'A premier design institute shaping the future of Fashion, Interior, and Beauty Design with industry exposure, expert mentorship and career-focused learning.',
                'home_cta_text' => 'Explore More Reasons',
                'home_cta_url' => '/contact',
                'home_cards' => [
                    ['title' => 'Hands-on Learning', 'desc' => 'Real-world projects, live assignments and expert mentorship.'],
                    ['title' => 'State-of-the-Art Infrastructure', 'desc' => 'Modern design labs with latest tools and software for fashion, interior and beauty design.'],
                    ['title' => 'Career-Oriented Focus', 'desc' => 'Resume-building, placement support and guidance for a successful career.'],
                    ['title' => 'Global Exposure', 'desc' => 'International industry visits, internships and networking opportunities.'],
                    ['title' => 'Flexible Payment Options', 'desc' => 'Easy EMI and 0% interest plans for hassle-free learning.'],
                    ['title' => 'Proven Success Record', 'desc' => 'Our alumni work with top design houses, leading architecture firms and renowned beauty brands.'],
                ],
                'page_eyebrow' => 'WHY US',
                'page_title' => 'Why Choose NIF Global Ghatkopar?',
                'page_subtitle' => 'A premier design institute in Mumbai, empowering creative minds with industry-driven learning, expert mentorship and global exposure in Fashion, Interior and Design Management.',
                'page_cta_text' => 'Explore Programmes',
                'page_cta_url' => '/programmes',
                'page_hero_image' => 'images/why-choose/wu-campus-reception.jpg',
                'highlights_heading' => 'Our Key Highlights',
                'stats_heading' => 'A Design Institute That Prepares You for the Real World',
                'stats_image' => 'images/why-choose/designer-desk.jpg',
                'stats_items' => [
                    ['value' => '20+', 'label' => 'Years of Design Education'],
                    ['value' => '5000+', 'label' => 'Alumni in the Industry'],
                    ['value' => '100+', 'label' => 'Industry Partnerships'],
                ],
                'faqs' => [
                    ['q' => 'What kind of fashion events can students participate in?', 'a' => 'Our students get exclusive opportunities to participate in prestigious events such as Lakmé Fashion Week, London Fashion Week, New York Fashion Week and Dubai Fashion Week. These platforms allow students to present their designs, network with professionals, and gain real-world industry exposure.'],
                    ['q' => 'Are your courses government-recognised?', 'a' => 'Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.'],
                    ['q' => 'Do you offer flexible learning options?', 'a' => 'Yes, we offer 1-year certificate, 3-year B.Voc, 4-year B.Des, and 2-year M.Voc pathways with easy EMI and 0% interest fee plans.'],
                    ['q' => 'What support do students receive for job placements?', 'a' => 'Our placement cell provides portfolio curation, resume-building, mock interviews, live internships, and direct recruiter connections.'],
                    ['q' => "How convenient is the institute's location for daily commuting?", 'a' => 'Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station for effortless daily commuting.'],
                ],
            ]);
        }

        if (WhyUsHighlight::count() === 0) {
            $highlights = [
                ['title' => 'Fashion Weeks', 'description' => 'Opportunities to participate in leading fashion weeks and industry showcases.', 'image_path' => 'images/about-page/runway-hero.jpg', 'icon_key' => 'fashion', 'sort_order' => 1],
                ['title' => 'Govt. Recognised', 'description' => 'Programmes approved by NSDC / Skill India & affiliated with Govt. of Maharashtra.', 'image_path' => 'images/about-award.jpg', 'icon_key' => 'award', 'sort_order' => 2],
                ['title' => '100% Placement Asst.', 'description' => 'Dedicated support for internships, live projects and final placements.', 'image_path' => 'images/nif-img-21.jpg', 'icon_key' => 'placement', 'sort_order' => 3],
                ['title' => 'Centrally Located', 'description' => 'Conveniently situated in the heart of Ghatkopar with excellent connectivity.', 'image_path' => 'images/nif-img-31.jpg', 'icon_key' => 'location', 'sort_order' => 4],
                ['title' => 'World Class Infra', 'description' => 'Modern studios, design labs and industry-grade resources for a hands-on learning experience.', 'image_path' => 'images/nif-img-20.jpg', 'icon_key' => 'infra', 'sort_order' => 5],
                ['title' => 'Industry Collaborations', 'description' => 'Regular interactions, workshops and live projects with leading brands and professionals.', 'image_path' => 'images/why-choose/sketch-gown.jpg', 'icon_key' => 'collab', 'sort_order' => 6],
            ];

            foreach ($highlights as $highlight) {
                WhyUsHighlight::create($highlight + ['is_active' => true]);
            }
        }
    }
}
