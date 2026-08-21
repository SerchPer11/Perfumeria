<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'AuraFragrance') }}</title>
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

        <!-- Fonts -->
        <link rel="dns-prefetch" href="//fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    <body>
        <div id="app">
            <nav class="navbar navbar-expand-md navbar-light bg-dark shadow-sm">
                <div class="container position-relative"> 
                    <a class="navbar-brand fs-4" href="{{ url('hub') }}">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 40px;">
                    </a>
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a href="{{route('hub')}}" class="btn btn-dark text-white fs-5 px-2 py-2" title="Salir">
                                <i class="bi bi-door-open-fill fs-3 shadow-sm"></i>
                            </a>
                        </li>
                </div>
            </nav>
            <main class="py-4">
                @yield('content')
            </main>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</html>
@include('layouts.footer')