@extends('layouts.app')

@section('title', 'Crear Cuenta')
@section('description', 'Únete al Resort Paraíso y disfruta de todas las instalaciones.')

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
        max-width: 480px;
        box-shadow: 0 20px 60px rgba(0,0,0,.5);
    }

    .auth-card__header { text-align: center; margin-bottom: 2rem; }
    .auth-card__icon { font-size: 3rem; display: block; margin-bottom: .5rem; }
    .auth-card__title { font-family: 'Cinzel', serif; font-size: 1.6rem; color: var(--gold); }
    .auth-card__subtitle { color: var(--muted); font-size: .9rem; margin-top: .3rem; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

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

    .form-group input:focus { outline: none; border-color: var(--gold); }
    .form-group input.is-invalid { border-color: var(--danger); }
    .form-group .error-msg { color: var(--danger); font-size: .8rem; margin-top: .3rem; }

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

    .terms {
        font-size: .8rem;
        color: var(--muted);
        text-align: center;
        margin-top: 1rem;
    }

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
            <span class="auth-card__icon">🏨</span>
            <h1 class="auth-card__title">Crear cuenta</h1>
            <p class="auth-card__subtitle">Únete al resort más exclusivo del mundo digital</p>
        </div>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            {{-- Nombre --}}
            <div class="form-group">
                <label for="name">Nombre completo</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    required
                    class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Ej. Carmen López"
                />
                @error('name')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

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

            {{-- Edad --}}
            <div class="form-group">
                <label for="age">Edad</label>
                <input
                    type="number"
                    id="age"
                    name="age"
                    value="{{ old('age') }}"
                    min="1"
                    max="120"
                    required
                    class="{{ $errors->has('age') ? 'is-invalid' : '' }}"
                    placeholder="Ej. 25"
                />
                @error('age')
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
                    autocomplete="new-password"
                    required
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Mínimo 8 caracteres"
                />
                @error('password')
                    <span class="error-msg">{{ $message }}</span>
                @enderror
            </div>

            {{-- Confirmar contraseña --}}
            <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    required
                    placeholder="Repite tu contraseña"
                />
            </div>

            <button type="submit" class="btn-submit">Crear mi cuenta</button>

            <p class="terms">
                Al registrarte aceptas los <a href="#" style="color:var(--gold)">términos y condiciones</a>
                del Resort Paraíso.
            </p>
        </form>

        <div class="auth-footer">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </div>

    </div>
</div>

@endsection
