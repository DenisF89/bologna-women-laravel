<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    private function getCurrentSeason(){

        $year = now()->year;
        if (now()->month <= 6)
            {$currentSeason = ($year - 1) . '/' . $year;}
        else
            {$currentSeason = $year . '/' . ($year + 1);}
        return $currentSeason;
    }

    public function index(){

        $currentSeason = $this->getCurrentSeason();

        $teams = Team::where('season', $currentSeason)
                    ->get();

        return response()->json(
            [
                "success" => true,
                "data" => $teams
            ]
        );

    }

    public function show(Team $team)
    {
        $team->load(
            [
                'players'=> function ($query) {
                    $query->orderBy('player_team.shirt_number');   //ordino per colonna dentro pivot player_team
                    },
                'games' => function ($query) {
                    $query->with('opponent')->orderBy('played_at'); //with carica anche opponent e ordina i games per data
                    },
            ]);

        return response()->json(
            [
                "success" => true,
                "data" => $team
            ]
        );
    }
}
