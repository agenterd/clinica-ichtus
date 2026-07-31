<?php
/** @var IchtusCms $cms */
require_once __DIR__.'/../professional-photo.php';

$pros = $cms->professionalsHome(24);
if ($pros === []) {
    return;
}
$siteRoot = dirname(__DIR__, 2);
$chunks = array_chunk($pros, 4);
?>
<section class="pros-home-section py-5 bg-light">
  <div class="container py-2">
    <h2 class="section-title reveal">Nuestros Profesionales</h2>
    <p class="text-center text-muted mb-4 reveal">Conoce parte de nuestro equipo clínico en Clínica Ichtus Colina.</p>
    <div class="pros-carousel-wrap reveal">
      <div id="prosHomeCarousel" class="carousel slide pro-carousel" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-indicators pros-carousel-indicators">
          <?php foreach ($chunks as $i => $_): ?>
            <button type="button" data-bs-target="#prosHomeCarousel" data-bs-slide-to="<?= (int) $i ?>"<?= $i === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Profesionales <?= (int) $i + 1 ?>"></button>
          <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
          <?php foreach ($chunks as $i => $chunk): ?>
            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
              <div class="row g-4 justify-content-center">
                <?php foreach ($chunk as $pro):
                    $photo = ichtus_resolve_professional_photo($pro['photo_path'] ?? null, $pro['slug'] ?? null, $siteRoot);
                    $role = trim((string) ($pro['role'] ?? ''));
                    ?>
                  <div class="col-6 col-md-3">
                    <div class="pro-card pro-card--home">
                      <div class="pro-card-photo pro-card-photo--home">
                        <img src="<?= $cms->e($photo['src'] ?? IchtusCms::PROFESSIONAL_PHOTO_PLACEHOLDER) ?>" alt="<?= $cms->e($pro['name'] ?? '') ?>" loading="lazy">
                      </div>
                      <h5><?= $cms->e($pro['name'] ?? '') ?></h5>
                      <?php if ($role !== ''): ?><p><?= $cms->e($role) ?></p><?php endif; ?>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($chunks) > 1): ?>
          <button class="carousel-control-prev pros-carousel-control" type="button" data-bs-target="#prosHomeCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
          </button>
          <button class="carousel-control-next pros-carousel-control" type="button" data-bs-target="#prosHomeCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
          </button>
        <?php endif; ?>
      </div>
    </div>
    <div class="text-center mt-4 reveal">
      <a href="profesionales.php" class="btn btn-outline-custom">Ver todos los profesionales</a>
    </div>
  </div>
</section>
