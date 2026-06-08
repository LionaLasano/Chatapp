<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sticker extends Model
{
    protected $fillable = ['sticker_pack_id', 'file_path', 'emoji', 'order'];

    public function stickerPack(): BelongsTo
    {
        return $this->belongsTo(StickerPack::class);
    }
}
