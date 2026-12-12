<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgrammeSpecialisation extends Model
{
    protected $fillable = [
        'key',
        'menu_label',
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'hero_image',
        'main_heading',
        'banner_heading',
        'banner_text',
        'banner_image',
        'sub_heading',
        'pathways',
        'cert_heading',
        'cert_cards',
        'faqs',
    ];

    protected function casts(): array
    {
        return [
            'pathways' => 'array',
            'cert_cards' => 'array',
            'faqs' => 'array',
        ];
    }
}
