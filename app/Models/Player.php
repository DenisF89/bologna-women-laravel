<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //relazione con team
    public function teams(){
        return $this->belongsToMany(Team::class)
        ->withPivot([   //colonne della pivot
            'photo',
            'role',
            'shirt_number',
        ])
        ->withTimestamps(); //gestisce i timestamps della pivot
    }
}
