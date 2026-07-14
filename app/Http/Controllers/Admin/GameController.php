<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Game;
use App\Models\Opponent;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GameController extends Controller
{

    //validazione form Store/Edit
    private function validateData(Request $request, bool $isStore, ?Game $game = null)
    {
        /*
        * Unisco i campi date e time del form nel campo played_at
        * presente nella tabella games.
        */
        if ($request->filled('date') && $request->filled('time')) {
            $request->merge(['played_at' => $request->date.' '.$request->time]);
        }

        return $request->validate(
            [
                "competition" => "nullable|string|max:255",
                "date" => "required|date_format:Y-m-d",
                "time" => "required|date_format:H:i",
                "played_at" => [
                    "required",
                    "date_format:Y-m-d H:i",

                    Rule::unique('games', 'played_at')
                        ->where('team_id', $request->team_id)
                        ->where('opponent_id', $request->opponent_id)
                        ->when(
                            !$isStore && $game,
                            fn ($rule) => $rule->ignore($game->id)
                        ),
                ],
                "location" => "nullable|string|max:255",
                "is_home" => "required|boolean",
                "phase" => "nullable|string|max:255",
                "team_score" => [
                    "nullable","integer","between:0,20",
                    "required_if:status,played",          //obbligatorio se partita giocata
                    "prohibited_unless:status,played"     //proibito se partita da disputare
                ],
                "opponent_score" => [
                    "nullable","integer","between:0,20",
                    "required_if:status,played",          //obbligatorio se partita giocata
                    "prohibited_unless:status,played"     //proibito se partita da disputare
                ],

                "status" => "required|in:scheduled,played,to_reschedule",
                "notes" => "nullable|string",
                "team_id" => "required|integer|exists:teams,id",
                "opponent_id" => "required|integer|exists:opponents,id",
            ],
            [
                "competition.string" => "Il nome della competizione deve essere un testo.",
                "competition.max" => "Il nome della competizione è troppo lunga.",

                "date.required" => "La data della partita è obbligatoria.",
                "date.date_format" => "La data della partita non è valida.",

                "time.required" => "L'ora della partita è obbligatoria.",
                "time.date_format" => "L'ora della partita non è valida.",

                "played_at.required" => "La data e l'ora della partita sono obbligatorie.",
                "played_at.date_format" => "La data o l'ora della partita non sono valide.",
                "played_at.unique" => "Esiste già una partita con questa squadra, questo avversario e questa data.",

                "location.string" => "Il luogo deve essere un testo.",
                "location.max" => "Il luogo è troppo lungo.",

                "is_home.required" => "Devi indicare se la partita è in casa o in trasferta.",
                "is_home.boolean" => "Valore non valido.",

                "phase.string" => "La fase deve essere un testo.",
                "phase.max" => "il testo è troppo lungo.",

                "team_score.required_if" => "Il punteggio della squadra è obbligatorio quando la partita è stata giocata.",
                "team_score.prohibited_unless" => "Il punteggio della squadra può essere inserito solo per una partita giocata.",
                "team_score.integer" => "Il punteggio della squadra deve essere un numero intero.",
                "team_score.between" => "Il punteggio della squadra deve essere compreso tra 0 e 20.",

                "opponent_score.required_if" => "Il punteggio dell'avversario è obbligatorio quando la partita è stata giocata.",
                "opponent_score.prohibited_unless" => "Il punteggio dell'avversario può essere inserito solo per una partita giocata.",
                "opponent_score.integer" => "Il punteggio dell'avversario deve essere un numero intero.",
                "opponent_score.between" => "Il punteggio dell'avversario deve essere compreso tra 0 e 20.",

                "status.required" => "Lo stato della partita è obbligatorio.",
                "status.in" => "Lo stato selezionato non è valido.",

                "notes.string" => "Le note devono essere un testo.",

                "team_id.required" => "La squadra è obbligatoria.",
                "team_id.integer" => "La squadra selezionata non è valida.",
                "team_id.exists" => "La squadra selezionata non esiste.",

                "opponent_id.required" => "L'avversario è obbligatorio.",
                "opponent_id.integer" => "L'avversario selezionato non è valido.",
                "opponent_id.exists" => "L'avversario selezionato non esiste."
            ]
        );
}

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
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        //Recupero la season attuale
        if($request->filled('season')){
            $currentSeason = $request['season'];
        }else{
            $currentSeason = $this->getCurrentSeason();
        }
        //recupero la categoria
        if($request->has('category')){
            $category = $request['category'];
        }else{
            $category = 'Prima Squadra';
        }

        $games = Game::whereHas('team', function($query) use($currentSeason,$category) { //use()per usare la variabile fuori
            $query->where('teams.season', $currentSeason);

            if ($category !== '') {
                $query->where('teams.category', $category);
            }
        })
        ->orderBy('played_at','asc')
        ->get();

        $nextGame = $games->firstWhere('status', 'scheduled');

        //FILTRI
        //Carico tutte le stagioni per il filtro select
        $seasons = Team::all()
        ->pluck('season')->unique()->sortDesc()->values();
        //carico tutte le categorie per il filtro select
        $categories = collect(config('teams'))->pluck('category')->unique()->values()->toArray();

        return view('admin.games.index', compact('games', 'seasons', 'categories', 'currentSeason', 'nextGame'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $currentSeason = $this->getCurrentSeason();
        $teams = Team::where('season',$currentSeason)->get();
        $opponents = Opponent::all();

        return view('admin.games.create', compact('teams','opponents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $data = $this->validateData($request, true);  //true per passare parametro isStore (controllo validazione solo per lo store)

         unset($data['date'], $data['time']);   //non carico i dati degli input perché ho fatto merge in 'played_at'

         if ($data["status"] !== "played") {    //metto a null il valore dei punteggi se lo status non è 'played'
                $data["team_score"] = null;
                $data["opponent_score"] = null;
        }

         $newGame = new Game();

        foreach ($data as $key => $value) {
            $newGame->$key = $value ?? null;
        }

        $newGame->save();

        return redirect()->route("admin.games.show", $newGame);
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        return view('admin.games.show', compact('game'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Game $game)
    {
        $currentSeason = $this->getCurrentSeason();
        $teams = Team::where('season',$currentSeason)->get();
        $opponents = Opponent::all();

        return view('admin.games.edit', compact('game','teams','opponents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $data = $this->validateData($request, false, $game);  //true per passare parametro isStore (controllo validazione solo per lo store)

         unset($data['date'], $data['time']);   //non carico i dati degli input perché ho fatto merge in 'played_at'

         if ($data["status"] !== "played") {    //metto a null il valore dei punteggi se lo status non è 'played'
                $data["team_score"] = null;
                $data["opponent_score"] = null;
        }

        foreach ($data as $key => $value) {
            $game->$key = $value ?? null;
        }

        $game->update();

        return redirect()->route("admin.games.show", $game);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
            $game->delete();

             return redirect()->route("admin.games.index")
                        ->with('success', 'Partita eliminata correttamente.')
                        ;
    }
}
