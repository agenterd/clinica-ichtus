<?php
/** @var IchtusCms $cms */
$logos = $cms->conveniosCarousel();
if ($logos === []) {
    return;
}
$perSlide = 6;
$slides = array_chunk($logos, $perSlide);
?>
<section class="py-5 bg-light convenios-home-section">
  <div class="container py-4">
    <h2 class="section-title reveal">Nuestros convenios</h2>
    <p class="text-center text-muted mb-4 reveal">Beneficios preferenciales para afiliados, empresas e instituciones aliadas a Clínica Ichtus.</p>
    <div class="convenios-carousel-wrap reveal">
      <div id="conveniosLogoCarousel" class="carousel slide convenios-logo-carousel" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-indicators convenios-logo-carousel-indicators">
          <?php foreach ($slides as $i => $_): ?>
            <button type="button" data-bs-target="#conveniosLogoCarousel" data-bs-slide-to="<?= (int) $i ?>"<?= $i === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Convenios <?= (int) $i + 1 ?>"></button>
          <?php endforeach; ?>
        </div>
        <div class="carousel-inner">
          <?php foreach ($slides as $i => $chunk): ?>
            <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
              <div class="row g-3 justify-content-center align-items-center">
                <?php foreach ($chunk as $item): ?>
                  <div class="col-6 col-md-2">
                    <img class="convenio-carousel-logo" src="<?= $cms->e($item['logo_path'] ?? '') ?>" alt="<?= $cms->e('Convenio '.($item['name'] ?? '')) ?>" loading="lazy" width="320" height="320">
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if (count($slides) > 1): ?>
          <button class="carousel-control-prev hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#conveniosLogoCarousel" data-bs-slide="prev" aria-label="Anterior">
            <span class="hero-carousel-control-icon"><i class="bi bi-chevron-left"></i></span>
          </button>
          <button class="carousel-control-next hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#conveniosLogoCarousel" data-bs-slide="next" aria-label="Siguiente">
            <span class="hero-carousel-control-icon"><i class="bi bi-chevron-right"></i></span>
          </button>
        <?php endif; ?>
      </div>
    </div>
    <div class="text-center mt-3 reveal">
      <a href="convenios.php" class="btn btn-outline-custom">Ver todos los convenios</a>
    </div>
  </div>
</section>
