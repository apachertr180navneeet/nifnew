<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LandingSetting extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'call_number',
        'hero_eyebrow',
        'hero_title',
        'hero_subtitle',
        'hero_btn_text',
        'hero_btn_url',
        'hero_image',
        'form_title',
        'popup_enabled',
        'exposure_tagline',
        'exposure_items',
        'partners_heading',
        'partners_items',
        'highlights_items',
        'programmes_heading',
        'programmes_subtitle',
        'programmes_items',
        'mentors_eyebrow',
        'mentors_heading',
        'mentors_subtitle',
        'mentors_items',
    ];

    protected function casts(): array
    {
        return [
            'popup_enabled' => 'boolean',
            'exposure_items' => 'array',
            'partners_items' => 'array',
            'highlights_items' => 'array',
            'programmes_items' => 'array',
            'mentors_items' => 'array',
        ];
    }
}
