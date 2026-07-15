@extends('layouts.admin')

@section('title', $game->competition ?? 'Dettaglio partita')

@section('page-title')
    {{ $game->team->name }} - {{ $game->opponent->name }}
@endsection

@section('page-description')
    {{ $game->competition ?? 'Partita' }}
@endsection

@section('page-actions')
    <div class="d-flex flex-wrap gap-2">

        <a href="{{ route('admin.games.index') }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            Torna alla lista
        </a>

        <a href="{{ route('admin.games.edit', $game) }}"
            class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
            <i class="bi bi-pencil"></i>
            Modifica
        </a>

        <button
            type="button"
            class="btn btn-outline-danger d-inline-flex align-items-center gap-2"
            data-bs-toggle="modal"
            data-bs-target="#staticBackdrop-{{ $game->id }}"
        >
            <i class="bi bi-trash"></i>
            Elimina
        </button>

        <x-modal :data="$game" prefix="games" />

    </div>
@endsection

@section('content')

@php    //GESTIONE ORDINE SQUADRE NELLA PARTITA (CASA/TRASFERTA)

    $leftTeam = $game->is_home ? $game->team : $game->opponent;
    $rightTeam = $game->is_home ? $game->opponent : $game->team;

    $leftScore = $game->is_home ? $game->team_score : $game->opponent_score;
    $rightScore = $game->is_home ? $game->opponent_score : $game->team_score;

    $leftDefaultLogo = $game->is_home
        ? 'teams/bologna_logo.png'
        : 'opponents/default.png';

    $rightDefaultLogo = $game->is_home
        ? 'opponents/default.png'
        : 'teams/bologna_logo.png';
@endphp

    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            <div class="row g-3">

                {{-- Squadre e risultato --}}
                <div class="col-12 col-lg-6">

                    <div class="bg-light border rounded-3 p-4 h-100 d-flex flex-column justify-content-center">
                        <div class="row align-items-center text-center g-3">

                            {{-- Squadra a sinista (CASA) --}}
                            <div class="col-5">
                                <div class="mx-auto mb-3" style="width: 110px; height: 110px;">
                                    <img src="{{ asset('storage/'.$leftTeam->logo ?? $leftDefaultLogo) }}"
                                        alt="Stemma {{ $leftTeam->name }}"
                                        onerror="this.onerror=null; this.src='{{ asset('storage/'.$leftDefaultLogo) }}';"
                                        class="w-100 h-100 object-fit-contain">
                                </div>
                                <div class="fw-bold mb-2">{{ $leftTeam->name }}</div>
                                <small>Casa</small>
                            </div>

                            {{-- Risultato --}}
                            <div class="col-2">
                                @if ($game->status === 'played')
                                    <div class="fs-2 fw-bold text-nowrap">
                                        {{ $leftScore }} - {{ $rightScore }}
                                    </div>
                                @else
                                    <div class="fs-3 fw-bold text-secondary">VS</div>
                                @endif
                            </div>

                            {{-- Avversario --}}
                            <div class="col-5">
                                <div class="mx-auto mb-3" style="width: 110px; height: 110px;">
                                    <img src="{{ asset('storage/'.$rightTeam->logo ?? $rightDefaultLogo) }}"
                                                alt="Stemma {{ $rightTeam->name }}"
                                                onerror="this.onerror=null; this.src='{{ asset('storage/'.$rightDefaultLogo) }}';"
                                                class="w-100 h-100 object-fit-contain">
                                </div>
                                <div class="fw-bold mb-2">{{ $rightTeam->name }}</div>
                                <small>Trasferta</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Dati partita --}}
                <div class="col-12 col-lg-6 p-3">
                    <div class="row g-4">

                        {{-- Colonna sinistra --}}
                        <div class="col-6">

                            {{-- Competizione --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block">Competizione</small>
                                <div class="fw-semibold">{{ $game->competition ?: 'Non specificata' }}</div>
                            </div>

                             {{-- Data --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block">Data</small>
                                <div class="fw-semibold">{{ $game->played_at?->translatedFormat('d F Y') }}</div>
                            </div>

                             {{-- Ora --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block">Ora</small>
                                <div class="fw-semibold">{{ $game->played_at?->format('H:i') }}</div>
                            </div>

                            {{-- Luogo --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block">Luogo</small>
                                <div class="fw-semibold"> {{ $game->location ?: 'Luogo non specificato.' }}</div>
                            </div>
                        </div>

                        {{-- Colonna destra --}}
                        <div class="col-6">

                            {{-- Stato --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Stato</small>
                                <x-status :status="$game->status" />
                            </div>

                            {{-- Campo --}}
                            <div class="mb-4">
                                <small class="text-secondary d-block mb-2">Campo</small>
                                <div class="fw-semibold">{{ $game->is_home ? 'Casa' : 'Trasferta' }}</div>
                            </div>

                            {{-- Fase --}}
                            <div>
                                <small class="text-secondary d-block mb-2">Fase</small>
                                <div class="fw-semibold">{{ $game->phase ?: 'Non specificata' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Informazioni aggiuntive --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">

            <div class="row g-4">

                <div class="col-12">
                    <h3 class="text-secondary mb-2">
                        Statistiche partita
                    </h3>
                    <p class="text-secondary my-3">
                            {{ $game->notes ?: 'Nessuna informazione disponibile.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

@endsection
