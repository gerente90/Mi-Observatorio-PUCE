<h1>Crear Usuario</h1>
<form action="{{ route('usuarios.store') }}" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="email" name="email" placeholder="Correo">
    <input type="password" name="password" placeholder="Contraseña">
    <select name="rol">
        <option value="Administrador">Administrador</option>
        <option value="Supervisor">Supervisor</option>
        <option value="Gestor">Gestor</option>
        <option value="PyME">PyME</option>
    </select>
    <button type="submit">Guardar</button>
</form>
