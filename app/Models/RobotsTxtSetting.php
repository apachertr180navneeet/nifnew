<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RobotsTxtSetting extends Model
{
    protected $fillable = [
        'content',
        'rules',
        'include_sitemap',
        'is_active',
        'previous_versions',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'rules' => 'array',
            'include_sitemap' => 'boolean',
            'is_active' => 'boolean',
            'previous_versions' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
