<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryItem extends Model
{
    protected $fillable = [
        'category',
        'title',
        'subtitle',
        'alt_text',
        'image_path',
        'show_on_home',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
