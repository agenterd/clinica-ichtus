@extends('layouts.admin')

@section('title', $video->exists ? 'Editar video' : 'Nuevo video')

@section('content')
<x-admin.page-header
    :title="$video->exists ? 'Editar video YouTube' : 'Nuevo video YouTube'"
    subtitle="ID de 11 caracteres (ej. desde la URL /shorts/XXXXXXXXXXX)."
    :back="route('admin.youtube-videos.index')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ $video->exists ? route('admin.youtube-videos.update', $video) : route('admin.youtube-videos.store') }}">
    @csrf
    @if($video->exists) @method('PUT') @endif

    <x-admin.form-section title="Video" icon="bi-youtube" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="YouTube ID" name="youtube_id" :value="$video->youtube_id" required placeholder="wek1JbvjkIA" hint="Solo el código, no la URL completa." />
            <x-admin.field label="Título" name="title" :value="$video->title" required />
            <x-admin.field label="Especialidad (tema)" name="specialty_topic_id" type="select" :options="$topics" :value="$video->specialty_topic_id" placeholder="— Sin tema —" span="2" />
            <x-admin.field label="Profesional (opcional)" name="professional_id" type="select" :options="$professionals" :value="$video->professional_id" placeholder="— Ninguno —" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$video->sort_order ?? 0" />
            <x-admin.field type="checkbox" label="activo" name="is_active" :value="$video->is_active ?? true">Visible en el sitio</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.youtube-videos.index')" submit-label="Guardar video" />
</form>
@endsection
