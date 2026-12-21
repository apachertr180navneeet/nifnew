<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LlmsTxtSetting extends Model
{
    protected $fillable = [
        'content',
        'is_active',
        'previous_versions',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'previous_versions' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
