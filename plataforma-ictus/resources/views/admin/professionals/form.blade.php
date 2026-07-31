@extends('layouts.admin')

@section('title', $professional->exists ? 'Editar profesional' : 'Nuevo profesional')

@section('content')
<x-admin.page-header
    :title="$professional->exists ? 'Editar profesional' : 'Nuevo profesional'"
    subtitle="Datos visibles en la página de profesionales y carrusel del inicio."
    :back="route('admin.profesionales.index')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $professional->exists ? route('admin.profesionales.update', $professional) : route('admin.profesionales.store') }}">
    @csrf
    @if($professional->exists) @method('PUT') @endif

    <x-admin.form-section title="Identificación" icon="bi-person-badge" description="Nombre, área y datos públicos.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Nombre completo" name="name" :value="$professional->name" required placeholder="Ej: Catherine Fuentes" data-slug-from />
            <x-admin.field label="Área" name="area" :value="$professional->area" required hint="Ej: AREA DENTAL, AREA MEDICINA" />
            <x-admin.field label="Cargo" name="role" :value="$professional->role" placeholder="Ej: Directora Técnica" />
            <x-admin.field label="Especialidad" name="specialty" :value="$professional->specialty" />
            <x-admin.field label="RUT" name="rut" :value="$professional->rut" placeholder="12345678-9" />
            <x-admin.field label="Slug URL" name="slug" :value="$professional->slug" data-slug-target hint="Opcional. Se autogenera desde el nombre al crear." />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Foto y visibilidad" icon="bi-image" description="Imagen y orden en listados.">
        <div class="admin-form-grid cols-2">
            <x-admin.file-upload label="Fotografía" name="photo" :current="$professional->photo_path" :preview-slug="$professional->slug" :preview-alt="$professional->name" placeholder="Sin fotografía" icon="bi-person-badge" />
            <div class="admin-form-grid">
                <x-admin.field label="Orden" name="sort_order" type="number" :value="$professional->sort_order ?? 0" hint="Menor número = aparece primero." />
                <x-admin.field type="checkbox" label="visible" name="show_on_home" :value="$professional->show_on_home ?? false">Mostrar en carrusel del inicio</x-admin.field>
                <x-admin.field type="checkbox" label="activo" name="is_active" :value="$professional->is_active ?? true">Profesional activo en el sitio</x-admin.field>
            </div>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.profesionales.index')" submit-label="Guardar profesional" />
</form>
@endsection
