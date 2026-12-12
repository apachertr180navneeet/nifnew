<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogSetting extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'home_eyebrow',
        'home_title',
        'home_subtitle',
        'home_btn_text',
        'page_eyebrow',
        'page_title',
        'page_subtitle',
        'page_hero_image',
    ];
}
