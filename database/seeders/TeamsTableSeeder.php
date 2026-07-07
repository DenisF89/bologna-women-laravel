<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = config('teams');

        foreach($teams as $team){
            $newTeam = new Team();

            $newTeam->name = $team['name'];
            $newTeam->category = $team['category'];
            $newTeam->season = $team['season'];
            $newTeam->logo = $team['logo'];
            $newTeam->image = $team['image'];
            $newTeam->description = $team['description'];

            $newTeam->save();
        }
    }
}
