<?php

declare(strict_types=1);

/**
 * Resuelve la ruta pública de la foto de un profesional (slug, foto alternativa o prefijo en disco).
 *
 * @return array{src: string, is_placeholder: bool}
 */
function ichtus_resolve_professional_photo(?string $photoPath, ?string $slug, string $siteRoot): array
{
    $placeholder = 'assets/img/profesionales/placeholder.webp';
    $relDir = 'assets/img/profesionales';
    $candidates = [];

    if ($photoPath !== null && $photoPath !== '') {
        $candidates[] = ltrim(str_replace('\\', '/', $photoPath), '/');
    }
    if ($slug !== null && $slug !== '') {
        $candidates[] = $relDir.'/'.$slug.'.webp';
    }

    foreach ($candidates as $relative) {
        $disk = $siteRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
        if (is_file($disk)) {
            return ['src' => $relative, 'is_placeholder' => false];
        }
    }

    if ($slug !== null && $slug !== '') {
        $pattern = $siteRoot.DIRECTORY_SEPARATOR.$relDir.DIRECTORY_SEPARATOR.$slug.'*.webp';
        $matches = glob($pattern) ?: [];
        $matches = array_values(array_filter($matches, static fn (string $f): bool => is_file($f)));
        if ($matches !== []) {
            usort($matches, static fn (string $a, string $b): int => strlen($a) <=> strlen($b));
            $relative = $relDir.'/'.basename($matches[0]);

            return ['src' => $relative, 'is_placeholder' => false];
        }
    }

    return ['src' => $placeholder, 'is_placeholder' => true];
}
