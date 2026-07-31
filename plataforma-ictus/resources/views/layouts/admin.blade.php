<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <title>@yield('title', 'Admin') — Clínica Ichtus</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin-ichtus.css') }}?v=20260731b" rel="stylesheet">
</head>
<body class="admin-ichtus"
    data-admin-session-id="{{ session()->getId() }}"
    @if(session('admin_tab_boot')) data-admin-tab-boot="1" @endif
    data-admin-logout-url="{{ route('logout') }}"
    data-admin-keepalive-url="{{ route('admin.session.keep-alive') }}"
    data-admin-close-url="{{ route('admin.session.close') }}"
    data-admin-login-url="{{ route('login') }}"
    data-admin-idle-minutes="5"
    data-admin-idle-grace-seconds="60">
@php
    $isInicio = request()->routeIs('admin.inicio.*') || request()->routeIs('admin.banners-inicio.*') || request()->routeIs('admin.menu.*');
    $isConvenios = request()->routeIs('admin.convenios.*') || request()->routeIs('admin.banners-convenios.*');
    $isPaginas = request()->routeIs('admin.paginas.*');
@endphp
<div class="admin-sidebar-backdrop" aria-hidden="true"></div>
<div class="admin-app">
    <aside class="admin-sidebar">
        <div class="admin-brand-box">
            <a href="{{ route('admin.dashboard') }}">
                <img src="/ictus/assets/img/logo/logo.png" alt="Clínica Ichtus">
            </a>
        </div>
        <nav class="admin-nav">
            <p class="admin-nav-label">General</p>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i> Panel
            </a>
            <a href="{{ route('admin.settings.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-gear"></i> Configuración global
            </a>
            <a href="{{ route('admin.bot.index') }}" class="admin-nav-link {{ request()->routeIs('admin.bot.*') ? 'active' : '' }}">
                <i class="bi bi-robot"></i> Ayuda del bot
            </a>

            <p class="admin-nav-label">Inicio (como Abba)</p>
            <div class="admin-nav-group-title {{ $isInicio ? 'is-active' : '' }}">
                <i class="bi bi-house-heart"></i> Página de inicio
            </div>
            <div class="admin-nav-sub">
                <a href="{{ route('admin.inicio.portada') }}" class="{{ request()->routeIs('admin.inicio.portada*') || request()->routeIs('admin.banners-inicio.*') ? 'active' : '' }}">Portada / Banners</a>
                <a href="{{ route('admin.inicio.menu') }}" class="{{ request()->routeIs('admin.inicio.menu*') || request()->routeIs('admin.menu.*') ? 'active' : '' }}">Menú</a>
                <a href="{{ route('admin.inicio.nosotros.edit') }}" class="{{ request()->routeIs('admin.inicio.nosotros.*') ? 'active' : '' }}">Nosotros</a>
                <a href="{{ route('admin.inicio.secciones') }}" class="{{ request()->routeIs('admin.inicio.secciones') ? 'active' : '' }}">Secciones</a>
            </div>

            <p class="admin-nav-label">Páginas y pestañas</p>
            <a href="{{ route('admin.paginas.index') }}" class="admin-nav-link {{ $isPaginas ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i> Páginas del sitio
            </a>

            <p class="admin-nav-label">Contenido</p>
            <a href="{{ route('admin.especialidades.index') }}" class="admin-nav-link {{ request()->routeIs('admin.especialidades.*') ? 'active' : '' }}">
                <i class="bi bi-heart-pulse"></i> Especialidades
            </a>
            <a href="{{ route('admin.youtube-videos.index') }}" class="admin-nav-link {{ request()->routeIs('admin.youtube-videos.*') ? 'active' : '' }}">
                <i class="bi bi-youtube"></i> Videos YouTube
            </a>
            <a href="{{ route('admin.cafeteria.edit') }}" class="admin-nav-link {{ request()->routeIs('admin.cafeteria.*') ? 'active' : '' }}">
                <i class="bi bi-cup-hot"></i> Cafetería
            </a>
            <a href="{{ route('admin.profesionales.index') }}" class="admin-nav-link {{ request()->routeIs('admin.profesionales.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Profesionales
            </a>
            <a href="{{ route('admin.testimonios.index') }}" class="admin-nav-link {{ request()->routeIs('admin.testimonios.*') ? 'active' : '' }}">
                <i class="bi bi-chat-quote"></i> Testimonios
            </a>
            <div class="admin-nav-group-title {{ $isConvenios ? 'is-active' : '' }}">
                <i class="bi bi-handshake"></i> Convenios
            </div>
            <div class="admin-nav-sub">
                <a href="{{ route('admin.convenios.index') }}" class="{{ request()->routeIs('admin.convenios.*') && !request()->routeIs('admin.banners-convenios.*') ? 'active' : '' }}">Logos</a>
                <a href="{{ route('admin.banners-convenios.index') }}" class="{{ request()->routeIs('admin.banners-convenios.*') ? 'active' : '' }}">Banners slider</a>
            </div>
            <a href="{{ route('admin.planes.index') }}" class="admin-nav-link {{ request()->routeIs('admin.planes.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i> Planes y promociones
            </a>
            <a href="{{ route('admin.ventas.index') }}" class="admin-nav-link {{ request()->routeIs('admin.ventas.*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i> Ventas
            </a>
        </nav>
        <div class="admin-sidebar-footer">
            <div class="admin-user-chip">
                <div class="admin-user-avatar"><img src="/ictus/assets/img/logo/logo.png" alt=""></div>
                <div>
                    <div style="font-size:0.75rem;font-weight:600;color:#fff;">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div style="font-size:0.625rem;color:#64748b;">Clínica Ichtus</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}" data-admin-logout-form>
                @csrf
                <button type="submit" class="admin-logout-btn"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <button type="button" class="admin-menu-toggle" aria-label="Abrir menú"><i class="bi bi-list" style="font-size:1.35rem"></i></button>
            <div class="admin-topbar-title"><h1>@yield('title', 'Administración')</h1></div>
            <div class="admin-topbar-actions">
                <span class="admin-badge">Administrador</span>
                <a href="/ictus/index.php" target="_blank" rel="noopener" class="admin-link-site" data-admin-exit-link data-admin-exit-href="/ictus/index.php"><i class="bi bi-box-arrow-up-right"></i> Ver sitio</a>
            </div>
        </header>
        <main class="admin-content">
            <x-admin.flash-toasts />
            @yield('subnav')
            @yield('content')
        </main>
    </div>
</div>

<div id="adminIdleModal" class="admin-idle-modal" hidden role="dialog" aria-modal="true" aria-labelledby="adminIdleTitle">
    <div class="admin-idle-modal-backdrop"></div>
    <div class="admin-idle-modal-card">
        <h2 id="adminIdleTitle"><i class="bi bi-clock-history"></i> ¿Sigues ahí?</h2>
        <p>Por seguridad, tu sesión se cerrará por inactividad.</p>
        <p class="admin-idle-countdown">Tiempo restante: <strong data-idle-countdown>60</strong> s</p>
        <div class="admin-idle-actions">
            <button type="button" class="admin-btn admin-btn-primary" data-idle-stay><i class="bi bi-check2"></i> Seguir conectado</button>
            <button type="button" class="admin-btn admin-btn-ghost" data-idle-logout><i class="bi bi-box-arrow-right"></i> Cerrar sesión</button>
        </div>
    </div>
</div>

<x-admin.bot-widget />

<script src="{{ asset('js/admin-ichtus.js') }}?v=20260731b"></script>
</body>
</html>
