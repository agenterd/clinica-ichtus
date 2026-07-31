<div class="admin-subnav">
    <p class="admin-subnav-label">Convenios</p>
    <div class="admin-subnav-tabs">
        <a href="{{ route('admin.convenios.index') }}" class="{{ request()->routeIs('admin.convenios.*') && !request()->routeIs('admin.banners-convenios.*') ? 'active' : '' }}">Logos</a>
        <a href="{{ route('admin.banners-convenios.index') }}" class="{{ request()->routeIs('admin.banners-convenios.*') ? 'active' : '' }}">Banners slider</a>
    </div>
</div>
