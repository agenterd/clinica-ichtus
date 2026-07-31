<?php

/**
 * Ajusta REQUEST_URI cuando la app está bajo un subpath (APP_URL).
 */
(function (): void {
    $envFile = __DIR__.'/../.env';
    if (! is_readable($envFile)) {
        return;
    }

    $appUrl = null;
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }
        if (str_starts_with($line, 'APP_URL=')) {
            $appUrl = trim(substr($line, 8), " \t\"'");
            break;
        }
    }

    if ($appUrl === null || $appUrl === '') {
        return;
    }

    $base = parse_url($appUrl, PHP_URL_PATH);
    $base = $base !== null && $base !== '' ? rtrim($base, '/') : '';
    if ($base === '' || empty($_SERVER['REQUEST_URI'])) {
        return;
    }

    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? $_SERVER['REQUEST_URI'];
    if (preg_match('#/plataforma-ictus/public(/.*)$#', $uri, $m)) {
        $rest = $m[1] !== '' ? $m[1] : '/';
        $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
        $_SERVER['REQUEST_URI'] = $rest.($query !== null && $query !== '' ? '?'.$query : '');

        return;
    }

    if (! str_starts_with($uri, $base)) {
        return;
    }

    $rest = substr($uri, strlen($base));
    if ($rest === '' || $rest[0] !== '/') {
        $rest = '/'.$rest;
    }

    $query = parse_url($_SERVER['REQUEST_URI'], PHP_URL_QUERY);
    $_SERVER['REQUEST_URI'] = $rest.($query !== null && $query !== '' ? '?'.$query : '');
})();
