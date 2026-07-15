@extends('layouts.admin')

@section('title', 'Partite')

@section('page-title', 'Partite')

@section('page-description')
    Gestisci tutte le partite del settore femminile
@endsection

@section('page-actions')
    <a href="{{ route('admin.games.create') }}" class="btn btn-danger d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>Nuova partita
    </a>
@endsection

@section('content')

    @if (session('success'))
    <div id="success-alert" class="success-alert" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <span> {{ session('success') }} </span>
    </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="d-flex justify-content-end m-3">

                {{-- FILTRO CATEGORIA E STAGIONE --}}
                <form class="d-flex" action="{{ route("admin.games.index") }}" method="GET" >
                    <div class="input-group">
                        <select class="form-select" name="category" id="category">
                            <option value="" @selected(request('category','') == '')>
                                Tutte le categorie</option>
                            @foreach ($categories as $category)
                            <option value="{{ $category }}"
                                @selected(request('category') == $category)>
                                    {{ $category }}
                            </option>
                            @endforeach
                        </select>
                        <select class="form-select" name="season" id="season">
                            <option value="" disabled>Filtra stagione</option>
                            @foreach ($seasons as $season)
                                <option value="{{ $season }}"
                                @selected(request("season", $currentSeason) == $season)>
                                    {{ $season }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-outline-secondary d-inline-flex align-items-center">
                            <i class="bi bi-funnel"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="table-responsive games-table-scroll">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Competizione</th>
                            <th>Data</th>
                            <th class="text-center">Squadra</th>
                            <th class="text-center">Risultato</th>
                            <th class="text-center">Avversario</th>
                            <th>Casa/Trasferta</th>
                            <th>Stato</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($games as $game)
                            <tr
                                @if($nextGame && $game->id == $nextGame->id)
                                class="border-5 border-dark"
                                id="next"
                                @endif
                                >
                                <td>
                                    <span class="fw-semibold">{{ $game->competition }}</span>
                                </td>
                                <td>
                                    {{ $game->played_at->translatedFormat('d F') }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2 justify-content-end">
                                        <span class="fw-semibold">{{ $game->team->name }}</span>
                                        <div class="rounded-circle overflow-hidden bg-light icon-wrapper">
                                            <img src="{{ asset('storage/'.$game->team->logo ?? 'teams/bologna_logo.png') }}"
                                                alt="Stemma {{ $game->team->name }}"
                                                onerror="this.onerror=null; this.src='{{ asset('storage/teams/bologna_logo.png') }}';"
                                                class="w-100 h-100 object-fit-contain">
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center justify-content-center fw-bold fs-4 gap-2">
                                        <span>
                                            {{ $game->team_score }}
                                        </span>
                                        <span>-</span>
                                        <span>
                                            {{ $game->opponent_score }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle overflow-hidden bg-light icon-wrapper">
                                            <img src="{{ asset('storage/'.$game->opponent->logo ?? 'opponents/default.png') }}"
                                                alt="Stemma {{ $game->opponent->name }}"
                                                onerror="this.onerror=null; this.src='{{ asset('storage/opponents/default.png') }}';"
                                                class="w-100 h-100 object-fit-contain">
                                        </div>
                                        <span class="fw-semibold">{{ $game->opponent->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if ($game->is_home) Casa
                                    @else Trasferta
                                    @endif
                                </td>

                                <td>
                                    <x-status :status="$game->status" />
                                </td>

                                <td colspan="3">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.games.show', $game) }}"
                                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-eye"></i>
                                            <span class="d-none d-md-inline">Visualizza</span>
                                        </a>

                                        <a
                                            href="{{ route('admin.games.edit', $game) }}"
                                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-pencil"></i>
                                            <span class="d-none d-md-inline">Modifica</span>
                                        </a>

                                        <!-- Button trigger modal -->
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{ $game->id }}"
                                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-md-inline">Elimina</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <x-modal :data="$game" prefix="games" />
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>



@endsection

<script>

    document.addEventListener('DOMContentLoaded', function () {

        /* VISUALIZZA UN MESSAGGIO DI SUCCESS IN SESSION */

        const successAlert = document.getElementById('success-alert');

        if (successAlert) {
            successAlert.classList.add('show');

            setTimeout(function () {
                successAlert.classList.remove('show');
                }, 3000);
            }
        else{

             /* SCROLL ALLA PROSSIMA PARTITA */

            const nextGame = document.getElementById('next');

            nextGame?.scrollIntoView({behavior: 'smooth',block: 'center'});
        }
    });

</script>
