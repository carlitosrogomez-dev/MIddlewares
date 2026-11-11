@extends('layouts.app')

@section('title', 'Panel de Dirección')
@section('description', 'Oficina de administración exclusiva del Resort Paraíso.')

@push('styles')
<style>
    .admin-wrapper {
        min-height: 90vh;
        padding: 3rem 2rem;
        background: radial-gradient(ellipse at top left, #1a0a0a 0%, #0d0d0d 100%);
    }

    .admin-container { max-width: 1000px; margin: 0 auto; }

    .admin-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(231,76,60,.3);
    }

    .admin-icon {
        width: 72px; height: 72px;
        background: linear-gradient(135deg, var(--danger), #8b1a1a);
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem; flex-shrink: 0;
    }

    .admin-header__info h1 {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--danger);
    }

    .admin-header__info p { color: var(--muted); margin-top: .2rem; }

    .admin-badge {
        display: inline-block;
        padding: .2rem .8rem;
        background: rgba(231,76,60,.15);
        border: 1px solid var(--danger);
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--danger);
        margin-left: .5rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 1.5rem;
        text-align: center;
        transition: border-color .2s;
    }

    .stat-card:hover { border-color: var(--danger); }

    .stat-card__number {
        font-family: 'Cinzel', serif;
        font-size: 2.5rem;
        color: var(--danger);
        line-height: 1;
        margin-bottom: .3rem;
    }

    .stat-card__label { color: var(--muted); font-size: .85rem; text-transform: uppercase; letter-spacing: 1px; }

    .admin-section {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 1.8rem;
        margin-bottom: 1.5rem;
    }

    .admin-section__title {
        font-family: 'Cinzel', serif;
        color: var(--danger);
        margin-bottom: 1.2rem;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .menu-list { list-style: none; display: flex; flex-direction: column; gap: .6rem; }

    .menu-list li {
        display: flex;
        align-items: center;
        gap: .8rem;
        padding: .8rem 1rem;
        background: rgba(255,255,255,.03);
        border: 1px solid #1e1e3a;
        border-radius: 8px;
        font-size: .95rem;
        transition: border-color .2s;
        cursor: pointer;
    }

    .menu-list li:hover { border-color: var(--danger); }

    .menu-list li span:first-child { font-size: 1.3rem; }

    .admin-access-info {
        background: rgba(231,76,60,.07);
        border: 1px solid rgba(231,76,60,.3);
        border-radius: var(--radius);
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-size: .9rem;
        color: var(--muted);
    }
</style>
@endpush

@section('content')

<div class="admin-wrapper">
    <div class="admin-container">

        {{-- Cabecera de dirección --}}
        <div class="admin-header">
            <div class="admin-icon">🏢</div>
            <div class="admin-header__info">
                <h1>
                    Oficina de Dirección
                    <span class="admin-badge">🔐 Área Restringida</span>
                </h1>
                <p>Sesión iniciada como administrador: <strong style="color:var(--text);">{{ $user->name }}</strong></p>
            </div>
        </div>

        {{-- Estadísticas del resort (ficticias) --}}
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-card__number">42</div>
                <div class="stat-card__label">Huéspedes activos</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__number">12</div>
                <div class="stat-card__label">Habitaciones ocupadas</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__number">€8.4K</div>
                <div class="stat-card__label">Ingresos hoy</div>
            </div>
            <div class="stat-card">
                <div class="stat-card__number">3</div>
                <div class="stat-card__label">Administradores</div>
            </div>
        </div>

        {{-- Gestión de usuarios --}}
        <div class="admin-section">
            <h2 class="admin-section__title">👥 Gestión de usuarios</h2>
            <ul class="menu-list">
                <li><span>📋</span> <span>Ver todos los huéspedes registrados</span></li>
                <li><span>🔑</span> <span>Gestionar permisos y roles</span></li>
                <li><span>🚫</span> <span>Bloquear / Desbloquear usuarios</span></li>
                <li><span>📨</span> <span>Enviar comunicados masivos</span></li>
            </ul>
        </div>

        {{-- Gestión del resort --}}
        <div class="admin-section">
            <h2 class="admin-section__title">🏨 Gestión del Resort</h2>
            <ul class="menu-list">
                <li><span>🛏️</span> <span>Administrar habitaciones y disponibilidad</span></li>
                <li><span>🎰</span> <span>Configuración del casino (horarios, límites)</span></li>
                <li><span>📊</span> <span>Informes y analíticas de ocupación</span></li>
                <li><span>⚙️</span> <span>Ajustes generales del sistema</span></li>
            </ul>
        </div>

        {{-- Info de acceso --}}
        <div class="admin-access-info">
            <span style="font-size:1.3rem">🔒</span>
            <span>
                Esta sección está protegida por el middleware <strong style="color:var(--text)">CheckAdmin</strong>.
                Solo los usuarios con <code style="background:#111;padding:.1rem .4rem;border-radius:4px;">is_admin = true</code>
                pueden acceder. Sesión activa: <strong style="color:var(--danger)">{{ $user->email }}</strong>
            </span>
        </div>

    </div>
</div>

@endsection
