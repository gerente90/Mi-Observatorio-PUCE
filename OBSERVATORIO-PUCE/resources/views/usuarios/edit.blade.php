<h1>Editar Usuario</h1>
<form action="{{ route('usuarios.update',$usuario->id) }}" method="POST">
    @csrf @method('PUT')
    <input type="text" name="nombre" value="{{ $usuario->nombre }}">
    <input type="email" name="email" value="{{ $usuario->email }}">
    <select name="rol">
        <option value="Administrador" {{ $usuario->rol=='Administrador' ? 'selected' : '' }}>Administrador</option>
        <option value="Supervisor" {{ $usuario->rol=='Supervisor' ? 'selected' : '' }}>Supervisor</option>
        <option value="Gestor" {{ $usuario->rol=='Gestor' ? 'selected' : '' }}>Gestor</option>
        <option value="PyME" {{ $usuario->rol=='PyME' ? 'selected' : '' }}>PyME</option>
    </select>
    <select name="estado">
        <option value="activo" {{ $usuario->estado=='activo' ? 'selected' : '' }}>Activo</option>
        <option value="inactivo" {{ $usuario->estado=='inactivo' ? 'selected' : '' }}>Inactivo</option>
    </select>
    <button type="submit">Actualizar</button>
</form>
