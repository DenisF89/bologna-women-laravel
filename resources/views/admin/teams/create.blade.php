@extends('layouts.admin')

@section('title', 'Crea nuova squadra')

@section('page-title', 'Crea nuova squadra')

@section('page-description')
    Inserisci i dati della nuova squadra
@endsection

@section('page-actions')
    <a href="{{ route('admin.teams.index') }}"
        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Torna all'elenco
    </a>
@endsection


@section("content")


    <form id="team-form" class="form-control my-5" action="{{ route("admin.teams.store") }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('admin.teams.partials.form')

    </form>

@endsection
