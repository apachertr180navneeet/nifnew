<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutDirector extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'role',
        'bio',
        'full_message',
        'image_path',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }
}
