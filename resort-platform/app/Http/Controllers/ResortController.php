<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * ResortController
 *
 * Gestiona todas las pantallas principales del Resort digital:
 * zona pública, panel de cliente, casino y administración.
 */
class ResortController extends Controller
{
    /**
     * Pantalla principal de bienvenida al Resort.
     */
    public function home(): View
    {
        return view('resort.home');
    }

    /**
     * Panel privado del cliente (habitación).
     * Protegido por: CheckAuth
     */
    public function panel(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('resort.panel-usuario', compact('user'));
    }

    /**
     * Sala del casino del Resort.
     * Protegido por: CheckAuth + CheckAge
     */
    public function casino(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('resort.casino', compact('user'));
    }

    /**
     * Oficina de dirección (administración).
     * Protegido por: CheckAuth + CheckAdmin
     */
    public function admin(): View
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('resort.panel-admin', compact('user'));
    }
}
