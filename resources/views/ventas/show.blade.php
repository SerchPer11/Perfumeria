@extends('layouts.app')
@section('content')
<div class="container shadow-sm pb-2 pt-2">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show text-center" role="alert">
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <h1 class="text-center fw-bold ">Bolsa de compras</h1>
            @if($productos->isEmpty())
                <div class="alert text-center" role="alert">
                    No hay nada en tu bolsa.
                </div>
            @else
            @foreach ($productos as $producto)
            <div class="d-flex justify-content-center">
                <div class="card mb-3 shadow-lg" style="max-width: 1000px; min-width:1000px; height: auto;">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="{{ asset($producto->perfume->imagen) }}" class="img-fluid rounded-start " alt="..."style="" object-fit: cover;">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title fw-bold fs-2">{{$producto->perfume->name}}</h5>

                                <p class="card-text">
                                    <strong>Marca:</strong> {{$producto->perfume->marca}} <br>
                                    <strong>Tamaño:</strong> {{$producto->perfume->tamano}} ml <br>
                                    <strong>Precio:</strong> ${{$producto->perfume->precio}} <br>
                                    <strong>Total:</strong> ${{$producto->total}} <br>
                                    <strong>IVA:</strong> ${{$producto->total*.16}} <br>
                                    
                                </p>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="d-flex justify-content-center">
            <button class="btn btn-dark btn-lg shadow-lg">Comprar todo</button>
        </div>
        @endif
    </div>
    <script>
        document.querySelectorAll('.select-cantidad').forEach(select => {
            select.addEventListener('change', function () {
                this.closest('form').submit();
            });
        });
    </script>
@endsection