<?php

namespace Database\Seeders;

use App\Models\LandingSetting;
use Illuminate\Database\Seeder;

class LandingSeeder extends Seeder
{
    public function run(): void
    {
        if (LandingSetting::query()->exists()) {
            return;
        }

        LandingSetting::create([
            'slug' => 'landing',
            'meta_title' => 'Admissions Open | NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai',
            'meta_description' => 'Build a creative career in Fashion Design, Interior Design, Beauty & Design Management at NIF Global Ghatkopar, Mumbai. Enquire now for 2027 admissions.',
            'meta_keywords' => 'NIF Global Ghatkopar Admissions, Fashion Design Course Mumbai, Interior Design Course Mumbai',
            'call_number' => '+91 8433777788',
            'hero_eyebrow' => 'FASHION DESIGN | INTERIOR DESIGN',
            'hero_title' => 'Build a<br>Creative Career<br>in Design',
            'hero_subtitle' => 'Industry-relevant programs, expert mentoring and a vibrant campus at NIF Global, Ghatkopar.',
            'hero_btn_text' => 'Explore Programmes →',
            'hero_btn_url' => '#lp-programmes',
            'hero_image' => 'images/why-choose/wu-hero-studio.jpg',
            'form_title' => 'Enquire Now',
            'popup_enabled' => true,
            'exposure_tagline' => "Be a part of the world of\ndesign, fashion & creativity",
            'exposure_items' => [
                'NEW YORK FASHION WEEK',
                'LONDON FASHION WEEK',
                'DUBAI FASHION WEEK',
                'LAKMÉ FASHION WEEK',
            ],
            'partners_heading' => 'Our Partners & Associations',
            'partners_items' => [
                ['title' => 'NSDC & Govt. of Maharashtra', 'subtitle' => 'Skill India Approved & Affiliated'],
                ['title' => 'LST', 'subtitle' => 'London School of Trends'],
                ['title' => 'NYFW', 'subtitle' => 'Global Showcase'],
                ['title' => 'LFW', 'subtitle' => 'London Fashion Week'],
                ['title' => 'DFW', 'subtitle' => 'Dubai Fashion Week'],
                ['title' => 'Lakmé', 'subtitle' => 'Fashion Week'],
                ['title' => 'NIF Global', 'subtitle' => 'Academic Network'],
            ],
            'highlights_items' => [
                'Govt.-Recognised Programs',
                '100% Placement Assistance',
                'Mentorship from Industry Experts & Celebrities',
                'Hands-on Studio Practice & Live Projects',
                'Easy EMI Options with 0% Interest',
                '2 Min Walk from Ghatkopar West Metro & Local Train Station',
                'Participation in Global Design Events',
                'Courses for Beginners & Advanced Learners',
            ],
            'programmes_heading' => 'Programmes <em>at NIF</em>',
            'programmes_subtitle' => 'Choose from a range of industry-focused programmes in Fashion, Interior Design & Beauty.',
            'programmes_items' => [
                ['title' => 'Design Programme', 'duration' => 'Duration: 1 Year | 2 Years | 3 Years | 4 Years', 'url' => '/best-fashion-design-institute-in-mumbai'],
                ['title' => 'B.Des Programme', 'duration' => 'Duration: 4 Years | Undergraduate', 'url' => '/best-fashion-design-institute-in-mumbai'],
                ['title' => 'M.Voc Programme', 'duration' => 'Duration: 2 Years | Postgraduate', 'url' => '/interior-design-institute-in-mumbai'],
                ['title' => 'B.Voc Programme', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/interior-design-institute-in-mumbai'],
                ['title' => 'BBA Programme (Design Management)', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/programmes'],
                ['title' => 'BBA Programme (Retail Management)', 'duration' => 'Duration: 3 Years | Undergraduate', 'url' => '/programmes'],
            ],
            'mentors_eyebrow' => 'OUR CELEBRITY MENTORS',
            'mentors_heading' => 'Learn from<br><em>Industry Experts</em>',
            'mentors_subtitle' => 'Gain real-world insights from leading professionals in Fashion, Interior Design, Management, Beauty, Make-up and Hairstyling.',
            'mentors_items' => [
                ['name' => 'Ananya Panday', 'role' => '(Style Icon)', 'image' => 'images/mentors/ananya-panday.jpg'],
                ['name' => 'Manish Malhotra', 'role' => '(Fashion Designer)', 'image' => 'images/mentors/manish-malhotra.jpg'],
                ['name' => 'Gauri Khan', 'role' => '(Interior Designer)', 'image' => 'images/mentors/gauri-khan.jpg'],
                ['name' => 'Twinkle Khanna', 'role' => '(Interior Designer)', 'image' => 'images/mentors/twinkle-khanna.jpg'],
                ['name' => 'Ashley Rebello', 'role' => '(Fashion Designer)', 'image' => 'images/mentors/ashley-rebello.jpg'],
                ['name' => 'Bharat Dorris', 'role' => '(Celebrity Makeup & Hair)', 'image' => 'images/mentors/bharat-dorris.jpg'],
            ],
        ]);
    }
}
