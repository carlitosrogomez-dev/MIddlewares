@extends('layouts.app')

@section('title', 'Bienvenido al Resort Paraíso')
@section('description', 'El resort digital más exclusivo de la costa. Relax, lujo y entretenimiento en un solo lugar.')

@push('styles')
<style>
    /* ── Hero ───────────────────────────────────────────────────── */
    .hero {
        min-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem;
        background:
            linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
            radial-gradient(ellipse at center, #1a1a2e 0%, #0d0d0d 100%);
        position: relative;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            45deg,
            transparent,
            transparent 60px,
            rgba(201,168,76,.03) 60px,
            rgba(201,168,76,.03) 61px
        );
    }

    .hero__badge {
        display: inline-block;
        font-size: .75rem;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: var(--gold);
        border: 1px solid rgba(201,168,76,.4);
        padding: .3rem 1rem;
        border-radius: 50px;
        margin-bottom: 1.5rem;
    }

    .hero__title {
        font-family: 'Cinzel', serif;
        font-size: clamp(2.5rem, 6vw, 5rem);
        color: #fff;
        line-height: 1.1;
        margin-bottom: 1rem;
    }

    .hero__title span { color: var(--gold); }

    .hero__subtitle {
        font-size: clamp(1rem, 2.5vw, 1.3rem);
        color: var(--muted);
        max-width: 600px;
        margin-bottom: 2.5rem;
    }

    .hero__actions { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }

    .btn {
        display: inline-block;
        padding: .9rem 2.2rem;
        border-radius: var(--radius);
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-decoration: none;
        transition: all .25s;
        cursor: pointer;
    }

    .btn-primary {
        background: var(--gold);
        color: var(--dark);
        border: 2px solid var(--gold);
    }

    .btn-primary:hover {
        background: transparent;
        color: var(--gold);
    }

    .btn-outline {
        background: transparent;
        color: var(--text);
        border: 2px solid #444;
    }

    .btn-outline:hover {
        border-color: var(--gold);
        color: var(--gold);
    }

    /* ── Amenities ──────────────────────────────────────────────── */
    .amenities {
        padding: 4rem 2rem;
        background: var(--surface);
    }

    .amenities__title {
        font-family: 'Cinzel', serif;
        text-align: center;
        font-size: 2rem;
        color: var(--gold);
        margin-bottom: 2.5rem;
    }

    .amenities__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        max-width: 1100px;
        margin: 0 auto;
    }

    .amenity-card {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 2rem;
        text-align: center;
        transition: transform .25s, border-color .25s;
    }

    .amenity-card:hover {
        transform: translateY(-4px);
        border-color: var(--gold);
    }

    .amenity-card__icon { font-size: 2.5rem; margin-bottom: 1rem; display: block; }
    .amenity-card__title { font-family: 'Cinzel', serif; color: var(--gold); margin-bottom: .5rem; }
    .amenity-card__desc { color: var(--muted); font-size: .9rem; }
</style>
@endpush

@section('content')

{{-- ── Hero ─────────────────────────────────────────────────────────────────── --}}
<section class="hero">
    <span class="hero__badge">✦ Lujo &amp; Exclusividad ✦</span>

    <h1 class="hero__title">
        Bienvenido a<br><span>Resort Paraíso</span>
    </h1>

    <p class="hero__subtitle">
        El destino digital más exclusivo de la costa.
        Relájate en tus habitaciones privadas, prueba tu suerte en nuestro casino
        y disfruta de un servicio de primera clase.
    </p>

    <div class="hero__actions">
        @guest
            <a href="{{ route('register') }}" class="btn btn-primary">Reservar ahora</a>
            <a href="{{ route('login') }}" class="btn btn-outline">Iniciar sesión</a>
        @else
            <a href="{{ route('panel') }}" class="btn btn-primary">Mi habitación</a>
            <a href="{{ route('casino') }}" class="btn btn-outline">Ir al casino</a>
        @endguest
    </div>
</section>

{{-- ── Amenidades ──────────────────────────────────────────────────────────── --}}
<section class="amenities">
    <h2 class="amenities__title">Nuestras instalaciones</h2>

    <div class="amenities__grid">
        <div class="amenity-card">
            <span class="amenity-card__icon">🛏️</span>
            <h3 class="amenity-card__title">Habitaciones privadas</h3>
            <p class="amenity-card__desc">
                Acceso exclusivo a tu panel personal donde gestionar tu estancia.
            </p>
        </div>

        <div class="amenity-card">
            <span class="amenity-card__icon">🎰</span>
            <h3 class="amenity-card__title">Casino para adultos</h3>
            <p class="amenity-card__desc">
                Sala de juegos de alta gama. Solo accesible para mayores de 18 años.
            </p>
        </div>

        <div class="amenity-card">
            <span class="amenity-card__icon">🌊</span>
            <h3 class="amenity-card__title">Piscina infinity</h3>
            <p class="amenity-card__desc">
                Nada en nuestra piscina de borde infinito con vistas al océano.
            </p>
        </div>

        <div class="amenity-card">
            <span class="amenity-card__icon">🍽️</span>
            <h3 class="amenity-card__title">Restaurante gourmet</h3>
            <p class="amenity-card__desc">
                Gastronomía de autor con ingredientes de temporada.
            </p>
        </div>
    </div>
</section>

@endsection
