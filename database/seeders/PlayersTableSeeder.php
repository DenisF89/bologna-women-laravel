<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;

class PlayersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        //variabili
            $roles = array_merge(
                array_fill(0, 3, 'Portiere'),
                array_fill(0, 7, 'Difensore'),
                array_fill(0, 7, 'Centrocampista'),
                array_fill(0, 5, 'Attaccante')
            );
            shuffle($roles);


            $nationalities = array_merge(
                array_fill(0, 15, 'Italiana'),
                ['Francese', 'Inglese', 'Rumena', 'Olandese', 'Marocchina', 'Argentina', 'Statunitense']);
            shuffle($nationalities);

            $firstTeam = Team::where('category', 'Prima Squadra')
                        ->where('season', '2026/2027')
                        ->firstOrFail(); //trova il primo o interrompe esecuzione

            //$teamIds = Team::pluck('id')->toArray();

        //creo records
        for ($i = 0; $i < 22; $i++) {
            $newPlayer = new Player();

            $newPlayer->first_name = $faker->firstNameFemale();
            $newPlayer->last_name = $faker->lastName();
            $newPlayer->birth_date = $faker->dateTimeBetween('-35 years', '-20 years')->format('Y-m-d');
            $newPlayer->nationality = $nationalities[$i];

            $newPlayer->fiscal_code = $faker->unique()->taxId();
            $newPlayer->address = $faker->streetAddress();
            $newPlayer->city = $faker->city();
            $newPlayer->post_code = $faker->postcode();
            $newPlayer->phone = $faker->phoneNumber();

            $newPlayer->career = $faker->paragraphs(3, true);

            $newPlayer->user_id = null;

            $newPlayer->save();

            $newPlayer->teams()->attach($firstTeam->id,
            [
                'photo' => null,
                'role' => $roles[$i],
                'shirt_number' => $faker->unique()->numberBetween(1, 30)
            ]);

        }
    }
}
