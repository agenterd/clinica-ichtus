@extends('layouts.admin')

@section('title', 'Nosotros — Inicio')

@section('subnav')
@include('components.admin.inicio-subnav')
@endsection

@section('content')
@php $c = $section->content ?? []; @endphp
<x-admin.page-header
    title="Nosotros"
    subtitle="Tarjeta «Quiénes Somos» en la página de inicio."
    :back="route('admin.inicio.portada')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ route('admin.inicio.nosotros.update') }}">
    @csrf
    @method('PUT')

    <x-admin.form-section title="Texto principal" icon="bi-people" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$section->title" required />
            <x-admin.field label="Subtítulo" name="subtitle" :value="$c['subtitle'] ?? ''" />
            <x-admin.field label="Párrafo principal" name="body" type="textarea" :value="$c['body'] ?? ''" :rows="5" span="2" required />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Misión y visión" icon="bi-bullseye">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Misión" name="mission" type="textarea" :value="$c['mission'] ?? ''" :rows="3" />
            <x-admin.field label="Visión" name="vision" type="textarea" :value="$c['vision'] ?? ''" :rows="3" />
            <x-admin.field type="checkbox" name="is_active" :value="$section->is_active ?? true">Mostrar en el inicio</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions cancel-url="/ictus/index.php" cancel-label="Vista previa" submit-label="Guardar Nosotros" />
</form>
@endsection
