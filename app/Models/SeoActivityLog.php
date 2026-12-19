<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'user_name',
        'action',
        'summary',
        'details',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'details' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public static function record(string $action, string $summary, ?array $details = null): void
    {
        $user = auth()->user();

        static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'action' => $action,
            'summary' => $summary,
            'details' => $details,
            'created_at' => now(),
        ]);
    }
}
