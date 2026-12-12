<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhyUsSetting extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'home_eyebrow',
        'home_title',
        'home_lead',
        'home_cta_text',
        'home_cta_url',
        'home_cards',
        'page_eyebrow',
        'page_title',
        'page_subtitle',
        'page_cta_text',
        'page_cta_url',
        'page_hero_image',
        'highlights_heading',
        'stats_heading',
        'stats_image',
        'stats_items',
        'faqs',
    ];

    protected function casts(): array
    {
        return [
            'home_cards' => 'array',
            'stats_items' => 'array',
            'faqs' => 'array',
        ];
    }
}
