@extends('layouts.admin')

@section('title', 'Modifica squadra: '.$team->name)

@section('page-title', 'Modifica squadra: '.$team->name)

@section('page-description')
    Modifica i dati della squadra
@endsection

@section('page-actions')
    <a href="{{ route('admin.teams.index') }}"
        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Torna all'elenco
    </a>
@endsection


@section("content")


    <form id="team-form" class="form-control my-5" action="{{ route("admin.teams.update",$team) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")

        @include('admin/teams/partials/form')


    </form>

@endsection
