<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgrammeCard extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'link_url',
        'tag',
        'icon_key',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
