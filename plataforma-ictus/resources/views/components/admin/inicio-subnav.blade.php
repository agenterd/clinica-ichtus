<div class="admin-subnav">
    <p class="admin-subnav-label">Inicio</p>
    <div class="admin-subnav-tabs">
        <a href="{{ route('admin.inicio.portada') }}" class="{{ request()->routeIs('admin.inicio.portada*') || request()->routeIs('admin.banners-inicio.*') ? 'active' : '' }}">Portada</a>
        <a href="{{ route('admin.inicio.menu') }}" class="{{ request()->routeIs('admin.inicio.menu*') || request()->routeIs('admin.menu.*') ? 'active' : '' }}">Menú</a>
        <a href="{{ route('admin.inicio.nosotros.edit') }}" class="{{ request()->routeIs('admin.inicio.nosotros.*') ? 'active' : '' }}">Nosotros</a>
        <a href="{{ route('admin.inicio.secciones') }}" class="{{ request()->routeIs('admin.inicio.secciones') ? 'active' : '' }}">Secciones</a>
    </div>
</div>
