@extends('layouts.admin')

@section('title', 'Páginas')

@section('content')
<x-admin.page-header title="Páginas del sitio" subtitle="Pestañas con SEO y secciones de contenido." />

<x-admin.list-toolbar :create-url="route('admin.paginas.create')" create-label="Nueva página" :count="$pages->count()" />

<div class="admin-table-wrap admin-animate-in">
    <table class="admin-table">
        <thead><tr><th>Título</th><th>Slug</th><th>Plantilla</th><th>Publicada</th><th></th></tr></thead>
        <tbody>
        @forelse($pages as $page)
            <tr>
                <td><strong class="admin-cell-title">{{ $page->title }}</strong></td>
                <td><code class="admin-inline-code">{{ $page->slug }}</code></td>
                <td>{{ $page->template }}</td>
                <td><span class="admin-pill {{ $page->is_published ? 'is-on' : 'is-off' }}">{{ $page->is_published ? 'Sí' : 'No' }}</span></td>
                <x-admin.row-actions :edit-url="route('admin.paginas.edit', $page)" :delete-url="route('admin.paginas.destroy', $page)" delete-confirm="¿Eliminar esta página?" />
            </tr>
        @empty
            <x-admin.empty-state icon="bi-file-earmark-text" :action-url="route('admin.paginas.create')" action-label="Nueva página" colspan="5" />
        @endforelse
        </tbody>
    </table>
</div>
@endsection
