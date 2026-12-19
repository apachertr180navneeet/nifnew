<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoUrl extends Model
{
    protected $fillable = [
        'source_type',
        'source_id',
        'path',
        'canonical_url',
        'title',
        'include_in_sitemap',
        'is_indexable',
        'priority',
        'changefreq',
        'last_modified_at',
        'is_custom',
    ];

    protected function casts(): array
    {
        return [
            'source_id' => 'integer',
            'include_in_sitemap' => 'boolean',
            'is_indexable' => 'boolean',
            'priority' => 'float',
            'last_modified_at' => 'datetime',
            'is_custom' => 'boolean',
        ];
    }

    public function resolvedUrl(): string
    {
        if (! empty($this->canonical_url)) {
            return $this->canonical_url;
        }

        $path = '/' . ltrim($this->path, '/');

        return $path === '/' ? url('/') : url($path);
    }
}
