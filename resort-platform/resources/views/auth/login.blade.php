@extends('layouts.app')

@section('title', 'Iniciar Sesión')
@section('description', 'Accede a tu cuenta del Resort Paraíso.')

@push('styles')
<style>
    .auth-wrapper {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: radial-gradient(ellipse at top, #1a1a2e 0%, #0d0d0d 100%);
    }

    .auth-card {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 2.5rem;
        width: 100%;
        max-width: 440px;
        box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }

    .auth-card__header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .auth-card__icon { font-size: 3rem; display: block; margin-bottom: .5rem; }

    .auth-card__title {
        font-family: 'Cinzel', serif;
        font-size: 1.6rem;
        color: var(--gold);
    }

    .auth-card__subtitle { color: var(--muted); font-size: .9rem; margin-top: .3rem; }

    .form-group { margin-bottom: 1.2rem; }

    .form-group label {
        display: block;
        font-size: .85rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--muted);
        margin-bottom: .4rem;
    }

    .form-group input {
        width: 100%;
        padding: .75rem 1rem;
        background: rgba(255,255,255,.05);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        color: var(--text);
        font-size: 1rem;
        font-family: inherit;
        transition: border-color .2s;
    }

    .form-group input:focus {
        outline: none;
        border-color: var(--gold);
    }

    .form-group input.is-invalid { border-color: var(--danger); }

    .form-group .error-msg {
        color: var(--danger);
        font-size: .8rem;
        margin-top: .3rem;
    }

    .form-check {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin-bottom: 1.5rem;
        font-size: .9rem;
        color: var(--muted);
        cursor: pointer;
    }

    .form-check input[type="checkbox"] { accent-color: var(--gold); width: 1rem; height: 1rem; }

    .btn-submit {
        width: 100%;
        padding: .9rem;
        background: var(--gold);
        color: var(--dark);
        font-size: 1rem;
        font-weight: 700;
        font-family: inherit;
        letter-spacing: 1px;
        border: none;
        border-radius: var(--radius);
        cursor: pointer;
        transition: opacity .2s;
    }

    .btn-submit:hover { opacity: .88; }

    .auth-footer {
        text-align: center;
        margin-top: 1.5rem;
        font-size: .9rem;
        color: var(--muted);
    }

    .auth-footer a { color: var(--gold); text-decoration: none; }
    .auth-footer a:hover { text-decoration: underline; }
</style>
@endpush

@section('content')

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-card__header">
            <span class="auth-card__icon">🔑</span>
            <h1 class="auth-card__title">Acceso al Resort</h1>
            <p class="auth-card__subtitle">Introduce tus credenciales para continuar</p>
        </div>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            {{-- Email --}}
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="tu@email.com"
                />
                @error('email')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    required
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="••••••••"
                />
                @error('password')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            {{-- Recuérdame --}}
            <label class="form-check">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                Mantener sesión iniciada
            </label>

            <button type="submit" class="btn-submit">Entrar al Resort</button>
        </form>

        <div class="auth-footer">
            ¿Sin cuenta aún?
            <a href="{{ route('register') }}">Crear cuenta gratuita</a>
        </div>

    </div>
</div>

@endsection
