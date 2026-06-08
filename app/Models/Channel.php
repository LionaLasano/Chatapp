<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Channel extends Model
{
    protected $fillable = [
        'name', 'username', 'description', 'avatar_path',
        'owner_id', 'is_private', 'protected_content',
    ];

    protected function casts(): array
    {
        return [
            'is_private' => 'boolean',
            'protected_content' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function posts(): HasMany
    {
        return $this->hasMany(ChannelPost::class);
    }

    public function subscribers(): HasMany
    {
        return $this->hasMany(ChannelSubscriber::class);
    }

    public function discussionGroup()
    {
        return $this->hasOne(DiscussionGroup::class);
    }

    public function inviteLinks(): HasMany
    {
        return $this->hasMany(ChannelInviteLink::class);
    }

    public function analytics(): HasMany
    {
        return $this->hasMany(ChannelAnalytic::class);
    }
}
