@extends('layouts.admin')

@section('title', 'Convenios — Logos')

@section('subnav')
@include('components.admin.convenios-subnav')
@endsection

@section('content')
<x-admin.page-header title="Logos de convenios" subtitle="Carrusel del sitio y grilla en la página de convenios." />

<x-admin.list-toolbar
    :count="$convenios->count()"
    :create-url="route('admin.convenios.create')"
    create-label="Agregar convenio"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Nombre</th><th>Carrusel</th><th>Grilla</th><th></th></tr></thead>
        <tbody>
        @forelse($convenios as $c)
            <tr>
                <td><strong class="admin-cell-title">{{ $c->name }}</strong></td>
                <td><span class="admin-pill {{ $c->show_in_carousel ? 'is-on' : 'is-off' }}">{{ $c->show_in_carousel ? 'Sí' : 'No' }}</span></td>
                <td><span class="admin-pill {{ $c->show_in_grid ? 'is-on' : 'is-off' }}">{{ $c->show_in_grid ? 'Sí' : 'No' }}</span></td>
                <x-admin.row-actions :edit-url="route('admin.convenios.edit', $c)" :delete-url="route('admin.convenios.destroy', $c)" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-building" :action-url="route('admin.convenios.create')" action-label="Agregar convenio" colspan="4" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
