@extends('layouts.admin')

@section('title', 'Configuración global')

@section('content')
<x-admin.page-header
    title="Configuración global"
    subtitle="Datos de contacto, horarios, redes y mapas del sitio público."
    :back="route('admin.dashboard')"
    back-label="Volver al panel"
/>

<form method="POST" class="admin-form admin-form-shell admin-animate-in" action="{{ route('admin.settings.update') }}">
    @csrf
    @method('PUT')

    <x-admin.form-section title="Identidad" icon="bi-globe2" open>
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Nombre del sitio" name="site_name" :value="$settings['site_name'] ?? ''" />
            <x-admin.field label="URL del sitio" name="site_url" :value="$settings['site_url'] ?? ''" placeholder="https://..." />
            <x-admin.field label="Email de contacto" name="email" type="email" :value="$settings['email'] ?? ''" />
            <x-admin.field label="URL reserva Healthatom" name="booking_url" :value="$settings['booking_url'] ?? ''" span="2" />
            <x-admin.field label="Horario (texto libre)" name="hours" :value="$settings['hours'] ?? ''" span="2" />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Redes sociales" icon="bi-share">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Facebook" name="facebook" :value="$settings['facebook'] ?? ''" />
            <x-admin.field label="Instagram" name="instagram" :value="$settings['instagram'] ?? ''" />
            <x-admin.field label="YouTube" name="youtube" :value="$settings['youtube'] ?? ''" placeholder="https://www.youtube.com/@clinicaichtus" />
            <x-admin.field label="WhatsApp flotante" name="whatsapp_float" :value="$settings['whatsapp_float'] ?? ''" hint="Número con código país, sin espacios." />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Sucursales" icon="bi-geo-alt">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Tel. Casa Matriz" name="phone_casa_matriz" :value="$settings['phone_casa_matriz'] ?? ''" />
            <x-admin.field label="Tel. Aconcagua" name="phone_aconcagua" :value="$settings['phone_aconcagua'] ?? ''" />
            <x-admin.field label="Dirección Casa Matriz" name="address_casa_matriz" :value="$settings['address_casa_matriz'] ?? ''" />
            <x-admin.field label="Dirección Aconcagua" name="address_aconcagua" :value="$settings['address_aconcagua'] ?? ''" />
            <x-admin.field label="Map embed Casa Matriz" name="map_embed_casa_matriz" type="textarea" :rows="2" :value="$settings['map_embed_casa_matriz'] ?? ''" hint="URL o iframe de Google Maps." />
            <x-admin.field label="Map embed Aconcagua" name="map_embed_aconcagua" type="textarea" :rows="2" :value="$settings['map_embed_aconcagua'] ?? ''" />
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.dashboard')" submit-label="Guardar configuración" />
</form>
@endsection
