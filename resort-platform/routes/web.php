<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResortController;
use Illuminate\Support\Facades\Route;

// ============================================================================
//  RUTAS PÚBLICAS — Accesibles sin autenticación
// ============================================================================

Route::get('/', [ResortController::class, 'home'])->name('home');

Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login']);

Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================================================
//  RUTAS PRIVADAS — Requieren autenticación (CheckAuth)
// ============================================================================

Route::middleware('auth.resort')->group(function () {

    /**
     * Panel del cliente (habitación privada).
     * Protección: sólo autenticados.
     */
    Route::get('/panel', [ResortController::class, 'panel'])->name('panel');

    /**
     * Casino del Resort.
     * Protección: autenticados + mayores de edad (CheckAge).
     */
    Route::get('/casino', [ResortController::class, 'casino'])
        ->middleware('check.age')
        ->name('casino');

    /**
     * Panel de Administración / Dirección.
     * Protección: autenticados + administradores (CheckAdmin).
     */
    Route::get('/admin', [ResortController::class, 'admin'])
        ->middleware('check.admin')
        ->name('admin');
});
