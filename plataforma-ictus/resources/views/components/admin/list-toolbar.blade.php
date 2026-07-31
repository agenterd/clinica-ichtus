@props(['count' => null, 'countLabel' => 'registro(s)', 'createUrl' => null, 'createLabel' => 'Agregar'])

<div class="admin-toolbar admin-animate-in">
    <span class="admin-toolbar-meta">
        @if($count !== null)
            <span class="admin-badge-count">{{ $count }}</span> {{ $countLabel }}
        @else
            {{ $slot }}
        @endif
    </span>
    @if($createUrl)
        <a href="{{ $createUrl }}" class="admin-btn admin-btn-primary admin-btn-add">
            <i class="bi bi-plus-lg"></i> {{ $createLabel }}
        </a>
    @endif
</div>
