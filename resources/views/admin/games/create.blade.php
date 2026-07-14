@extends('layouts.admin')

@section('title', 'Crea nuova partita')

@section('page-title', 'Crea nuova partita')

@section('page-description')
    Inserisci i dati della nuova partita in questa stagione
@endsection

@section('page-actions')
    <a href="{{ route('admin.games.index') }}"
        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Torna all'elenco
    </a>
@endsection


@section("content")


    <form id="team-form" class="form-control my-5" action="{{ route("admin.games.store") }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('admin.games.partials.form')

    </form>

@endsection
