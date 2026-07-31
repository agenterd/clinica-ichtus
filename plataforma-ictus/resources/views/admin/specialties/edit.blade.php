@extends('layouts.admin')

@section('title', 'Editar '.$area->title)

@section('content')
<x-admin.page-header
    :title="$area->title"
    subtitle="Texto de las tarjetas del inicio y listado de especialidades del área."
    :back="route('admin.especialidades.index')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in mb-4" action="{{ route('admin.especialidades.update', $area) }}">
    @csrf
    @method('PUT')
    <x-admin.form-section title="Tarjeta y página pública" icon="bi-heart-pulse">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$area->title" required />
            <x-admin.field label="URL página" name="page_url" :value="$area->page_url" hint="Ej: especialidades-dental.php" />
            <x-admin.field label="Isotipo (ruta)" name="isotipo_path" :value="$area->isotipo_path" class="col-span-2" />
            <x-admin.field label="Resumen tarjetas" name="hub_summary" type="textarea" :value="$area->hub_summary" class="col-span-2" />
            <x-admin.field label="Texto introductorio (página área)" name="lead" type="textarea" :value="$area->lead" class="col-span-2" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$area->sort_order" />
            <x-admin.field type="checkbox" label="activa" name="is_active" :value="$area->is_active">Área visible en el sitio</x-admin.field>
        </div>
    </x-admin.form-section>
    <x-admin.form-actions :cancel-url="route('admin.especialidades.index')" submit-label="Guardar área" />
</form>

<x-admin.list-toolbar
    :count="$area->topics->count()"
    :create-url="route('admin.especialidades.temas.create', $area)"
    create-label="Agregar especialidad"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Título</th><th>Ancla</th><th>Orden</th><th></th></tr></thead>
        <tbody>
        @forelse($area->topics as $topic)
            <tr>
                <td><strong class="admin-cell-title">{{ $topic->title }}</strong></td>
                <td><code>{{ $topic->anchor_id }}</code></td>
                <td>{{ $topic->sort_order }}</td>
                <x-admin.row-actions
                    :edit-url="route('admin.especialidades.temas.edit', $topic)"
                    :delete-url="route('admin.especialidades.temas.destroy', $topic)"
                />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-list-check" :action-url="route('admin.especialidades.temas.create', $area)" action-label="Agregar especialidad" colspan="4" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
