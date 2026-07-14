{{-- SIDEBAR MENU --}}

<div class="logo d-flex align-items-center gap-3 mb-4">
    <img src="{{ asset('img/bologna_logo.png') }}" alt="Bologna FC" class="object-fit-contain">

    <div>
        <div class="fw-bold text-uppercase">Bologna FC 1909</div>
        <small class="text-white-50">Women</small>
    </div>
</div>

<div class="text-uppercase text-white-50 small mb-2 px-2">Menu principale</div>

<nav class="nav nav-pills flex-column gap-1">

    <a href="{{ route('admin.index') }}" class="nav-link text-white d-flex align-items-center gap-3
        {{ request()->routeIs('admin.index') ? 'active bg-danger' : '' }}">
        <i class="bi bi-house-door"></i>Dashboard
    </a>

    <a href="{{ route('admin.teams.index') }}" class="nav-link text-white d-flex align-items-center gap-3
        {{ request()->routeIs('admin.teams.*') ? 'active bg-danger' : '' }}">
        <i class="fa-solid fa-shirt"></i>Squadre
    </a>

    <a href="{{ route('admin.players.index') }}" class="nav-link text-white d-flex align-items-center gap-3
        {{ request()->routeIs('players.*') ? 'active bg-danger' : '' }}">
        <i class="bi bi-people"></i>Giocatrici
    </a>

    <a href="{{ route('admin.games.index') }}" class="nav-link text-white d-flex align-items-center gap-3
        {{ request()->routeIs('games.*') ? 'active bg-danger' : '' }}">
        <i class="fa-solid fa-futbol"></i>Partite
    </a>

     <a href="#" class="nav-link text-white d-flex align-items-center gap-3">
        <i class="bi bi-trophy"></i>Classifiche
    </a>

    <a href="#" class="nav-link text-white d-flex align-items-center gap-3">
        <i class="bi bi-person-vcard"></i>Staff
    </a>

    <a href="#" class="nav-link text-white d-flex align-items-center gap-3">
        <i class="bi bi-newspaper"></i>News
    </a>

</nav>

{{-- USER AUTENTICATO --}}
<div class="mt-auto pt-4">
    <div class="border-top border-secondary pt-3">
        <div class="d-flex align-items-center gap-3 mb-3">

            {{--  inziale nome --}}
            <div class="rounded-circle bg-danger d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="overflow-hidden">
                <div class="fw-semibold text-truncate">
                    {{ auth()->user()->name }}
                </div>
                <small class="text-white-50 text-truncate d-block">
                    {{ auth()->user()->email }}
                </small>
            </div>
        </div>

        <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm w-100 mb-2">
            Profilo
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger btn-sm w-100">Logout</button>
        </form>

    </div>

</div>
