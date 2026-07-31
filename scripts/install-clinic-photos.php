<?php

declare(strict_types=1);

/**
 * Convierte fotos originales de la clínica (WhatsApp) a WebP con nombres semánticos
 * y mueve los heroes reemplazados a assets/img/recursos/.
 *
 * Uso: php scripts/install-clinic-photos.php
 */

$root = dirname(__DIR__);
$imgDir = $root.'/assets/img';
$recursos = $imgDir.'/recursos';

if (! extension_loaded('gd')) {
    fwrite(STDERR, "Se requiere extensión GD de PHP.\n");
    exit(1);
}

if (! is_dir($recursos)) {
    mkdir($recursos, 0775, true);
}

/** @var array<string, string> WhatsApp basename => target webp filename (sin extensión) */
$map = [
    'WhatsApp Image 2026-07-22 at 10.37.53.jpeg' => 'page-nuestra-clinica',
    'WhatsApp Image 2026-07-22 at 10.37.53 (3).jpeg' => 'page-hero-profesionales',
    'WhatsApp Image 2026-07-22 at 10.37.54.jpeg' => 'page-hero-planes',
    'WhatsApp Image 2026-07-22 at 10.37.54 (2).jpeg' => 'page-hero-contact',
    'WhatsApp Image 2026-07-22 at 10.37.53 (1).jpeg' => 'page-hero-dental',
    'WhatsApp Image 2026-07-22 at 10.37.53 (2).jpeg' => 'page-hero-medicina',
];

$archiveIfReplaced = [
    'page-nuestra-clinica' => ['page-hero-clinic.webp'],
    'page-hero-profesionales' => ['page-hero-profesionales.webp'],
    'page-hero-planes' => ['hero-03-happy-smile.webp'],
    'page-hero-contact' => ['page-hero-contact.webp'],
    'page-hero-dental' => ['page-hero-dental.webp'],
    'page-hero-medicina' => ['page-hero-medicina.webp'],
];

function jpeg_to_webp(string $src, string $dest, int $quality = 82): bool
{
    $image = @imagecreatefromjpeg($src);
    if ($image === false) {
        return false;
    }
    if (function_exists('imagepalettetotruecolor')) {
        imagepalettetotruecolor($image);
    }
    imagealphablending($image, true);
    $ok = imagewebp($image, $dest, $quality);
    imagedestroy($image);

    return $ok;
}

foreach ($map as $sourceName => $targetBase) {
    $srcPath = $imgDir.'/'.$sourceName;
    if (! is_file($srcPath)) {
        echo "Omitido (no existe): {$sourceName}\n";
        continue;
    }

    foreach ($archiveIfReplaced[$targetBase] ?? [] as $oldFile) {
        $oldPath = $imgDir.'/'.$oldFile;
        if (is_file($oldPath)) {
            $destOld = $recursos.'/'.$oldFile;
            if (! is_file($destOld)) {
                rename($oldPath, $destOld);
                echo "Archivado en recursos/: {$oldFile}\n";
            }
        }
    }

    $destPath = $imgDir.'/'.$targetBase.'.webp';
    if (jpeg_to_webp($srcPath, $destPath)) {
        echo "Creado: {$targetBase}.webp\n";
        $archiveSrc = $recursos.'/'.preg_replace('/[^\w\-. ()]/', '_', $sourceName);
        if (! is_file($archiveSrc)) {
            rename($srcPath, $archiveSrc);
        }
    } else {
        echo "Error al convertir: {$sourceName}\n";
    }
}

$extras = [
    'WhatsApp Image 2026-07-22 at 10.37.54 (1).jpeg',
    'WhatsApp Image 2026-07-22 at 10.37.54 (3).jpeg',
];
foreach ($extras as $extra) {
    $path = $imgDir.'/'.$extra;
    if (! is_file($path)) {
        continue;
    }
    $dest = $recursos.'/'.preg_replace('/[^\w\-. ()]/', '_', $extra);
    if (! is_file($dest)) {
        rename($path, $dest);
        echo "Extra en recursos/: {$extra}\n";
    }
}

echo "Listo.\n";
