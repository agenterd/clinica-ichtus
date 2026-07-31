@extends('layouts.admin')

@section('title', 'Testimonios')

@section('content')
<x-admin.page-header title="Testimonios" subtitle="Opiniones de pacientes en inicio y testimonios." />

<x-admin.list-toolbar
    :count="$testimonials->count()"
    :create-url="route('admin.testimonios.create')"
    create-label="Agregar testimonio"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Foto</th><th>Autor</th><th>Estrellas</th><th>Destacado</th><th></th></tr></thead>
        <tbody>
        @forelse($testimonials as $t)
            <tr>
                <td>
                    @php
                        require_once dirname(base_path()).DIRECTORY_SEPARATOR.'includes'.DIRECTORY_SEPARATOR.'testimonial-photo.php';
                        $photo = ichtus_resolve_testimonial_photo($t->photo_path, $t->slug, dirname(base_path()));
                    @endphp
                    @if($photo['src'])
                        <img src="/ictus/{{ $photo['src'] }}" alt="" class="admin-thumb" loading="lazy" style="height:48px;width:48px;object-fit:cover;border-radius:8px">
                    @else
                        <span class="text-muted small">Sin foto</span>
                    @endif
                </td>
                <td><strong class="admin-cell-title">{{ $t->author }}</strong></td>
                <td>{{ $t->stars }} ★</td>
                <td><span class="admin-pill {{ $t->is_featured ? 'is-on' : 'is-off' }}">{{ $t->is_featured ? 'Sí' : 'No' }}</span></td>
                <x-admin.row-actions :edit-url="route('admin.testimonios.edit', $t)" :delete-url="route('admin.testimonios.destroy', $t)" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-chat-quote" :action-url="route('admin.testimonios.create')" action-label="Agregar testimonio" colspan="5" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
