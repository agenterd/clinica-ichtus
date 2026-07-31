@extends('layouts.admin')

@section('title', 'Panel')

@section('content')
<div class="admin-page-head">
    <h2>Panel de administración</h2>
    <p>Gestiona el contenido de Clínica Ichtus. Los cambios se reflejan en el sitio público PHP.</p>
</div>

<div class="admin-stat-grid">
    @foreach ([
        ['Portada', $stats['heroSlides'], route('admin.inicio.portada')],
        ['Menú', $stats['menuItems'], route('admin.inicio.menu')],
        ['Páginas', $stats['pages'], route('admin.paginas.index')],
        ['Profesionales', $stats['professionals'], route('admin.profesionales.index')],
        ['Testimonios', $stats['testimonials'], route('admin.testimonios.index')],
        ['Convenios', $stats['convenios'], route('admin.convenios.index')],
        ['Banners convenios', $stats['banners'], route('admin.banners-convenios.index')],
        ['Planes', $stats['plans'], route('admin.planes.index')],
    ] as [$label, $count, $url])
        <a href="{{ $url }}" class="admin-stat-card">
            <small>{{ $label }}</small>
            <strong>{{ $count }}</strong>
        </a>
    @endforeach
</div>

<div class="admin-card" style="margin-top:1.25rem">
    <h3 style="margin:0 0 .5rem;font-size:1rem;font-weight:700;color:#fff">Flujo recomendado (estilo Abba)</h3>
    <p style="margin:0;color:#94a3b8;font-size:.875rem;line-height:1.6">
        Usa <strong style="color:var(--ichtus-teal)">Inicio → Portada / Menú / Nosotros</strong> para la home,
        <strong style="color:var(--ichtus-teal)">Páginas</strong> para crear pestañas nuevas,
        y <strong style="color:var(--ichtus-teal)">Convenios</strong> para logos y banners del slider.
    </p>
</div>
@endsection
