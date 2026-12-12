<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutContent extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'home_eyebrow',
        'home_title',
        'home_lead',
        'home_caption',
        'home_award_image',
        'home_gov_image',
        'home_item1_title',
        'home_item1_desc',
        'home_item2_title',
        'home_item2_desc',
        'home_item3_title',
        'home_item3_desc',
        'home_item4_title',
        'home_item4_desc',
        'home_cta_text',
        'page_eyebrow',
        'page_title',
        'page_subtitle',
        'page_description',
        'page_cta_text',
        'page_cta_url',
        'page_hero_image',
        'journey_title',
        'journey_subtitle',
        'journey_items',
        'mv_title',
        'mv_image',
        'mission_title',
        'mission_text',
        'vision_title',
        'vision_text',
        'diversity_title',
        'diversity_text',
        'diversity_image',
        'collab_title',
        'collab_points',
    ];

    protected function casts(): array
    {
        return [
            'journey_items' => 'array',
            'collab_points' => 'array',
        ];
    }
}
