<!-- modificacion de sectores -->
@extends('layouts.app')

@section('title', 'Editar Sector')

@section('content')
<h1>Editar Sector</h1>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Errores:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sectores.update', $sector->id_sector) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Nombre del Sector</label>
        <input type="text" name="nombre_sector" class="form-control" value="{{ old('nombre_sector', $sector->nombre_sector) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion_sector" class="form-control">{{ old('descripcion_sector', $sector->descripcion_sector) }}</textarea>
    </div>

    <button type="submit" class="btn btn-warning">Actualizar</button>
    <a href="{{ route('sectores.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
