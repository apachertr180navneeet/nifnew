<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgrammeSetting extends Model
{
    protected $fillable = [
        'slug',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'home_eyebrow',
        'home_heading',
        'home_subtitle',
        'home_cta_text',
        'home_cta_url',
        'detail_title',
        'note_bold',
        'note_text',
        'page_breadcrumb',
        'page_heading',
        'page_subtitle',
        'page_cards_eyebrow',
        'page_cards_heading',
        'cta_heading',
        'cta_text',
        'cta_btn_text',
        'cta_btn_url',
    ];
}
