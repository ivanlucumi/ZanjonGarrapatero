<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Administrativo') — Consejo Comunitario Zanjón de Garrapatero</title>

    <link rel="icon" type="image/webp" href="{{ asset('logo/logo.webp') }}">
    <link rel="shortcut icon" type="image/webp" href="{{ asset('logo/logo.webp') }}">
    <link rel="apple-touch-icon" href="{{ asset('logo/logo.webp') }}">
    <meta name="robots" content="noindex, nofollow">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 & Font Awesome 4.7.0 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- Theme & Admin Styles -->
    <link rel="stylesheet" href="{{ asset('css/theme-colors.css') }}?v={{ filemtime(public_path('css/theme-colors.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-layout.css') }}?v={{ filemtime(public_path('css/admin-layout.css')) }}">
    @stack('styles')
</head>
<body class="admin-body">
    <!-- Ambient Glassmorphism Refractive Glow Layer -->
    <div class="admin-ambient" aria-hidden="true">
        <div class="admin-ambient-orb admin-ambient-gold"></div>
        <div class="admin-ambient-orb admin-ambient-blue"></div>
        <div class="admin-ambient-orb admin-ambient-pearl"></div>
    </div>

    <!-- CONTENEDOR PRINCIPAL CON MENÚ LATERAL IZQUIERDO -->
    <div class="admin-wrapper">

        <!-- Telón de fondo para versión móvil -->
        <div class="admin-sidebar-backdrop" id="adminSidebarBackdrop" aria-hidden="true"></div>

        <!-- MENÚ LATERAL IZQUIERDO (SIDEBAR ADMINISTRATIVO ESCALABLE) -->
        <aside class="admin-sidebar" id="adminSidebar" aria-label="Menú lateral de administración">
            <!-- Encabezado del Menú con Logo Institucional -->
            <div class="admin-sidebar-header d-flex align-items-center justify-content-between gap-2">
                <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-brand min-w-0">
                    <img src="{{ asset('logo/logo.webp') }}" alt="Logo del Consejo Comunitario" width="46" height="46">
                    <div class="min-w-0">
                        <div class="admin-sidebar-brand-title text-truncate">Zanjón de Garrapatero</div>
                        <span class="admin-sidebar-brand-sub">Panel de Gobierno</span>
                    </div>
                </a>
                <button type="button" class="btn btn-sm btn-admin-outline d-lg-none flex-shrink-0 px-2 py-1" id="adminSidebarClose" aria-label="Cerrar menú lateral">
                    <i class="fa fa-times" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Ficha del Usuario Autenticado en el Menú -->
            @auth
            @php
                $authRoleIcon = match(Auth::user()->role->value) {
                    'super_admin' => 'fa-shield',
                    'admin' => 'fa-bar-chart',
                    default => 'fa-user-circle-o',
                };
            @endphp
            <div class="admin-sidebar-profile">
                <div class="d-flex align-items-center gap-3">
                    <div class="admin-sidebar-avatar">
                        <i class="fa fa-user" aria-hidden="true"></i>
                    </div>
                    <div class="overflow-hidden">
                        <div class="admin-sidebar-user-name text-truncate">{{ Auth::user()->name }}</div>
                        <div class="admin-sidebar-user-vereda text-truncate">
                            <i class="fa fa-map-marker text-warning me-1" aria-hidden="true"></i>{{ Auth::user()->vereda ?? 'Zanjón de Garrapatero' }}
                        </div>
                    </div>
                </div>

                <div class="admin-sidebar-role-badge-row">
                    <span class="badge-role {{ Auth::user()->role->badgeClass() }}" style="font-size: 0.72rem; padding: 4px 10px;">
                        <i class="fa {{ $authRoleIcon }}" aria-hidden="true"></i> {{ Auth::user()->role->label() }}
                    </span>
                </div>
            </div>
            @endauth

            <!-- NAVEGACIÓN MODULAR Y EXPANDIBLE DEL MENÚ LATERAL -->
            <nav class="admin-sidebar-nav">
                <!-- Sección 1: GENERAL -->
                <div class="admin-sidebar-section-header">GENERAL</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa fa-th-large" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                </ul>

                <!-- Sección 2: GESTIÓN COMUNITARIA -->
                <div class="admin-sidebar-section-header">GESTIÓN COMUNITARIA</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="{{ route('admin.surveys.index') }}" class="admin-nav-item {{ request()->routeIs('admin.surveys.index') || request()->routeIs('admin.surveys.show') || request()->routeIs('admin.surveys.respond') || request()->routeIs('admin.surveys.responses') ? 'active' : '' }}">
                            <i class="fa fa-check-square-o" aria-hidden="true"></i>
                            <span>Censo comunitario</span>
                        </a>
                    </li>
                    @if(Auth::user()->role->canManageSurveys())
                        <li>
                            <a href="{{ route('admin.surveys.create') }}" class="admin-nav-item {{ request()->routeIs('admin.surveys.create') ? 'active' : '' }}">
                                <i class="fa fa-plus-circle" aria-hidden="true"></i>
                                <span>Crear Encuesta</span>
                            </a>
                        </li>
                    @endif
                </ul>

                <!-- Sección 3: PUBLICACIONES Y CONTENIDO WEB -->
                <div class="admin-sidebar-section-header">PUBLICACIONES DEL PORTAL</div>
                <ul class="admin-nav-list">
                    @if(Auth::user()->role->canManageContent())
                        <li>
                            <a href="{{ route('admin.carousel.index') }}" class="admin-nav-item {{ request()->routeIs('admin.carousel.*') ? 'active' : '' }}">
                                <i class="fa fa-sliders" aria-hidden="true"></i>
                                <span>Carrusel Principal</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.media.index', ['type' => 'video']) }}" class="admin-nav-item {{ request()->routeIs('admin.media.*') && request()->query('type') === 'video' ? 'active' : '' }}">
                                <i class="fa fa-video-camera" aria-hidden="true"></i>
                                <span>Videos Comunitarios</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.media.index', ['type' => 'image']) }}" class="admin-nav-item {{ request()->routeIs('admin.media.*') && request()->query('type') === 'image' ? 'active' : '' }}">
                                <i class="fa fa-picture-o" aria-hidden="true"></i>
                                <span>Galería Fotográfica</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.publications.index') }}" class="admin-nav-item {{ request()->routeIs('admin.publications.*') ? 'active' : '' }}">
                                <i class="fa fa-newspaper-o" aria-hidden="true"></i>
                                <span>Comunidad Informada</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.publication-categories.index') }}" class="admin-nav-item {{ request()->routeIs('admin.publication-categories.*') ? 'active' : '' }}">
                                <i class="fa fa-tags" aria-hidden="true"></i>
                                <span>Categorías Comunidad</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.activities.index') }}" class="admin-nav-item {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
                                <i class="fa fa-calendar" aria-hidden="true"></i>
                                <span>Agenda y Actividades</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.territories.index') }}" class="admin-nav-item {{ request()->routeIs('admin.territories.*') ? 'active' : '' }}">
                                <i class="fa fa-map-marker" aria-hidden="true"></i>
                                <span>Veredas y Territorio</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.board.index') }}" class="admin-nav-item {{ request()->routeIs('admin.board.*') ? 'active' : '' }}">
                                <i class="fa fa-sitemap" aria-hidden="true"></i>
                                <span>Organigrama y Autoridades</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.pillars.index') }}" class="admin-nav-item {{ request()->routeIs('admin.pillars.*') ? 'active' : '' }}">
                                <i class="fa fa-th-large" aria-hidden="true"></i>
                                <span>¿Cómo nos organizamos?</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.documents.index') }}" class="admin-nav-item {{ request()->routeIs('admin.documents.*') ? 'active' : '' }}">
                                <i class="fa fa-upload" aria-hidden="true"></i>
                                <span>Documentos y Archivo</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.messages.index') }}" class="admin-nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                                <i class="fa fa-inbox" aria-hidden="true"></i>
                                <span>Buzón de Contactos</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.emails.index') }}" class="admin-nav-item {{ request()->routeIs('admin.emails.*') ? 'active' : '' }}">
                                <i class="fa fa-envelope-open" aria-hidden="true"></i>
                                <span>Centro de Correos</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <span class="admin-nav-item disabled" title="Requiere rol de Administrador o Super Administrador">
                                <i class="fa fa-lock" aria-hidden="true"></i>
                                <span>Contenidos y Portal</span>
                                <i class="fa fa-lock ms-auto small text-warning" aria-hidden="true"></i>
                            </span>
                        </li>
                    @endif
                </ul>

                <!-- Sección 4: SISTEMA -->
                <div class="admin-sidebar-section-header">SISTEMA</div>
                <ul class="admin-nav-list">
                    @if(Auth::user()->isSuperAdmin())
                        <li>
                            <a href="{{ route('admin.users.index') }}" class="admin-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="fa fa-users" aria-hidden="true"></i>
                                <span>Comuneros y Roles</span>
                                <span class="badge bg-warning text-dark ms-auto" style="font-size: 0.65rem;">Super Admin</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.audit.index') }}" class="admin-nav-item {{ request()->routeIs('admin.audit.index') ? 'active' : '' }}">
                                <i class="fa fa-history" aria-hidden="true"></i>
                                <span>Trazabilidad de Cambios</span>
                                <span class="badge bg-info text-dark ms-auto" style="font-size: 0.65rem;">Auditoría</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.audit.logins') }}" class="admin-nav-item {{ request()->routeIs('admin.audit.logins') ? 'active' : '' }}">
                                <i class="fa fa-key" aria-hidden="true"></i>
                                <span>Inicios de Sesión (IPs)</span>
                                <span class="badge bg-secondary ms-auto" style="font-size: 0.65rem;">Acceso</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <span class="admin-nav-item disabled" title="Módulo exclusivo para Super Administrador">
                                <i class="fa fa-lock" aria-hidden="true"></i>
                                <span>Comuneros y Roles</span>
                                <i class="fa fa-lock ms-auto small text-warning" aria-hidden="true"></i>
                            </span>
                        </li>
                        <li>
                            <span class="admin-nav-item disabled" title="Auditoría exclusiva para Super Administrador">
                                <i class="fa fa-lock" aria-hidden="true"></i>
                                <span>Auditoría y Sesiones</span>
                                <i class="fa fa-lock ms-auto small text-warning" aria-hidden="true"></i>
                            </span>
                        </li>
                    @endif
                </ul>

                <!-- Sección 4: Portal Público -->
                <div class="admin-sidebar-section-header">Portal Web</div>
                <ul class="admin-nav-list">
                    <li>
                        <a href="{{ route('index') }}" target="_blank" rel="noopener noreferrer" class="admin-nav-item">
                            <i class="fa fa-globe" aria-hidden="true"></i>
                            <span>Ver Portal Público</span>
                            <i class="fa fa-external-link ms-auto small text-muted" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Pie del Menú Lateral con Cierre de Sesión -->
            <div class="admin-sidebar-footer">
                @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-sidebar-logout-btn">
                        <i class="fa fa-sign-out" aria-hidden="true"></i>
                        <span>Cerrar Sesión</span>
                    </button>
                </form>
                @endauth
                <div class="admin-sidebar-legal">
                    Consejo Comunitario &bull; Ley 70 de 1993
                </div>
            </div>
        </aside>

        <!-- ÁREA PRINCIPAL DE CONTENIDO (A LA DERECHA DEL MENÚ) -->
        <div class="admin-main">
            <!-- Barra Superior Única del Contenido -->
            <header class="admin-content-topbar">
                <div class="d-flex align-items-center justify-content-between w-100 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 min-w-0 flex-grow-1">
                        <button type="button" class="btn btn-sm btn-admin-outline d-lg-none flex-shrink-0 px-2 py-1" id="adminSidebarToggle" aria-label="Abrir menú lateral" aria-controls="adminSidebar" aria-expanded="false">
                            <i class="fa fa-bars fa-lg" aria-hidden="true"></i>
                        </button>
                        <a href="{{ route('admin.dashboard') }}" class="d-inline-flex d-lg-none align-items-center flex-shrink-0 text-decoration-none" aria-label="Ir al inicio del panel">
                            <img src="{{ asset('logo/logo.webp') }}" alt="Logo CCZG" width="30" height="30" class="brand-mark-mini">
                        </a>
                        <div class="admin-breadcrumbs min-w-0">
                            <span class="text-muted small d-none d-sm-inline">Panel de Gobierno</span>
                            <span class="text-muted small d-none d-sm-inline">/</span>
                            <span class="fw-bold text-dark small text-truncate">@yield('title', 'Inicio')</span>
                        </div>
                    </div>

                    @auth
                    <div class="d-flex align-items-center gap-2">
                        @if(Auth::user()->role->canManageContent())
                            <div class="dropdown">
                                <button class="btn btn-sm btn-admin-outline position-relative d-inline-flex align-items-center gap-1 py-1 px-2" type="button" id="adminNotifDropdown" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notificaciones de solicitudes y correos" title="Notificaciones de solicitudes y correos">
                                    <i class="fa fa-bell" aria-hidden="true"></i>
                                    <span id="adminNotifBadge" class="badge rounded-pill bg-danger d-none" style="font-size: 0.65rem;">0</span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0" aria-labelledby="adminNotifDropdown" style="width: 340px; max-width: 90vw;">
                                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between" style="background: #faf7f5;">
                                        <strong class="small text-dark"><i class="fa fa-bell-o me-1 text-warning" aria-hidden="true"></i> Solicitudes y Correos</strong>
                                        <a href="{{ route('admin.messages.index') }}" class="small text-decoration-none fw-semibold" style="color: #6d4c3d;">Ver todos</a>
                                    </div>
                                    <div id="adminNotifList" class="p-2" style="max-height: 300px; overflow-y: auto;">
                                        <div class="text-center text-muted small py-3">Sin solicitudes pendientes</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <span class="badge-role {{ Auth::user()->role->badgeClass() }} d-none d-sm-inline-flex" style="font-size: 0.74rem; padding: 4px 12px;">
                            <i class="fa {{ $authRoleIcon }}" aria-hidden="true"></i> {{ Auth::user()->role->label() }}
                        </span>

                        <a href="{{ route('index') }}" class="btn btn-sm btn-admin-outline py-1 px-3 d-none d-md-inline-flex align-items-center gap-1" target="_blank" rel="noopener noreferrer" style="font-size: 0.78rem;">
                            <i class="fa fa-globe" aria-hidden="true"></i> Portal Público
                        </a>
                    </div>
                    @endauth
                </div>
            </header>

            <!-- Cuerpo del Contenido con Notificaciones -->
            <main class="admin-content-body">
                <!-- Notificaciones de Sesión -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="fa fa-check-circle fs-5 text-success" aria-hidden="true"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="fa fa-exclamation-triangle fs-5 text-danger" aria-hidden="true"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('info'))
                    <div class="alert alert-info alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="fa fa-info-circle fs-5 text-primary" aria-hidden="true"></i>
                        <div>{{ session('info') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <!-- Pie de Página Institucional -->
            <footer class="admin-content-footer">
                <div class="relief-divider mb-3">
                    <div class="relief-divider-dot"></div>
                </div>
                <p class="mb-1 text-muted small fw-semibold">
                    Consejo Comunitario Zanjón de Garrapatero &bull; Autonomía, Identidad y Territorio Ancestral Afrocolombiano
                </p>
                <p class="text-secondary small mb-0" style="font-size: 0.78rem;">
                    Regido bajo la Ley 70 de 1993 y el Decreto 1745 de 1995. Sistema de Información y Censo Territorial.
                </p>
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>

    <!-- Script de Control del Menú Lateral en Móviles -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('adminSidebarBackdrop');
            const toggleBtn = document.getElementById('adminSidebarToggle');
            const closeBtn = document.getElementById('adminSidebarClose');

            const openSidebar = () => {
                sidebar?.classList.add('show');
                backdrop?.classList.add('show');
                toggleBtn?.setAttribute('aria-expanded', 'true');
            };

            const closeSidebar = () => {
                sidebar?.classList.remove('show');
                backdrop?.classList.remove('show');
                toggleBtn?.setAttribute('aria-expanded', 'false');
            };

            toggleBtn?.addEventListener('click', () => {
                if (sidebar?.classList.contains('show')) {
                    closeSidebar();
                } else {
                    openSidebar();
                }
            });
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && sidebar?.classList.contains('show')) {
                    closeSidebar();
                }
            });

            // Cerrar menú al hacer clic en un enlace en pantallas móviles
            document.querySelectorAll('.admin-nav-item').forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        closeSidebar();
                    }
                });
            });

            // Efecto de Gota en el Agua al posicionarse (mouseenter) o dar clic (click)
            const spawnWaterDrop = (el, e) => {
                if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    return;
                }
                const rect = el.getBoundingClientRect();
                const size = Math.max(rect.width, rect.height) * 0.65;
                const ripple = document.createElement('span');
                ripple.className = 'admin-water-ripple';
                ripple.style.width = `${size}px`;
                ripple.style.height = `${size}px`;
                ripple.style.left = `${e.clientX - rect.left - size / 2}px`;
                ripple.style.top = `${e.clientY - rect.top - size / 2}px`;
                el.appendChild(ripple);
                ripple.addEventListener('animationend', () => ripple.remove());
            };

            document.querySelectorAll('.btn, .btn-admin-gold, .btn-admin-primary, .btn-admin-outline, .admin-btn-save, .admin-btn-cancel, .admin-nav-item').forEach(el => {
                el.addEventListener('mouseenter', function (e) {
                    spawnWaterDrop(el, e);
                });
                el.addEventListener('click', function (e) {
                    spawnWaterDrop(el, e);
                });
            });
        });
    </script>
    @include('partials.sweetalert')
    @auth
        @if(Auth::user()->role->canManageContent())
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const badge = document.getElementById('adminNotifBadge');
                    const list = document.getElementById('adminNotifList');
                    const notifUrl = "{{ route('admin.notifications.unread') }}";

                    const renderNotifications = (data, showToast) => {
                        if (!badge || !list) return;
                        const count = Number(data.unread_count || 0);
                        if (count > 0) {
                            badge.textContent = count > 99 ? '99+' : count;
                            badge.classList.remove('d-none');
                        } else {
                            badge.classList.add('d-none');
                        }

                        if (!data.notifications || data.notifications.length === 0) {
                            const emptyDiv = document.createElement('div');
                            emptyDiv.className = 'text-center text-muted small py-3';
                            emptyDiv.textContent = 'No hay solicitudes pendientes.';
                            list.replaceChildren(emptyDiv);
                        } else {
                            const fragment = document.createDocumentFragment();
                            data.notifications.forEach(item => {
                                const anchor = document.createElement('a');
                                const rawUrl = typeof item.url === 'string' ? item.url : '#';
                                anchor.href = /^(https?:\/\/|\/)/i.test(rawUrl) ? rawUrl : '#';
                                anchor.className = 'd-block p-2 rounded-3 text-decoration-none border-bottom mb-1';
                                anchor.style.transition = 'background 0.2s';
                                anchor.addEventListener('mouseenter', () => { anchor.style.background = '#faf7f5'; });
                                anchor.addEventListener('mouseleave', () => { anchor.style.background = 'transparent'; });

                                const headerRow = document.createElement('div');
                                headerRow.className = 'd-flex justify-content-between align-items-center';

                                const nameEl = document.createElement('strong');
                                nameEl.className = 'small text-dark';
                                nameEl.textContent = item.name ?? '';

                                const timeEl = document.createElement('span');
                                timeEl.className = 'badge bg-light text-secondary border';
                                timeEl.style.fontSize = '0.65rem';
                                timeEl.textContent = item.time_ago ?? '';

                                headerRow.appendChild(nameEl);
                                headerRow.appendChild(timeEl);

                                const previewEl = document.createElement('div');
                                previewEl.className = 'small text-muted text-truncate';
                                previewEl.textContent = item.preview ?? '';

                                anchor.appendChild(headerRow);
                                anchor.appendChild(previewEl);
                                fragment.appendChild(anchor);
                            });
                            list.replaceChildren(fragment);
                        }

                        const latestId = Number(data.latest_id || 0);
                        const lastSeenId = Number(localStorage.getItem('cczg_last_notif_id') || 0);
                        if (latestId > 0) {
                            if (showToast && lastSeenId > 0 && latestId > lastSeenId && typeof Swal !== 'undefined') {
                                const newest = data.notifications[0];
                                Swal.fire({
                                    toast: true,
                                    position: 'top-end',
                                    icon: 'info',
                                    title: `Nueva solicitud de ${newest.name}`,
                                    text: newest.preview,
                                    showConfirmButton: true,
                                    confirmButtonText: 'Ver',
                                    confirmButtonColor: '#6d4c3d',
                                    timer: 8000,
                                    timerProgressBar: true
                                }).then((res) => {
                                    if (res.isConfirmed && newest.url) {
                                        window.location.href = newest.url;
                                    }
                                });
                            }
                            localStorage.setItem('cczg_last_notif_id', String(latestId));
                        }
                    };

                    const pollNotifications = (showToast = true) => {
                        fetch(notifUrl, { headers: { 'Accept': 'application/json' } })
                            .then(r => r.ok ? r.json() : null)
                            .then(data => { if (data) renderNotifications(data, showToast); })
                            .catch(() => {});
                    };

                    pollNotifications(false);
                    setInterval(() => pollNotifications(true), 20000);
                });
            </script>
        @endif
    @endauth
    @stack('scripts')
</body>
</html>
