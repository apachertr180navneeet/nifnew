<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    protected $fillable = [
        'sitemap_enabled',
        'auto_refresh',
        'default_changefreq',
        'default_priority',
        'include_static_pages',
        'include_programmes',
        'include_blogs',
        'include_directors',
        'excluded_paths',
        'last_generated_at',
        'last_generated_count',
        'sitemap_status',
    ];

    protected function casts(): array
    {
        return [
            'sitemap_enabled' => 'boolean',
            'auto_refresh' => 'boolean',
            'default_priority' => 'float',
            'include_static_pages' => 'boolean',
            'include_programmes' => 'boolean',
            'include_blogs' => 'boolean',
            'include_directors' => 'boolean',
            'excluded_paths' => 'array',
            'last_generated_at' => 'datetime',
            'last_generated_count' => 'integer',
        ];
    }
}
