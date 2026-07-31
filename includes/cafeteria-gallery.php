<?php

declare(strict_types=1);

if (! function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

function ichtus_cafeteria_image_abs(string $path): string
{
    $siteRoot = dirname(__DIR__);

    return $siteRoot.DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $path);
}

/** Reel/post destacado Coffee Break (mismo ID en /p/ y /reel/). */
function ichtus_cafeteria_featured_post_url(): string
{
    return 'https://www.instagram.com/p/C85KpuSh-25/';
}

function ichtus_cafeteria_featured_post_url_clean(?array $cfg = null): string
{
    $raw = is_array($cfg) ? trim((string) ($cfg['featured_instagram_url'] ?? '')) : '';
    if ($raw === '') {
        return ichtus_cafeteria_featured_post_url();
    }
    $clean = preg_replace('#\?.*$#', '', $raw);

    return ($clean !== null && $clean !== '') ? $clean : ichtus_cafeteria_featured_post_url();
}

/** Rutas que no deben repetirse en galería (copias históricas del reel). */
function ichtus_cafeteria_gallery_blocklist(): array
{
    return [
        'assets/img/cafeteria/galeria-01.jpg',
        'assets/img/cafeteria/galeria-02.jpg',
        'assets/img/cafeteria/galeria-03.jpg',
    ];
}

function ichtus_cafeteria_image_fingerprint(string $path): ?string
{
    $abs = ichtus_cafeteria_image_abs($path);
    if (! is_file($abs) || filesize($abs) < 500) {
        return null;
    }
    if (@getimagesize($abs) === false) {
        return null;
    }

    $hash = @md5_file($abs);

    return is_string($hash) && $hash !== '' ? $hash : null;
}

/**
 * @return list<array{image_path: string, caption: string, link_url: string}>
 */
function ichtus_cafeteria_gallery_merged(IchtusCms $cms): array
{
    $instagram = 'https://www.instagram.com/coffebreak.ichtus';
    $reel = ichtus_cafeteria_featured_post_url();
    $blocklist = array_flip(ichtus_cafeteria_gallery_blocklist());

    $fallback = [
        [
            'image_path' => 'assets/img/cafeteria/instagram-reel-como-llegar.jpg',
            'caption' => '¿Cómo llegar? Te esperamos en Aconcagua #291',
            'link_url' => $reel,
        ],
        [
            'image_path' => 'assets/img/cafeteria/galeria-clinica-ambiente.webp',
            'caption' => 'Ambiente Clínica Ichtus — Coffee Break',
            'link_url' => $instagram,
        ],
        [
            'image_path' => 'assets/img/cafeteria/galeria-atencion.webp',
            'caption' => 'Atención cálida para pacientes y familia',
            'link_url' => $instagram,
        ],
    ];

    $out = [];
    $seenPath = [];
    $seenHash = [];

    $push = static function (array $item) use (&$out, &$seenPath, &$seenHash, $blocklist): void {
        $path = $item['image_path'];
        if ($path === '' || isset($seenPath[$path]) || isset($blocklist[$path])) {
            return;
        }
        $fp = ichtus_cafeteria_image_fingerprint($path);
        if ($fp === null) {
            return;
        }
        if (isset($seenHash[$fp])) {
            return;
        }
        $seenPath[$path] = true;
        $seenHash[$fp] = true;
        $out[] = $item;
    };

    foreach ($cms->cafeteriaGallery() as $row) {
        $path = (string) ($row['image_path'] ?? '');
        $push([
            'image_path' => $path,
            'caption' => (string) ($row['caption'] ?? ''),
            'link_url' => (string) ($row['link_url'] ?? $instagram),
        ]);
    }

    foreach ($fallback as $item) {
        $push($item);
    }

    return $out;
}

function ichtus_cafeteria_reel_image_path(): string
{
    return 'assets/img/cafeteria/instagram-reel-como-llegar.jpg';
}

function ichtus_cafeteria_reel_fingerprint(): ?string
{
    return ichtus_cafeteria_image_fingerprint(ichtus_cafeteria_reel_image_path());
}

/**
 * @param list<array{image_path: string, caption: string, link_url: string}> $items
 * @return list<array{image_path: string, caption: string, link_url: string}>
 */
function ichtus_cafeteria_gallery_without_reel(array $items): array
{
    $reelPath = ichtus_cafeteria_reel_image_path();
    $reelFp = ichtus_cafeteria_reel_fingerprint();
    $out = [];

    foreach ($items as $item) {
        $path = (string) ($item['image_path'] ?? '');
        if ($path === '' || $path === $reelPath) {
            continue;
        }
        if ($reelFp !== null) {
            $fp = ichtus_cafeteria_image_fingerprint($path);
            if ($fp !== null && $fp === $reelFp) {
                continue;
            }
        }
        $link = (string) ($item['link_url'] ?? '');
        if ($link !== '' && (str_contains($link, '/reel/') || str_contains($link, '/reels/'))) {
            continue;
        }
        $out[] = $item;
    }

    return $out;
}

/**
 * Ruta pública del logo cafetería (no usa copias idénticas al reel).
 */
function ichtus_cafeteria_logo_src(?array $cfg): string
{
    $reelFp = ichtus_cafeteria_reel_fingerprint();

    $candidates = [];
    if ($cfg !== null) {
        $candidates[] = trim((string) ($cfg['logo_path'] ?? ''));
    }
    $candidates[] = 'assets/img/cafeteria/logo.png';
    $candidates[] = 'assets/img/cafeteria/logo-coffee.png';
    $candidates[] = 'assets/img/cafeteria/LOGO_COFFE_ok_TZ.png';

    foreach ($candidates as $path) {
        if ($path === '' || in_array($path, ichtus_cafeteria_gallery_blocklist(), true)) {
            continue;
        }
        $fp = ichtus_cafeteria_image_fingerprint($path);
        if ($fp === null) {
            continue;
        }
        if ($reelFp !== null && $fp === $reelFp) {
            continue;
        }

        return $path;
    }

    return '';
}

/** @return array<string, mixed> */
function ichtus_cafeteria_cfg_or_defaults(IchtusCms $cms): array
{
    $defaults = [
        'title' => 'Coffee Break Ichtus',
        'intro' => 'Un rincón acogedor en nuestra sucursal Aconcagua para tomar un café mientras esperas tu atención o simplemente disfrutar un momento de pausa.',
        'top_bar_kicker' => 'Cafetería en Clínica Ichtus',
        'location_note' => 'Coffee Break · 2° piso, local 6',
        'logo_path' => 'assets/img/cafeteria/logo.png',
        'instagram_url' => 'https://www.instagram.com/coffebreak.ichtus',
        'featured_instagram_url' => ichtus_cafeteria_featured_post_url(),
        'instagram_feed_embed_html' => '',
        'is_active' => true,
    ];

    $cfg = $cms->cafeteriaSettings();
    if (! is_array($cfg) || $cfg === []) {
        return $defaults;
    }

    return array_merge($defaults, $cfg);
}

/** Barra superior / cabecera pública (mismos datos que el panel Admin → Cafetería). */
function ichtus_cafeteria_top_bar_kicker(array $cfg): string
{
    $k = trim((string) ($cfg['top_bar_kicker'] ?? ''));

    return $k !== '' ? $k : 'Cafetería en Clínica Ichtus';
}

function ichtus_cafeteria_location_note(array $cfg): string
{
    $n = trim((string) ($cfg['location_note'] ?? ''));

    return $n !== '' ? $n : 'Coffee Break · 2° piso, local 6';
}

function ichtus_cafeteria_is_public_active(array $cfg): bool
{
    if (! array_key_exists('is_active', $cfg)) {
        return true;
    }
    $v = $cfg['is_active'];

    return ! in_array($v, [false, 0, '0', 'false'], true);
}

function ichtus_cafeteria_instagram_username(string $instagramUrl): string
{
    if (preg_match('#instagram\.com/([A-Za-z0-9._]+)#', $instagramUrl, $m)) {
        return $m[1];
    }

    return 'coffebreak.ichtus';
}

function ichtus_cafeteria_instagram_profile_embed_url(string $instagramUrl): string
{
    $user = ichtus_cafeteria_instagram_username($instagramUrl);

    return 'https://www.instagram.com/'.rawurlencode($user).'/embed/';
}

/**
 * @return list<array{image_path: string, caption: string, link_url: string}>
 */
function ichtus_cafeteria_gallery_for_left_column(IchtusCms $cms): array
{
    $items = ichtus_cafeteria_gallery_without_reel(ichtus_cafeteria_gallery_merged($cms));
    if ($items !== []) {
        return $items;
    }

    $instagram = 'https://www.instagram.com/coffebreak.ichtus';

    return [
        [
            'image_path' => 'assets/img/cafeteria/galeria-clinica-ambiente.webp',
            'caption' => 'Ambiente Clínica Ichtus — Coffee Break',
            'link_url' => $instagram,
        ],
        [
            'image_path' => 'assets/img/cafeteria/galeria-atencion.webp',
            'caption' => 'Atención cálida en sucursal Aconcagua',
            'link_url' => $instagram,
        ],
    ];
}
