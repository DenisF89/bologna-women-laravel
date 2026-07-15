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
                        @forelse ($teams as $team)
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
                                        <span class="d-none d-md-inline">Visualizza</span>
                                    </a>
                                </td>
                                <td>
                                    <a
                                        href="{{ route('admin.teams.edit', $team) }}"
                                        class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-pencil"></i>
                                         <span class="d-none d-md-inline">Modifica</span>
                                    </a>
                                </td>
                                <td>
                                    <!-- Button trigger modal -->
                                    <button type="button" data-bs-toggle="modal" data-bs-target="#staticBackdrop-{{ $team->id }}"
                                        class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-2">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-none d-md-inline">Elimina</span>
                                    </button>
                                </td>
                            </tr>
                            <x-modal :data="$team" prefix="teams" />

                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5" >
                                    <i class="bi bi-shield-x fs-1 text-secondary"></i>

                                    <h3 class="h5 mt-3">
                                        Nessuna squadra trovata
                                    </h3>

                                    <p class="text-secondary mb-3">
                                        Crea la prima squadra
                                    </p>

                                    <a href="{{ route('admin.teams.create') }}" class="btn btn-danger" >
                                        Crea squadra
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
