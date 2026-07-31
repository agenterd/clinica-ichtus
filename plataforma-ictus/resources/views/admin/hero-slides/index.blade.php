@extends('layouts.admin')

@section('title', 'Portada — Banners inicio')

@section('subnav')
@include('components.admin.inicio-subnav')
@endsection

@section('content')
<x-admin.page-header
    title="Portada"
    subtitle="Carrusel hero del inicio (banners principales)."
/>

<x-admin.list-toolbar
    :count="$slides->count()"
    count-label="banner(es)"
    :create-url="route('admin.banners-inicio.create')"
    create-label="Agregar banner"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Imagen</th><th>Alt</th><th>Orden</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        @forelse($slides as $slide)
            <tr>
                <td>
                    <div class="admin-cell-thumb">
                        <img class="admin-thumb" src="/ictus/{{ $slide->image_path }}" alt="">
                        <span class="admin-cell-muted">{{ $slide->image_path }}</span>
                    </div>
                </td>
                <td>{{ $slide->alt ?: '—' }}</td>
                <td>{{ $slide->sort_order }}</td>
                <td><span class="admin-pill {{ $slide->is_active ? 'is-on' : 'is-off' }}">{{ $slide->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                <x-admin.row-actions
                    :edit-url="route('admin.banners-inicio.edit', $slide)"
                    :delete-url="route('admin.banners-inicio.destroy', $slide)"
                    delete-confirm="¿Eliminar este banner?"
                />
            </tr>
        @empty
            <x-admin.empty-state
                icon="bi-images"
                title="Sin banners todavía"
                :action-url="route('admin.banners-inicio.create')"
                action-label="Agregar banner"
                colspan="5"
            />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
