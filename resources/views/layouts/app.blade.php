<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#2D51AD">

    <title>{{ config('app.name', 'Consejo Comunitario Zanjón de Garrapatero') }}</title>

    @include('partials.seo-meta')

    <!-- Preconnect & Fonts (Manrope) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">

    <!-- Bootstrap 5.3 & Font Awesome 4.7.0 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

    <!-- Configuración Central de los 3 Colores Principales -->
    <link href="{{ asset('css/theme-colors.css') }}" rel="stylesheet">

    <!-- Custom Modern Glassmorphic Stylesheet -->
    <link href="{{ asset('css/index-layout.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body data-mode="luminous">
    <!-- Ambient Background Lighting -->
    <div class="ambient" aria-hidden="true"></div>

    <!-- Main Navigation Header (Solo Navbar Azul Institucional #172D4D) -->
    <nav class="navbar navbar-expand-lg" aria-label="Navegación principal">
        <div class="wrap w-100">
            <div class="d-flex align-items-center justify-content-between">
                <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('index') }}">
                    <img class="brand-mark" src="{{ asset('logo/logo.webp') }}" alt="Logo del Consejo Comunitario Zanjón de Garrapatero" width="44" height="44">
                    <span class="brand-name">
                        Zanjón de Garrapatero
                        <small>Consejo comunitario</small>
                    </span>
                </a>
                <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#appNavigation" aria-controls="appNavigation" aria-expanded="false" aria-label="Abrir menú de navegación">
                    <i class="fa fa-bars fs-2" aria-hidden="true"></i>
                </button>
            </div>

            <div class="collapse navbar-collapse justify-content-end" id="appNavigation">
                <ul class="navbar-nav align-items-lg-center gap-lg-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">
                            Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}" href="{{ route('nosotros') }}">
                            Nosotros
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('territorio') ? 'active' : '' }}" href="{{ route('territorio') }}">
                            Territorio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('actividades') ? 'active' : '' }}" href="{{ route('actividades') }}">
                            Actividades
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('galeria') ? 'active' : '' }}" href="{{ route('galeria') }}">
                            Galería
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('actualidad') ? 'active' : '' }}" href="{{ route('actualidad') }}">
                            Actualidad
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('videos') ? 'active' : '' }}" href="{{ route('videos') }}">
                            Video
                        </a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-cta {{ request()->routeIs('contacto') ? 'active' : '' }}" href="{{ route('contacto') }}">
                            Contáctanos <i class="fa fa-external-link ms-1" aria-hidden="true"></i>
                        </a>
                    </li>

                    @if (Route::has('login'))
                        <li class="nav-item ms-lg-2">
                            <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ Auth::check() ? route(Auth::user()->role->dashboardRoute()) : route('login') }}">
                                <i class="fa fa-sign-in me-1" aria-hidden="true"></i>{{ __('Ingresar') }}
                            </a>
                        </li>
                    @endif

                    @guest
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                    <i class="fa fa-user-plus me-1" aria-hidden="true"></i>{{ __('Registro') }}
                                </a>
                            </li>
                        @endif
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="py-5" style="min-height: calc(100vh - 240px);">
        @yield('content')
    </main>

    <!-- Separador con Efecto de Relieve y Dota / Gota Central -->
    <div class="relief-divider" aria-hidden="true"></div>

    <!-- Institutional Footer -->
    <footer class="footer">
        <div class="wrap">
            <div class="row g-4 align-items-center mb-4">
                <div class="col-md-5">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <img src="{{ asset('logo/logo.webp') }}" alt="Logo Zanjón de Garrapatero" width="38" height="38" class="brand-mark">
                        <div>
                            <strong class="text-white d-block">Consejo Comunitario Zanjón de Garrapatero</strong>
                            <small class="text-secondary">Identidad, memoria y autonomía ancestral afro</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <nav class="footer-nav justify-content-md-end" aria-label="Enlaces rápidos de pie de página">
                        <a href="{{ route('index') }}">Inicio</a>
                        <a href="{{ route('nosotros') }}">Nosotros</a>
                        <a href="{{ route('territorio') }}">Territorio</a>
                        <a href="{{ route('actividades') }}">Actividades</a>
                        <a href="{{ route('galeria') }}">Galería</a>
                        <a href="{{ route('actualidad') }}">Actualidad</a>
                        <a href="{{ route('videos') }}">Video</a>
                        <a href="{{ route('contacto') }}">Contacto</a>
                    </nav>
                </div>
            </div>
            <div class="border-top pt-3 d-flex justify-content-between gap-3 flex-wrap small" style="border-color: var(--line) !important;">
                <span>© {{ date('Y') }} Consejo Comunitario Zanjón de Garrapatero. Todos los derechos reservados.</span>
                <span>Plataforma institucional comunitaria · Cauca, Colombia</span>
            </div>
        </div>
    </footer>

    <!-- Floating Social Media Bar (Centro-Derecha de la Pantalla con Colores Idénticos) -->
    <aside class="floating-social-dock" aria-label="Redes sociales comunitarias flotantes">
        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-fb" title="Facebook Oficial" aria-label="Facebook">
            <i class="fa fa-facebook" aria-hidden="true"></i>
        </a>
        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-ig" title="Instagram Oficial" aria-label="Instagram">
            <i class="fa fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="https://wa.me/573150000000" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-wa" title="WhatsApp Comunitario" aria-label="WhatsApp">
            <i class="fa fa-whatsapp" aria-hidden="true"></i>
        </a>
        <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-yt" title="YouTube Oficial" aria-label="YouTube">
            <i class="fa fa-youtube-play" aria-hidden="true"></i>
        </a>
        <a href="https://x.com" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-x" title="X (Twitter) Oficial" aria-label="X (Twitter)">
            <i class="fa fa-twitter" aria-hidden="true"></i>
        </a>
        <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="social-icon-nav social-tt" title="TikTok Oficial" aria-label="TikTok">
            <i class="fa fa-music" aria-hidden="true"></i>
        </a>
    </aside>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('js/index-layout.js') }}" defer></script>

    @include('partials.sweetalert')

    @stack('scripts')
</body>
</html>
