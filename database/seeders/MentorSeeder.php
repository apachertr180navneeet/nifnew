<?php

namespace Database\Seeders;

use App\Models\Mentor;
use App\Models\MentorSetting;
use Illuminate\Database\Seeder;

class MentorSeeder extends Seeder
{
    public function run(): void
    {
        if (! MentorSetting::query()->exists()) {
            MentorSetting::create([
                'eyebrow' => 'Our Mentors',
                'heading' => 'Mentors At <br>NIF Global <br><em>Ghatkopar</em>',
                'description' => 'Learn from a distinguished panel of industry leaders, designers and creative experts who bring real-world insights, global exposure and hands-on guidance to your journey in Fashion and Interior Design.',
                'highlight_1' => 'Industry Experts',
                'highlight_2' => 'Creative Leadership',
                'highlight_3' => 'Global Exposure',
                'cta_text' => 'Meet Our Mentors',
                'cta_url' => '#mentor-portraits',
            ]);
        }

        if (! Mentor::query()->exists()) {
            $mentors = [
                ['name' => 'Ananya Panday', 'role' => 'Actor & Style Influencer', 'image_path' => 'images/nif-img-12.jpg'],
                ['name' => 'Gauri Khan', 'role' => 'Interior Designer & Creative Entrepreneur', 'image_path' => 'images/nif-img-13.jpg'],
                ['name' => 'Manish Malhotra', 'role' => 'Fashion Designer & Couturier', 'image_path' => 'images/nif-img-14.jpg'],
                ['name' => 'Twinkle Khanna', 'role' => 'Author, Designer & Creative Entrepreneur', 'image_path' => 'images/nif-img-15.jpg'],
                ['name' => 'Ashley Rebello', 'role' => 'Renowned Costume Designer', 'image_path' => 'images/nif-img-16.jpg'],
                ['name' => 'Bharat Dorris', 'role' => 'Celebrity Hair & Makeup Artists', 'image_path' => 'images/mentors/bharat-dorris.jpg'],
            ];

            foreach ($mentors as $i => $m) {
                Mentor::create([
                    'name' => $m['name'],
                    'role' => $m['role'],
                    'image_path' => $m['image_path'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
