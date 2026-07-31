<?php

declare(strict_types=1);

require_once __DIR__.'/includes/cms.php';

$cms = cms();
$currentPage = 'profesionales.php';
$page = $cms->page('profesionales') ?? [];
$metaTitle = ichtus_fix_mojibake((string) ($page['meta_title'] ?? 'Profesionales | Clínica Ichtus Colina'));
$metaDescription = ichtus_fix_mojibake((string) ($page['meta_description'] ?? 'Equipo de profesionales de Clínica Ichtus en Colina.'));
$cssVer = '20260769';

header('Content-Type: text/html; charset=UTF-8');
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $cms->e($metaTitle) ?></title>
  <meta name="description" content="<?= $cms->e($metaDescription) ?>">
  <?php require __DIR__.'/includes/partials/site-head-meta.php'; ?>
  <?php require __DIR__.'/includes/partials/site-head-assets.php'; ?>
</head>
<body class="page-profesionales">
<?php
require __DIR__.'/includes/partials/site-topbar.php';
require __DIR__.'/includes/partials/site-nav.php';
require __DIR__.'/includes/partials/professionals-page.php';
require __DIR__.'/includes/partials/site-footer.php';
require __DIR__.'/includes/partials/site-scripts.php';
?>
</body>
</html>
