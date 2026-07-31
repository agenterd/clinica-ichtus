@props([
    'path' => null,
    'slug' => null,
    'alt' => '',
    'size' => 'md',
    'placeholder' => 'Sin fotografía',
    'icon' => 'bi-person-badge',
])

@php
    require_once dirname(base_path()).DIRECTORY_SEPARATOR.'includes'.DIRECTORY_SEPARATOR.'professional-photo.php';
    $siteRoot = dirname(base_path());
    $resolved = ichtus_resolve_professional_photo(
        $path ? (string) $path : null,
        $slug ? (string) $slug : null,
        $siteRoot
    );
    $relative = $resolved['src'];
    $useBrandPlaceholder = $resolved['is_placeholder'];
    $src = '/ictus/'.$relative;
@endphp

<div {{ $attributes->merge(['class' => 'admin-media-preview admin-media-preview--'.$size]) }} data-media-preview>
    <img src="{{ $src }}" alt="{{ $alt }}" loading="lazy" data-media-img @if($useBrandPlaceholder) data-media-brand-placeholder @endif>
</div>
