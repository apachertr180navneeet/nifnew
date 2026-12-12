<?php

namespace Database\Seeders;

use App\Models\PartnerSetting;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        if (PartnerSetting::query()->exists()) {
            return;
        }

        PartnerSetting::create([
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
        ]);
    }
}
