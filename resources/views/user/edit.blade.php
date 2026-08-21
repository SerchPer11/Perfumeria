@extends('layouts.app')
@section('content')
    <div class="container bg-light justify-content-center align-items-center flex-column mt-5 mb-4  w-60 d-flex">
        <div class="d-flex justify-content-center align-items-center flex-column mt-5 mb-4 border border-2 rounded-3 p-4 shadow-sm w-50 bg-white ">
            <h1 >Editar perfil</h1>
            <img src="{{asset('images/avatar.png')}}" alt="" class="img-fluid rounded-circle mb-3 " style="width: 150px; height: 150px;">
             
            <form method="POST" action="{{ route('usuarios.update', $user->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3 text-center fs-3">
                    <label for="name" class="form-label ">Nombre</label>
                    <input type="text" class="form-control fs-4" id="name" name="name" value="{{ $user->name }}" required>
                </div>
                <div class="mb-3 text-center fs-3">
                    <label for="surname" class="form-label">Apellido</label>
                    <input type="text" class="form-control fs-4" id="surname" name="surname" value="{{ $user->surname }}" required>
                </div>
                <div class="mb-3 text-center fs-3">
                    <label for="email" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control fs-4" id="email" name="email" value="{{ $user->email }}" required>
                </div>
                <div class="d-grid gap-2 d-md-block text-center mt-3">
                <button type="submit" class="btn btn-primary">Actualizar perfil</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection