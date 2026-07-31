@extends('layouts.admin')

@section('title', 'Ayuda del bot')

@section('content')
<x-admin.page-header title="Ayuda del bot" subtitle="Preguntas y respuestas que usa el asistente flotante del panel." />

<x-admin.list-toolbar
    :count="$entries->count()"
    :create-url="route('admin.bot.create')"
    create-label="Agregar respuesta"
/>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Pregunta</th>
                <th>Palabras clave</th>
                <th>Orden</th>
                <th>Activa</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($entries as $entry)
            <tr>
                <td><strong class="admin-cell-title">{{ $entry->question }}</strong></td>
                <td class="text-muted small">{{ $entry->keywords ?: '—' }}</td>
                <td>{{ $entry->sort_order }}</td>
                <td><span class="admin-pill {{ $entry->is_active ? 'is-on' : 'is-off' }}">{{ $entry->is_active ? 'Sí' : 'No' }}</span></td>
                <x-admin.row-actions :edit-url="route('admin.bot.edit', $entry)" :delete-url="route('admin.bot.destroy', $entry)" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-robot" :action-url="route('admin.bot.create')" action-label="Agregar respuesta" colspan="5" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
