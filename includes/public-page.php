<?php

declare(strict_types=1);

require_once __DIR__.'/cms.php';

/**
 * Sitio público Ichtus — una sola forma de servir páginas:
 * - Laravel (plataforma-ictus) = panel admin + MySQL
 * - PHP en /ictus/*.php = lectura MySQL vía IchtusCms + mismo diseño HTML
 * No se usa Node ni fetch JS para el contenido principal (mejor SEO y menú al instante).
 *
 * @param array{
 *   script: string,
 *   slug?: string,
 *   legacyHtml: string,
 *   bodyClass?: string,
 *   title?: string,
 *   description?: string,
 *   beforeContent?: callable(IchtusCms): void,
 *   legacySectionReplacements?: array<string, string>,
 *   legacyInjections?: array<string, string>,
 *   specialtyArea?: string,
 *   beforeNavPartial?: string,
 *   topBarVariant?: string
 * } $config
 */
function renderPublicPage(array $config): void
{
    $cms = cms();
    $currentPage = $config['script'];
    $topBarVariant = $config['topBarVariant'] ?? 'default';
    $slug = $config['slug'] ?? preg_replace('/\.php$/', '', $config['script']) ?? '';
    $page = $slug !== '' ? ($cms->page($slug) ?? []) : [];

    $metaTitle = ichtus_fix_mojibake((string) (
        $config['title']
        ?? ($page['meta_title'] ?? null)
        ?? 'Clínica Ichtus Colina'
    ));
    $metaDescription = ichtus_fix_mojibake((string) (
        $config['description']
        ?? ($page['meta_description'] ?? null)
        ?? 'Clínica Ichtus en Colina: odontología y medicina integral.'
    ));

    $bodyClass = $config['bodyClass'] ?? ('page-'.str_replace('.', '-', $slug));
    $cssVer = '20260771';

    header('Content-Type: text/html; charset=UTF-8');
    ?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $cms->e($metaTitle) ?></title>
  <meta name="description" content="<?= $cms->e($metaDescription) ?>">
  <?php if (! empty($page['meta_keywords'])): ?>
  <meta name="keywords" content="<?= $cms->e(ichtus_fix_mojibake((string) $page['meta_keywords'])) ?>">
  <?php endif; ?>
  <?php require __DIR__.'/partials/site-head-meta.php'; ?>
  <?php require __DIR__.'/partials/site-head-assets.php'; ?>
</head>
<body class="<?= $cms->e($bodyClass) ?>">
<?php
    require __DIR__.'/partials/site-topbar.php';
    if (! empty($config['beforeNavPartial'])) {
        $beforeNavPath = __DIR__.'/partials/'.ltrim((string) $config['beforeNavPartial'], '/');
        if (is_file($beforeNavPath)) {
            ichtusRenderPartial($beforeNavPath, $cms, ichtusPublicPartialVars($config));
        }
    }
    require __DIR__.'/partials/site-nav.php';

    if (isset($config['beforeContent']) && is_callable($config['beforeContent'])) {
        ($config['beforeContent'])($cms);
    }

    $legacyPath = dirname(__DIR__).'/'.ltrim($config['legacyHtml'], '/');
    if (is_file($legacyPath)) {
        $main = ichtusExtractLegacyMain($legacyPath);
        if (! empty($config['legacySectionReplacements'])) {
            $main = ichtusReplaceLegacySections($main, $config['legacySectionReplacements'], $cms);
        }
        $partialVars = ichtusPublicPartialVars($config);
        if (! empty($config['legacyInjections'])) {
            foreach ($config['legacyInjections'] as $markerId => $partialFile) {
                $main = ichtusInjectPartialAtMarker($main, (string) $markerId, (string) $partialFile, $cms, $partialVars);
            }
        }
        $main = ichtusSyncPublicContactEmails($main, $cms);
        echo $main;
    } else {
        echo '<main class="container py-5"><p class="text-muted">Contenido en preparación.</p></main>';
    }

    require __DIR__.'/partials/site-footer.php';
    require __DIR__.'/partials/site-scripts.php';
    ?>
</body>
</html>
<?php
}

function ichtusExtractLegacyMain(string $htmlPath): string
{
    $html = file_get_contents($htmlPath);
    if ($html === false) {
        return '';
    }

    if (! preg_match('/<\/nav>\s*(.*?)\s*<footer[\s>]/is', $html, $matches)) {
        return '<main class="container py-5"><p>No se pudo cargar el contenido de la página.</p></main>';
    }

    return ichtusRewritePublicLinks(trim($matches[1]));
}

/** Sustituye correos legacy en el HTML estático por el del CMS. */
function ichtusSyncPublicContactEmails(string $html, IchtusCms $cms): string
{
    $email = (string) $cms->setting('email', 'contacto@clinicaichtus.cl');

    return preg_replace(
        '/contacto@(?:ictus|clinicaictus|clinicaichtus)\.cl/i',
        $email,
        $html
    ) ?? $html;
}

/**
 * @param array<string, string> $sections map section id => partial filename under includes/partials/
 */
function ichtusReplaceLegacySections(string $html, array $sections, IchtusCms $cms): string
{
    foreach ($sections as $sectionId => $partialFile) {
        $partialPath = __DIR__.'/partials/'.ltrim($partialFile, '/');
        if (! is_file($partialPath)) {
            continue;
        }

        $pattern = '/<section[^>]*\bid="'.preg_quote($sectionId, '/').'"[^>]*>.*?<\/section>/is';
        ob_start();
        ichtusRenderPartial($partialPath, $cms, []);
        $replacement = ob_get_clean();
        if ($replacement !== false && $replacement !== '') {
            $html = preg_replace($pattern, $replacement, $html, 1) ?? $html;
        }
    }

    return $html;
}

/** @param array<string, mixed> $config */
function ichtusPublicPartialVars(array $config): array
{
    $vars = [];
    if (! empty($config['specialtyArea'])) {
        $vars['specialtyArea'] = $config['specialtyArea'];
    }

    return $vars;
}

/** @param array<string, mixed> $partialVars */
function ichtusRenderPartial(string $partialPath, IchtusCms $cms, array $partialVars = []): void
{
    extract($partialVars, EXTR_SKIP);
    require $partialPath;
}

function ichtusInjectPartialAtMarker(string $html, string $markerId, string $partialFile, IchtusCms $cms, array $partialVars = []): string
{
    $partialPath = __DIR__.'/partials/'.ltrim($partialFile, '/');
    if (! is_file($partialPath)) {
        return $html;
    }

    $pattern = '/<div[^>]*\bid="'.preg_quote($markerId, '/').'"[^>]*>\s*<\/div>/is';
    ob_start();
    ichtusRenderPartial($partialPath, $cms, $partialVars);
    $replacement = ob_get_clean();
    if ($replacement === false || $replacement === '') {
        return $html;
    }

    return preg_replace($pattern, $replacement, $html, 1) ?? $html;
}

function ichtusRewritePublicLinks(string $fragment): string
{
    static $map = [
        'index.html' => 'index.php',
        'cafeteria.html' => 'cafeteria.php',
        'nuestra-clinica.html' => 'nuestra-clinica.php',
        'especialidades.html' => 'especialidades.php',
        'especialidades-dental.html' => 'especialidades-dental.php',
        'especialidades-medicina.html' => 'especialidades-medicina.php',
        'especialidades-estetica.html' => 'especialidades-estetica.php',
        'especialidades-examenes.html' => 'especialidades-examenes.php',
        'especialidades-pediatria.html' => 'especialidades-pediatria.php',
        'planes.html' => 'planes.php',
        'convenios.html' => 'convenios.php',
        'contacto.html' => 'contacto.php',
        'profesionales.html' => 'profesionales.php',
        'testimonios.html' => 'testimonios.php',
    ];

    foreach ($map as $from => $to) {
        $fragment = str_replace('href="'.$from.'"', 'href="'.$to.'"', $fragment);
        $fragment = str_replace("href='".$from."'", "href='".$to."'", $fragment);
    }

    return $fragment;
}
