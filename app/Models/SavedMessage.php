<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavedMessage extends Model
{
    protected $fillable = ['user_id', 'savable_id', 'savable_type'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function savable()
    {
        return $this->morphTo();
    }
}
