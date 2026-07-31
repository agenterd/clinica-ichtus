<?php

declare(strict_types=1);

/**
 * Datos Coffee Break para la barra superior — sin depender de cafeteria-gallery.php
 *
 * @return array{
 *   show: bool,
 *   title: string,
 *   kicker: string,
 *   logo: string,
 *   instagram: string,
 *   ig_user: string
 * }
 */
function ichtus_topbar_coffee_data(IchtusCms $cms): array
{
    $out = [
        'show' => false,
        'title' => 'Coffee Break Ichtus',
        'kicker' => 'Cafetería en Clínica Ichtus',
        'logo' => '',
        'instagram' => 'https://www.instagram.com/coffebreak.ichtus',
        'ig_user' => 'coffebreak.ichtus',
    ];

    try {
        $cfg = $cms->cafeteriaSettings();
    } catch (\Throwable $e) {
        return $out;
    }

    if (! is_array($cfg) || $cfg === []) {
        return $out;
    }

    $active = $cfg['is_active'] ?? true;
    if (in_array($active, [false, 0, '0', 'false'], true)) {
        return $out;
    }

    $out['show'] = true;
    $out['title'] = trim((string) ($cfg['title'] ?? $out['title']));
    if ($out['title'] === '') {
        $out['title'] = 'Coffee Break Ichtus';
    }

    $kicker = trim((string) ($cfg['top_bar_kicker'] ?? ''));
    $out['kicker'] = $kicker !== '' ? $kicker : 'Cafetería en Clínica Ichtus';

    $instagram = trim((string) ($cfg['instagram_url'] ?? $out['instagram']));
    if ($instagram !== '') {
        $out['instagram'] = $instagram;
    }
    if (preg_match('#instagram\.com/([A-Za-z0-9._]+)#', $out['instagram'], $m)) {
        $out['ig_user'] = $m[1];
    }

    $logoPath = trim((string) ($cfg['logo_path'] ?? ''));
    if ($logoPath === '') {
        $logoPath = 'assets/img/cafeteria/logo.png';
    }
    $siteRoot = dirname(__DIR__);
    $abs = $siteRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $logoPath);
    if (is_file($abs)) {
        $out['logo'] = $logoPath;
    }

    return $out;
}
