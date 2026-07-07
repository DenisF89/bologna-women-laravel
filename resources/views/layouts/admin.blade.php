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

    <!-- Usando Vite -->
    @vite(['resources/js/app.js'])
</head>

<body>
    <div id="app">

        <div class="d-flex min-vh-100">

            {{-- Sidebar desktop --}}
            <aside class="admin-sidebar d-none d-lg-flex flex-column flex-shrink-0 text-white p-3">
                @include('layouts.partials.sidebar')
            </aside>

            {{-- Contenuto --}}
            <div class="flex-grow-1">

                {{-- Barra mobile --}}
                <div class="d-lg-none d-flex align-items-center justify-content-between border-bottom bg-bol py-2 px-3">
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

                <main class="container-fluid p-3">
                    @yield('content')
                </main>

            </div>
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
