@extends('layouts.admin')

@section('title', $slide->exists ? 'Editar banner' : 'Nuevo banner')

@section('subnav')
@include('components.admin.inicio-subnav')
@endsection

@section('content')
<x-admin.page-header
    :title="$slide->exists ? 'Editar banner de portada' : 'Nuevo banner de portada'"
    subtitle="Imágenes del carrusel principal del inicio (recomendado 1600×592)."
    :back="route('admin.inicio.portada')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $slide->exists ? route('admin.banners-inicio.update', $slide) : route('admin.banners-inicio.store') }}">
    @csrf
    @if($slide->exists) @method('PUT') @endif

    <x-admin.form-section title="Banner" icon="bi-images" description="Archivo o ruta existente en assets." open>
        <div class="admin-form-grid cols-2">
            <x-admin.file-upload label="Imagen del banner" name="image" :current="$slide->image_path" />
            <div class="admin-form-grid">
                <x-admin.field label="Texto alternativo (SEO)" name="alt" :value="$slide->alt" required placeholder="Clínica Ichtus — Sentirse Bien" />
                <x-admin.field label="Ruta manual" name="image_path" :value="$slide->image_path" hint="Si ya existe: assets/img/banner1.webp" />
                <x-admin.field label="Enlace al hacer clic" name="link_url" :value="$slide->link_url" placeholder="https://..." />
                <x-admin.field label="Orden" name="sort_order" type="number" :value="$slide->sort_order ?? 0" />
                <x-admin.field type="checkbox" name="is_active" :value="$slide->is_active ?? true">Banner visible en el carrusel</x-admin.field>
            </div>
            <input type="hidden" name="page_slug" value="{{ old('page_slug', $slide->page_slug ?? 'index') }}">
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.inicio.portada')" submit-label="Guardar banner" />
</form>
@endsection
