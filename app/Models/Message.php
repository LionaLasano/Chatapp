<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = [
        'username', 'message', 'user_id', 'conversation_id',
        'reply_to_id', 'image', 'edited_at', 'unsent_at',
        'is_forwarded', 'disable_profile_link',
    ];

    protected function casts(): array
    {
        return [
            'edited_at' => 'datetime',
            'unsent_at' => 'datetime',
            'is_forwarded' => 'boolean',
            'disable_profile_link' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(MessageAttachment::class);
    }
}
