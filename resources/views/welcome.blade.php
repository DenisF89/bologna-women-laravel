@extends('layouts.app')
@section('content')
 <section class="welcome-hero d-flex align-items-center text-white">
        <div class="container py-5">
            <div class="row">
                <div class="col-12 col-md-8 col-lg-6">

                    <span class="badge bg-danger text-uppercase mb-3 px-3 py-2">
                        Bologna FC Femminile
                    </span>

                    <h1 class="display-2 fw-bold text-uppercase mb-3">
                        Area<br>
                        amministrativa
                    </h1>

                    <p class="fs-4 mb-4">
                        Gestione di squadre, giocatrici, partite, staff e news.
                    </p>

                    @guest
                        <a
                            href="{{ route('login') }}"
                            class="btn btn-danger btn-lg px-4"
                        >
                            Accedi
                        </a>
                    @else
                        <a
                            href="{{ route('admin.index') }}"
                            class="btn btn-danger btn-lg px-4"
                        >
                            Vai alla dashboard
                        </a>
                    @endguest

                </div>
            </div>
        </div>
    </section>

    <section class="bg-white">

        <div class="container align-item-center p-3">

                    <span class="text-danger fw-semibold text-uppercase">
                        Backoffice
                    </span>

                    <p class="lead text-secondary mb-0">
                        Questa piattaforma permette agli amministratori di
                        organizzare le squadre, gestire le giocatrici, aggiornare
                        partite e classifiche e pubblicare le notizie del club.
                    </p>


        </div>
    </section>

@endsection
