@extends('layouts.admin')

@section('title', 'Modifica squadra: '.$game->name)

@section('page-title', 'Modifica squadra: '.$game->name)

@section('page-description')
    Modifica i dati della squadra
@endsection

@section('page-actions')
    <a href="{{ route('admin.games.index') }}"
        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Torna all'elenco
    </a>
@endsection


@section("content")


    <form id="game-form" class="form-control my-5" action="{{ route("admin.games.update",$game) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")

        @include('admin/games/partials/form')


    </form>

@endsection
