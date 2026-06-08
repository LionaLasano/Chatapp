<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StickerPack extends Model
{
    protected $fillable = ['name', 'title', 'user_id', 'is_animated'];

    protected function casts(): array
    {
        return [
            'is_animated' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function stickers(): HasMany
    {
        return $this->hasMany(Sticker::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_sticker_packs');
    }
}
