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
<body class="bg-light">
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-dark shadow-sm">
            <div class="container position-relative">
                <a class="navbar-brand fs-4 text-white" href="{{ route('hub') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo" class="img-fluid" style="width: 200px; height: 40px;">
                </a>
        
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon "></span>
                </button>                
        
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Centro -->
                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                        @if(!(url()->current() == url('hub')))
                            <li class="nav-item">
                                <a href="{{ route('hub') }}" class="btn btn-dark text-light fs-5 px-3 py-2">Todos</a>
                            </li>
                        @endif
                        @if(!(url()->current() == url('hub/D')))
                            <li class="nav-item">
                                <a href="{{ route('hub.tipo',"D") }}" class="btn btn-dark text-white fs-5 px-3 py-2">Diseñador</a>
                            </li>
                        @endif
                        @if(!(url()->current() == url('hub/N')))
                            <li class="nav-item">
                                <a href="{{ route('hub.tipo',"N") }}" class="btn btn-dark text-white fs-5 px-3 py-2">Nicho</a>
                            </li>
                        @endif
                        @if(!(url()->current() == url('hub/A')))
                            <li class="nav-item">
                                <a href="{{ route('hub.tipo',"A") }}" class="btn btn-dark text-white fs-5 px-3 py-2">Árabes</a>
                            </li>
                        @endif
                        @if(auth()->user() && auth()->user()->rol == 'admin')
                            <li class="nav-item">
                                <a href="{{ route('usuarios.index') }}" class="btn btn-dark text-secondary fs-5 px-3 py-2">Usuarios</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('perfumes.index') }}" class="btn btn-dark text-secondary fs-5 px-3 py-2">Perfumes</a>
                            </li>
                        @endif
                    </ul>
        
                    <!-- Derecha -->
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a href="{{ route('carrito') }}" class="btn btn-dark text-white fs-5 px-2 py-2" title="Bolsa de compras">
                                <i class="bi bi-bag fs-4"></i>
                            </a>
                        </li>
        
                        @guest
                            <li class="nav-item mt-1">
                                <button class="btn btn-dark text-white fs-5" data-bs-toggle="modal" data-bs-target="#loginModal">
                                    Iniciar sesión
                                </button>
                            </li>
                            @if(!(url()->current() == route('register')))
                                <li class="nav-item mt-1">
                                    <a class="btn btn-dark text-white fs-5 px-2 py-2" href="{{ route('register') }}">Registrarse</a>
                                </li>
                            @endif
                            
                        @else
                            @if(!(url()->current() == route('perfil',auth()->user()->id)))
                                <li class="nav-item">
                                    <a href="{{ route('perfil', auth()->user()->id) }}" class="btn btn-dark text-white fs-5 px-2 py-2">
                                        <i class="bi bi-person fs-4 me-1"></i>
                                        {{ Auth::user()->name }}
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a href="{{ route('logout') }}" class="btn btn-dark text-white fs-5 px-2 py-2"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                   title="Cerrar sesión">
                                    <i class="bi bi-box-arrow-in-right fs-3"></i>
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>
        <main class="py-4">
            @yield('content')
        </main>
        <!-- Ajuste para el espacio del navbar fijo -->
        <div style="height: 80px;"></div>
@include('layouts.footer') 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('auth.login')
</body>
</html>

