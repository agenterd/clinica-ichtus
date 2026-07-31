<?php

declare(strict_types=1);

/**
 * @return array{src: string|null, is_missing: bool}
 */
function ichtus_resolve_testimonial_photo(?string $photoPath, ?string $slug, string $siteRoot): array
{
    $relDir = 'assets/img';
    $candidates = [];

    if ($photoPath !== null && $photoPath !== '') {
        $candidates[] = ltrim(str_replace('\\', '/', $photoPath), '/');
    }
    if ($slug !== null && $slug !== '') {
        $candidates[] = $relDir.'/testimonial-'.$slug.'.webp';
    }

    foreach ($candidates as $relative) {
        $disk = $siteRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
        if (is_file($disk)) {
            return ['src' => $relative, 'is_missing' => false];
        }
    }

    if ($slug !== null && $slug !== '') {
        $pattern = $siteRoot.DIRECTORY_SEPARATOR.$relDir.DIRECTORY_SEPARATOR.'testimonial-'.$slug.'*.webp';
        $matches = glob($pattern) ?: [];
        $matches = array_values(array_filter($matches, static fn (string $f): bool => is_file($f)));
        if ($matches !== []) {
            usort($matches, static fn (string $a, string $b): int => strlen($a) <=> strlen($b));

            return ['src' => $relDir.'/'.basename($matches[0]), 'is_missing' => false];
        }
    }

    return ['src' => null, 'is_missing' => true];
}
