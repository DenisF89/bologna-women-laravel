<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    //relazione con team
    public function team(){
        return $this->belongsTo(Team::class);
    }
}
