<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $casts = [
        'birth_date' => 'date',    //Converte il valore letto dal database in un oggetto data Carbon e non stringa per usare format(d-m-y)
    ];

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
