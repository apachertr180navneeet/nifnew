<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerSetting extends Model
{
    protected $fillable = [
        'exposure_tagline',
        'exposure_items',
        'partners_heading',
        'partners_items',
    ];

    protected function casts(): array
    {
        return [
            'exposure_items' => 'array',
            'partners_items' => 'array',
        ];
    }
}
