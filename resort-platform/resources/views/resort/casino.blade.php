@extends('layouts.app')

@section('title', 'Casino — Solo Adultos')
@section('description', 'Sala de juegos exclusiva del Resort Paraíso. Solo para mayores de 18 años.')

@push('styles')
<style>
    .casino-wrapper {
        min-height: 90vh;
        background:
            linear-gradient(rgba(0,0,0,.7), rgba(0,0,0,.7)),
            radial-gradient(ellipse at center, #1a0533 0%, #0d0d0d 100%);
        padding: 3rem 2rem;
    }

    .casino-container { max-width: 1000px; margin: 0 auto; }

    .casino-banner {
        text-align: center;
        margin-bottom: 3rem;
    }

    .casino-banner__icon { font-size: 4rem; display: block; margin-bottom: 1rem; }

    .casino-banner__title {
        font-family: 'Cinzel', serif;
        font-size: clamp(2rem, 5vw, 3.5rem);
        color: var(--gold);
        text-shadow: 0 0 30px rgba(201,168,76,.5);
        margin-bottom: .5rem;
    }

    .casino-banner__subtitle { color: var(--muted); font-size: 1.1rem; }

    .casino-access-badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .4rem 1.2rem;
        background: rgba(46,204,113,.1);
        border: 1px solid var(--success);
        border-radius: 50px;
        color: var(--success);
        font-size: .85rem;
        font-weight: 700;
        margin-top: 1rem;
    }

    .games-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .game-card {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 2rem 1.5rem;
        text-align: center;
        cursor: pointer;
        transition: all .3s;
        position: relative;
        overflow: hidden;
    }

    .game-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, transparent 50%, rgba(201,168,76,.05));
        opacity: 0;
        transition: opacity .3s;
    }

    .game-card:hover {
        border-color: var(--gold);
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(201,168,76,.2);
    }

    .game-card:hover::before { opacity: 1; }

    .game-card__icon { font-size: 3rem; margin-bottom: 1rem; display: block; }

    .game-card__name {
        font-family: 'Cinzel', serif;
        color: var(--gold);
        margin-bottom: .4rem;
    }

    .game-card__desc { color: var(--muted); font-size: .85rem; }

    .casino-info {
        background: var(--card);
        border: 1px solid #2a2a4a;
        border-radius: var(--radius);
        padding: 1.5rem 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .casino-info__icon { font-size: 1.5rem; }
    .casino-info__text { font-size: .9rem; color: var(--muted); }
    .casino-info__text strong { color: var(--text); }
</style>
@endpush

@section('content')

<div class="casino-wrapper">
    <div class="casino-container">

        {{-- Banner principal --}}
        <div class="casino-banner">
            <span class="casino-banner__icon">🎰</span>
            <h1 class="casino-banner__title">Casino Paraíso</h1>
            <p class="casino-banner__subtitle">La sala de juegos más exclusiva del resort digital</p>
            <div class="casino-access-badge">
                ✅ Acceso verificado — {{ $user->name }} ({{ $user->age }} años)
            </div>
        </div>

        {{-- Juegos disponibles --}}
        <div class="games-grid">
            <div class="game-card">
                <span class="game-card__icon">🃏</span>
                <h3 class="game-card__name">Blackjack</h3>
                <p class="game-card__desc">El clásico 21. ¿Puedes superar al croupier?</p>
            </div>

            <div class="game-card">
                <span class="game-card__icon">🎡</span>
                <h3 class="game-card__name">Ruleta</h3>
                <p class="game-card__desc">Apuesta al rojo, al negro o a tu número de la suerte.</p>
            </div>

            <div class="game-card">
                <span class="game-card__icon">🎰</span>
                <h3 class="game-card__name">Tragamonedas</h3>
                <p class="game-card__desc">Gira los rodillos y consigue el jackpot.</p>
            </div>

            <div class="game-card">
                <span class="game-card__icon">♠️</span>
                <h3 class="game-card__name">Póker Texas</h3>
                <p class="game-card__desc">Hold'em sin límites. Mesa VIP disponible.</p>
            </div>
        </div>

        {{-- Aviso legal --}}
        <div class="casino-info">
            <span class="casino-info__icon">⚖️</span>
            <p class="casino-info__text">
                <strong>Juego responsable:</strong>
                Este casino es una simulación de demostración.
                El juego puede crear adicción. Juega de forma responsable.
                Acceso restringido a mayores de 18 años.
            </p>
        </div>

    </div>
</div>

@endsection
