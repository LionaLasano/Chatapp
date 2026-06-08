<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelInviteLink extends Model
{
    protected $fillable = [
        'channel_id', 'code', 'usage_limit', 'usage_count',
        'needs_admin_approval', 'is_expired', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'needs_admin_approval' => 'boolean',
            'is_expired' => 'boolean',
            'usage_limit' => 'integer',
            'usage_count' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }
}
