<?php

/**
 * Agrupa comunas por región → js/chile-regiones-comunas.json
 * Fuentes: js/chile-comunas-raw.json + js/chile-regiones-raw.json (chile-utils)
 */
declare(strict_types=1);

$root = dirname(__DIR__);
$comunas = json_decode((string) file_get_contents($root.'/js/chile-comunas-raw.json'), true) ?: [];
$regiones = json_decode((string) file_get_contents($root.'/js/chile-regiones-raw.json'), true) ?: [];

$regionNames = [];
foreach ($regiones as $r) {
    $regionNames[(string) ($r['codigo'] ?? '')] = (string) ($r['nombre'] ?? '');
}

$grouped = [];
foreach ($comunas as $c) {
    $code = (string) ($c['region_codigo'] ?? '');
    $name = $regionNames[$code] ?? ('Región '.$code);
    $grouped[$name][] = (string) ($c['nombre'] ?? '');
}

foreach ($grouped as &$list) {
    sort($list, SORT_NATURAL | SORT_FLAG_CASE);
    $list = array_values(array_unique($list));
}
unset($list);

$out = [];
foreach ($grouped as $region => $comunasList) {
    $out[] = ['region' => $region, 'comunas' => $comunasList];
}

usort($out, static fn (array $a, array $b): int => strcmp($a['region'], $b['region']));

$path = $root.'/js/chile-regiones-comunas.json';
file_put_contents($path, json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)."\n");
echo 'Written '.$path.' ('.count($out)." regiones)\n";
