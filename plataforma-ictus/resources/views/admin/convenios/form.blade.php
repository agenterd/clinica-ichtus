@extends('layouts.admin')

@section('title', $convenio->exists ? 'Editar convenio' : 'Nuevo convenio')

@section('subnav')
@include('components.admin.convenios-subnav')
@endsection

@section('content')
<x-admin.page-header
    :title="$convenio->exists ? 'Editar convenio' : 'Nuevo convenio'"
    subtitle="Logo para carrusel y grilla de convenios."
    :back="route('admin.convenios.index')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $convenio->exists ? route('admin.convenios.update', $convenio) : route('admin.convenios.store') }}">
    @csrf
    @if($convenio->exists) @method('PUT') @endif

    <x-admin.form-section title="Institución" icon="bi-building" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Nombre" name="name" :value="$convenio->name" required />
            <x-admin.field label="Pie de foto (opcional)" name="caption" :value="$convenio->caption" />
            <x-admin.file-upload label="Logo cuadrado" name="logo" :current="$convenio->logo_path" hint="PNG recomendado, fondo transparente." />
            <x-admin.field label="Ruta del logo" name="logo_path" :value="$convenio->logo_path" hint="assets/img/convenios/logos/..." />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$convenio->sort_order ?? 0" />
            <x-admin.field type="checkbox" name="show_in_carousel" :value="$convenio->show_in_carousel ?? true">Mostrar en carrusel del sitio</x-admin.field>
            <x-admin.field type="checkbox" name="show_in_grid" :value="$convenio->show_in_grid ?? true">Mostrar en grilla de convenios</x-admin.field>
            <x-admin.field type="checkbox" name="is_active" :value="$convenio->is_active ?? true">Convenio activo</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.convenios.index')" submit-label="Guardar convenio" />
</form>
@endsection
