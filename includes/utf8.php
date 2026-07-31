<?php

declare(strict_types=1);

/**
 * UTF-8 para todo el sitio público PHP (XAMPP / Apache).
 */
function ichtus_utf8_bootstrap(): void
{
    if (PHP_SAPI !== 'cli') {
        if (! headers_sent()) {
            header('Content-Type: text/html; charset=UTF-8');
        }
    }

    if (function_exists('mb_internal_encoding')) {
        mb_internal_encoding('UTF-8');
    }
    if (function_exists('mb_http_output')) {
        mb_http_output('UTF-8');
    }
    if (function_exists('mb_regex_encoding')) {
        mb_regex_encoding('UTF-8');
    }

    ini_set('default_charset', 'UTF-8');
}

/** ¿Parece texto con mojibake (UTF-8 leído como Latin-1)? */
function ichtus_looks_like_mojibake(string $text): bool
{
    return (bool) preg_match('/Ã.|Â.|â€|ï¿½/u', $text);
}

/**
 * Mapa de respaldo para restos típicos en español.
 *
 * @return array<string, string>
 */
function ichtus_mojibake_literal_map(): array
{
    return [
        'ClÃ­nica' => 'Clínica',
        'clÃ­nica' => 'clínica',
        'CLÃNICA' => 'CLÍNICA',
        'CLÃNICA' => 'CLÍNICA',
        'CAFETERÃA' => 'CAFETERÍA',
        'CAFETERÃA' => 'CAFETERÍA',
        'SÃ¡bado' => 'Sábado',
        'SÃ¡' => 'Sá',
        'mÃ©dica' => 'médica',
        'MÃ©dica' => 'Médica',
        'odontologÃ­a' => 'odontología',
        'pediatrÃ­a' => 'pediatría',
        'Ã©' => 'é',
        'Ã­' => 'í',
        'Ã³' => 'ó',
        'Ã¡' => 'á',
        'Ãº' => 'ú',
        'Ã±' => 'ñ',
        'Ã‰' => 'É',
        'Ã"' => 'Ó',
        'Ãš' => 'Ú',
        'Ã' => 'Í',
        'Â·' => '·',
        'â€"' => '—',
        'â€"' => '—',
        'â€"' => '—',
        'â€¢' => '•',
        'Ã¼' => 'ü',
    ];
}

function ichtus_fix_mojibake_dashes(string $text): string
{
    return preg_replace('/â€[\x80-\xBF]?[\x9C-\x9D"]/u', '—', $text)
        ?? preg_replace('/â€"/u', '—', $text)
        ?? $text;
}

function ichtus_fix_mojibake_literals(string $text): string
{
    return str_replace(
        array_keys(ichtus_mojibake_literal_map()),
        array_values(ichtus_mojibake_literal_map()),
        $text
    );
}

/**
 * Corrige mojibake: UTF-8 guardado/leído como ISO-8859-1 (ClÃ­nica → Clínica).
 */
function ichtus_fix_mojibake(string $text): string
{
    if ($text === '') {
        return $text;
    }

    $current = $text;

    if (ichtus_looks_like_mojibake($current)) {
        for ($pass = 0; $pass < 2; $pass++) {
            if (! ichtus_looks_like_mojibake($current)) {
                break;
            }

            $try = @mb_convert_encoding($current, 'ISO-8859-1', 'UTF-8');
            if ($try === false || $try === '') {
                break;
            }
            if (mb_check_encoding($try, 'UTF-8') && ! ichtus_looks_like_mojibake($try)) {
                $current = $try;
                break;
            }
            if ($try !== $current && mb_check_encoding($try, 'UTF-8')) {
                $current = $try;
                continue;
            }
            break;
        }
    }

    return ichtus_fix_mojibake_dashes(ichtus_fix_mojibake_literals($current));
}

/**
 * @param mixed $value
 * @return mixed
 */
function ichtus_fix_mojibake_deep($value)
{
    if (is_string($value)) {
        return ichtus_fix_mojibake($value);
    }
    if (! is_array($value)) {
        return $value;
    }
    foreach ($value as $k => $v) {
        $value[$k] = ichtus_fix_mojibake_deep($v);
    }

    return $value;
}

/** Etiqueta de menú legible aunque la BD tenga encoding roto. */
function ichtus_nav_menu_label(string $url, string $label): string
{
    $label = ichtus_fix_mojibake($label);
    if ($url === 'nuestra-clinica.php') {
        if ($label === '' || ichtus_looks_like_mojibake($label)) {
            return 'NUESTRA CLÍNICA';
        }
    }
    if ($url === 'cafeteria.php' && $label === '') {
        return 'CAFETERÍA';
    }

    return $label;
}

ichtus_utf8_bootstrap();
