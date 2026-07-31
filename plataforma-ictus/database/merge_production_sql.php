<?php
/**
 * SOLO DESARROLLO (PC) — arma clinic29_plataforma_ictus.sql y clinic29_patch_production_datos.sql
 * para importar en hosting.cl (BD clinic29_plataforma_ictus). No subir al servidor.
 */
$root = dirname(__DIR__, 2);
$db = __DIR__;
$main = $root.'/clinic29_plataforma_ictus.sql';

$lines = file($main, FILE_IGNORE_NEW_LINES);
if ($lines === false) {
    exit(1);
}
$out = [];
foreach ($lines as $line) {
    if (str_starts_with($line, '-- specialty_areas + specialty_topics')) {
        break;
    }
    if (str_starts_with($line, '-- Testimonios (5):')) {
        break;
    }
    if (str_starts_with($line, 'INSERT INTO `plans`')) {
        break;
    }
    $out[] = $line;
}

$tail = file_get_contents($db.'/_specialties_inserts.sql')
    .file_get_contents($db.'/seed_professionals.sql')
    .file_get_contents($db.'/seed_testimonials.sql');

file_put_contents($main, implode("\n", $out)."\n\n".$tail);
copy($main, $db.'/plataforma_ictus.sql');

$patch = file_get_contents($db.'/patch_production_datos.sql');
$patchHead = preg_replace('/\n-- specialty_areas.*/s', '', $patch);
$patchHead = rtrim($patchHead)."\n\n";
file_put_contents($root.'/clinic29_patch_production_datos.sql', $patchHead.$tail);
file_put_contents($root.'/produccion/clinic29_patch_production_datos.sql', $patchHead.$tail);

echo "OK merged UTF-8 seeds into clinic29_plataforma_ictus.sql and patch\n";
