@props(['title', 'icon' => 'bi-pencil-square', 'description' => null, 'open' => true])

<details class="admin-form-section admin-animate-in" @if($open) open @endif>
    <summary class="admin-form-section-head">
        <span class="admin-form-section-icon"><i class="bi {{ $icon }}"></i></span>
        <span class="admin-form-section-text">
            <strong>{{ $title }}</strong>
            @if($description)<small>{{ $description }}</small>@endif
        </span>
        <i class="bi bi-chevron-down admin-form-section-chevron"></i>
    </summary>
    <div class="admin-form-section-body">
        {{ $slot }}
    </div>
</details>
