@extends('layouts.app')

@section('title', '403 — Acceso Denegado')

@push('styles')
<style>
    .error-wrapper {
        min-height: 90vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        text-align: center;
        background: radial-gradient(ellipse at center, #1a0a0a 0%, #0d0d0d 100%);
    }

    .error-box { max-width: 520px; }

    .error-code {
        font-family: 'Cinzel', serif;
        font-size: clamp(5rem, 15vw, 10rem);
        color: var(--danger);
        line-height: 1;
        opacity: .3;
    }

    .error-icon  { font-size: 3rem; margin-bottom: 1rem; display: block; }
    .error-title { font-family: 'Cinzel', serif; font-size: 1.8rem; color: var(--danger); margin-bottom: .8rem; }
    .error-msg   { color: var(--muted); margin-bottom: 2rem; line-height: 1.7; }

    .error-msg strong { color: var(--text); }

    .btn-home {
        display: inline-block;
        padding: .9rem 2rem;
        background: var(--danger);
        color: #fff;
        font-weight: 700;
        border-radius: var(--radius);
        text-decoration: none;
        transition: opacity .2s;
    }

    .btn-home:hover { opacity: .85; }
</style>
@endpush

@section('content')

<div class="error-wrapper">
    <div class="error-box">
        <div class="error-code">403</div>
        <span class="error-icon">🚫</span>
        <h1 class="error-title">Acceso Denegado</h1>
        <p class="error-msg">
            {{ $exception->getMessage() ?: 'No tienes permiso para acceder a esta zona del Resort Paraíso.' }}
            <br><br>
            <strong>Si crees que esto es un error</strong>, contacta con la recepción del resort.
        </p>
        <a href="{{ route('home') }}" class="btn-home">🏨 Volver al inicio</a>
    </div>
</div>

@endsection
