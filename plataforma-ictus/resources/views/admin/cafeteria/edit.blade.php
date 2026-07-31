@extends('layouts.admin')

@section('title', 'Cafetería')

@section('content')
<x-admin.page-header
    title="Coffee Break — Cafetería"
    subtitle="Página pública, barra superior en Cafetería, banner del pie e Instagram."
    :back="route('admin.dashboard')"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ route('admin.cafeteria.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <x-admin.form-section title="Página Cafetería" icon="bi-cup-hot" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$settings->title" required />
            <x-admin.field label="Ruta logo (assets/…)" name="logo_path" :value="$settings->logo_path" />
            <x-admin.field label="Logo" name="logo" type="file" accept="image/*" span="2" />
            @if ($settings->logo_path)
                <div class="admin-field-span-2">
                    <x-admin.media-preview :src="'/ictus/'.$settings->logo_path" alt="Logo cafetería" />
                </div>
            @endif
            <x-admin.field label="Introducción" name="intro" type="textarea" :value="$settings->intro" :rows="4" span="2" />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Esquina Coffee Break (barra superior de todo el sitio)" icon="bi-layout-text-window-reverse">
        <p class="admin-field-hint admin-field-span-2" style="margin:0 0 1rem;color:#94a3b8;font-size:0.85rem">
            Aparece a la <strong>derecha</strong> del encabezado en todas las páginas (incluida Cafetería): logo, título y @Instagram bajo el logo.
            Horario y direcciones de la clínica vienen de <strong>Ajustes del sitio</strong> (<code>site_settings</code>).
        </p>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Texto pequeño sobre el título" name="top_bar_kicker" :value="$settings->top_bar_kicker" placeholder="Cafetería en Clínica Ichtus" />
            <x-admin.field label="Nota bajo la dirección" name="location_note" :value="$settings->location_note" placeholder="Coffee Break · 2° piso, local 6" />
            <x-admin.field label="Instagram perfil" name="instagram_url" :value="$settings->instagram_url" />
            <x-admin.field label="Reel / post destacado (URL)" name="featured_instagram_url" :value="$settings->featured_instagram_url" />
            <x-admin.field label="HTML widget feed (opcional)" name="instagram_feed_embed_html" type="textarea" :value="$settings->instagram_feed_embed_html" :rows="4" span="2" />
            <x-admin.field label="Texto botón principal" name="cta_label" :value="$settings->cta_label" />
            <x-admin.field label="URL botón principal" name="cta_url" :value="$settings->cta_url" />
            <x-admin.field type="checkbox" name="is_active" :value="$settings->is_active">Página visible en el menú</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Banner sobre el pie de página" icon="bi-megaphone">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título banner" name="footer_banner_title" :value="$settings->footer_banner_title" />
            <x-admin.field type="checkbox" name="footer_banner_enabled" :value="$settings->footer_banner_enabled">Mostrar banner en todo el sitio</x-admin.field>
            <x-admin.field label="Texto banner" name="footer_banner_text" type="textarea" :value="$settings->footer_banner_text" :rows="3" span="2" />
            <x-admin.field label="Texto botón banner" name="footer_banner_button_label" :value="$settings->footer_banner_button_label" />
            <x-admin.field label="Enlace botón banner" name="footer_banner_button_url" :value="$settings->footer_banner_button_url" />
        </div>
    </x-admin.form-section>

    <x-admin.form-actions submit-label="Guardar cafetería" />
</form>

<div class="admin-card admin-animate-in" style="margin-top:1.5rem">
    <h3 style="margin:0 0 1rem;font-size:1rem;font-weight:700;color:#fff"><i class="bi bi-images"></i> Galería Instagram / fotos</h3>

    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr><th>Vista</th><th>Caption</th><th>IG</th><th>Orden</th><th>Activa</th><th></th></tr>
            </thead>
            <tbody>
                @forelse ($gallery as $item)
                    <tr>
                        <td><x-admin.media-preview :src="'/ictus/'.$item->image_path" alt="" style="max-width:80px" /></td>
                        <td>{{ $item->caption }}</td>
                        <td>@if($item->link_url)<a href="{{ $item->link_url }}" target="_blank" rel="noopener">Enlace</a>@else — @endif</td>
                        <td>{{ $item->sort_order }}</td>
                        <td>{{ $item->is_active ? 'Sí' : 'No' }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.cafeteria.gallery.destroy', $item) }}" onsubmit="return confirm('¿Eliminar imagen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="admin-btn admin-btn-ghost admin-btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Sin imágenes aún.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" class="admin-form" style="margin-top:1.25rem" action="{{ route('admin.cafeteria.gallery.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Imagen" name="image" type="file" accept="image/*" required />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="0" />
            <x-admin.field label="Descripción" name="caption" span="2" />
            <x-admin.field label="Enlace Instagram (reel/post)" name="link_url" span="2" />
            <x-admin.field type="checkbox" name="is_reel" :value="false">Es reel / video</x-admin.field>
            <x-admin.field type="checkbox" name="is_active" :value="true">Activa</x-admin.field>
        </div>
        <button type="submit" class="admin-btn admin-btn-primary"><i class="bi bi-plus-lg"></i> Agregar imagen</button>
    </form>
</div>
@endsection
