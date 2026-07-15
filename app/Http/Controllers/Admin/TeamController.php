<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{

    private function validateData(Request $request, bool $isStore)
    {
        return $request->validate(

        [
            "name" => "required|string|max:255",
            "category" => "required|string|max:255",
            "season" => "required|integer|min:2020|max:2050",
            "description" => "nullable|string",
            "image" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048"  //null o tipo image, formato jpg o png, grandezza max 2M (2048 kb)
            . ($isStore ? '|required_with:alt' : ''),   //condizione se controllo in store o update. Campo img obbligatorio se inserito un alt
            "alt" => "nullable|string|max:255", //|required_with:image se c'è image è obbligatorio l'alt
            "logo" => "nullable|image|mimes:jpg,jpeg,png,webp|max:2048"
        ],
        [
            "name.required" => "Il nome della squadra è obbligatorio.",
            "name.string" => "Il nome deve essere un testo.",
            "name.max" => "Il nome della squadra è troppo lungo.",
            "category.required" => "Occorre scegliere una categoria.",
            "category.string" => "Formato categoria errato.",
            "category.max" => "Formato categoria errato.",
            "season.required" => "Occorre indicare la stagione. Es:2026/2027.",
            "season.integer" => "Formato stagione errato.",
            "season.min" => "La stagione non può essere inferiore al 2020.",
            "season.max" => "La stagione non può essere superiore al 2050.",
            "description.string" => "La descrizione deve essere un testo.",
            "image.image" => "Il file caricato deve essere un'immagine.",
            "image.mimes" => "L'immagine deve essere in formato jpg,png o webp.",
            "image.max" => "L'immagine non può superare i 2 MB.",
            "image.required_with" => "la descrizione img non fa riferimento a nessuna immagine.",
            "alt.string" => "la descrizione dell'immagine deve essere un testo.",
            "alt.max" => "la descrizione dell'immagine è troppo lunga.",
            "logo.image" => "Il file caricato deve essere un'immagine.",
            "logo.mimes" => "L'immagine deve essere in formato jpg,png o webp.",
            "logo.max" => "L'immagine non può superare i 2 MB.",
        ]

        );
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::all();

        return view('admin.teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = collect(config('teams'))
        ->pluck('category')     // prendi tutte le category
        ->unique()              // rimuovi eventuali duplicati
        ->values()              // riordina gli indici da 0
        ->toArray();            // trasforma in array PHP

        return view('admin.teams.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validazione dei dati
        $data = $this->validateData($request, true);  //true per passare parametro isStore (controllo validazione solo per lo store)

        //trasforma anno in stagione
        $season = (int) $data['season'];
        $seasonText = $season.'/'.($season + 1);

        $newTeam = new Team();

        $newTeam->name = $data["name"];
        $newTeam->category = $data["category"];
        $newTeam->season = $seasonText;
        $newTeam->description = $data["description"] ?? null;

        //controllo se nell'array data esiste la chiave "image" (quindi se è stato caricato un file)
        if(array_key_exists("image",$data))
            {
                $img_path = Storage::putFile('teams', $data['image']); //putFile rinomina univocamente l'immagine
                $newTeam->image = $img_path;
                //$newTeam->alt = $data['alt'];
            }

        if(array_key_exists("logo",$data))
            {
                $logo_path = Storage::putFile('teams', $data['logo']);
                $newTeam->logo = $logo_path;
            }

        $newTeam->save();

        return redirect()->route("admin.teams.show", $newTeam)
                        ->with( 'success','Squadra creata correttamente.' );
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        return view('admin.teams.show', compact('team'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        $categories = collect(config('teams'))
        ->pluck('category')     // prendi tutte le category
        ->unique()              // rimuovi eventuali duplicati
        ->values()              // riordina gli indici da 0
        ->toArray();            // trasforma in array PHP

        return view('admin.teams.edit', compact('team','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        ///validazione dei dati
        $data = $this->validateData($request, false);  //false per passare parametro isStore false

        //trasforma anno in stagione
        $season = (int) $data['season'];
        $seasonText = $season.'/'.($season + 1);

        $team->name = $data["name"];
        $team->category = $data["category"];
        $team->season = $seasonText;
        $team->description = $data["description"] ?? null;

        //controllo se nell'array data esiste la chiave "image" (quindi se è stato caricato un file)
        if(array_key_exists("image",$data))
            {
                $img_path = Storage::putFile('teams', $data['image']);
                $team->image = $img_path;
                //$team->alt = $data['alt'];
            }
        if(array_key_exists("logo",$data))
            {
                $logo_path = Storage::putFile('teams', $data['logo']);
                $team->logo = $logo_path;
            }

        $team->update();

        return redirect()->route("admin.teams.show", $team)
                        ->with( 'success','Squadra modificata correttamente.' );
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        //CONTROLLO RELAZIONE CON GAMES: elimina solo le squadre che non abbiano già disputato una partita

        $hasPlayedGames = $team->games()
            ->where('status', 'played')
            ->exists();                     //bool

        if ($hasPlayedGames) {
            return back()                   //pagina precedente
            ->with(                         //salva nella sessione messaggio error
                'error',
                'Non puoi eliminare questa squadra perché ha già disputato almeno una partita.'
            );
        }

        // Elimino prima le partite non disputate
        $team->games()
            ->whereNot('status', 'played') //whereNot seleziona tutti i record con status diverso da 'played'
            ->delete();


        //salvo il path immagini in variabili
         $imagePath = $team->image;
         $logoPath = $team->logo;

        $team->delete();
        if ($imagePath) {
            Storage::delete($team->image);
        }

        if ($logoPath) {
            Storage::delete($team->logo);
        }

        return redirect()
            ->route('admin.teams.index')
            ->with(
                'success',
                'Squadra e partite non disputate eliminate correttamente.'
            );
    }

}
