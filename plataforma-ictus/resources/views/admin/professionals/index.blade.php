@extends('layouts.admin')

@section('title', 'Profesionales')

@section('content')
<x-admin.page-header title="Profesionales" subtitle="Equipo médico y dental del sitio." />

<x-admin.list-toolbar
    :count="$professionals->count()"
    :create-url="route('admin.profesionales.create')"
    create-label="Agregar profesional"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Foto</th><th>Nombre</th><th>Área</th><th>Cargo</th><th>Inicio</th><th></th></tr></thead>
        <tbody>
        @forelse($professionals as $p)
            <tr>
                <td>
                    <x-admin.media-preview :path="$p->photo_path" :slug="$p->slug" :alt="$p->name" size="sm" />
                </td>
                <td><strong class="admin-cell-title">{{ $p->name }}</strong></td>
                <td>{{ $p->area }}</td>
                <td>{{ $p->role }}</td>
                <td><span class="admin-pill {{ $p->show_on_home ? 'is-on' : 'is-off' }}">{{ $p->show_on_home ? 'Sí' : 'No' }}</span></td>
                <x-admin.row-actions
                    :edit-url="route('admin.profesionales.edit', $p)"
                    :delete-url="route('admin.profesionales.destroy', $p)"
                />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-person-badge" :action-url="route('admin.profesionales.create')" action-label="Agregar profesional" colspan="6" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
