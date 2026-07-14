<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{

    protected $casts = [
        'played_at' => 'datetime',
        'is_home' => 'boolean',
    ];

    public function opponent(){
        return $this->belongsTo(Opponent::class);
    }
    public function team(){
        return $this->belongsTo(Team::class);
    }
}
