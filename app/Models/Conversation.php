<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = ['type', 'name', 'chat_type', 'is_secret'];

    protected function casts(): array
    {
        return [
            'is_secret' => 'boolean',
        ];
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function secretChat(): HasOne
    {
        return $this->hasOne(SecretChat::class);
    }

    public function discussionGroup(): HasOne
    {
        return $this->hasOne(DiscussionGroup::class);
    }

    public function chatFolders(): BelongsToMany
    {
        return $this->belongsToMany(ChatFolder::class, 'chat_folder_conversations');
    }
}
