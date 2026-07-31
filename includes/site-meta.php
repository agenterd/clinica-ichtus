<?php

declare(strict_types=1);

function ichtus_public_site_base_url(IchtusCms $cms): string
{
    $url = trim((string) $cms->setting('site_url', 'https://www.clinicaichtus.cl'));
    if ($url === '') {
        $url = 'https://www.clinicaichtus.cl';
    }

    return rtrim($url, '/');
}

function ichtus_public_page_url(IchtusCms $cms, string $script): string
{
    $base = ichtus_public_site_base_url($cms);
    $script = ltrim($script, '/');
    if ($script === '' || $script === 'index.php') {
        return $base.'/';
    }

    return $base.'/'.$script;
}

function ichtus_public_absolute_url(IchtusCms $cms, string $path): string
{
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }

    return ichtus_public_site_base_url($cms).'/'.ltrim(str_replace('\\', '/', $path), '/');
}

function ichtus_public_og_image_url(IchtusCms $cms): string
{
    $custom = trim((string) $cms->setting('og_image', ''));
    if ($custom !== '') {
        return ichtus_public_absolute_url($cms, $custom);
    }

    $candidates = [
        'assets/img/logo/logo.png',
        'assets/img/logo/og-share.png',
        'assets/img/banner1.webp',
    ];
    $root = dirname(__DIR__);
    foreach ($candidates as $relative) {
        $disk = $root.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $relative);
        if (is_file($disk)) {
            return ichtus_public_absolute_url($cms, $relative);
        }
    }

    return ichtus_public_absolute_url($cms, 'assets/img/logo/logo.png');
}

function ichtus_public_meta_title(IchtusCms $cms, ?string $fallback = null): string
{
    return ichtus_fix_mojibake((string) ($fallback ?? 'Clínica Ichtus Colina'));
}

function ichtus_public_meta_description(IchtusCms $cms, ?string $fallback = null): string
{
    return ichtus_fix_mojibake((string) ($fallback ?? 'Clínica Ichtus en Colina: odontología y medicina integral.'));
}
