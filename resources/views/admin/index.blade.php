@extends('layouts.admin')

@section('content')
<div class="container mt-4 mb-4">
    <h1 class="text-center">Lista de Usuarios</h1>
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="table-responsive">
        <table class="table table-striped align-middle table-bordered">
            <thead class="table-light">
                <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Nombre</th>
                    <th class="text-center">Apellido</th>
                    <th class="text-center">Email</th>
                    <th class="text-center">Editar</th>
                    <th class="text-center">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $index => $usuario)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $usuario->name }}</td>
                    <td class="text-center">{{ $usuario->surname }}</td>
                    <td class="text-center">{{ $usuario->email }}</td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <!-- Botón Editar -->
                            <a href="{{route('usuarios.edit', $usuario->id)}}" class="btn btn-sm " title="Editar">
                                <i class="bi bi-pencil-square fs-4 text-primary"></i>
                            </a>
                    </td>
                    <td class="text-center">
                            <!-- Botón Eliminar -->
                            <form action="{{route('usuarios.destroy', $usuario->id)}}" method="POST" class="d-inline formDelete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm text-danger" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                    <i class="bi bi-trash3-fill fs-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div>
            <div class="float-end mx-4">
                <form action="{{ route('usuarios.create') }}">
                    <button class = "btn btn-success">Crear</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection