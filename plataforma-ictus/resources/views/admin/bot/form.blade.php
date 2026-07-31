@extends('layouts.admin')

@section('title', $bot->exists ? 'Editar respuesta del bot' : 'Nueva respuesta del bot')

@section('content')
<x-admin.page-header
    :title="$bot->exists ? 'Editar respuesta del bot' : 'Nueva respuesta del bot'"
    subtitle="El asistente busca coincidencias en la pregunta, palabras clave y respuesta."
    :back="route('admin.bot.index')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ $bot->exists ? route('admin.bot.update', $bot) : route('admin.bot.store') }}">
    @csrf
    @if($bot->exists) @method('PUT') @endif

    <x-admin.form-section title="Pregunta y respuesta" icon="bi-robot" description="Lo que el usuario puede preguntar y la guía que mostrará el bot.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Pregunta visible" name="question" :value="$bot->question" required span="2" placeholder="Ej: ¿Cómo agrego un profesional?" />
            <x-admin.field label="Palabras clave (opcional)" name="keywords" :value="$bot->keywords" span="2" hint="Separadas por coma. Ej: profesional, equipo, agregar" placeholder="profesional,profesionales,equipo" />
            <x-admin.field label="Respuesta / guía" name="answer" type="textarea" :value="$bot->answer" :rows="10" required span="2" hint="Puedes usar saltos de línea y **negrita** simple." />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Visibilidad" icon="bi-toggle-on" description="Orden de sugerencias y estado.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$bot->sort_order ?? 0" />
            <x-admin.field type="checkbox" name="is_active" :value="$bot->is_active ?? true">Respuesta activa</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.bot.index')" submit-label="Guardar respuesta" />
</form>
@endsection
