@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Editar Usuario</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('usuarios.update', $usuario->id_usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre_empresa">Nombre de la Empresa</label>
            <input type="text" name="nombre_empresa" class="form-control" value="{{ old('nombre_empresa', $usuario->nombre_empresa) }}" required>
        </div>

        <div class="mb-3">
            <label for="correo">Correo</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $usuario->correo) }}" required>
        </div>

        <div class="mb-3">
            <label for="contrasena_hash">Contraseña (dejar vacío si no desea cambiarla)</label>
            <input type="password" name="contrasena_hash" class="form-control">
        </div>

        <div class="mb-3">
            <label for="id_rol">Rol</label>
            <select name="id_rol" class="form-control" required>
                @foreach($roles as $rol)
                    <option value="{{ $rol->id_rol }}" {{ $usuario->id_rol == $rol->id_rol ? 'selected' : '' }}>{{ $rol->nombre_rol }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="id_sector">Sector</label>
            <select name="id_sector" class="form-control">
                <option value="">-- Seleccione un sector --</option>
                @foreach($sectores as $sector)
                    <option value="{{ $sector->id_sector }}" {{ $usuario->id_sector == $sector->id_sector ? 'selected' : '' }}>{{ $sector->nombre_sector }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Actualizar Usuario</button>
    </form>
</div>
@endsection
