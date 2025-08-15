<!-- para mostrar los detalles -->
@extends('layouts.app')

@section('title', 'Detalle del Sector')

@section('content')
<h1>Detalle del Sector</h1>

<div class="card">
    <div class="card-body">
        <h5 class="card-title">{{ $sector->nombre_sector }}</h5>
        <p class="card-text">{{ $sector->descripcion_sector ?? 'Sin descripción' }}</p>
        <a href="{{ route('sectores.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
@endsection
