<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'username',
        'bio',
        'phone',
        'avatar',
        'last_seen_at',
        'status_emoji',
        'status_expires_at',
        'forwarded_link_restriction',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'status_expires_at' => 'datetime',
            'forwarded_link_restriction' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    public function avatars(): HasMany
    {
        return $this->hasMany(UserAvatar::class);
    }

    public function activeAvatar(): HasOne
    {
        return $this->hasOne(UserAvatar::class)->where('is_active', true);
    }

    public function privacySettings(): HasMany
    {
        return $this->hasMany(PrivacySetting::class);
    }

    public function alternativeProfilePictures(): HasMany
    {
        return $this->hasMany(AlternativeProfilePicture::class);
    }

    public function emojiStatuses(): HasMany
    {
        return $this->hasMany(EmojiStatus::class);
    }

    public function activeEmojiStatus(): HasOne
    {
        return $this->hasOne(EmojiStatus::class)->where('expires_at', '>', now())->latestOfMany();
    }

    public function secretChats(): HasMany
    {
        return $this->hasMany(SecretChat::class, 'initiator_id');
    }

    public function savedMessages(): HasMany
    {
        return $this->hasMany(SavedMessage::class);
    }

    public function themes(): HasMany
    {
        return $this->hasMany(Theme::class);
    }

    public function activeTheme(): HasOne
    {
        return $this->hasOne(Theme::class)->where('is_active', true);
    }

    public function chatFolders(): HasMany
    {
        return $this->hasMany(ChatFolder::class);
    }

    public function stickerPacks(): BelongsToMany
    {
        return $this->belongsToMany(StickerPack::class, 'user_sticker_packs');
    }

    public function channels(): HasMany
    {
        return $this->hasMany(Channel::class, 'owner_id');
    }

    public function channelSubscriptions(): HasMany
    {
        return $this->hasMany(ChannelSubscriber::class);
    }

    public function tweets(): HasMany
    {
        return $this->hasMany(Tweet::class);
    }

    public function tweetLikes(): HasMany
    {
        return $this->hasMany(TweetLike::class);
    }

    public function tweetRetweets(): HasMany
    {
        return $this->hasMany(TweetRetweet::class);
    }

    public function tweetBookmarks(): HasMany
    {
        return $this->hasMany(TweetBookmark::class);
    }

    public function circles(): HasMany
    {
        return $this->hasMany(Circle::class);
    }

    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
    }

    public function sentFriendRequests(): HasMany
    {
        return $this->hasMany(Friend::class, 'sender_id');
    }

    public function receivedFriendRequests(): HasMany
    {
        return $this->hasMany(Friend::class, 'receiver_id');
    }

    public function getFriendsAttribute()
    {
        $sent = $this->sentFriendRequests()
            ->where('status', 'accepted')
            ->with('receiver')
            ->get()
            ->pluck('receiver');

        $received = $this->receivedFriendRequests()
            ->where('status', 'accepted')
            ->with('sender')
            ->get()
            ->pluck('sender');

        return $sent->concat($received);
    }

    public function getPendingReceivedRequestsAttribute()
    {
        return $this->receivedFriendRequests()
            ->where('status', 'pending')
            ->with('sender')
            ->get();
    }

    public function getPendingSentRequestsAttribute()
    {
        return $this->sentFriendRequests()
            ->where('status', 'pending')
            ->with('receiver')
            ->get();
    }

    public function hasFriendRequestFrom($userId): bool
    {
        return $this->receivedFriendRequests()
            ->where('sender_id', $userId)
            ->where('status', 'pending')
            ->exists();
    }

    public function isFriendWith($userId): bool
    {
        return Friend::where(function ($q) use ($userId) {
            $q->where('sender_id', $this->id)->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('receiver_id', $this->id);
        })->where('status', 'accepted')->exists();
    }
}
