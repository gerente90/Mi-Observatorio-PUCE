@extends('layouts.app')

@section('content')

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Listado de Sectores</h1>
            <a href="{{ route('sectores.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Nuevo Sector
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#ID</th>
                                <th scope="col">Nombre</th>
                                <th scope="col">Descripción</th>
                                <th scope="col" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sectores as $sector)
                                <tr>
                                    <th scope="row">{{ $sector->id_sector }}</th>
                                    <td>{{ $sector->nombre_sector }}</td>
                                    <td>{{ $sector->descripcion_sector }}</td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('sectores.edit', $sector) }}" class="btn btn-warning btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="Editar">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="{{ route('sectores.show', $sector) }}" class="btn btn-warning btn-sm"
                                                data-bs-toggle="tooltip" data-bs-placement="top" title="VER">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form action="{{ route('sectores.destroy', $sector) }}" method="POST"
                                                style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('¿Estás seguro de que deseas eliminar este sector?')"
                                                    data-bs-toggle="tooltip" data-bs-placement="top" title="Eliminar">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection