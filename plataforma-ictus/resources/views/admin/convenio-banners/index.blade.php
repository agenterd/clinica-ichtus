@extends('layouts.admin')

@section('title', 'Banners convenios')

@section('subnav')
@include('components.admin.convenios-subnav')
@endsection

@section('content')
<x-admin.page-header title="Banners del slider" subtitle="Imágenes 1280×600 del carrusel superior en convenios." />

<x-admin.list-toolbar
    :count="$banners->count()"
    :create-url="route('admin.banners-convenios.create')"
    create-label="Agregar banner"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Título</th><th>Vista previa</th><th>Orden</th><th></th></tr></thead>
        <tbody>
        @forelse($banners as $b)
            <tr>
                <td><strong class="admin-cell-title">{{ $b->title ?: '—' }}</strong></td>
                <td>
                    <div class="admin-cell-thumb">
                        <img class="admin-thumb admin-thumb-wide" src="/ictus/{{ $b->image_path }}" alt="">
                        <span class="admin-cell-muted">{{ $b->image_path }}</span>
                    </div>
                </td>
                <td>{{ $b->sort_order }}</td>
                <x-admin.row-actions :edit-url="route('admin.banners-convenios.edit', $b)" :delete-url="route('admin.banners-convenios.destroy', $b)" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-aspect-ratio" :action-url="route('admin.banners-convenios.create')" action-label="Agregar banner" colspan="4" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
