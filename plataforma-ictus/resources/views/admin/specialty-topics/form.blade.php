@extends('layouts.admin')

@section('title', $topic->exists ? 'Editar especialidad' : 'Nueva especialidad')

@section('content')
<x-admin.page-header
    :title="$topic->exists ? 'Editar: '.$topic->title : 'Nueva especialidad — '.$area->title"
    :back="route('admin.especialidades.edit', $area)"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ $topic->exists ? route('admin.especialidades.temas.update', $topic) : route('admin.especialidades.temas.store', $area) }}">
    @csrf
    @if($topic->exists) @method('PUT') @endif

    <x-admin.form-section title="Datos" icon="bi-tag">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$topic->title" required />
            <x-admin.field label="ID ancla (HTML)" name="anchor_id" :value="$topic->anchor_id" hint="Ej: esp-ortodoncia. Vacío = autogenerar." />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$topic->sort_order ?? 0" />
            <x-admin.field type="checkbox" label="activa" name="is_active" :value="$topic->is_active ?? true">Visible en el sitio</x-admin.field>
            <x-admin.field label="Resumen corto" name="excerpt" type="textarea" :value="$topic->excerpt" class="col-span-2" />
            <x-admin.field label="Contenido (HTML acordeón)" name="body_html" type="textarea" :value="$topic->body_html" class="col-span-2" hint="Puede incluir &lt;p&gt;, &lt;ul class=&quot;specialty-list&quot;&gt;, etc." />
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.especialidades.edit', $area)" submit-label="Guardar" />
</form>
@endsection
