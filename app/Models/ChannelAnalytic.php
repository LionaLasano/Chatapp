<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelAnalytic extends Model
{
    protected $fillable = [
        'channel_id', 'date', 'new_subscribers',
        'unsubscribers', 'total_views',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'new_subscribers' => 'integer',
            'unsubscribers' => 'integer',
            'total_views' => 'integer',
        ];
    }

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class);
    }
}
