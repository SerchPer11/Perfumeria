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
                                    <form action="{{ route('carrito.add', $producto->perfume->id) }}" method="POST" class="d-inline form-cantidad">
                                        @csrf
                                        <strong>Cantidad: </strong>
                                        <select name="cant" class="select-cantidad">
                                            @for($i = 1; $i <= ($producto->perfume->cantidad-$producto->cantidad); $i++)
                                                <option value="{{ $i }}" {{ $i == $producto->cantidad ? 'selected' : '' }}>
                                                    {{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </form>
                                    
                                </p>
                                <p class="card-text d-inline-block ">
                                    <form action="{{ route('carrito.destroy', $producto->id) }}" method="POST" class="d-inline"  onclick="return confirm('¿Estás seguro de eliminar este usuario?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Eliminar</button>
                                    </form>
                                    <form action="{{route('ventas.createOne',$producto->id)}}" method="POST" class="d-inline"  onclick="return confirm('¿Estás seguro de comprar este producto?')">   
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-light shadow-sm mr-2" >Comprar</button>
                                    </form>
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