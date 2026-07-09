<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //relazione con Player
    public function players()
    {
        return $this->belongsToMany(Player::class)
        ->withPivot([   //colonne della pivot
            'photo',
            'role',
            'shirt_number',
        ])
        ->withTimestamps(); //gestisce i timestamps della pivot
    }
}
