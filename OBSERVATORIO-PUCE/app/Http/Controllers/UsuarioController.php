<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Rol;
use App\Models\Sector;
use Illuminate\Support\Facades\Hash;
use App\Rules\BusinessEmail;

class UsuarioController extends Controller
{
    // Listar usuarios
    public function index()
    {
        $usuarios = Usuario::with(['rol', 'sector'])->get();
        $roles = Rol::all();
        $sectores = Sector::all();
        return view('usuarios.index', compact('usuarios', 'roles', 'sectores'));
    }

    // Mostrar formulario
    public function create()
    {
        $roles = Rol::all();
        $sectores = Sector::all();
        return view('usuarios.create', compact('roles', 'sectores'));
    }

    // Guardar usuario
    public function store(Request $request)
    {
        $request->validate([
            'nombre_empresa' => 'required|string|max:150',
            'correo' => ['required', 'email', 'unique:usuarios,correo', new BusinessEmail()], // ← Aquí aplicas la regla
            'contrasena_hash' => 'required|min:6',
            'id_rol' => 'required|exists:roles,id_rol',
            'id_sector' => 'nullable|exists:sectores,id_sector',
        ]);

        Usuario::create([
            'nombre_empresa' => $request->nombre_empresa,
            'correo' => $request->correo,
            'contrasena_hash' => Hash::make($request->contrasena_hash),
            'id_rol' => $request->id_rol,
            'id_sector' => $request->id_sector,
            'configuracion' => json_encode([]),
            'estado_verificacion_correo' => false,
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente.');
    }

    // Editar usuario
    public function edit(Usuario $usuario)
    {
        $roles = Rol::all();
        $sectores = Sector::all();
        return view('usuarios.edit', compact('usuario', 'roles', 'sectores'));
    }

    // Actualizar usuario
    public function update(Request $request, Usuario $usuario)
    {
        $request->validate([
            'nombre_empresa' => 'required|string|max:150',
            'correo' => ['required', 'email', 'unique:usuarios,correo,' . $usuario->id_usuario . ',id_usuario', new BusinessEmail(),],
            'id_rol' => 'required|exists:roles,id_rol',
            'id_sector' => 'nullable|exists:sectores,id_sector',
        ]);

        $data = $request->only(['nombre_empresa', 'correo', 'id_rol', 'id_sector']);

        if ($request->filled('contrasena_hash')) {
            $data['contrasena_hash'] = Hash::make($request->contrasena_hash);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    // Eliminar usuario
    public function destroy(Usuario $usuario)
    {
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado.');
    }

    public function show(Usuario $usuario)
    {
        return view('usuarios.show', compact('usuario'));
    }

}
