@props(['cancelUrl', 'cancelLabel' => 'Cancelar', 'submitLabel' => 'Guardar cambios'])

<div class="admin-save-bar admin-animate-in">
    <div class="admin-save-bar-hint">
        <i class="bi bi-info-circle"></i>
        Los cambios se publican al guardar en el sitio PHP.
    </div>
    <div class="admin-save-bar-buttons">
        <a href="{{ $cancelUrl }}" class="admin-btn admin-btn-ghost">{{ $cancelLabel }}</a>
        <button type="submit" class="admin-btn admin-btn-primary admin-btn-submit">
            <span class="admin-btn-text"><i class="bi bi-check2-circle"></i> {{ $submitLabel }}</span>
            <span class="admin-btn-loading" aria-hidden="true"><i class="bi bi-arrow-repeat admin-spin"></i> Guardando…</span>
        </button>
    </div>
</div>
