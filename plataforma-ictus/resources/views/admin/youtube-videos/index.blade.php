@extends('layouts.admin')

@section('title', 'Videos YouTube')

@section('content')
<x-admin.page-header
    title="Videos YouTube (Shorts)"
    subtitle="Shorts del canal vinculados a especialidades del sitio público."
    :back="route('admin.especialidades.index')"
    back-label="Especialidades"
>
    <x-slot:actions>
        <a href="{{ route('admin.youtube-videos.create') }}" class="admin-btn admin-btn-primary"><i class="bi bi-plus-lg"></i> Agregar video</a>
    </x-slot:actions>
</x-admin.page-header>

@if(session('status'))
    <div class="admin-alert admin-alert-success admin-animate-in">{{ session('status') }}</div>
@endif

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Video</th>
                <th>Especialidad</th>
                <th>Profesional</th>
                <th>Orden</th>
                <th>Activo</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($videos as $v)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $v->thumbnailUrl() }}" alt="" width="56" height="42" class="rounded" loading="lazy">
                            <div>
                                <strong>{{ $v->title }}</strong><br>
                                <small class="text-muted">{{ $v->youtube_id }}</small>
                            </div>
                        </div>
                    </td>
                    <td>{{ $v->topic ? ($v->topic->area->title ?? '').' — '.$v->topic->title : '—' }}</td>
                    <td>{{ $v->professional->name ?? '—' }}</td>
                    <td>{{ $v->sort_order }}</td>
                    <td>{{ $v->is_active ? 'Sí' : 'No' }}</td>
                    <td class="text-end">
                        <a href="{{ route('admin.youtube-videos.edit', $v) }}" class="admin-btn admin-btn-sm admin-btn-outline">Editar</a>
                        <form method="POST" action="{{ route('admin.youtube-videos.destroy', $v) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este video?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="admin-btn admin-btn-sm admin-btn-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay videos configurados.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
