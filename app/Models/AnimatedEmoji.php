<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnimatedEmoji extends Model
{
    protected $fillable = ['emoji', 'animation_path'];
}
