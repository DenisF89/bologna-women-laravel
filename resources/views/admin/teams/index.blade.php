@extends('layouts.admin')

@section('title', 'Squadre')

@section('page-title', 'Squadre')

@section('page-description')
    Gestisci tutte le squadre del settore femminile
@endsection

@section('page-actions')
    <a href="{{ route('admin.teams.create') }}" class="btn btn-danger d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-lg"></i>Nuova squadra
    </a>
@endsection

@section('content')

    <div class="card">
        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Squadra</th>
                            <th>Categoria</th>
                            <th>Stagione</th>
                            <th>Giocatrici</th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($teams as $team)
                            <tr>
                                <td>
                                    <span class="fw-semibold">{{ $team->name }}</span>
                                </td>
                                <td>
                                    {{ $team->category }}
                                </td>
                                <td>
                                    {{ $team->season }}
                                </td>
                                <td class="text-center">
                                    {{ $team->players()->count() }}  {{-- conto le giocatrici --}}
                                </td>

                                <td>
                                    <a href="{{ route('admin.teams.show', $team) }}"
                                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                                <td>
                                    <a
                                        href="{{ route('admin.teams.edit', $team) }}"
                                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.teams.destroy', $team) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" aria-label="Elimina {{ $team->name }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

@endsection
