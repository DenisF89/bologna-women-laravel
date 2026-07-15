# Bologna Women Laravel

## Laravel Web API + Backoffice

Applicazione backend sviluppata con Laravel per la gestione dei dati del progetto Bologna FC Women.

Il backend espone API REST consumate dal frontend React e include un backoffice amministrativo realizzato con Blade.

## Descrizione

Il progetto permette di gestire dati relativi a squadre, giocatrici, avversarie e partite del settore femminile del Bologna.

Laravel si occupa di:

- Gestione delle squadre
- Gestione delle giocatrici
- Gestione delle partite 
- Gestione delle avversarie
- Gestione delle relazioni 
- Upload di immagini e loghi
- Esposizione dei dati tramite API REST
- Backoffice protetto da autenticazione

## Funzionalità principali

- CRUD squadre
- CRUD giocatrici
- CRUD partite
- Seeder per squadre, giocatrici, avversarie e calendario
- Relazione molti-a-molti tra squadre e giocatrici
- Relazione uno-a-molti tra squadre e partite
- Relazione uno-a-molti tra avversarie e partite
- API JSON per il frontend React
- Upload immagini tramite storage Laravel

## Tecnologie utilizzate

- Laravel
- PHP
- Blade
- Laravel Breeze
- MySQL
- Eloquent ORM
- API REST
- Bootstrap
- Laravel Storage

## Installazione

Clonare il progetto e installare le dipendenze PHP:

```bash
composer install
```

Creare il file `.env`:

```bash
cp .env.example .env
```

Generare la chiave dell'applicazione:

```bash
php artisan key:generate
```

Configurare il database nel file `.env`:

```env
DB_DATABASE=bologna_women
DB_USERNAME=root
DB_PASSWORD=
```

Eseguire le migration e i seeder:

```bash
php artisan migrate:fresh --seed
```

Creare il link simbolico per le immagini:

```bash
php artisan storage:link
```

Avviare il server Laravel:

```bash
php artisan serve
```

## API

Il backend espone endpoint API utilizzati dal frontend React.

Esempi:

```text
GET /api/teams
GET /api/teams/{id}
GET /api/players
GET /api/games
```

La risposta viene restituita in formato JSON:

```php
return response()->json([
    "success" => true,
    "data" => $team
]);
```

## Relazioni principali

### Squadre e giocatrici

Una squadra può avere molte giocatrici e una giocatrice può appartenere a più squadre.

La relazione viene gestita tramite tabella pivot:

```text
player_team
```

La pivot contiene anche dati sportivi specifici:

- ruolo
- numero di maglia
- foto

### Squadre e partite

Una squadra può avere molte partite.

```text
teams 1 - N games
```

### Avversarie e partite

Una avversaria può essere associata a molte partite.

```text
opponents 1 - N games
```

## Collegamento con React

Il frontend React comunica con Laravel tramite chiamate Axios.

Esempio:

```javascript
axios.get(import.meta.env.VITE_API_URL + "/teams");
```

Le immagini vengono caricate tramite URL pubblico dello storage Laravel:

```text
http://localhost:8000/storage
```

## Obiettivo del progetto

L’obiettivo è realizzare una piattaforma separata tra backend e frontend:

- Laravel gestisce dati, autenticazione, CRUD e API
- React gestisce l’interfaccia pubblica lato utente

## Stato del progetto

Progetto attualmente in sviluppo.

## Autore

**Denis Filippini**
