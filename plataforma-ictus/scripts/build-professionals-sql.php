<?php

/**
 * Genera database/seed_professionals.sql desde js/professionals.json
 * Uso: php scripts/build-professionals-sql.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$jsonPath = dirname($root).DIRECTORY_SEPARATOR.'js'.DIRECTORY_SEPARATOR.'professionals.json';
$outPath = $root.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'seed_professionals.sql';

if (! is_file($jsonPath)) {
    fwrite(STDERR, "Missing: {$jsonPath}\n");
    exit(1);
}

$areas = json_decode(file_get_contents($jsonPath), true) ?: [];
$lines = [
    '-- Profesionales Clínica Ichtus (desde js/professionals.json)',
    'SET NAMES utf8mb4;',
    'DELETE FROM `professionals`;',
    '',
];

$order = 0;
foreach ($areas as $block) {
    foreach ($block['profesionales'] ?? [] as $pro) {
        $order++;
        $slug = $pro['slug'] ?? preg_replace('/[^a-z0-9]+/', '-', strtolower($pro['nombre'] ?? ''));
        $photoBase = $pro['foto'] ?? $slug;
        $area = addslashes($block['area'] ?? 'GENERAL');
        $name = addslashes($pro['nombre'] ?? '');
        $role = isset($pro['cargo']) && $pro['cargo'] !== '' ? "'".addslashes($pro['cargo'])."'" : 'NULL';
        $spec = isset($pro['especialidad']) && $pro['especialidad'] !== '' ? "'".addslashes($pro['especialidad'])."'" : 'NULL';
        $rut = isset($pro['rut']) && $pro['rut'] !== '' ? "'".addslashes($pro['rut'])."'" : 'NULL';
        $photo = 'assets/img/profesionales/'.$photoBase.'.webp';
        $showHome = $order <= 15 ? 1 : 0;

        $lines[] = "INSERT INTO `professionals` (`area`, `name`, `role`, `specialty`, `rut`, `slug`, `photo_path`, `sort_order`, `show_on_home`, `is_active`, `created_at`, `updated_at`) VALUES"
            ." ('{$area}', '{$name}', {$role}, {$spec}, {$rut}, '".addslashes($slug)."', '".addslashes($photo)."', {$order}, {$showHome}, 1, NOW(), NOW());";
    }
}

file_put_contents($outPath, implode("\n", $lines)."\n");
echo "Written {$outPath} ({$order} rows)\n";
