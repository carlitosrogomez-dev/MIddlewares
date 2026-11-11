<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckAdmin Middleware
 *
 * Verifica que el usuario autenticado tenga privilegios de administrador
 * (campo is_admin = true). Los usuarios sin privilegios reciben un 403.
 */
class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! $user->isAdmin()) {
            abort(403, 'Acceso denegado: Esta zona está reservada para la dirección del Resort.');
        }

        return $next($request);
    }
}
