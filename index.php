<?php
declare(strict_types=1);

require_once __DIR__.'/includes/cms.php';

$cms = cms();
$currentPage = 'index.php';
$page = $cms->page('index') ?? [];
$metaTitle = ichtus_fix_mojibake((string) ($page['meta_title'] ?? 'Clínica Ichtus Colina | Dental y Médica — Sentirse Bien'));
$metaDescription = ichtus_fix_mojibake((string) ($page['meta_description'] ?? 'Clínica Ichtus en Colina: odontología, ortodoncia, medicina general, pediatría y más.'));
$sections = isset($page['id']) ? $cms->pageSections((int) $page['id']) : [];
$aboutSection = null;
foreach ($sections as $section) {
    if (($section['section_key'] ?? '') === 'about') {
        $aboutSection = $section;
        break;
    }
}
$aboutBody = ichtus_fix_mojibake((string) ($aboutSection['content']['body'] ?? 'Clínica Ichtus nace con el propósito de entregar atención dental y médica integral en Colina. Somos un equipo de profesionales comprometidos con la salud y el bienestar de nuestros pacientes y sus familias, en un ambiente moderno, acogedor y de confianza.'));
$aboutMission = ichtus_fix_mojibake((string) ($aboutSection['content']['mission'] ?? 'Avanzar y crecer juntos de forma continua. Además, queremos atenderte como tú y tu familia lo merecen.'));
$aboutVision = ichtus_fix_mojibake((string) ($aboutSection['content']['vision'] ?? 'Consolidarnos como el mejor referente de atención dental y médica para nuestros pacientes.'));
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
<body class="page-home">
  <div id="preloader" class="preloader"><div class="preloader-inner"><img src="assets/img/logo/logo.png" alt="Clínica Ichtus"></div></div>
  <script>
  (function () {
    function hidePreloader() {
      var p = document.getElementById("preloader");
      if (p) {
        p.remove();
      }
      document.body.classList.remove("preloader-active");
    }
    window.addEventListener("load", function () {
      setTimeout(hidePreloader, 2000);
    });
    setTimeout(hidePreloader, 7000);
  })();
  </script>

  <?php require __DIR__.'/includes/partials/site-topbar.php'; ?>
  <?php require __DIR__.'/includes/partials/site-nav.php'; ?>
  <?php require __DIR__.'/includes/partials/hero-carousel.php'; ?>

  <div class="action-cards-wrap">
    <div class="container">
      <div class="row g-0">
        <div class="col-lg-4">
          <div class="action-card card-1 action-card--about reveal">
            <i class="bi bi-people"></i>
            <h3>Quiénes Somos</h3>
            <p class="action-card-lead mb-0"><?= $cms->e($aboutBody) ?></p>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="action-card card-2 action-card--about reveal reveal-delay-1">
            <i class="bi bi-bullseye"></i>
            <h3>Nuestra Misión</h3>
            <p class="action-card-lead mb-0"><?= $cms->e($aboutMission) ?></p>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="action-card card-3 action-card--about reveal reveal-delay-2">
            <i class="bi bi-eye"></i>
            <h3>Nuestra Visión</h3>
            <p class="action-card-lead mb-0"><?= $cms->e($aboutVision) ?></p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php require __DIR__.'/includes/partials/home-main.php'; ?>

  <?php require __DIR__.'/includes/partials/site-footer.php'; ?>
  <?php require __DIR__.'/includes/partials/site-scripts.php'; ?>
</body>
</html>
