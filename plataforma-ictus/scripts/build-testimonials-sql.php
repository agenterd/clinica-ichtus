<?php

/**
 * Genera database/seed_testimonials.sql desde js/testimonials.json
 * Uso: php scripts/build-testimonials-sql.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$jsonPath = dirname($root).DIRECTORY_SEPARATOR.'js'.DIRECTORY_SEPARATOR.'testimonials.json';
$outPath = $root.DIRECTORY_SEPARATOR.'database'.DIRECTORY_SEPARATOR.'seed_testimonials.sql';

if (! is_file($jsonPath)) {
    fwrite(STDERR, "Missing: {$jsonPath}\n");
    exit(1);
}

$rows = json_decode(file_get_contents($jsonPath), true) ?: [];
$lines = [
    '-- Testimonios Clínica Ichtus (desde js/testimonials.json)',
    'SET NAMES utf8mb4;',
    'DELETE FROM `testimonials`;',
    '',
];

$order = 0;
foreach ($rows as $row) {
    $order++;
    $slug = $row['slug'] ?? preg_replace('/[^a-z0-9]+/', '-', strtolower($row['autor'] ?? ''));
    $photoBase = $row['foto'] ?? ('testimonial-'.$slug);
    $author = addslashes($row['autor'] ?? '');
    $role = isset($row['rol']) && $row['rol'] !== '' ? "'".addslashes($row['rol'])."'" : 'NULL';
    $quote = addslashes($row['texto'] ?? '');
    $stars = (int) ($row['estrellas'] ?? 5);
    $photo = addslashes('assets/img/'.$photoBase.'.webp');
    $featured = ! empty($row['destacado']) ? 1 : 0;

    $lines[] = "INSERT INTO `testimonials` (`slug`, `author`, `role`, `quote`, `stars`, `photo_path`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES"
        ." ('".addslashes($slug)."', '{$author}', {$role}, '{$quote}', {$stars}, '{$photo}', {$order}, {$featured}, 1, NOW(), NOW());";
}

file_put_contents($outPath, implode("\n", $lines)."\n");
echo "Written {$outPath} ({$order} rows)\n";
