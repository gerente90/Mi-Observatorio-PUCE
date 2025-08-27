<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\Sector;
use App\Models\Rol;

class BusquedaController extends Controller
{
    public function index(Request $request)
    {
        $q = strtolower($request->get('q')); // 🔽 convertimos a minúscula

        // Usuarios
        $usuarios = Usuario::with(['rol', 'sector'])
            ->whereRaw('LOWER(nombre_empresa) LIKE ?', ["%{$q}%"])
            ->orWhereRaw('LOWER(correo) LIKE ?', ["%{$q}%"])
            ->orWhereHas(
                'rol',
                fn($r) =>
                $r->whereRaw('LOWER(nombre_rol) LIKE ?', ["%{$q}%"])
            )
            ->orWhereHas(
                'sector',
                fn($s) =>
                $s->whereRaw('LOWER(nombre_sector) LIKE ?', ["%{$q}%"])
                    ->orWhereRaw('LOWER(descripcion_sector) LIKE ?', ["%{$q}%"])
            )
            ->paginate(5, ['*'], 'usuarios_page');

        // Sectores
        $sectores = Sector::whereRaw('LOWER(nombre_sector) LIKE ?', ["%{$q}%"])
            ->orWhereRaw('LOWER(descripcion_sector) LIKE ?', ["%{$q}%"])
            ->paginate(5, ['*'], 'sectores_page');

        // Roles
        $roles = Rol::whereRaw('LOWER(nombre_rol) LIKE ?', ["%{$q}%"])
            ->orWhereRaw('LOWER(descripcion) LIKE ?', ["%{$q}%"])
            ->paginate(5, ['*'], 'roles_page');

        return view('buscar.index', compact('usuarios', 'sectores', 'roles', 'q'));
    }

}
