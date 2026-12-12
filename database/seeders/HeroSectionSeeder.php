<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        if (HeroSection::count() === 0) {
            HeroSection::create([
                'eyebrow' => 'Best Fashion & Interior Design Institute in Mumbai – NIF Global Ghatkopar',
                'heading' => 'Turn Your Creativity into a Powerful Career Path',
                'subtitle' => 'Experience NIF Global Ghatkopar, where Interior & Fashion Design, Beauty, and Business Excellence meet.',
                'primary_cta_text' => 'Admission Open 2027 →',
                'primary_cta_url' => '#contact',
                'secondary_cta_text' => 'Explore Programs',
                'secondary_cta_url' => '#programmes',
                'stat1_value' => '970+',
                'stat1_label' => 'Students',
                'stat2_value' => '94%',
                'stat2_label' => 'Placement',
                'stat3_value' => '97%',
                'stat3_label' => 'Satisfaction',
            ]);
        }

        if (HeroSlide::count() === 0) {
            $slides = [
                ['name' => 'Ananya Panday', 'role' => 'Actor & Style Influencer', 'image_path' => 'images/mentors/ananya-panday.jpg?v=2', 'sort_order' => 1],
                ['name' => 'Gauri Khan', 'role' => 'Celebrity Interior Designer', 'image_path' => 'images/mentors/gauri-khan.jpg', 'sort_order' => 2],
                ['name' => 'Manish Malhotra', 'role' => 'Fashion Designer & Couturier', 'image_path' => 'images/mentors/manish-malhotra.jpg', 'sort_order' => 3],
                ['name' => 'Twinkle Khanna', 'role' => 'Author, Designer & Creative Entrepreneur', 'image_path' => 'images/mentors/twinkle-khanna.jpg', 'sort_order' => 4],
                ['name' => 'Ashley Rebello', 'role' => 'Renowned Costume Designer', 'image_path' => 'images/mentors/ashley-rebello.jpg', 'sort_order' => 5],
                ['name' => 'Bharat Dorris', 'role' => 'Celebrity Hair & Makeup Artists', 'image_path' => 'images/mentors/bharat-dorris.jpg', 'sort_order' => 6],
            ];

            foreach ($slides as $slide) {
                HeroSlide::create($slide + ['is_active' => true]);
            }
        }
    }
}
