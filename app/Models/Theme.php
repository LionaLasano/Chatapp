<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Theme extends Model
{
    protected $fillable = [
        'user_id', 'name', 'colors', 'wallpaper_path',
        'font_size', 'bubble_corner_radius', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'colors' => 'array',
            'is_active' => 'boolean',
            'font_size' => 'integer',
            'bubble_corner_radius' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
