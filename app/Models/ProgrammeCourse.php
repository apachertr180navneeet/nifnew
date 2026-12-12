<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgrammeCourse extends Model
{
    protected $fillable = [
        'category',
        'group_type',
        'title',
        'eligibility',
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
