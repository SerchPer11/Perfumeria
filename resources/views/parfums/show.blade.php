@extends('layouts.app')
@section('content')
    <div class="container bg-light d-flex flex-column justify-content-center align-items-center pb-3 pt-2">
        <div class="d-flex flex-column justify-content-center align-items-center border border-2 rounded-3 p-4 shadow-sm bg-white w-100 w-md-50">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show w-100 text-center" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show w-100 text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h1 class="fw-bold text-center mb-4">Información del perfume</h1>
            <div class="card text-center" style="width: 100%; max-width: 30rem;">
                <img src="{{ asset($perfume->imagen) }}" class="card-img-top" alt="..." style="width: 100%; height: 400px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title fw-bold fs-3">{{ $perfume->name }}</h5>
                    <p class="card-text fs-4">
                        <strong>Marca:</strong> {{ $perfume->marca }} <br>
                        @if($perfume->concentracion == 'EDT')
                            <strong>Concentración:</strong> Eau de toilett <br>
                        @elseif($perfume->concentracion == 'EDP')
                            <strong>Concentración:</strong> Eau de parfum <br>
                        @elseif($perfume->concentracion == 'P')
                            <strong>Concentración:</strong> Parfum <br>
                        @elseif($perfume->concentracion == 'EDC')
                            <strong>Concentración:</strong> Eau de cologne <br>
                        @endif
                        <strong>Tamaño:</strong> {{ $perfume->tamano }} ml <br>
                        <strong>Precio:</strong> ${{ $perfume->precio }}mxn <br>
                        {{ $perfume->cantidad }} pzs
                    </p>
                    @if($perfume->cantidad > 0)
                        <p class="card-text text-success fw-bold">Disponible</p>
                    @else
                        <p class="card-text text-danger fw-bold">Agotado</p>
                    @endif

                    @if($perfume->cantidad > 0)
                        <form action="{{ route('carrito.add', $perfume->id) }}" method="POST" class="d-inline">
                            @csrf
                            <select name="cant" id="cant" class="form-select form-select-sm mb-2" aria-label="Cantidad">
                                @for($i = 1; $i <= $perfume->cantidad; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                            <button class="btn btn-light shadow-sm" type="submit">Agregar a la bolsa</button>
                        </form>
                    @else
                    <button href="" class="btn text-danger" disabled>No disponible</button>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
