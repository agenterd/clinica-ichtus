@props(['size' => 'md'])

@php
    $sizeClass = match ($size) {
        'sm' => 'admin-bot-avatar-wrap--sm',
        'lg' => 'admin-bot-avatar-wrap--lg',
        default => 'admin-bot-avatar-wrap--md',
    };
@endphp

<div {{ $attributes->merge(['class' => 'admin-bot-avatar-wrap ' . $sizeClass]) }} aria-hidden="true">
    <svg class="admin-bot-avatar-svg" viewBox="0 0 100 100" role="img" aria-label="Asistente Ichtus">
        <circle cx="50" cy="50" r="48" fill="#fff"/>
        {{-- Cuerpo / delantal --}}
        <path d="M28 58c0-2 2-4 5-4h34c3 0 5 2 5 4v28c0 2-1 4-4 4H32c-3 0-4-2-4-4V58z" fill="#f8fafc" stroke="#dbeafe" stroke-width="1.2"/>
        <path d="M36 54h28v8H36z" fill="#fff" stroke="#e2e8f0" stroke-width="1"/>
        <path d="M46 54v8M54 54v8" stroke="#e2e8f0" stroke-width="1"/>
        <rect x="47" y="57" width="6" height="5" rx="1" fill="#0077e3"/>
        {{-- Logo pecho --}}
        <circle cx="40" cy="68" r="3.5" fill="#ff8c42" opacity="0.85"/>
        <circle cx="40" cy="68" r="1.5" fill="#fff"/>
        {{-- Brazo izquierdo (saluda) --}}
        <path d="M24 52c-4-6 2-12 8-8l6 5" fill="none" stroke="#64748b" stroke-width="4" stroke-linecap="round"/>
        <circle cx="21" cy="47" r="4.5" fill="#94a3b8"/>
        {{-- Brazo derecho --}}
        <path d="M76 58c4 0 6 3 6 7" fill="none" stroke="#64748b" stroke-width="4" stroke-linecap="round"/>
        <circle cx="81" cy="66" r="4" fill="#94a3b8"/>
        {{-- Cabeza robot --}}
        <rect x="34" y="24" width="32" height="28" rx="5" fill="#5fd8d6"/>
        <rect x="36" y="26" width="28" height="24" rx="4" fill="#00d4e8"/>
        {{-- Gorro médico --}}
        <path d="M32 30h36l-4-8H36l-4 8z" fill="#fff" stroke="#e2e8f0" stroke-width="1"/>
        <rect x="46" y="18" width="8" height="8" rx="1.5" fill="#fff" stroke="#e2e8f0" stroke-width="1"/>
        <rect x="48.5" y="20" width="3" height="4" rx="0.5" fill="#ef4444"/>
        <rect x="47" y="21.5" width="6" height="1.2" rx="0.5" fill="#ef4444"/>
        {{-- Ojos --}}
        <circle cx="43" cy="38" r="4.2" fill="#fff"/>
        <circle cx="57" cy="38" r="4.2" fill="#fff"/>
        <circle cx="44" cy="38" r="2" fill="#1e293b"/>
        <circle cx="58" cy="38" r="2" fill="#1e293b"/>
        <circle cx="44.8" cy="37.2" r="0.7" fill="#fff"/>
        <circle cx="58.8" cy="37.2" r="0.7" fill="#fff"/>
        {{-- Mejillas --}}
        <circle cx="38" cy="42" r="2.2" fill="#fda4af" opacity="0.75"/>
        <circle cx="62" cy="42" r="2.2" fill="#fda4af" opacity="0.75"/>
        {{-- Boca --}}
        <rect x="44" y="44" width="12" height="5" rx="1.2" fill="#334155"/>
        <path d="M46.5 44v5M49 44v5M51.5 44v5M54 44v5M56.5 44v5" stroke="#64748b" stroke-width="0.8"/>
        {{-- Estetoscopio --}}
        <path d="M38 52c0 8 6 12 12 12s12-4 12-12" fill="none" stroke="#1e293b" stroke-width="2" stroke-linecap="round"/>
        <circle cx="38" cy="52" r="2.2" fill="#1e293b"/>
        <circle cx="62" cy="52" r="2.2" fill="#1e293b"/>
        <circle cx="50" cy="66" r="3" fill="#1e293b"/>
        <path d="M50 63v-2" stroke="#1e293b" stroke-width="1.5" stroke-linecap="round"/>
    </svg>
</div>
