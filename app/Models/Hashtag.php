<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Hashtag extends Model
{
    protected $fillable = ['tag'];

    public function tweets(): BelongsToMany
    {
        return $this->belongsToMany(Tweet::class, 'tweet_hashtags');
    }
}
