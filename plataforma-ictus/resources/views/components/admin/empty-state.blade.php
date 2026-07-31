@props(['icon' => 'bi-inbox', 'title' => 'Nada por aquí todavía', 'actionUrl' => null, 'actionLabel' => 'Crear el primero'])

<tr>
    <td colspan="{{ $attributes->get('colspan', 5) }}">
        <div class="admin-empty">
            <i class="bi {{ $icon }}"></i>
            <p style="margin:0 0 .75rem;font-size:.9375rem;color:#94a3b8">{{ $title }}</p>
            @if($actionUrl)
                <a href="{{ $actionUrl }}" class="admin-btn admin-btn-primary admin-btn-sm"><i class="bi bi-plus-lg"></i> {{ $actionLabel }}</a>
            @endif
        </div>
    </td>
</tr>
