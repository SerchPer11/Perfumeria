@extends('layouts.admin')

@section('content')
<div class="container mt-4 mb-4">
    <div class="row justify-content-center"> 
            <div class="card border-dark rounded-3 shadow-lg">
                <div class="card-header bg-white">
                    <h1 class="text-center">Edición de perfume</h1>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('perfumes.update', $perfume->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row mb-3">
                            <label for="nombre" class="col-md-4 col-form-label text-md-end">{{ __('Nombre') }}</label>
                            <div class="col-md-6">
                                <input id="nombre" type="text" class="form-control" name="nombre" value="{{ $perfume->name }}" required >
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
                                <input id="brand" type="text" class="form-control " name="brand" value="{{ $perfume->marca }}" required >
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
                                <select name="concentracion" id="concentracion"class="form-select " value="{{ $perfume->concentracion }}" required>
                                <option value="" disabled>Seleccione la concentración</option>
                                <option value="EDC" {{$perfume->concentracion=='EDC'? 'selected':''}}>Eau de cologne</option>
                                <option value="EDT"  {{$perfume->concentracion=='EDT'? 'selected':''}}>Eau de toilett</option>
                                <option value="EDP"  {{$perfume->concentracion=='EDP'? 'selected':''}}>Eau de parfum</option>
                                <option value="P" {{$perfume->concentracion=='P'? 'selected':''}}>Parfum</option>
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
                                <select name="tipo" id="tipo"class="form-select " value="{{ $perfume->tipo }}" required>
                                <option value="" disabled>Seleccione un el tipo</option>
                                <option value="D" {{$perfume->tipo=='D'? 'selected':''}}>Diseñador</option>
                                <option value="N" {{$perfume->tipo=='N'? 'selected':''}}>Nicho</option>
                                <option value="A" {{$perfume->tipo=='A'? 'selected':''}}>Arabe</option>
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
                                <input id="precio" type="number" class="form-control " name="precio" value="{{ $perfume->precio }}" required >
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
                                <select name="size" id="size"class="form-select " value="{{ $perfume->tamano }}" required>
                                <option value="" selected disabled>Seleccione el tamaño</option>
                                <option value="50" {{$perfume->tamano=='50'? 'selected':''}}>50 ml</option>
                                <option value="100" {{$perfume->tamano=='100'? 'selected':''}}>100 ml</option>
                                <option value="150" {{$perfume->tamano=='150'? 'selected':''}}>150 ml</option>
                                <option value="200" {{$perfume->tamano=='200'? 'selected':''}}>200 ml</option>
                            </select>
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label for="cantidad" class="col-md-4 col-form-label text-md-end">{{ __('Cantidad') }}</label>
                            <div class="col-md-6">
                                <input id="cantidad" type="number" class="form-control " name="cantidad" value="{{ $perfume->cantidad }}" required>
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
                                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                                @error('image')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="imagen" class="col-md-5 col-form-label text-md-end fw-bold">{{ __('Imagen actual:') }}</label>
                            <div class="col-md-6">
                            <img src="{{ asset($perfume->imagen) }}" alt="Imagen del perfume" class="img-fluid mt-2" style="max-width: 250px; max-height: 250px;">
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <a href="{{ route('perfumes.index') }}" class="btn btn-danger me-2">
                                    {{ __('Cancelar') }}
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Actualizar') }}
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