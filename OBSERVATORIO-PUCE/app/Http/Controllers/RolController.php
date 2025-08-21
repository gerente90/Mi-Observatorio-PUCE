<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rol;

class RolController extends Controller
{
    // Mostrar formulario para crear usuario (con roles)
    public function createUsuario()
    {
        // Obtener todos los roles
        $roles = Rol::all();

        // Si tienes sectores, también los puedes traer
        $sectores = \App\Models\Sector::all();

        // Retornar la vista con los roles y sectores
        return view('usuarios.create', compact('roles', 'sectores'));
    }

    // Método para guardar un usuario
    public function storeUsuario(Request $request)
    {
        $request->validate([
            'nombre_empresa' => 'required|string|max:150',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena_hash' => 'required|string|min:6',
            'id_rol' => 'required|exists:roles,id_rol',
            'id_sector' => 'nullable|exists:sectores,id_sector',
        ]);

        \App\Models\Usuario::create([
            'nombre_empresa' => $request->nombre_empresa,
            'correo' => $request->correo,
            'contrasena_hash' => bcrypt($request->contrasena_hash),
            'id_rol' => $request->id_rol,
            'id_sector' => $request->id_sector,
            'configuracion' => json_encode([]), // ejemplo de valor por defecto
        ]);

        return redirect()->route('usuarios.create')->with('success', 'Usuario creado correctamente');
    }

    // Opcional: método para crear roles automáticamente si no existen
    public static function crearRolesPorDefecto()
    {
        $rolesPorDefecto = ['Administrador', 'Gestor', 'Supervisor', 'PyME'];

        foreach ($rolesPorDefecto as $nombre) {
            Rol::firstOrCreate(
                ['nombre_rol' => $nombre],
                ['descripcion' => 'Rol generado automáticamente']
            );
        }
    }
}
