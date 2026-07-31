@extends('layouts.admin')

@section('title', 'Especialidades')

@section('content')
<x-admin.page-header title="Especialidades" subtitle="Áreas dental y médica del sitio público (inicio, hub y páginas de área)." />

<div class="admin-table-wrap admin-animate-in">
    <p class="mb-3"><a href="{{ route('admin.youtube-videos.index') }}" class="admin-btn admin-btn-outline admin-btn-sm"><i class="bi bi-youtube"></i> Gestionar videos YouTube</a></p>
    <table class="admin-table">
        <thead><tr><th>Área</th><th>Resumen (tarjetas)</th><th>Ítems</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        @foreach($areas as $area)
            <tr>
                <td><strong class="admin-cell-title">{{ $area->title }}</strong><br><span class="text-muted small">{{ $area->slug }}</span></td>
                <td class="small">{{ \Illuminate\Support\Str::limit($area->hub_summary, 80) }}</td>
                <td>{{ $area->topics_count }}</td>
                <td><span class="admin-pill {{ $area->is_active ? 'is-on' : 'is-off' }}">{{ $area->is_active ? 'Activa' : 'Oculta' }}</span></td>
                <td><a href="{{ route('admin.especialidades.edit', $area) }}" class="admin-btn admin-btn-sm admin-btn-primary">Editar área</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
