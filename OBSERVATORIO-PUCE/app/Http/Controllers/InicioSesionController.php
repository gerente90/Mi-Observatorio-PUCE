<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class InicioSesionController extends Controller
{
    /**
     * Muestra el formulario de inicio de sesión.
     *
     * @return \Illuminate\View\View
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Procesa la solicitud de inicio de sesión.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function login(Request $request)
    {
        // Validación de los campos
        $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required|min:6',
        ]);

        // Buscar el usuario por correo
        $usuario = Usuario::where('correo', $request->correo)->first();

        // Verificar si el usuario existe y si la contraseña es correcta
        if (!$usuario) {
            return back()->withErrors([
                'correo' => 'Este usuario no se encuentra registrado.',
            ])->onlyInput('correo');
        }

        if (!Hash::check($request->contrasena, $usuario->contrasena_hash)) {
            return back()->withErrors([
                'contrasena' => 'La contraseña es incorrecta.',
            ])->onlyInput('correo');
        }

        // Autenticar al usuario manualmente
        Auth::login($usuario);

        $request->session()->regenerate();

        // Redirigir al dashboard o a la página principal
        return redirect()->intended('/app');
    }

    /**
     * Cierra la sesión del usuario.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
