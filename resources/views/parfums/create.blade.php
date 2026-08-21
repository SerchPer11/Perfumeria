@extends('layouts.admin')

@section('content')
<div class="container mt-4 mb-4">
    <div class="row justify-content-center"> 
            <div class="card border-dark rounded-3 shadow-lg">
                <div class="card-header bg-white">
                    <h1 class="text-center">Registro de perfume</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('perfumes.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row mb-3">
                            <label for="nombre" class="col-md-4 col-form-label text-md-end">{{ __('Nombre') }}</label>
                            <div class="col-md-6">
                                <input id="nombre" type="text" class="form-control" name="nombre" value="{{ old('nombre') }}" required >
                                @error('nombre')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="brand" class="col-md-4 col-form-label text-md-end">{{ __('Marca') }}</label>
                            <div class="col-md-6">
                                <input id="brand" type="text" class="form-control " name="brand" value="{{ old('brand') }}" required >
                                @error('brand')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="concentracion" class="col-md-4 col-form-label text-md-end">{{ __('Concentración') }}</label>
                            <div class="col-md-6">
                                <select name="concentracion" id="concentracion"class="form-select " value="{{ old('concentracion') }}" required>
                                <option value="" selected disabled>Seleccione la concentración</option>
                                <option value="EDC">Eau de cologne</option>
                                <option value="EDT">Eau de toilett</option>
                                <option value="EDP">Eau de parfum</option>
                                <option value="P">Parfum</option>
                            </select>
                                @error('concentracion')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="tipo" class="col-md-4 col-form-label text-md-end">{{ __('Tipo') }}</label>
                            <div class="col-md-6">
                                <select name="tipo" id="tipo"class="form-select " value="{{ old('tipo') }}" required>
                                <option value="" selected disabled>Seleccione un el tipo</option>
                                <option value="D">Diseñador</option>
                                <option value="N">Nicho</option>
                                <option value="A">Arabe</option>
                            </select>
                                @error('tipo')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="precio" class="col-md-4 col-form-label text-md-end">{{ __('Precio') }}</label>
                            <div class="col-md-6">
                                <input id="precio" type="number" class="form-control " name="precio" value="{{ old('precio') }}" required >
                                @error('precio')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="size" class="col-md-4 col-form-label text-md-end">{{ __('Tamaño') }}</label>
                            <div class="col-md-6">
                                <select name="size" id="size"class="form-select " value="{{ old('size') }}" required>
                                <option value="" selected disabled>Seleccione el tamaño</option>
                                <option value="50">50 ml</option>
                                <option value="100">100 ml</option>
                                <option value="150">150 ml</option>
                                <option value="200">200 ml</option>
                            </select>
                                @error('size')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="cantidad" class="col-md-4 col-form-label text-md-end">{{ __('Cantidad') }}</label>
                            <div class="col-md-6">
                                <input id="cantidad" type="number" class="form-control " name="cantidad" value="{{ old('cantidad') }}" required>
                                @error('cantidad')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="image" class="col-md-4 col-form-label text-md-end">{{ __('Imagen') }}</label>
                            <div class="col-md-6">
                                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <a href="{{ route('perfumes.index') }}" class="btn btn-danger me-2">
                                    {{ __('Cancelar') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    {{ __('Registrar') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection