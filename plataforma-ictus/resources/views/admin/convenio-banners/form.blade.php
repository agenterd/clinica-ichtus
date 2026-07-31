@extends('layouts.admin')

@section('title', $banner->exists ? 'Editar banner' : 'Nuevo banner')

@section('subnav')
@include('components.admin.convenios-subnav')
@endsection

@section('content')
<x-admin.page-header
    :title="$banner->exists ? 'Editar banner convenios' : 'Nuevo banner convenios'"
    subtitle="Slider superior de convenios.php — proporción 1280×600."
    :back="route('admin.banners-convenios.index')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $banner->exists ? route('admin.banners-convenios.update', $banner) : route('admin.banners-convenios.store') }}">
    @csrf
    @if($banner->exists) @method('PUT') @endif

    <x-admin.form-section title="Imágenes" icon="bi-aspect-ratio" open>
        <div class="admin-form-grid cols-2">
            <x-admin.file-upload label="Banner 1x" name="image" :current="$banner->image_path" />
            <x-admin.file-upload label="Banner 2x (retina)" name="image_2x" :current="$banner->image_path_2x" hint="Opcional: @2x para pantallas retina." />
            <x-admin.field label="Título interno" name="title" :value="$banner->title" placeholder="Gendarmería" />
            <x-admin.field label="Texto alt" name="alt" :value="$banner->alt" />
            <x-admin.field label="Ruta 1x manual" name="image_path" :value="$banner->image_path" />
            <x-admin.field label="Ruta 2x manual" name="image_path_2x" :value="$banner->image_path_2x" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$banner->sort_order ?? 0" />
            <x-admin.field type="checkbox" name="is_active" :value="$banner->is_active ?? true">Banner activo en slider</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.banners-convenios.index')" submit-label="Guardar banner" />
</form>
@endsection
