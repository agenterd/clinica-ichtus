@props([
    'label',
    'name',
    'current' => null,
    'hint' => 'JPG, PNG o WebP. Máx. recomendado 2 MB.',
    'placeholder' => 'Sin fotografía',
    'icon' => 'bi-image',
    'previewAlt' => '',
    'previewSlug' => null,
])

<div class="admin-field admin-field-span-2">
    <span class="admin-form-label">{{ $label }}</span>
    <label class="admin-file-drop">
        <input type="file" name="{{ $name }}" accept="image/*" class="admin-file-input">
        <x-admin.media-preview
            :path="$current"
            :slug="$previewSlug"
            :alt="$previewAlt"
            size="lg"
            class="admin-file-drop-preview"
            :placeholder="$placeholder"
            :icon="$icon"
        />
        <span class="admin-file-drop-inner">
            <i class="bi bi-cloud-arrow-up"></i>
            <strong>Arrastra una imagen o haz clic para cambiar</strong>
            <small>{{ $hint }}</small>
        </span>
        <span class="admin-file-name"></span>
    </label>
    @if($current)
        <p class="admin-field-hint"><code>{{ $current }}</code></p>
    @endif
</div>
