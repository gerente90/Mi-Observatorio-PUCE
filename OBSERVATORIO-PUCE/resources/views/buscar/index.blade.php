@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Resultados de búsqueda para: "{{ $q }}"</h2>

    <!-- Usuarios -->
    <h4 class="mt-4">Usuarios</h4>
    <table class="table table-bordered">
        <thead><tr><th>Empresa</th><th>Correo</th><th>Rol</th><th>Sector</th></tr></thead>
        <tbody>
            @forelse($usuarios as $u)
                <tr>
                    <td>{{ $u->nombre_empresa }}</td>
                    <td>{{ $u->correo }}</td>
                    <td>{{ $u->rol->nombre_rol ?? '-' }}</td>
                    <td>{{ $u->sector->nombre_sector ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $usuarios->links() }}

    <!-- Sectores -->
    <h4 class="mt-4">Sectores</h4>
    <table class="table table-bordered">
        <thead><tr><th>Nombre</th><th>Descripción</th></tr></thead>
        <tbody>
            @forelse($sectores as $s)
                <tr>
                    <td>{{ $s->nombre_sector }}</td>
                    <td>{{ $s->descripcion_sector }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $sectores->links() }}

    <!-- Roles -->
    <h4 class="mt-4">Roles</h4>
    <table class="table table-bordered">
        <thead><tr><th>Nombre</th><th>Descripción</th></tr></thead>
        <tbody>
            @forelse($roles as $r)
                <tr>
                    <td>{{ $r->nombre_rol }}</td>
                    <td>{{ $r->descripcion }}</td>
                </tr>
            @empty
                <tr><td colspan="2">Sin resultados</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $roles->links() }}
</div>
@endsection
