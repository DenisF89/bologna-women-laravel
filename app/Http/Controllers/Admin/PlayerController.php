<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    //calcolo la stagione corrente
    private function getCurrentSeason(){
        $year = now()->year;

        if (now()->month <= 6) {
            $currentSeason = ($year - 1) . '/' . $year;
        } else {
            $currentSeason = $year . '/' . ($year + 1);
        }
        return $currentSeason;
    }

    //recupero la squadra associata alla giocatrice per la stagione corrente
    private function getCurrentTeam(Player $player, string $season){
        $player->load(['teams' => function ($query) use ($season) {
            $query->where('season', $season);
        }]);
        return $player->teams->first();
    }


    public function index()
    {
        //Visualizzo giocatrici sola della season attuale

        //Recupero la season attuale
        $currentSeason = $this->getCurrentSeason();

        //carica solo le giocatrici della stagione attuale
        $players = Player::whereHas('teams', function($query) use($currentSeason) { //use()per usare la variabile fuori
            $query->where('teams.season', $currentSeason);
        })
        //carica la squadra attuale
        ->with(['teams' => function ($query) use ($currentSeason) {
            $query->where('teams.season', $currentSeason);
        }])
        ->orderBy('last_name')
        ->get();

        return view('admin.players.index', compact('players', 'currentSeason'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $teams = Team::all();
        return view('admin.players.create', compact('teams'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player)
    {
        $currentSeason = $this->getCurrentSeason();
        $currentTeam = $this->getCurrentTeam($player, $currentSeason);

        return view('admin.players.show', compact('player', 'currentSeason', 'currentTeam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
