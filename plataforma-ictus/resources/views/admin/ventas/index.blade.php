@extends('layouts.admin')

@section('title', 'Ventas')

@section('content')
<x-admin.page-header title="Ventas" subtitle="Datos del comprador y estado del pago Flow (sin datos de tarjeta)." />

<x-admin.list-toolbar :count="$ventas->total()" />

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Comprador</th>
                <th>Plan</th>
                <th>Monto</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($ventas as $v)
            <tr>
                <td>{{ $v->created_at?->format('d/m/Y H:i') }}</td>
                <td>
                    <strong class="admin-cell-title">{{ $v->full_name }}</strong>
                    <div class="text-muted small">{{ $v->email }}</div>
                </td>
                <td>{{ $v->plan_label }}</td>
                <td>${{ number_format($v->amount_clp, 0, ',', '.') }}</td>
                <td>
                    <span class="admin-pill {{ $v->payment_status === 'paid' ? 'is-on' : ($v->payment_status === 'pending' ? 'is-warn' : 'is-off') }}">
                        {{ $v->paymentStatusLabel() }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('admin.ventas.show', $v) }}" class="admin-btn admin-btn-sm admin-btn-ghost">Ver detalle</a>
                </td>
            </tr>
        @empty
            <x-admin.empty-state icon="bi-receipt" title="Aún no hay ventas registradas" colspan="6" />
        @endforelse
        </tbody>
    </table>
</div>

@if($ventas->hasPages())
    <div class="admin-pagination-wrap">{{ $ventas->links() }}</div>
@endif
@endsection
