<h1>Usuarios</h1>
<a href="{{ route('usuarios.create') }}">Nuevo Usuario</a>
<table border="1">
    <tr>
        <th>ID</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Estado</th><th>Acciones</th>
    </tr>
    @foreach($usuarios as $usuario)
    <tr>
        <td>{{ $usuario->id }}</td>
        <td>{{ $usuario->nombre }}</td>
        <td>{{ $usuario->email }}</td>
        <td>{{ $usuario->rol }}</td>
        <td>{{ $usuario->estado }}</td>
        <td>
            <a href="{{ route('usuarios.edit',$usuario->id) }}">Editar</a>
            <form action="{{ route('usuarios.destroy',$usuario->id) }}" method="POST">
                @csrf @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
