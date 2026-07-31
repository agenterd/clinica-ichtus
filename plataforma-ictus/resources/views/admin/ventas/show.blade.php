@extends('layouts.admin')

@section('title', 'Detalle venta')

@section('content')
<x-admin.page-header
    title="Venta #{{ $venta->id }}"
    :subtitle="$venta->commerce_order"
    :back="route('admin.ventas.index')"
/>

<div class="admin-form-shell admin-animate-in">
    <x-admin.form-section title="Comprador" icon="bi-person-vcard" open>
        <dl class="admin-dl-grid">
            <div><dt>Nombre</dt><dd>{{ $venta->full_name }}</dd></div>
            <div><dt>Correo</dt><dd>{{ $venta->email }}</dd></div>
            <div><dt>Teléfono</dt><dd>{{ $venta->phone }}</dd></div>
        </dl>
    </x-admin.form-section>

    <x-admin.form-section title="Dirección" icon="bi-geo-alt">
        <dl class="admin-dl-grid">
            <div><dt>Región</dt><dd>{{ $venta->region }}</dd></div>
            <div><dt>Comuna</dt><dd>{{ $venta->commune }}</dd></div>
            <div><dt>Calle</dt><dd>{{ $venta->street }} {{ $venta->street_number }}</dd></div>
            @if($venta->note)
                <div class="admin-dl-span-2"><dt>Nota</dt><dd>{{ $venta->note }}</dd></div>
            @endif
        </dl>
    </x-admin.form-section>

    <x-admin.form-section title="Pago Flow" icon="bi-credit-card">
        <dl class="admin-dl-grid">
            <div><dt>Plan</dt><dd>{{ $venta->plan_label }} <code class="admin-inline-code">{{ $venta->flow_plan_id }}</code></dd></div>
            <div><dt>Monto</dt><dd>${{ number_format($venta->amount_clp, 0, ',', '.') }} {{ $venta->currency }}</dd></div>
            <div><dt>Estado</dt><dd><span class="admin-pill {{ $venta->payment_status === 'paid' ? 'is-on' : 'is-off' }}">{{ $venta->paymentStatusLabel() }}</span></dd></div>
            <div><dt>Orden comercio</dt><dd><code class="admin-inline-code">{{ $venta->commerce_order }}</code></dd></div>
            @if($venta->flow_token)
                <div><dt>Token Flow</dt><dd><code class="admin-inline-code">{{ $venta->flow_token }}</code></dd></div>
            @endif
            @if($venta->paid_at)
                <div><dt>Pagado el</dt><dd>{{ $venta->paid_at->format('d/m/Y H:i') }}</dd></div>
            @endif
        </dl>
    </x-admin.form-section>
</div>
@endsection
