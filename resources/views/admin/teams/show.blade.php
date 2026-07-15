@extends('layouts.admin')

@section('title', $team->name)

@section('page-title', $team->name)

@section('page-description')
    {{ $team->category }}
@endsection

@section('page-actions')
    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('admin.teams.index') }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            Torna alla lista
        </a>

        <a href="{{ route('admin.teams.edit', $team) }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-pencil"></i>
            Modifica
        </a>



                <!-- Button trigger modal -->
                <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{ $team->id }}">
                     <i class="bi bi-trash"></i>
                     Elimina
                </button>


                <x-modal :data="$team" prefix="teams" />



    </div>
@endsection

@section('content')

    @if (session('error'))
        <div id="error-alert" class="error-alert" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    @if (session('success'))
        <div id="success-alert" class="success-alert" role="alert">
            <i class="bi bi-check-circle-fill"></i>
            <span> {{ session('success') }} </span>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-3">

            <div class="row g-3">

                <div class="col-12 col-xl-5">

                    <div class="bg-light border rounded-3  overflow-hidden d-flex flex-column align-items-center justify-content-center text-secondary team-cover">
                        @if ($team->image)
                            <img src="{{ asset('storage/'.$team->image)}}" alt="Foto {{ $team->name }}"
                            class="img-fluid rounded-3 w-100 h-100 object-fit-cover ">
                        @else
                                <i class="bi bi-image fs-1 mb-2"></i>
                                <span>Nessuna foto disponibile</span>
                        @endif
                    </div>

                </div>

                <div class="col-12 col-xl-4 p-3">
                    <div class="row g-4">

                        {{-- Colonna sinistra --}}
                        <div class="col-6">

                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Categoria</small>
                                <div class="fw-semibold">{{ $team->category }}</div>
                            </div>

                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Allenatore</small>
                                <div class="fw-semibold">Placeholder</div>
                            </div>

                            <div>
                                <small class="text-secondary d-block mb-2">Stagione</small>
                                <div class="fw-semibold">{{ $team->season }}</div>
                            </div>

                        </div>

                        {{-- Colonna destra --}}
                        <div class="col-6">

                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Giocatrici</small>
                                <div class="fw-semibold">{{ $team->players->count() ?? 0 }}</div>
                            </div>

                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Data di creazione</small>
                                <div class="fw-semibold">{{ $team->created_at?->format('d/m/Y') }}</div>
                            </div>

                            <div>
                                <small class="text-secondary d-block mb-2">Ultimo aggiornamento</small>
                                <div class="fw-semibold">{{ $team->updated_at?->format('d/m/Y') }}</div>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Descrizione --}}
                <div class="col-12 col-xl-3 p-3">

                    <div class="border-start-xl ps-xl-4 h-100">

                        <h2 class="h6 fw-bold mb-3">
                            Descrizione
                        </h2>

                        <p class="text-secondary lh-lg mb-0">
                            {{ $team->description ?: 'Nessuna descrizione disponibile.' }}
                        </p>

                    </div>

                </div>

            </div>

        </div>
    </div>

     <div class="card mt-2">
        <div class="card-body p-3">
            <h5>Giocatrici</h5>

            <div class="row g-4">
                @foreach ($team->players->sortBy('pivot.shirt_number') as $player)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3 col-xl-2">
                    <div class="card h-100">

                        <img
                            src="{{ asset('storage/'. ($player->pivot->photo ?? 'players/player_ph.png')) }}"
                            class="card-img-top player-image"
                            alt="Foto di {{ $player->first_name }} {{ $player->last_name }}"
                        >

                        <div class="card-body d-flex flex-column align-items-center text-center">

                            <div class="card-title fw-semibold fs-5 m-0 player-name">
                                {{ $player->first_name }} {{ $player->last_name }}
                            </div>

                            <div class="mb-3">
                                <div class="fw-semibold fs-1">
                                    {{ $player->pivot->shirt_number ?? '' }}
                                </div>
                            </div>

                            <a  href="{{ route('admin.players.show', $player) }}"
                                class="btn btn-outline-secondary w-100 mt-auto">
                                Dettagli
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
     </div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function () {

    const successAlert = document.getElementById('success-alert');
    const errorAlert = document.getElementById('error-alert');

    if (successAlert) {
        successAlert.classList.add('show');

        setTimeout(function () {
            successAlert.classList.remove('show');
        }, 3000);
    }

    if (errorAlert) {
        errorAlert.classList.add('show');

        setTimeout(function () {
            errorAlert.classList.remove('show');
        }, 5000);
    }

});
</script>
