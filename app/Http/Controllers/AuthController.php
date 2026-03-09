<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Buscar usuario por email
        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario) {
            return back()->with('error', 'Usuario no encontrado');
        }

        // Verificar contraseña
        if (!Hash::check($request->password, $usuario->password)) {
            return back()->with('error', 'Contraseña incorrecta');
        }

        // Guardar datos en sesión
        session([
            'usuario_id' => $usuario->id,
            'usuario_nombre' => $usuario->name,
            'usuario_rol' => $usuario->role
        ]);

        // Redirigir a página de inicio o dashboard según rol
        switch ($usuario->role) {
            case 'admin':
                return redirect()->route('admin.index');
            case 'entrenador':
                return redirect()->route('entrenadores.index');
            case 'jugador':
                return redirect()->route('jugadores.index');
            default:
                return redirect()->route('home');
        }
    }

    // Logout
    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect()->route('login');
    }
}