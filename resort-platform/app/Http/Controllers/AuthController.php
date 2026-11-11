<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * AuthController
 *
 * Gestiona la autenticación de usuarios del Resort:
 * inicio de sesión, cierre de sesión y registro de nuevas cuentas.
 */
class AuthController extends Controller
{
    // ─── Vistas públicas ────────────────────────────────────────────────────────

    /**
     * Muestra la pantalla de inicio de sesión.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Muestra el formulario de registro de nuevas cuentas.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    // ─── Acciones ───────────────────────────────────────────────────────────────

    /**
     * Procesa el formulario de inicio de sesión.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()
                ->intended(route('panel'))
                ->with('success', '¡Bienvenido de nuevo al Resort, ' . Auth::user()->name . '!');
        }

        return back()
            ->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.'])
            ->onlyInput('email');
    }

    /**
     * Cierra la sesión del usuario actual.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Has cerrado sesión correctamente. ¡Hasta pronto!');
    }

    /**
     * Procesa el formulario de registro.
     * (Implementación básica para demostración)
     */
    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8', 'confirmed'],
            'age'      => ['required', 'integer', 'min:1', 'max:120'],
        ]);

        $user = \App\Models\User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'],
            'age'      => $data['age'],
            'is_admin' => false,
        ]);

        Auth::login($user);

        return redirect()
            ->route('panel')
            ->with('success', '¡Bienvenido al Resort, ' . $user->name . '!');
    }
}
