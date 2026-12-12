<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorSetting extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'description',
        'highlight_1',
        'highlight_2',
        'highlight_3',
        'cta_text',
        'cta_url',
    ];
}
