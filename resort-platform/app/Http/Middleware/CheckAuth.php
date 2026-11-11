<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckAuth Middleware
 *
 * Verifica que el usuario haya iniciado sesión antes de acceder a zonas
 * privadas del Resort. En caso contrario lo redirige a la pantalla de login.
 */
class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()
                ->route('login')
                ->with('error', 'Debes iniciar sesión para acceder a esta zona.');
        }

        return $next($request);
    }
}
