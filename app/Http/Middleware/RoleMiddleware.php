<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Maneja la solicitud entrante.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $rolPermitido
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, string $rolPermitido): Response
    {
        // Obtiene el rol del usuario de la sesión
        $rolUsuario = session('usuario_rol');

        // Si no coincide con el rol permitido
        if ($rolUsuario !== $rolPermitido) {
            // Redirige a una ruta segura (puedes cambiar 'home' por donde quieras)
            return redirect()->route('login')->with('error', 'Acceso denegado o sesión expirada.');
        }

        return $next($request);
    }
}