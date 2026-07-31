<?php
/**
 * SOLO DESARROLLO (PC) — genera SQL para el dump de PRODUCCION clinic29_*.
 * No subir este .php al hosting.
 *
 * c:\xampp\php\php.exe plataforma-ictus\database\generate_specialties_sql.php
 * c:\xampp\php\php.exe plataforma-ictus\database\merge_production_sql.php
 */
$data = require __DIR__.'/data/specialties-seed.php';

ob_start();

$esc = static fn (?string $s): string => $s === null || $s === ''
    ? 'NULL'
    : "'".str_replace(["\\", "'"], ["\\\\", "\\'"], $s)."'";

echo "-- specialty_areas + specialty_topics\n";
echo "DELETE FROM `specialty_topics`;\n";
echo "DELETE FROM `specialty_areas`;\n\n";

$areaId = 1;
foreach ($data as $slug => $area) {
    $sort = $slug === 'dental' ? 1 : 2;
    printf(
        "INSERT INTO `specialty_areas` (`id`, `slug`, `title`, `hub_summary`, `lead`, `isotipo_path`, `page_url`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (%d, %s, %s, %s, %s, %s, %s, %d, 1, NOW(), NOW());\n",
        $areaId,
        $esc($slug),
        $esc($area['title']),
        $esc($area['hub_summary'] ?? ''),
        $esc($area['lead'] ?? ''),
        $esc($area['isotipo_path'] ?? null),
        $esc($area['page_url'] ?? null),
        $sort
    );
    $i = 1;
    foreach ($area['topics'] ?? [] as $topic) {
        printf(
            "INSERT INTO `specialty_topics` (`specialty_area_id`, `title`, `anchor_id`, `excerpt`, `body_html`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES (%d, %s, %s, %s, %s, %d, 1, NOW(), NOW());\n",
            $areaId,
            $esc($topic['title']),
            $esc($topic['anchor_id']),
            $esc($topic['excerpt'] ?? null),
            $esc($topic['body_html'] ?? null),
            $i
        );
        $i++;
    }
    $areaId++;
}

$out = ob_get_clean();
file_put_contents(__DIR__.'/_specialties_inserts.sql', $out);
