@props(['editUrl', 'deleteUrl' => null, 'deleteConfirm' => '¿Eliminar este registro?'])

<td class="admin-row-actions">
    <a href="{{ $editUrl }}" class="admin-btn admin-btn-ghost admin-btn-sm"><i class="bi bi-pencil"></i> Editar</a>
    @if($deleteUrl)
        <form method="POST" action="{{ $deleteUrl }}" class="admin-inline-form" data-confirm="{{ $deleteConfirm }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm"><i class="bi bi-trash"></i></button>
        </form>
    @endif
</td>
