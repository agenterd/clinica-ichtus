<?php
/** @var IchtusCms $cms */
$areas = $cms->specialtyAreas();
?>
<section class="py-5 spec-cards-section">
  <div class="container py-4">
    <h2 class="section-title reveal">Nuestras especialidades</h2>
    <div class="row g-4 spec-hub-row">
      <?php foreach ($areas as $area):
          $url = $area['page_url'] ?? '#';
          if (str_ends_with($url, '.html')) {
              $url = preg_replace('/\.html$/', '.php', $url) ?? $url;
          }
          $isotipo = $area['isotipo_path'] ?? '';
          ?>
        <div class="col-lg-6">
          <a href="<?= $cms->e($url) ?>" class="spec-area-hub-card reveal">
            <div class="spec-area-hub-brand">
              <?php if ($isotipo !== ''): ?>
                <img src="<?= $cms->e($isotipo) ?>" alt="Isotipo <?= $cms->e($area['title'] ?? '') ?> Clínica Ichtus" loading="lazy" width="280" height="280">
              <?php endif; ?>
            </div>
            <div class="spec-area-hub-body">
              <h2><?= $cms->e($area['title'] ?? '') ?></h2>
              <div class="spec-card-rule" aria-hidden="true"></div>
              <p><?= $cms->e($area['hub_summary'] ?? '') ?></p>
              <span class="spec-card-link">Ver Especialidad <i class="bi bi-chevron-right"></i></span>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
