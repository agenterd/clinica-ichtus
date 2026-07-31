@extends('layouts.admin')

@section('title', $plan->exists ? 'Editar plan' : 'Nuevo plan')

@section('content')
<x-admin.page-header
    :title="$plan->exists ? 'Editar plan' : 'Nuevo plan'"
    subtitle="Tarjeta en planes.html y enlace de pago Flow."
    :back="route('admin.planes.index')"
/>

<form method="POST" enctype="multipart/form-data" class="admin-form admin-form-shell admin-animate-in" action="{{ $plan->exists ? route('admin.planes.update', $plan) : route('admin.planes.store') }}">
    @csrf
    @if($plan->exists) @method('PUT') @endif

    <x-admin.form-section title="Plan" icon="bi-tag" description="Título, precio e identificador.">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Título" name="title" :value="$plan->title" required data-slug-from />
            <x-admin.field label="Slug" name="slug" :value="$plan->slug" data-slug-target placeholder="ortodoncia-mora" />
            <x-admin.field label="Badge" name="badge" :value="$plan->badge" placeholder="Promoción" />
            <x-admin.field label="Profesional" name="doctor_name" :value="$plan->doctor_name" />
            <x-admin.field label="Etiqueta precio" name="price_label" :value="$plan->price_label" placeholder="Desde" />
            <x-admin.field label="Monto" name="price_amount" :value="$plan->price_amount" placeholder="$890.000" />
            <x-admin.field label="ID plan Flow" name="flow_plan_id" :value="$plan->flow_plan_id" hint="Debe coincidir con includes/flow-config.php" />
            <x-admin.field label="Orden" name="sort_order" type="number" :value="$plan->sort_order ?? 0" />
        </div>
    </x-admin.form-section>

    <x-admin.form-section title="Incluye e imagen" icon="bi-list-check">
        <div class="admin-form-grid cols-2">
            <x-admin.field label="Incluye (una línea por ítem)" name="includes_text" type="textarea" :value="old('includes_text', implode(chr(10), $plan->includes ?? []))" :rows="6" span="2" />
            <x-admin.file-upload label="Imagen del plan" name="image" :current="$plan->image_path" />
            <x-admin.field type="checkbox" name="is_active" :value="$plan->is_active ?? true">Plan visible en el sitio</x-admin.field>
        </div>
    </x-admin.form-section>

    <x-admin.form-actions :cancel-url="route('admin.planes.index')" submit-label="Guardar plan" />
</form>
@endsection
