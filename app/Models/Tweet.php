<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tweet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'parent_id', 'content', 'location', 'device',
        'audience', 'reply_permission', 'is_quote', 'quoted_tweet_id',
    ];

    protected function casts(): array
    {
        return [
            'is_quote' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Tweet::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Tweet::class, 'parent_id');
    }

    public function quotedTweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class, 'quoted_tweet_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(TweetMedia::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(TweetLike::class);
    }

    public function retweets(): HasMany
    {
        return $this->hasMany(TweetRetweet::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(TweetBookmark::class);
    }

    public function views(): HasMany
    {
        return $this->hasMany(TweetView::class);
    }

    public function hashtags(): BelongsToMany
    {
        return $this->belongsToMany(Hashtag::class, 'tweet_hashtags');
    }

    public function mentions(): HasMany
    {
        return $this->hasMany(Mention::class);
    }
}
