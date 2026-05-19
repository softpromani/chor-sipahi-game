<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Round extends Model
{
    protected $guarded = [];
    
    public function scores()
    {
        return $this->hasMany(RoundScore::class);
    }
}
