<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restringe el acceso a las rutas que requieren permisos administrativos.
 */
class EnsureAdmin
{
    /**
     * Permite continuar solo cuando el usuario autenticado tiene el rol administrador.
     *
     * De lo contrario, devuelve la respuesta de acceso denegado.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->role === 'admin', 403);

        return $next($request);
    }
}