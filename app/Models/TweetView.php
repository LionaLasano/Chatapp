<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TweetView extends Model
{
    protected $fillable = ['tweet_id', 'ip_address', 'user_agent'];

    public function tweet(): BelongsTo
    {
        return $this->belongsTo(Tweet::class);
    }
}
