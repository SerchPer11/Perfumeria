@extends('layouts.app')
@section('content')
    <div class="container bg-light d-flex flex-column justify-content-center align-items-center  w-100 w-md-60">
        <div class="d-flex flex-column justify-content-center align-items-center  border border-2 rounded-3 p-4 shadow-sm bg-white w-100 w-md-50">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show w-100" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show w-100" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h1 class="fw-bold text-center mb-4">Perfil de usuario</h1>
            <img src="https://www.gravatar.com/avatar/{{ md5(strtolower(trim($user->email))) }}?d=robohash" 
                alt="Avatar" 
                class="img-fluid rounded-circle mb-3"
                style="width: 150px; height: 150px;">

            <div class="mb-3 text-center fs-3">
                <label class="fw-bold">Nombre</label>
                <p>{{ $user->name }} {{ $user->surname }}</p>
            </div>
            <div class="mb-3 text-center fs-3">
                <label class="fw-bold">Correo</label>
                <p>{{ $user->email }}</p>
            </div>
            <div class="d-grid gap-2 d-md-block text-center">
                <a href="{{ route('perfil.edit', $user->id) }}">
                    <button class="btn m-2 btn-light btn-lg shadow-sm">Editar perfil</button>
                </a>
                <a href="{{ route('carrito') }}">
                    <button class="btn m-2 btn-light btn-lg shadow-sm">Mi bolsa</button>
                </a>
                <a href="{{ route('usuario.pedidos', $user->id) }}">
                    <button class="btn m-2 btn-light btn-lg shadow-sm">Mis compras</button>
                </a>
            </div>
        </div>
    </div>
@endsection
