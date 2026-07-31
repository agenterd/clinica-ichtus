@if (session('status') || session('error'))
<div class="admin-toast-stack" id="adminToastStack" aria-live="polite">
    @if (session('status'))
        <div class="admin-toast admin-toast-success" data-auto-dismiss="6000">
            <i class="bi bi-check-circle-fill admin-toast-icon"></i>
            <span class="admin-toast-text">{{ session('status') }}</span>
            <button type="button" class="admin-toast-close" aria-label="Cerrar"><i class="bi bi-x"></i></button>
        </div>
    @endif
    @if (session('error'))
        <div class="admin-toast admin-toast-danger" data-auto-dismiss="8000">
            <i class="bi bi-exclamation-triangle-fill admin-toast-icon"></i>
            <span class="admin-toast-text">{{ session('error') }}</span>
            <button type="button" class="admin-toast-close" aria-label="Cerrar"><i class="bi bi-x"></i></button>
        </div>
    @endif
</div>
@endif
