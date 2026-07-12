@extends('layouts.admin')

@section('title')
    Modifica calciatrice: {{$player->first_name}} {{ $player->last_name }}
@endsection

@section('page-title')
    Modifica calciatrice: {{$player->first_name}} {{ $player->last_name }}
@endsection

@section('page-description')
    Modifica i dati della giocatrice
@endsection

@section('page-actions')
    <a href="{{ route('admin.players.show',$player) }}"
        class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i>
        Visualizza giocatrice
    </a>
@endsection


@section("content")


    <form id="team-form" class="form-control my-5" action="{{ route("admin.players.update",$player) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method("PUT")

        @include('admin/players/partials/form')


    </form>

@endsection
