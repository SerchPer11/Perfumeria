@extends('layouts.app')

@section('content')
<div class="container text-center shadow-sm pb-2 pt-2 bg-white ">
    
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" >
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
  
    @if($perfumes->isEmpty())
      <div class="text-center p-2 border-1 shadow-lg rounded-3">
        <img src="{{asset('images/brand.png')}}" alt="" class="img-fluid" style="max-height: 150px; width: auto;">
        @if(!auth()->guest())
        <h6 class="fw-bold">¡Bienvenido {{auth()->user()->name}}!</h6>
        @endif
      </div>
        <div id="carouselExampleInterval" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner">
              <div class="carousel-item active" data-bs-interval="4000">
                <img src="{{asset('images/banner1.jpg')}}" class="d-block" alt="..." style="max-height: 400px; width: 100%; object-fit: cover;">
              </div>
              <div class="carousel-item" data-bs-interval="4000">
                <img src="{{asset('images/banner2.jpg')}}" class="d-block " alt="..."style="max-height: 400px; width: 100%; object-fit: cover;">
              </div>
              <div class="carousel-item" data-bs-interval="4000">
                <img src="{{asset('images/banner3.jpg')}}" class="d-block alt="..." style="max-height: 400px; width: 100%; object-fit: cover;">
              </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
          </div>
          <div class="alert alert-info" role="alert">
            No hay perfumes disponibles.
        </div>
    @else
    <div class="text-center p-2 border-1 shadow-lg rounded-3">
    <img src="{{asset('images/brand.png')}}" alt="" class="img-fluid" style="max-height: 150px; width: auto;">
    @if(!auth()->guest())
    <h6 class="fw-bold">¡Bienvenido {{auth()->user()->name}}!</h6>
    @endif
    </div>
    <div id="carouselExampleInterval" class="carousel slide mb-5 rounded-3 shadow-lg" data-bs-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active" data-bs-interval="4000">
            <img src="{{asset('images/banner1.jpg')}}" class="d-block" alt="..." style="max-height: 400px; width: 100%; object-fit: cover;">
          </div>
          <div class="carousel-item" data-bs-interval="4000">
            <img src="{{asset('images/banner2.jpg')}}" class="d-block " alt="..."style="max-height: 400px; width: 100%; object-fit: cover;">
          </div>
          <div class="carousel-item" data-bs-interval="4000">
            <img src="{{asset('images/banner3.jpg')}}" class="d-block alt="..." style="max-height: 400px; width: 100%; object-fit: cover;">
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
    <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">

        @foreach ($perfumes as $perfume)
            <div class="col">
            <div class="card h-100 shadow-lg ">
                <img src="{{asset($perfume->imagen)}}" class="card-img-top" alt="..." style="max-height: 350px; width: 100%; object-fit: cover;">
                <div class="card-body">
                <h5 class="card-title fw-bold fs-3">{{$perfume->name}}</h5>
                <p class="card-text fw-bold fs-5">{{$perfume->marca}} <br> {{$perfume->tamano}} ml</p>
                <p class="card-text fw-bold fs-5">${{$perfume->precio}}mxn</p>
                @if($perfume->cantidad > 0)
                    <p class="card-text text-success fw-bold">Disponible</p>
                @else
                    <p class="card-text text-danger fw-bold">Agotado</p>
                @endif
                <a href="{{route('perfumes.show', $perfume->id)}}" class="btn btn-primary shadow-sm">Ver detalles</a>
                @if(!(auth()->guest()))
                  @if($carrito->contains('perfume_id',$perfume->id))
                    <a href="{{route('carrito')}}" class="btn btn-light shadow-sm" >Ver en bolsa</a>
                  @else
                    @if($perfume->cantidad > 0)
                      <form action="{{ route('carrito.add', $perfume->id) }}" method="POST" class="d-inline form-cantidad">
                          @csrf
                          <button name="cant" value="1" type="submit" class="btn btn-light shadow-sm">Agregar a la bolsa</button>
                      </form>
                    @else
                      <button href="" class="btn text-danger" disabled>No disponible</button>
                    @endif
                  @endif
                @endif
                </div>
            </div>
            </div>
       @endforeach
    </div>
    @endif
</div>
@endsection