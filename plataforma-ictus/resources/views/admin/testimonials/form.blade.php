@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Editar testimonio' : 'Nuevo testimonio')

@section('content')
<x-admin.page-header
    :title="$testimonial->exists ? 'Editar testimonio' : 'Nuevo testimonio'"
    subtitle="Opiniones de pacientes en inicio y página testimonios."
    :back="route('admin.testimonios.index')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $testimonial->exists ? route('admin.testimonios.update', $testimonial) : route('admin.testimonios.store') }}">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif

    <x-admin.form-section title="Contenido" icon="bi-chat-heart" description="Texto y autor del testimonio.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Autor" name="author" :value="$testimonial->author" required />
            <x-admin.field label="Rol / contexto" name="role" :value="$testimonial->role" placeholder="Ej: Paciente" />
            <x-admin.field label="Testimonio" name="quote" type="textarea" :value="$testimonial->quote" :rows="5" required span="2" />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Detalle" icon="bi-star" description="Estrellas, foto y visibilidad.">
        <div class="admin-form-grid cols-2">
            <x-admin.file-upload label="Foto del paciente" name="photo" :current="$testimonial->photo_path" />
            <div class="admin-form-grid">
                <x-admin.field label="Estrellas (1-5)" name="stars" type="number" :value="$testimonial->stars ?? 5" />
                <x-admin.field label="Orden" name="sort_order" type="number" :value="$testimonial->sort_order ?? 0" />
                <x-admin.field type="checkbox" name="is_featured" :value="$testimonial->is_featured ?? false">Destacar en inicio</x-admin.field>
                <x-admin.field type="checkbox" name="is_active" :value="$testimonial->is_active ?? true">Testimonio activo</x-admin.field>
            </div>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.testimonios.index')" submit-label="Guardar testimonio" />
</form>
@endsection
