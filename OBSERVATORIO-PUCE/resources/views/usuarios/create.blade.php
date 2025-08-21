@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Crear Usuario</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nombre_empresa">Nombre de la Empresa</label>
                <input type="text" name="nombre_empresa" class="form-control" value="{{ old('nombre_empresa') }}" required>
            </div>

            <div class="mb-3">
                <label for="correo">Correo</label>
                <input type="email" name="correo" class="form-control" value="{{ old('correo') }}" required>
            </div>

            <div class="mb-3">
                <label for="contrasena_hash">Contraseña</label>
                <input type="password" name="contrasena_hash" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="id_rol">Rol</label>
                <select name="id_rol" class="form-control" required>
                    <option value="">-- Seleccione un rol --</option>
                    @foreach($roles as $rol)
                        <option value="{{ $rol->id_rol }}" {{ old('id_rol') == $rol->id_rol ? 'selected' : '' }}>
                            {{ $rol->nombre_rol }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_sector">Sector</label>
                <select name="id_sector" class="form-control">
                    <option value="">-- Seleccione un sector --</option>
                    @foreach($sectores as $sector)
                        <option value="{{ $sector->id_sector }}" {{ old('id_sector') == $sector->id_sector ? 'selected' : '' }}>
                            {{ $sector->nombre_sector }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Crear Usuario</button>
        </form>
    </div>
@endsection