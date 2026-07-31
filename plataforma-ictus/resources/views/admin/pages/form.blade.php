@extends('layouts.admin')

@section('title', $page->exists ? 'Editar página' : 'Nueva página')

@section('content')
<x-admin.page-header
    :title="$page->exists ? 'Editar página' : 'Nueva página'"
    subtitle="SEO y bloques de contenido para pestañas personalizadas."
    :back="route('admin.paginas.index')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ $page->exists ? route('admin.paginas.update', $page) : route('admin.paginas.store') }}">
    @csrf
    @if($page->exists) @method('PUT') @endif

    <x-admin.form-section title="General" icon="bi-file-earmark-text" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$page->title" required data-slug-from />
            <x-admin.field label="Slug" name="slug" :value="$page->slug" data-slug-target placeholder="contacto" />
            <x-admin.field label="Plantilla" name="template" type="select" :value="$page->template ?? 'default'" :options="['default'=>'Default', 'home'=>'Inicio', 'convenios'=>'Convenios', 'specialty'=>'Especialidad']" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$page->sort_order ?? 0" />
            <x-admin.field type="checkbox" name="is_published" :value="$page->is_published ?? true">Página publicada</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="SEO" icon="bi-search" description="Título y descripción para Google.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Meta título" name="meta_title" :value="$page->meta_title" span="2" />
            <x-admin.field label="Meta descripción" name="meta_description" type="textarea" :value="$page->meta_description" :rows="2" span="2" />
            <x-admin.field label="Meta keywords" name="meta_keywords" :value="$page->meta_keywords" span="2" />
        </div>
    </x-admin.form-section>

    @php
        $sections = old('sections', $page->sections->map(fn ($s) => [
            'section_key' => $s->section_key,
            'section_type' => $s->section_type,
            'title' => $s->title,
            'body' => $s->content['body'] ?? '',
            'subtitle' => $s->content['subtitle'] ?? '',
            'image' => $s->content['image'] ?? '',
            'cta_label' => $s->content['cta_label'] ?? '',
            'cta_url' => $s->content['cta_url'] ?? '',
            'sort_order' => $s->sort_order,
            'is_active' => $s->is_active,
        ])->toArray() ?: [['section_key' => 'intro', 'section_type' => 'contenido', 'title' => '', 'body' => '', 'sort_order' => 0, 'is_active' => 1]]);
    @endphp

    <x-admin.form-section title="Secciones de contenido" icon="bi-layout-text-window-reverse" description="Bloques editables de esta pestaña.">
        @foreach($sections as $i => $section)
            <div class="admin-card" style="margin-top:{{ $i ? '1rem' : '0' }}">
                <p style="margin:0 0 .75rem;font-size:.75rem;font-weight:700;color:var(--ichtus-teal);text-transform:uppercase;letter-spacing:.06em">Bloque {{ $i + 1 }}</p>
                <div class="admin-form-grid cols-2">
                    <x-admin.field label="Clave" name="sections[{{ $i }}][section_key]" :value="$section['section_key'] ?? ''" hint="Ej: intro, cta-final" />
                    <x-admin.field label="Tipo" name="sections[{{ $i }}][section_type]" type="select" :value="$section['section_type'] ?? 'contenido'" :options="['contenido'=>'Contenido', 'hero'=>'Hero', 'cta'=>'CTA', 'stats'=>'Estadísticas']" />
                    <x-admin.field label="Título" name="sections[{{ $i }}][title]" :value="$section['title'] ?? ''" />
                    <x-admin.field label="Orden" name="sections[{{ $i }}][sort_order]" type="number" :value="$section['sort_order'] ?? $i" />
                    <x-admin.field label="Subtítulo" name="sections[{{ $i }}][subtitle]" :value="$section['subtitle'] ?? ''" span="2" />
                    <x-admin.field label="Contenido" name="sections[{{ $i }}][body]" type="textarea" :value="$section['body'] ?? ''" :rows="4" span="2" />
                    <x-admin.field label="Imagen (ruta)" name="sections[{{ $i }}][image]" :value="$section['image'] ?? ''" />
                    <x-admin.field label="CTA texto" name="sections[{{ $i }}][cta_label]" :value="$section['cta_label'] ?? ''" />
                    <x-admin.field label="CTA URL" name="sections[{{ $i }}][cta_url]" :value="$section['cta_url'] ?? ''" />
                    <x-admin.field type="checkbox" name="sections[{{ $i }}][is_active]" :value="$section['is_active'] ?? true">Sección activa</x-admin.field>
                </div>
            </div>
        @endforeach
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.paginas.index')" submit-label="Guardar página" />
</form>
@endsection
