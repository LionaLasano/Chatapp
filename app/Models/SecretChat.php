<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecretChat extends Model
{
    protected $fillable = [
        'conversation_id', 'initiator_id', 'participant_id',
        'encryption_key', 'is_active', 'self_destruct_timer',
        'anti_screenshot', 'anti_forward', 'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'anti_screenshot' => 'boolean',
            'anti_forward' => 'boolean',
            'self_destruct_timer' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function initiator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiator_id');
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'participant_id');
    }
}
