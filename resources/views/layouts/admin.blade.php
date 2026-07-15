<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        @yield('title', 'Dashboard')
    </title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

    <!-- Usando Vite -->
    @vite(['resources/js/app.js'])
</head>

<body>
    <div id="app">



        {{-- Sidebar desktop --}}
        <aside class="admin-sidebar d-none d-lg-flex flex-column flex-shrink-0 text-white p-3">
            @include('layouts.partials.sidebar')
        </aside>

        {{-- Contenuto --}}
        <div class="admin-content min-vh-100">


            {{-- Barra mobile --}}
            <div class="d-lg-none d-flex align-items-center justify-content-between border-bottom bg-bol py-2 px-3 sticky-top">
                <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex flex-column align-items-end">
                        <span class="fw-bold text-uppercase text-white">Bologna FC</span>
                        <small class="text-secondary">Women</small>
                    </div>
                    <div class="logo">
                        <img src="{{ asset('img/bologna_logo.png') }}" alt="Bologna FC Women" class="object-fit-contain">
                    </div>
                </div>
            </div>


            <main class="container-fluid p-3 bg-light">

                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

                    <div>
                        <h1 class="h3 fw-bold mb-1">
                            @yield('page-title', 'Dashboard')
                        </h1>

                        @hasSection('page-description')
                            <p class="text-secondary mb-0">
                                @yield('page-description')
                            </p>
                        @endif
                    </div>

                    @hasSection('page-actions')
                    <div class="d-flex flex-wrap gap-2">
                        @yield('page-actions')
                    </div>
                    @endif

                </div>

                @yield('content')

            </main>

        </div>


        {{-- Sidebar mobile --}}
        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar">

            <div class="offcanvas-header">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Chiudi"></button>
            </div>

            <div class="offcanvas-body d-flex flex-column">
                @include('layouts.partials.sidebar')
            </div>
        </div>

    </div>
</body>
</html>
