<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PlayerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     private function validateData(Request $request, bool $isStore, ?Player $player = null)
    {
        return $request->validate(
        [
            "first_name" => "required|string|max:255",
            "last_name" => "required|string|max:255",
            "birth_date" => "required|date|after_or_equal:1970-01-01|before_or_equal:today",
            "nationality" => "required|string|max:255",
            "address" => "nullable|string|max:255",
            "city" => "nullable|string|max:255",
            "post_code" => "nullable|regex:/^\d{5}$/",
            "fiscal_code" => "required|string|size:16|regex:/^[A-Z0-9]{16}$/|unique:players,fiscal_code"
            . (!$isStore && $player ? ','.$player->id : ''),
            "phone" => "nullable|string|max:30|regex:/^[0-9+\s().-]+$/",
            "career" => "nullable|string",
            "photo" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048"
            . ($isStore ? "|required_with:alt" : ""),   //condizione se controllo in store o update. Campo img obbligatorio se inserito un alt
            "alt" => "nullable|string|max:255",
            'team_id' => 'nullable|exists:teams,id|required_with:photo,role,shirt_number',
            "role" => "nullable|in:".implode(",", config("roles", [])),
            "shirt_number" => "nullable|integer|between:1,30|".
            //USO REGOLA PER NON AVERE DUE GIOCATRICI CON LO STESSO NUMERO NELLA STESSA SQUADRA
            Rule::unique('player_team', 'shirt_number')                     //numero maglia univoco sulla pivot
                ->where('team_id', $request->team_id)                       //nella stessa squadra
                ->when(!$isStore && $player,                                //ma se siamo nell'update del player e il numero è già esistente nel database
                    fn ($rule) => $rule->ignore($player->id, 'player_id')   //ignora il controllo sul record del player sulla pivot
                    ),
            'teams' => 'nullable|array',
            'teams.*' => 'integer|exists:teams,id',
        ],
        [
            "first_name.required" => "Il nome è obbligatorio.",
            "first_name.string" => "Il nome deve essere un testo.",
            "first_name.max" => "Il nome è troppo lungo.",

            "last_name.required" => "Il cognome è obbligatorio.",
            "last_name.string" => "Il cognome deve essere un testo.",
            "last_name.max" => "Il cognome è troppo lungo.",

            "birth_date.required" => "La data di nascita è obbligatoria.",
            "birth_date.date" => "La data di nascita non è valida.",
            "birth_date.after_or_equal" => "La data di nascita non può essere precedente al 1° gennaio 1970.",
            "birth_date.before_or_equal" => "La data di nascita non può essere successiva a oggi.",

            "nationality.required" => "La nazionalità è obbligatoria.",
            "nationality.string" => "La nazionalità deve essere un testo.",
            "nationality.max" => "La nazionalità è troppo lunga.",

            "address.string" => "L'indirizzo deve essere un testo.",
            "address.max" => "L'indirizzo non può superare i 255 caratteri.",

            "city.string" => "La città deve essere un testo.",
            "city.max" => "Il nome della città è troppo lungo.",

            "post_code.regex" => "Il CAP deve essere composto da 5 cifre.",

            "fiscal_code.required" => "Il codice fiscale è obbligatorio.",
            "fiscal_code.string"   => "Il codice fiscale deve essere un testo.",
            "fiscal_code.size"     => "Il codice fiscale deve essere composto da 16 caratteri.",
            "fiscal_code.regex"    => "Il codice fiscale può contenere solamente lettere e numeri.",
            "fiscal_code.unique"   => "Esiste già una calciatrice con questo codice fiscale.",

            "phone.required" => "Il numero di telefono è obbligatorio.",
            "phone.string"   => "Il numero di telefono deve essere un testo.",
            "phone.max"      => "Il numero di telefono è troppo lungo.",
            "phone.regex"    => "Il numero di telefono non è valido.",

            "career.string" => "Le informazioni devono essere un testo.",
            "career.max"    => "Il testo è troppo lungo.",

            "photo.image" => "Il file selezionato deve essere un'immagine.",
            "photo.mimes" => "L'immagine deve essere in formato jpg, jpeg, png o webp.",
            "photo.max"   => "L'immagine non può superare i 2 MB.",

            "alt.string" => "La descrizione dell'immagine deve essere un testo.",
            "alt.max"    => "La descrizione dell'immagine è troppo lunga.",

            "team_id.exists" => "Squadra non esistente",
            "team_id.required_with" => "Scegliere una squadra se si seleziona ruolo, numero o foto",

            "role.in" => "Il ruolo selezionato non è valido.",

            "shirt_number.integer" => "Il numero di maglia deve essere un numero.",
            "shirt_number.between" => "Il numero di maglia deve essere compreso tra 1 e 30.",
            "shirt_number.unique" => "Esiste già una giocatrice con questo numero di maglia nella squadra.",

            "teams.array" => "Valori delle squadre non validi",
            "teams.*.integer" => "Valori delle squadre non validi",
            "teams.*.exists" => "Relazione con squadra non esistente",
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

    public function index(Request $request)
    {
        //Visualizzo giocatrici sola della season attuale

        //Recupero la season attuale
        if($request->filled('season')){
            $currentSeason = $request['season'];
        }else{
            $currentSeason = $this->getCurrentSeason();
        }
        if($request->filled('category')){
            $category = $request['category'];
        }else{
            $category = 'Prima Squadra';
        }

        //carica solo le giocatrici della stagione attuale
        $players = Player::whereHas('teams', function($query) use($currentSeason,$category) { //use()per usare la variabile fuori
            $query->where('teams.season', $currentSeason)
            ->where('teams.category', $category);
        })
        //per ogni giocatrice carica la squadra associata
        ->with(['teams' => function ($query) use ($currentSeason,$category) {
            $query->where('teams.season', $currentSeason)
            ->where('teams.category', $category);
        }])
        ->orderBy('last_name')
        ->get();

        //FILTRI
        //Carico tutte le stagioni per il filtro select
        $seasons = Team::all()
        ->pluck('season')->unique()->sortDesc()->values();
        //carico tutte le categorie per il filtro select
        $categories = collect(config('teams'))->pluck('category')->unique()->values()->toArray();

        return view('admin.players.index', compact('players', 'currentSeason', 'seasons', 'categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $currentSeason = $this->getCurrentSeason();

        $teams = Team::where('season', $currentSeason)
        ->orderBy('category')
        ->get();

        return view('admin.players.create', compact('teams', 'currentSeason'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validazione dei dati
        $data = $this->validateData($request, true);  //true per passare parametro isStore (controllo validazione solo per lo store)

        $playerData = Arr::except($data, ['team_id','role','shirt_number','photo','alt']);

        $newPlayer = new Player();

        foreach ($playerData as $key => $value) {
            $newPlayer->$key = $value ?? null;
        }

        $newPlayer->save();

        $img_path = null;
        //controllo se nell'array data esiste la chiave "photo" (quindi se è stato caricato un file)
        if(array_key_exists("photo",$data))
            {
                $img_path = Storage::putFile('players', $data['photo']); //putFile rinomina univocamente l'immagine
            }

        if($request->has('team_id')){
            $newPlayer->teams()->attach($data['team_id'],   //relazione molti a molti, primo parametro rappresenta record (riga)
            [                                               //secondo paramentro rappresenta le colonne extra della relazione sulla riga
                'role' => $data['role'] ?? null,
                'shirt_number' => $data['shirt_number'] ?? null,
                'photo' => $img_path,
                //'alt' => $data['alt'] ?? null,
            ]);
        }
        return redirect()->route("admin.players.show", $newPlayer);
    }

    /**
     * Display the specified resource.
     */
    public function show(Player $player)
    {
        $currentSeason = $this->getCurrentSeason();

        $currentTeam = $player->teams->firstWhere('season', $currentSeason);

        return view('admin.players.show', compact('player', 'currentSeason', 'currentTeam'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Player $player)
    {
        $teams = Team::all();
        return view('admin.players.edit', compact('player','teams'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Player $player)
    {
        //validazione dei dati
        $data = $this->validateData($request, false, $player);  //true per passare parametro isStore (controllo validazione solo per lo store)

        $playerData = Arr::except($data, ['team_id','role','shirt_number','photo','alt', 'teams']);

        foreach ($playerData as $key => $value) {
            $player->$key = $value ?? null;
        }

        $player->update();

        //INSERIMENTO RELAZIONI CON SQUADRE

        if($request->has('teams')){                      //se nella richiesta c'è il parametro teams
             $player->teams()->sync($data['teams']);     //sincronizza le relazioni= salva id non presenti in db, cancella gli id non presenti in tecs
        }
        else{$player->teams()->detach();}                //se non c'è parametro teams, vuol dire che nessun checkbox è stato selezionato e quindi cancella tutte le relazioni del player con le squadre


        return redirect()->route("admin.players.show", $player);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Player $player)
    {

        $player->load('teams');

        $photos = $player->teams
            ->pluck('pivot.photo')  //crea collection dei valori nella colonna photo
            ->filter()              //tieni solo i record valorizzati
            ->values();             //riordina indici collection

            foreach($photos as $photo)
            {
                Storage::delete($photo); // cancella file da storage
            }

        //$player->teams()->detach(); //cancella relazioni pivot ma non serve perché le colonne pivot hanno cascadeOnDelete()

        $player->delete();

        return redirect()->route("admin.players.index")
                        //->with('success', 'Giocatrice eliminata correttamente.')
                        ;
    }
}
