@extends('layouts.app')

@section('title', 'Mi Habitación')
@section('description', 'Panel privado de tu habitación en el Resort Paraíso.')

@push('styles')
<style>
    .panel-wrapper {
        min-height: 90vh;
        padding: 3rem 2rem;
        background: radial-gradient(ellipse at top right, #1a1a2e 0%, #0d0d0d 100%);
    }

    .panel-container { max-width: 900px; margin: 0 auto; }

    .panel-header {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #2a2a4a;
    }

    .panel-avatar {
        width: 72px;
        height: 72px;
        background: linear-gradient(135deg, var(--gold), #8b6914);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .panel-header__info h1 {
        font-family: 'Cinzel', serif;
        font-size: 1.8rem;
        color: var(--gold);
    }

    .panel-header__info p { color: var(--muted); margin-top: .2rem; }

    .badge {
        display: inline-block;
        padding: .2rem .7rem;
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-left: .5rem;
    }

    .badge-guest   { background: rgba(201,168,76,.15); color: var(--gold); border: 1px solid var(--gold); }
    .badge-admin   { background: rgba(231,76,60,.15);  color: var(--danger); border: 1px solid var(--danger); }

    .room-card {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 2rem;
        margin-bottom: 1.5rem;
    }

    .room-card__title {
        font-family: 'Cinzel', serif;
        color: var(--gold);
        margin-bottom: 1rem;
        font-size: 1.1rem;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }

    .info-item {
        background: rgba(255,255,255,.03);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 1rem;
    }

    .info-item__label { font-size: .75rem; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); }
    .info-item__value { font-size: 1.1rem; font-weight: 700; margin-top: .3rem; color: var(--text); }

    .quick-actions { display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1.5rem; }

    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .7rem 1.4rem;
        border-radius: var(--radius);
        font-size: .9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all .2s;
        border: 1px solid;
    }

    .action-btn--gold  { color: var(--gold);  border-color: var(--gold);  }
    .action-btn--gold:hover  { background: var(--gold);  color: var(--dark); }
    .action-btn--red   { color: var(--danger); border-color: var(--danger); }
    .action-btn--red:hover   { background: var(--danger); color: #fff; }
</style>
@endpush

@section('content')

<div class="panel-wrapper">
    <div class="panel-container">

        {{-- Cabecera del panel --}}
        <div class="panel-header">
            <div class="panel-avatar">🛏️</div>
            <div class="panel-header__info">
                <h1>
                    Bienvenido, {{ $user->name }}
                    @if($user->isAdmin())
                        <span class="badge badge-admin">Admin</span>
                    @else
                        <span class="badge badge-guest">Huésped</span>
                    @endif
                </h1>
                <p>Esta es tu habitación privada en el Resort Paraíso.</p>
            </div>
        </div>

        {{-- Información del perfil --}}
        <div class="room-card">
            <h2 class="room-card__title">📋 Datos de tu estancia</h2>

            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item__label">Nombre</div>
                    <div class="info-item__value">{{ $user->name }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item__label">Email</div>
                    <div class="info-item__value" style="font-size:.9rem;">{{ $user->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-item__label">Edad</div>
                    <div class="info-item__value">{{ $user->age }} años</div>
                </div>
                <div class="info-item">
                    <div class="info-item__label">Perfil</div>
                    <div class="info-item__value">{{ $user->isAdmin() ? 'Administrador' : 'Huésped' }}</div>
                </div>
            </div>
        </div>

        {{-- Accesos rápidos --}}
        <div class="room-card">
            <h2 class="room-card__title">🗝️ Accesos disponibles</h2>

            <div class="quick-actions">
                @if($user->isAdult())
                    <a href="{{ route('casino') }}" class="action-btn action-btn--gold">🎰 Casino</a>
                @else
                    <span class="action-btn" style="color:var(--muted);border-color:#333;cursor:not-allowed;">
                        🚫 Casino (solo +18)
                    </span>
                @endif

                @if($user->isAdmin())
                    <a href="{{ route('admin') }}" class="action-btn action-btn--red">🏢 Panel de Dirección</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="action-btn action-btn--red" style="font-family:inherit;cursor:pointer;">
                        🚪 Cerrar sesión
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection
