@extends('layouts.admin')

@section('title', 'Planes')

@section('content')
<x-admin.page-header title="Planes y promociones" subtitle="Tarjetas de planes y enlace a Flow." />

<x-admin.list-toolbar
    :count="$plans->count()"
    :create-url="route('admin.planes.create')"
    create-label="Agregar plan"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Título</th><th>Doctor</th><th>Precio</th><th></th></tr></thead>
        <tbody>
        @forelse($plans as $plan)
            <tr>
                <td><strong class="admin-cell-title">{{ $plan->title }}</strong></td>
                <td>{{ $plan->doctor_name }}</td>
                <td>{{ $plan->price_amount }}</td>
                <x-admin.row-actions :edit-url="route('admin.planes.edit', $plan)" :delete-url="route('admin.planes.destroy', $plan)" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-tag" :action-url="route('admin.planes.create')" action-label="Agregar plan" colspan="4" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
