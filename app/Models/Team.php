<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    //relazione con Player
    public function players()
    {
        return $this->hasMany(Player::class);
    }
}
