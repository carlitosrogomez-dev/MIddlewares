<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Resort Paraíso') | Resort Paraíso</title>
    <meta name="description" content="@yield('description', 'El mejor resort digital de la costa.')">

    {{-- Fuentes --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

    <style>
        /* ── Reset & base ───────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold:    #c9a84c;
            --dark:    #0d0d0d;
            --surface: #1a1a2e;
            --card:    #16213e;
            --accent:  #0f3460;
            --text:    #e0e0e0;
            --muted:   #888;
            --danger:  #e74c3c;
            --success: #2ecc71;
            --radius:  10px;
        }

        html, body {
            height: 100%;
            font-family: 'Lato', sans-serif;
            background: var(--dark);
            color: var(--text);
            line-height: 1.6;
        }

        /* ── Navbar ─────────────────────────────────────────────── */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            background: rgba(13,13,13,.95);
            border-bottom: 1px solid var(--gold);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(8px);
        }

        .navbar__brand {
            font-family: 'Cinzel', serif;
            font-size: 1.5rem;
            color: var(--gold);
            text-decoration: none;
            letter-spacing: 2px;
        }

        .navbar__links {
            display: flex;
            gap: 1.5rem;
            list-style: none;
            align-items: center;
        }

        .navbar__links a,
        .navbar__links button {
            color: var(--text);
            text-decoration: none;
            font-size: .9rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: none;
            border: none;
            cursor: pointer;
            font-family: inherit;
            transition: color .2s;
        }

        .navbar__links a:hover,
        .navbar__links button:hover { color: var(--gold); }

        .navbar__links .btn-gold {
            padding: .4rem 1rem;
            border: 1px solid var(--gold);
            border-radius: var(--radius);
            color: var(--gold);
        }

        .navbar__links .btn-gold:hover {
            background: var(--gold);
            color: var(--dark);
        }

        /* ── Alertas flash ──────────────────────────────────────── */
        .flash {
            padding: .9rem 1.5rem;
            border-radius: var(--radius);
            margin: 1rem 2rem;
            font-weight: 700;
            font-size: .95rem;
            display: flex;
            align-items: center;
            gap: .6rem;
        }
        .flash--success { background: rgba(46,204,113,.15); border-left: 4px solid var(--success); color: var(--success); }
        .flash--error   { background: rgba(231,76,60,.15);  border-left: 4px solid var(--danger);  color: var(--danger);  }

        /* ── Main layout ────────────────────────────────────────── */
        main { min-height: calc(100vh - 130px); }

        footer {
            text-align: center;
            padding: 1.2rem;
            font-size: .8rem;
            color: var(--muted);
            border-top: 1px solid #222;
        }

        /* ── Utilities ──────────────────────────────────────────── */
        .container { max-width: 1100px; margin: 0 auto; padding: 2rem; }
        .text-gold  { color: var(--gold); }
        .text-muted { color: var(--muted); }

        @yield('extra-styles')
    </style>

    @stack('styles')
</head>
<body>

{{-- ── Barra de navegación ────────────────────────────────────────────────── --}}
<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar__brand">🏨 Resort Paraíso</a>

    <ul class="navbar__links">
        <li><a href="{{ route('home') }}">Inicio</a></li>

        @auth
            <li><a href="{{ route('panel') }}">Mi Habitación</a></li>
            <li><a href="{{ route('casino') }}">Casino</a></li>
            @if(auth()->user()->isAdmin())
                <li><a href="{{ route('admin') }}">Dirección</a></li>
            @endif
            <li>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button type="submit">Cerrar sesión</button>
                </form>
            </li>
            <li><span class="text-gold">{{ auth()->user()->name }}</span></li>
        @else
            <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
            <li><a href="{{ route('register') }}" class="btn-gold">Registrarse</a></li>
        @endauth
    </ul>
</nav>

{{-- ── Mensajes flash ──────────────────────────────────────────────────────── --}}
@if(session('success'))
    <div class="flash flash--success">✅ {{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="flash flash--error">⛔ {{ session('error') }}</div>
@endif

@if($errors->any())
    <div class="flash flash--error">
        ⚠️ {{ $errors->first() }}
    </div>
@endif

{{-- ── Contenido principal ────────────────────────────────────────────────── --}}
<main>
    @yield('content')
</main>

{{-- ── Pie de página ───────────────────────────────────────────────────────── --}}
<footer>
    <p>&copy; {{ date('Y') }} Resort Paraíso &mdash; Todos los derechos reservados.</p>
</footer>

@stack('scripts')
</body>
</html>
