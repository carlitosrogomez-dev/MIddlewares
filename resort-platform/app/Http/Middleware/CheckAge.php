<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckAge Middleware
 *
 * Verifica que el usuario autenticado sea mayor de edad (age >= 18).
 * Los menores de edad son redirigidos a su panel con un mensaje de aviso.
 */
class CheckAge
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

        if (! $user->isAdult()) {
            return redirect()
                ->route('panel')
                ->with('error', 'Acceso denegado: Debes ser mayor de edad para entrar al casino.');
        }

        return $next($request);
    }
}
