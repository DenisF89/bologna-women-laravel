<?php

namespace Database\Seeders;

use App\Models\Opponent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OpponentsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $opponents = config('opponents');

        foreach($opponents as $opponent){

            $newOpponent = new Opponent();

            $newOpponent->name = $opponent['name'];
            $newOpponent->category = $opponent['category'];
            $newOpponent->logo = $opponent['logo'];
            $newOpponent->city = $opponent['city'];
            $newOpponent->description = $opponent['description'];

            $newOpponent->save();
        }
    }
}
