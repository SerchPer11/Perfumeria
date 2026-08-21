@extends('layouts.admin')

@section('content')
<div class="container mt-4 mb-4">
    <h1 class="text-center">Lista de perumes</h1>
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
        @if(($perfumes->isEmpty()))
            <div class="alert alert-info text-center" role="alert">
                No hay perfumes disponibles.
            </div>
        @else
            <table class="table table-striped align-middle table-bordered">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Nombre</th>
                        <th class="text-center">Marca</th>
                        <th class="text-center">Tipo</th>
                        <th class="text-center">Concentración</th>
                        <th class="text-center">Precio</th>
                        <th class="text-center">Tamaño</th>
                        <th class="text-center">Cantidad</th>
                        <th class="text-center">Editar</th>
                        <th class="text-center">Eliminar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($perfumes as $index => $perfume)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $perfume->name }}</td>
                        <td class="text-center">{{ $perfume->marca }}</td>
                        <td class="text-center">
                            @switch($perfume->tipo)
                                @case('D')
                                    Diseñador
                                    @break
                                @case('N')
                                    Nicho
                                    @break
                                @case('A')
                                    Arabe
                                    @break
                            @endswitch
                        <td class="text-center">
                            @switch($perfume->concentracion)
                                @case('EDC')
                                    Eau de cologne
                                    @break
                                @case('EDT')
                                    Eau de toilette
                                    @break
                                @case('EDP')
                                    Eau de parfum
                                    @break
                                @case('P')
                                    Parfum
                                    @break
                            @endswitch
                        </td>
                        <td class="text-center">{{ $perfume->precio }}</td>
                        <td class="text-center">{{ $perfume->tamano }}</td>
                        <td class="text-center">{{ $perfume->cantidad }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <!-- Botón Editar -->
                                <a href="{{route('perfumes.edit', $perfume->id)}}" class="btn btn-sm " title="Editar">
                                    <i class="bi bi-pencil-square fs-4 text-primary"></i>
                                </a>
                        </td>
                        <td class="text-center">
                                <!-- Botón Eliminar -->
                                <form action="{{route('perfumes.destroy', $perfume->id)}}" method="POST" class="d-inline formDelete">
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
            @endif
        <div>
            <div class="float-end mx-4">
                <form action="{{ route('perfumes.create') }}">
                    <button class = "btn btn-success">Crear</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection