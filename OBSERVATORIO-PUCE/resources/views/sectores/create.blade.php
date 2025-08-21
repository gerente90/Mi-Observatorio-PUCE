@extends('layouts.app')

@section('title', 'Nuevo Sector')

@section('content')
<h1>Registrar Nuevo Sector</h1>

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

<form action="{{ route('sectores.store') }}" method="POST">
    @csrf
    <label class="form-label">Nombre del Sector</label>
    <div class="mb-3">
        <select id="nombre_sector" name="nombre_sector" size="5" class="form-select-lg p-3 mb-3"  required>
            <!-- <option value="">Seleccione un sector</option> {{-- Opción por defecto --}} -->
            <option class="mb-2" value="ACUACULTURA" {{ old('nombre_sector') == 'ACUACULTURA' ? 'selected' : '' }}>ACUACULTURA</option>
            <option class="mb-2" value="AGROINDUSTRIA" {{ old('nombre_sector') == 'AGROINDUSTRIA' ? 'selected' : '' }}>AGROINDUSTRIA</option>
            <option class="mb-2" value="ALIMENTOS PROCESADOS" {{ old('nombre_sector') == 'ALIMENTOS PROCESADOS' ? 'selected' : '' }}>ALIMENTOS PROCESADOS</option>
            <option class="mb-2" value="ARTESANÍAS" {{ old('nombre_sector') == 'ARTESANÍAS' ? 'selected' : '' }}>ARTESANÍAS</option>
            <option class="mb-2" value="AUTOMOTRIZ" {{ old('nombre_sector') == 'AUTOMOTRIZ' ? 'selected' : '' }}>AUTOMOTRIZ</option>
            <option class="mb-2" value="BANANO Y PLÁTANO" {{ old('nombre_sector') == 'BANANO Y PLÁTANO' ? 'selected' : '' }}>BANANO Y PLÁTANO</option>
            <option class="mb-2" value="CACAO Y ELABORADOS" {{ old('nombre_sector') == 'CACAO Y ELABORADOS' ? 'selected' : '' }}>CACAO Y ELABORADOS</option>
            <option class="mb-2" value="CAFÉ Y ELABORADOS" {{ old('nombre_sector') == 'CAFÉ Y ELABORADOS' ? 'selected' : '' }}>CAFÉ Y ELABORADOS</option>
            <option class="mb-2" value="CONFECCIÓN Y TEXTILES" {{ old('nombre_sector') == 'CONFECCIÓN Y TEXTILES' ? 'selected' : '' }}>CONFECCIÓN Y TEXTILES</option>
            <option class="mb-2" value="CUERO Y CALZADO" {{ old('nombre_sector') == 'CUERO Y CALZADO' ? 'selected' : '' }}>CUERO Y CALZADO</option>
            <option class="mb-2" value="CUIDADO PERSONAL" {{ old('nombre_sector') == 'CUIDADO PERSONAL' ? 'selected' : '' }}>CUIDADO PERSONAL</option>
            <option class="mb-2" value="FARMACÉUTICO" {{ old('nombre_sector') == 'FARMACÉUTICO' ? 'selected' : '' }}>FARMACÉUTICO</option>
            <option class="mb-2" value="FLORES Y PLANTAS" {{ old('nombre_sector') == 'FLORES Y PLANTAS' ? 'selected' : '' }}>FLORES Y PLANTAS</option>
            <option class="mb-2" value="FLORESTAL Y PRODUCTOS ELABORADOS" {{ old('nombre_sector') == 'FLORESTAL Y PRODUCTOS ELABORADOS' ? 'selected' : '' }}>FLORESTAL Y PRODUCTOS ELABORADOS</option>
            <option class="mb-2" value="FRUTAS NO TRADICIONALES" {{ old('nombre_sector') == 'FRUTAS NO TRADICIONALES' ? 'selected' : '' }}>FRUTAS NO TRADICIONALES</option>
            <option class="mb-2" value="METALMECÁNICO" {{ old('nombre_sector') == 'METALMECÁNICO' ? 'selected' : '' }}>METALMECÁNICO</option>
            <option class="mb-2" value="PESCA" {{ old('nombre_sector') == 'PESCA' ? 'selected' : '' }}>PESCA</option>
            <option class="mb-2" value="PLÁSTICOS" {{ old('nombre_sector') == 'PLÁSTICOS' ? 'selected' : '' }}>PLÁSTICOS</option>
            <option class="mb-2" value="SERVICIOS" {{ old('nombre_sector') == 'SERVICIOS' ? 'selected' : '' }}>SERVICIOS</option>
            <option class="mb-2" value="SOMBREROS" {{ old('nombre_sector') == 'SOMBREROS' ? 'selected' : '' }}>SOMBREROS</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion_sector" class="form-control">{{ old('descripcion_sector') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('sectores.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
