<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelPost extends Model
{
    protected $fillable = [
        'channel_id', 'user_id', 'content', 'media',
        'scheduled_at', 'silent', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'media' => 'array',
            'silent' => 'boolean',
            'scheduled_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
