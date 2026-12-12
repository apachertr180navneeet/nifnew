<?php

namespace Database\Seeders;

use App\Models\ProgrammeCard;
use App\Models\ProgrammeCourse;
use App\Models\ProgrammeSetting;
use Illuminate\Database\Seeder;

class ProgrammeSeeder extends Seeder
{
    public function run(): void
    {
        if (ProgrammeSetting::count() === 0) {
            ProgrammeSetting::create([
                'slug' => 'programmes',
                'meta_title' => 'Programmes – NIF Global Ghatkopar',
                'meta_description' => 'Explore Fashion Design, Interior Design, and Design & Retail Management programmes at NIF Global Ghatkopar — certificate, diploma, B.Des, B.Voc, and M.Voc.',
                'home_eyebrow' => 'Explore Our',
                'home_heading' => 'Programmes',
                'home_subtitle' => 'Industry-relevant programmes in Fashion, Interior Design and Design Management.',
                'home_cta_text' => 'Explore All Programmes',
                'home_cta_url' => '#programme-details',
                'detail_title' => 'Our Programmes In Detail',
                'note_bold' => 'All courses are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra.',
                'note_text' => 'In addition to the above, the student will continue to get NIF Global / LST Certificates.',
                'page_breadcrumb' => 'Programmes',
                'page_heading' => 'Our Design Programmes',
                'page_subtitle' => 'Industry-relevant certificate, diploma, undergraduate, and postgraduate programmes in Fashion, Interior Design, and Design Management.',
                'page_cards_eyebrow' => 'Core Specialisations',
                'page_cards_heading' => 'Choose Your Creative Path',
                'cta_heading' => 'Need Help Selecting the Right Course?',
                'cta_text' => 'Speak with our academic counsellors for personalised guidance on fees, EMI options, and 2027 admissions.',
                'cta_btn_text' => 'Book Counselling',
                'cta_btn_url' => '/contact',
            ]);
        }

        if (ProgrammeCard::count() === 0) {
            $cards = [
                [
                    'title' => 'Fashion Design',
                    'description' => 'From concept to collection — learn fashion with a global perspective.',
                    'image_path' => 'images/nif-img-06.jpg',
                    'link_url' => '#programme-details',
                    'tag' => 'Fashion',
                    'icon_key' => 'fashion',
                    'sort_order' => 1,
                ],
                [
                    'title' => 'Interior Design',
                    'description' => 'Design functional, aesthetic and modern spaces for real-world needs.',
                    'image_path' => 'images/nif-img-07.jpg',
                    'link_url' => '#programme-details',
                    'tag' => 'Interior',
                    'icon_key' => 'interior',
                    'sort_order' => 2,
                ],
                [
                    'title' => 'Design & Retail Management',
                    'description' => 'Blend creativity with business and build a career in the design industry.',
                    'image_path' => 'images/nif-img-08.jpg',
                    'link_url' => '#programme-details',
                    'tag' => 'Management',
                    'icon_key' => 'management',
                    'sort_order' => 3,
                ],
                [
                    'title' => 'School of Beauty',
                    'description' => 'Master makeup artistry, hair design and beauty management with hands-on studio training.',
                    'image_path' => 'images/programmes/school-of-beauty.jpg',
                    'link_url' => '#programme-details',
                    'tag' => 'Beauty',
                    'icon_key' => 'beauty',
                    'sort_order' => 4,
                ],
            ];

            foreach ($cards as $card) {
                ProgrammeCard::create($card + ['is_active' => true]);
            }
        }

        if (ProgrammeCourse::count() === 0) {
            $courses = [
                ['group_type' => 'certificate', 'title' => '4 Year Super Specialization Program', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 1],
                ['group_type' => 'certificate', 'title' => '3 Year Specialization Program', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 2],
                ['group_type' => 'certificate', 'title' => '2 Year Advanced Program', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 3],
                ['group_type' => 'certificate', 'title' => '1 Year Foundation Program', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 4],
                ['group_type' => 'certificate', 'title' => '2 Year Post Graduate Program', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 5],
                ['group_type' => 'degree', 'title' => '4 Years – B. Des', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 6],
                ['group_type' => 'degree', 'title' => '3 Years – B. Voc', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 7],
                ['group_type' => 'degree', 'title' => '2 Years – M. Voc', 'eligibility' => 'Class 10th or equivalent', 'sort_order' => 8],
            ];

            foreach (['fashion', 'interior'] as $category) {
                foreach ($courses as $course) {
                    ProgrammeCourse::create($course + [
                        'category' => $category,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }
}
