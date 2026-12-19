<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1F3453">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Aviso') — Consejo Comunitario Zanjón de Garrapatero</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --err-navy: rgba(31, 52, 83, 1);
            --err-navy-hex: #1F3453;
            --err-navy-deep: #132238;
            --err-navy-surface: rgba(25, 43, 70, 0.88);
            --err-gold: #f5cd6d;
            --err-gold-hover: #eab949;
            --err-gold-soft: rgba(245, 205, 109, 0.16);
            --err-cafe: #6d4c3d;
            --err-cafe-light: #8d6e63;
            --err-ink: #f8fafc;
            --err-muted: #cbd5e1;
            --err-border: rgba(245, 205, 109, 0.24);
            --err-card-bg: rgba(255, 255, 255, 0.98);
            --err-card-ink: #122147;
            --err-card-muted: #4b5c78;
            --err-font: 'Manrope', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            min-height: 100%;
            font-family: var(--err-font);
            color: var(--err-ink);
            background-color: var(--err-navy);
            -webkit-font-smoothing: antialiased;
            overflow-x: clip;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-image:
                radial-gradient(circle at 14% 18%, rgba(245, 205, 109, 0.15) 0%, transparent 42%),
                radial-gradient(circle at 86% 82%, rgba(45, 81, 173, 0.34) 0%, transparent 48%),
                linear-gradient(160deg, var(--err-navy) 0%, var(--err-navy-deep) 100%);
        }

        .err-header {
            width: 100%;
            padding: 1.15rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background-color: rgba(31, 52, 83, 0.92);
        }

        .err-header-inner {
            max-width: 960px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .err-brand {
            display: inline-flex;
            align-items: center;
            gap: 0.85rem;
            text-decoration: none;
            color: #ffffff;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .err-brand:hover,
        .err-brand:focus-visible {
            opacity: 0.94;
            transform: translateY(-1px);
            outline: none;
        }

        .err-brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--err-gold);
            background-color: #ffffff;
            flex-shrink: 0;
        }

        .err-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }

        .err-brand-title {
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            color: #ffffff;
        }

        .err-brand-subtitle {
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--err-gold);
            letter-spacing: 0.03em;
            text-transform: uppercase;
        }

        .err-main {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
        }

        .err-card {
            width: 100%;
            max-width: 780px;
            background-color: var(--err-card-bg);
            color: var(--err-card-ink);
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow:
                0 28px 64px rgba(8, 15, 29, 0.45),
                0 4px 16px rgba(8, 15, 29, 0.2);
            overflow: hidden;
            position: relative;
        }

        .err-card::before {
            content: '';
            display: block;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, var(--err-navy-hex) 0%, var(--err-gold) 50%, var(--err-cafe) 100%);
        }

        .err-card-body {
            padding: 2.5rem 2.25rem;
            display: grid;
            grid-template-columns: minmax(210px, 260px) 1fr;
            gap: 2.25rem;
            align-items: center;
        }

        .err-visual {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 220px;
            padding: 1.25rem;
            border-radius: 20px;
            background: radial-gradient(circle at center, rgba(31, 52, 83, 0.08) 0%, rgba(245, 205, 109, 0.12) 100%);
            border: 1px solid rgba(31, 52, 83, 0.09);
            position: relative;
            overflow: hidden;
        }

        .err-visual svg {
            width: 100%;
            max-width: 210px;
            height: auto;
            display: block;
        }

        .err-content {
            display: flex;
            flex-direction: column;
            gap: 0.9rem;
        }

        .err-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            align-self: flex-start;
            padding: 0.38rem 0.85rem;
            border-radius: 999px;
            background-color: rgba(31, 52, 83, 0.08);
            border: 1px solid rgba(31, 52, 83, 0.14);
            color: var(--err-navy-hex);
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .err-pill-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--err-gold-hover);
            flex-shrink: 0;
        }

        .err-heading {
            margin: 0;
            font-size: clamp(1.5rem, 2.8vw, 2.05rem);
            font-weight: 800;
            line-height: 1.2;
            letter-spacing: -0.02em;
            color: var(--err-navy-hex);
        }

        .err-message {
            margin: 0;
            font-size: 0.98rem;
            line-height: 1.65;
            color: var(--err-card-muted);
        }

        .err-extra {
            margin-top: 0.25rem;
        }

        .err-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 0.65rem;
        }

        .err-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.78rem 1.35rem;
            border-radius: 12px;
            font-family: var(--err-font);
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
        }

        .err-btn:focus-visible {
            outline: 3px solid var(--err-gold);
            outline-offset: 2px;
        }

        .err-btn-primary {
            background-color: var(--err-navy);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(31, 52, 83, 0.22);
        }

        .err-btn-primary:hover {
            background-color: #162842;
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(31, 52, 83, 0.28);
        }

        .err-btn-gold {
            background-color: var(--err-gold);
            color: #122147;
            box-shadow: 0 8px 20px rgba(245, 205, 109, 0.35);
        }

        .err-btn-gold:hover {
            background-color: var(--err-gold-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 24px rgba(234, 185, 73, 0.42);
        }

        .err-btn-secondary {
            background-color: #f1f5f9;
            color: var(--err-navy-hex);
            border-color: rgba(31, 52, 83, 0.16);
        }

        .err-btn-secondary:hover {
            background-color: #e2e8f0;
            border-color: rgba(31, 52, 83, 0.28);
            transform: translateY(-1px);
        }

        .err-footer {
            padding: 1.15rem 1.5rem;
            text-align: center;
            font-size: 0.82rem;
            color: var(--err-muted);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }

        @media (max-width: 720px) {
            .err-card-body {
                grid-template-columns: 1fr;
                padding: 1.75rem 1.35rem;
                gap: 1.5rem;
                text-align: center;
            }

            .err-pill {
                align-self: center;
            }

            .err-actions {
                justify-content: center;
            }

            .err-visual {
                min-height: 190px;
            }

            .err-visual svg {
                max-width: 180px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <header class="err-header">
        <div class="err-header-inner">
            <a class="err-brand" href="{{ url('/') }}">
                <img class="err-brand-logo" src="{{ asset('logo/logo.webp') }}" alt="Logo Consejo Comunitario Zanjón de Garrapatero" width="48" height="48">
                <span class="err-brand-text">
                    <span class="err-brand-title">Zanjón de Garrapatero</span>
                    <span class="err-brand-subtitle">Consejo Comunitario</span>
                </span>
            </a>
        </div>
    </header>

    <main class="err-main">
        <section class="err-card" aria-labelledby="error-heading">
            <div class="err-card-body">
                <div class="err-visual" aria-hidden="true">
                    @yield('illustration')
                </div>

                <div class="err-content">
                    <div class="err-pill">
                        <span class="err-pill-dot" aria-hidden="true"></span>
                        <span>@yield('code') · @yield('badge')</span>
                    </div>

                    <h1 class="err-heading" id="error-heading">@yield('heading')</h1>

                    <p class="err-message">@yield('message')</p>

                    @hasSection('extra')
                        <div class="err-extra">
                            @yield('extra')
                        </div>
                    @endif

                    <div class="err-actions">
                        @hasSection('actions')
                            @yield('actions')
                        @else
                            <a class="err-btn err-btn-primary" href="{{ url('/') }}">
                                Volver al Inicio
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="err-footer">
        &copy; {{ date('Y') }} Consejo Comunitario Zanjón de Garrapatero — Territorio, Identidad y Autonomía.
    </footer>

    @stack('scripts')
</body>
</html>
