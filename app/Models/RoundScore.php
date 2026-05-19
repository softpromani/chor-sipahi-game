<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoundScore extends Model
{
    protected $guarded = [];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }
}
