@props(['title', 'subtitle' => null, 'back' => null, 'backLabel' => 'Volver al listado'])

<div class="admin-page-head admin-animate-in">
    <div class="admin-page-head-main">
        @if($back)
            <a href="{{ $back }}" class="admin-back-link"><i class="bi bi-arrow-left"></i> {{ $backLabel }}</a>
        @endif
        <h2>{{ $title }}</h2>
        @if($subtitle)<p>{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)
        <div class="admin-page-head-actions">{{ $actions }}</div>
    @endisset
</div>
