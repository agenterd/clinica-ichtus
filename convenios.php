<?php
declare(strict_types=1);

require_once __DIR__.'/includes/cms.php';

$cms = cms();
$currentPage = 'convenios.php';
$page = $cms->page('convenios') ?? [];
$banners = $cms->convenioBanners();
$conveniosGrid = $cms->conveniosGrid();
$contactEmail = (string) ($cms->setting('email') ?: 'contacto@clinicaichtus.cl');
$waCasaMatriz = preg_replace('/\D/', '', (string) ($cms->setting('whatsapp_float') ?: '56983749487'));
?><!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $cms->e($page['meta_title'] ?? 'Convenios | Clínica Ichtus') ?></title>
  <meta name="description" content="<?= $cms->e($page['meta_description'] ?? 'Convenios y beneficios preferenciales en Clínica Ichtus Colina.') ?>">
  <?php require __DIR__.'/includes/partials/site-head-assets.php'; ?>
</head>
<body class="page-convenios">
  <?php require __DIR__.'/includes/partials/site-topbar.php'; ?>
  <?php require __DIR__.'/includes/partials/site-nav.php'; ?>

  <section class="convenios-banner-section hero-section hero-section--banners" aria-label="Convenios destacados">
    <div id="conveniosCarousel" class="carousel slide hero-carousel convenios-carousel" data-bs-ride="carousel" data-bs-interval="5500">
      <div class="carousel-indicators convenios-carousel-indicators">
        <?php foreach ($banners as $i => $banner): ?>
          <button type="button" data-bs-target="#conveniosCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" aria-label="<?= $cms->e($banner['title'] ?? 'Convenio') ?>"></button>
        <?php endforeach; ?>
      </div>
      <div class="carousel-inner">
        <?php foreach ($banners as $i => $banner): ?>
          <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
            <img src="<?= $cms->e($banner['image_path']) ?>"
              <?php if (! empty($banner['image_path_2x'])): ?>
                srcset="<?= $cms->e($banner['image_path']) ?> 1280w, <?= $cms->e($banner['image_path_2x']) ?> 2560w"
              <?php endif; ?>
              sizes="100vw" alt="<?= $cms->e($banner['alt'] ?? $banner['title'] ?? 'Convenio') ?>" width="1280" height="600" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
          </div>
        <?php endforeach; ?>
      </div>
      <button class="carousel-control-prev hero-carousel-control" type="button" data-bs-target="#conveniosCarousel" data-bs-slide="prev" aria-label="Anterior"><span class="hero-carousel-control-icon"><i class="bi bi-chevron-left"></i></span></button>
      <button class="carousel-control-next hero-carousel-control" type="button" data-bs-target="#conveniosCarousel" data-bs-slide="next" aria-label="Siguiente"><span class="hero-carousel-control-icon"><i class="bi bi-chevron-right"></i></span></button>
    </div>
  </section>

  <section class="convenios-intro-band reveal">
    <div class="container text-center">
      <h1><span class="convenios-intro-kicker">NUESTROS</span> CONVENIOS</h1>
      <p>Alianzas que acercan la salud dental y médica a empresas, familias e instituciones de Colina y la zona norte.</p>
    </div>
  </section>

  <section class="py-5 bg-light">
    <div class="container py-4">
      <h2 class="section-title reveal">Instituciones aliadas</h2>
      <p class="text-center text-muted mb-5 reveal">Convenios activos con organizaciones, servicios públicos y agrupaciones de la Provincia de Chacabuco y Colina.</p>
      <div class="convenios-logo-grid">
        <?php foreach ($conveniosGrid as $convenio): ?>
          <?php $label = trim((string) ($convenio['caption'] ?? '')) !== '' ? $convenio['caption'] : ($convenio['name'] ?? ''); ?>
          <figure class="convenio-logo-item reveal">
            <div class="convenio-logo-frame"><img src="<?= $cms->e($convenio['logo_path']) ?>" alt="<?= $cms->e('Convenio '.$label) ?>" loading="lazy"></div>
            <figcaption><?= $cms->e($label) ?></figcaption>
          </figure>
        <?php endforeach; ?>
      </div>
      <div class="convenio-cta reveal mt-5">
        <div class="convenio-cta-inner">
          <h2>¿Quieres ser parte de nuestros convenios?</h2>
          <p>Escríbenos para conocer condiciones, coberturas y cómo activar el beneficio para tu empresa o institución.</p>
          <a href="mailto:<?= $cms->e($contactEmail) ?>?subject=<?= rawurlencode('Consulta por convenio Clínica Ichtus') ?>" class="btn btn-primary-custom me-2 mb-2"><i class="bi bi-envelope"></i> <?= $cms->e($contactEmail) ?></a>
          <a href="https://wa.me/<?= $cms->e($waCasaMatriz) ?>" class="btn btn-outline-custom mb-2" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i> WhatsApp Casa Matriz</a>
        </div>
      </div>
    </div>
  </section>

  <?php require __DIR__.'/includes/partials/site-footer.php'; ?>
  <?php require __DIR__.'/includes/partials/site-scripts.php'; ?>
</body>
</html>
