<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $hero = HeroSection::first();

        $defaults = [
            'stat1_value' => $hero?->stat1_value ?? '970+',
            'stat1_label' => $hero?->stat1_label ?? 'Students',
            'stat2_value' => $hero?->stat2_value ?? '94%',
            'stat2_label' => $hero?->stat2_label ?? 'Placement',
            'stat3_value' => $hero?->stat3_value ?? '97%',
            'stat3_label' => $hero?->stat3_label ?? 'Satisfaction',
            'home_meta_title' => 'NIF Global Ghatkopar – Fashion & Interior Design Institute in Mumbai',
            'home_meta_description' => 'NIF Global Ghatkopar – Premier Fashion Design, Interior Design, and Design & Retail Management Institute in Mumbai.',
            'home_meta_keywords' => 'NIF Global Ghatkopar, Fashion Design Institute Mumbai, Interior Design Institute Mumbai, Design Management Mumbai',
        ];

        foreach ($defaults as $key => $value) {
            SiteSetting::firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
