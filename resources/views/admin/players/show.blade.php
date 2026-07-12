@extends('layouts.admin')

@section('title', $player->first_name.' '.$player->last_name)

@section('page-title', $player->first_name.' '.$player->last_name)

@section('page-description')
    {{ $currentTeam->name ?? 'Nessuna squadra' }} - Stagione {{ $currentSeason }}
@endsection

@section('page-actions')
    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('admin.players.index') }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            Torna alla lista
        </a>

        <a href="{{ route('admin.players.edit', $player) }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-pencil"></i>
            Modifica
        </a>



                <!-- Button trigger modal -->
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{ $player->id }}">
                     <i class="bi bi-trash"></i>
                     Elimina
                </button>


                <x-modal :data="$player" prefix="players" />



    </div>
@endsection

@section('content')


    <div class="card">
        <div class="card-body p-3">

            <div class="row g-3">

                <div class="col-12 col-lg-4">

                    <div class="player-cover-wrapper mx-auto mx-md-0 overflow-hidden">

                        <div class="bg-light border rounded-3  d-flex flex-column align-items-center justify-content-center text-secondary player-cover">

                            <img src="{{ asset('storage/' . ($currentTeam?->pivot?->photo ?? 'players/player_icon_ph.png')) }}"
                            class="img-fluid rounded-3 w-100 h-100 object-fit-cover ">
                        </div>
                    </div>

                </div>

                <div class="col-12 col-lg-4 p-3">
                    <div class="row g-4">

                        {{-- Colonna sinistra --}}
                        <div class="col-6">

                            <div class="mb-2">
                                <small class="text-secondary d-block">Nome</small>
                                <div class="fw-semibold">{{ $player->first_name }}</div>
                            </div>

                            <div class="mb-2">
                                <small class="text-secondary d-block">Cognome</small>
                                <div class="fw-semibold">{{ $player->last_name }}</div>
                            </div>

                            <div class="mb-2">
                                <small class="text-secondary d-block">Data di nascita</small>
                                <div class="fw-semibold">{{ $player->birth_date?->format('d-m-Y') }} ({{ $player->birth_date?->age }} anni)</div>
                            </div>

                            <div class="mb-2">
                                <small class="text-secondary d-block">Nazionalità</small>
                                <div class="fw-semibold">{{ $player->nationality }}</div>
                            </div>
                            <div class="mb-2">
                                <small class="text-secondary d-block">Ruolo</small>
                                <div class="fw-semibold">{{ $currentTeam?->pivot?->role ?? '-' }}</div>
                            </div>
                            <div class="mb-2">
                                <small class="text-secondary d-block">Maglia n.</small>
                                <div class="fw-semibold">{{ $currentTeam?->pivot?->shirt_number ?? '-' }}</div>
                            </div>
                            <div class="mb-2">
                                <small class="text-secondary d-block">Squadra</small>
                                <div class="fw-semibold">{{ $currentTeam?->name ?? '-' }}</div>
                            </div>

                        </div>

                        {{-- Colonna destra --}}
                        <div class="col-6">

                            <div class="mb-2">
                                <small class="text-secondary d-block">Indirizzo</small>
                                <div class="fw-semibold">
                                    <div>{{ $player->address }}</div>
                                    <div>{{ $player->post_code }} - {{ $player->city }}</div>
                                </div>
                            </div>
                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Codice Fiscale</small>
                                <div class="fw-semibold">{{ $player->fiscal_code }}</div>
                            </div>
                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Telefono</small>
                                <div class="fw-semibold">{{ $player->phone }}</div>
                            </div>
                             <div class="mb-4">
                                <small class="text-secondary d-block mb-2">E-mail</small>
                                <div class="fw-semibold">
                                    @if($player->mail)
                                        {{ $player->mail }}
                                    @else
                                        <span class="text-danger">
                                            <i class="bi bi-exclamation-circle me-1"></i>
                                            Non disponibile
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Data di creazione</small>
                                <div class="fw-semibold">{{ $player->created_at?->format('d/m/Y') }}</div>
                            </div>
                            <div>
                                <small class="text-secondary d-block mb-2">Ultimo aggiornamento</small>
                                <div class="fw-semibold">{{ $player->updated_at?->format('d/m/Y') }}</div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Descrizione --}}
                <div class="col-12 col-lg-4 p-3">

                    <div class="border-start-lg ps-lg-4 h-100">

                        <h2 class="h6 fw-bold mb-3">
                            Informazioni
                        </h2>

                        <p class="text-secondary lh-lg mb-0">
                            {{ $player->career ?: 'Nessuna descrizione disponibile.' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </div>

     <div class="card mt-2">
        <div class="card-body p-3">
            <h4>Squadre e Stagioni</h4>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.players.edit', $player) }}#teams"
                    class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-pencil"></i>
                    Modifica
                </a>

            </div>
            <table class="table table-hover align-middle ">

                <thead class="table-light">
                    <tr>
                        <th>Stagione</th>
                        <th>Squadra</th>
                        <th>Categoria</th>
                        <th>Ruolo</th>
                        <th>Numero</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($player->teams->sortByDesc('season') as $team)
                        <tr>
                            <td>{{ $team->season }}</td>
                            <td>{{ $team->name }}</td>
                            <td>{{ $team->category }}</td>
                            <td> {{ $team->pivot->role }}</td>
                            <td class="text-center"> {{ $team->pivot->shirt_number }}</td>
                            <td>
                                <a href="{{ route('admin.teams.show', $team) }}"
                                    class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                    <i class="bi bi-eye"></i>
                                    <span class="d-none d-md-inline">Visualizza</span>
                                </a>
                            </td>
                        </tr>
                        <x-modal :data="$team" prefix="teams" />
                    @endforeach
                </tbody>
            </table>

            </div>
        </div>
     </div>

@endsection
