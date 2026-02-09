<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictNuevoRole
{
    public function handle(Request $request, Closure $next)
    {
        // Verifica si el usuario está autenticado y tiene el rol "Nuevo"
        if (auth()->check() && auth()->user()->hasRole('Nuevo')) {
            // Redirige a una página de error o a la página de inicio
            return redirect('/')->with('error', 'No tienes permisos para acceder a esta página.');
        }

        // Permite el acceso a la ruta solicitada
        return $next($request);
    }
}