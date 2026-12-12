<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutDirector extends Model
{
    protected $fillable = [
        'name',
        'role',
        'bio',
        'image_path',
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
