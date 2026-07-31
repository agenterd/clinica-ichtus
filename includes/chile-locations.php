<?php

declare(strict_types=1);

function ichtus_chile_regions_data(): array
{
    static $data = null;
    if ($data !== null) {
        return $data;
    }

    $jsonPath = dirname(__DIR__).'/js/chile-regiones-comunas.json';
    if (! is_file($jsonPath)) {
        $data = [];

        return $data;
    }

    $data = json_decode((string) file_get_contents($jsonPath), true) ?: [];

    return $data;
}

function ichtus_chile_valid_commune(string $region, string $commune): bool
{
    $region = trim($region);
    $commune = trim($commune);
    if ($region === '' || $commune === '') {
        return false;
    }

    foreach (ichtus_chile_regions_data() as $row) {
        if (($row['region'] ?? '') !== $region) {
            continue;
        }
        foreach ($row['comunas'] ?? [] as $name) {
            if ($name === $commune) {
                return true;
            }
        }
    }

    return false;
}
