@extends('layouts.admin')

@section('title', 'Menú del sitio')

@section('subnav')
@include('components.admin.inicio-subnav')
@endsection

@section('content')
<x-admin.page-header
    title="Menú"
    subtitle="Pestañas principales y submenús del sitio público."
/>

<x-admin.list-toolbar :create-url="route('admin.menu.create')" create-label="Nueva pestaña">
    Arrastra <i class="bi bi-grip-vertical" style="opacity:.7"></i> o usa las flechas para ordenar. Activa o desactiva con el interruptor.
</x-admin.list-toolbar>

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table admin-menu-table">
        <thead>
            <tr>
                <th class="admin-col-grip" aria-hidden="true"></th>
                <th>Etiqueta</th>
                <th>URL</th>
                <th>Orden</th>
                <th>Visible</th>
                <th></th>
            </tr>
        </thead>
        <tbody
            class="admin-menu-sortable"
            data-reorder-url="{{ route('admin.menu.reorder') }}"
        >
        @forelse($items as $item)
            <tr
                class="admin-menu-row{{ $item->is_visible ? '' : ' is-hidden-tab' }}"
                data-menu-id="{{ $item->id }}"
                draggable="true"
            >
                <td class="admin-col-grip">
                    <span class="admin-drag-handle" title="Arrastrar para reordenar" tabindex="0">
                        <i class="bi bi-grip-vertical"></i>
                    </span>
                </td>
                <td>
                    <strong class="admin-cell-title">{{ $item->label }}</strong>
                    @foreach($item->children->sortBy('sort_order') as $child)
                        <div class="admin-cell-sub" data-child-id="{{ $child->id }}">
                            <span class="admin-sub-order">
                                <button type="button" class="admin-order-btn admin-order-btn-sub" data-action="up" data-id="{{ $child->id }}" aria-label="Subir submenú"><i class="bi bi-chevron-up"></i></button>
                                <button type="button" class="admin-order-btn admin-order-btn-sub" data-action="down" data-id="{{ $child->id }}" aria-label="Bajar submenú"><i class="bi bi-chevron-down"></i></button>
                            </span>
                            ↳ {{ $child->label }}
                            <span class="admin-cell-muted">({{ $child->url }})</span>
                            <label class="admin-switch admin-switch-xs admin-switch-inline" title="Visible en el sitio">
                                <input type="checkbox" class="js-menu-visible" data-url="{{ route('admin.menu.visibility', $child) }}" @checked($child->is_visible)>
                                <span class="admin-switch-ui"></span>
                            </label>
                        </div>
                    @endforeach
                </td>
                <td>{{ $item->url }}</td>
                <td>
                    <div class="admin-order-controls">
                        <button type="button" class="admin-order-btn" data-action="up" aria-label="Subir"><i class="bi bi-chevron-up"></i></button>
                        <span class="admin-order-num">{{ $item->sort_order }}</span>
                        <button type="button" class="admin-order-btn" data-action="down" aria-label="Bajar"><i class="bi bi-chevron-down"></i></button>
                    </div>
                </td>
                <td>
                    <label class="admin-switch admin-switch-sm" title="Visible en el sitio">
                        <input type="checkbox" class="js-menu-visible" data-url="{{ route('admin.menu.visibility', $item) }}" @checked($item->is_visible)>
                        <span class="admin-switch-ui"></span>
                        <span class="admin-switch-label">{{ $item->is_visible ? 'Sí' : 'No' }}</span>
                    </label>
                </td>
                <x-admin.row-actions
                    :edit-url="route('admin.menu.edit', $item)"
                    :delete-url="$item->is_system ? null : route('admin.menu.destroy', $item)"
                    delete-confirm="¿Eliminar esta pestaña?"
                />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-list-ul" title="Sin pestañas en el menú" :action-url="route('admin.menu.create')" action-label="Nueva pestaña" colspan="6" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
