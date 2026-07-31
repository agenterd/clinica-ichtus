@extends('layouts.admin')

@section('title', $item->exists ? 'Editar pestaña' : 'Nueva pestaña')

@section('subnav')
@include('components.admin.inicio-subnav')
@endsection

@section('content')
<x-admin.page-header
    :title="$item->exists ? 'Editar pestaña del menú' : 'Nueva pestaña del menú'"
    subtitle="Aparece en la barra de navegación del sitio. Usa contacto.php, planes.php, etc."
    :back="route('admin.inicio.menu')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ $item->exists ? route('admin.menu.update', $item) : route('admin.menu.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    <x-admin.form-section title="Enlace" icon="bi-link-45deg" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Texto del menú" name="label" :value="$item->label" required placeholder="EJ: LABORATORIO" />
            <x-admin.field label="URL del archivo" name="url" :value="$item->url" placeholder="mi-seccion.php" hint="Archivo PHP en la raíz del sitio." />
            <x-admin.field label="Ubicación" name="location" type="select" :value="$item->location ?? 'main'" :options="['main'=>'Menú principal', 'sub'=>'Submenú', 'specialty'=>'Especialidades']" />
            <x-admin.field label="Menú padre" name="parent_id" type="select" :value="$item->parent_id" :options="[''=>'— Ninguno —'] + $parents->pluck('label','id')->toArray()" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$item->sort_order ?? 0" />
            <x-admin.field type="checkbox" name="is_visible" :value="$item->is_visible ?? true">Visible en el sitio</x-admin.field>
            <x-admin.field type="checkbox" name="opens_new_tab" :value="$item->opens_new_tab ?? false">Abrir en nueva pestaña</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.inicio.menu')" submit-label="Guardar pestaña" />
</form>
@endsection
