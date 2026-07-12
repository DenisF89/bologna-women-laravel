@extends('layouts.admin')

@section('title', 'Calciatrici')

@section('page-title', 'Calciatrici')

@section('page-description')
    Gestisci tutte le calciatrici del settore femminile
@endsection

@section('page-actions')
    <a href="{{ route('admin.players.create') }}" class="btn btn-danger d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>Nuova calciatrice
    </a>
@endsection

@section('content')


    <div class="card">
        <div class="card-body p-0">

            <div class="d-flex justify-content-end m-3">
                <form class="d-flex" action="{{ route("admin.players.index") }}" method="GET" >
                    <div class="input-group">
                        <select class="form-select" name="category" id="category">
                            <option value="" disabled>Filtra categoria</option>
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

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th colspan="2" class="text-center align-middle" >CALCIATRICE</th>
                            <th class="align-middle">SQUADRA</th>
                            <th class="align-middle">RUOLO</th>
                            <th class="align-middle">NUMERO</th>
                            <th class="align-middle">DATA DI NASCITA</th>
                            <th colspan="3" class="text-center align-middle"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($players as $player)
                        @php
                            $currentTeam = $player->teams->first();
                        @endphp

                            <tr>
                                <td>
                                     <div class="rounded-circle overflow-hidden bg-light mx-auto icon-wrapper">

                                            <img src="{{ asset('storage/' . ($currentTeam?->pivot?->photo ?? 'players/player_icon_ph.png')) }}"
                                                alt="Foto di {{ $player->first_name }} {{ $player->last_name }}"
                                                class="w-100 h-100 object-fit-cover icon-player">

                                     </div>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $player->first_name }}</span>
                                    <span class="fw-semibold">{{ $player->last_name }}</span>
                                </td>
                                <td>
                                    {{ $currentTeam->name }}
                                </td>
                                <td>
                                    {{ $currentTeam->pivot->role }}
                                </td>
                                <td class="text-center">
                                    {{ $currentTeam->pivot->shirt_number }}
                                </td>
                                <td >
                                    {{ $player->birth_date?->format('d/m/Y') }}
                                </td>
                                <td colspan="3">
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.players.show', $player) }}"
                                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-eye"></i>
                                            <span class="d-none d-md-inline">Visualizza</span>
                                        </a>

                                        <a
                                            href="{{ route('admin.players.edit', $player) }}"
                                            class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-pencil"></i>
                                            <span class="d-none d-md-inline">Modifica</span>
                                        </a>

                                        <!-- Button trigger modal -->
                                        <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{ $player->id }}"
                                            class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2">
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-md-inline">Elimina</span>
                                        </button>
                                    </div>
                                </tr>
                            <x-modal :data="$player" prefix="players" />
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection
