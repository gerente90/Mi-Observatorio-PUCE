@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Noticias</h1>

    <div class="row">
        @foreach($noticias as $noticia)
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $noticia['titulo'] }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $noticia['fecha'] }} - {{ $noticia['fuente'] }}</h6>
                        <p class="card-text">{{ $noticia['contenido'] }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
