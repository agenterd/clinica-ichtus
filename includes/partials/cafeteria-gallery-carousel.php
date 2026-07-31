<?php
/** @var IchtusCms $cms */
/** @var list<array<string, mixed>> $galleryItems */

if ($galleryItems === []) {
    return;
}

$perSlide = 3;
$slides = array_chunk($galleryItems, $perSlide);
$carouselId = 'cafeteriaGalleryCarousel';
?>
<section class="py-4 cafeteria-gallery-section">
  <h2 class="section-title reveal">Galería Coffee Break</h2>
  <p class="text-center text-muted mb-4 reveal">Fotos de ambiente y atención en nuestra cafetería (Aconcagua).</p>
  <div class="convenios-carousel-wrap cafeteria-gallery-carousel-wrap reveal">
    <div id="<?= $cms->e($carouselId) ?>" class="carousel slide convenios-logo-carousel cafeteria-gallery-carousel" data-bs-ride="carousel" data-bs-interval="5500">
      <?php if (count($slides) > 1): ?>
        <div class="carousel-indicators convenios-logo-carousel-indicators">
          <?php foreach ($slides as $i => $_): ?>
            <button type="button" data-bs-target="#<?= $cms->e($carouselId) ?>" data-bs-slide-to="<?= (int) $i ?>"<?= $i === 0 ? ' class="active" aria-current="true"' : '' ?> aria-label="Galería <?= (int) $i + 1 ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="carousel-inner">
        <?php foreach ($slides as $i => $chunk): ?>
          <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
            <div class="row g-3 justify-content-center">
              <?php foreach ($chunk as $item):
                  $href = trim((string) ($item['link_url'] ?? ''));
                  $img = (string) ($item['image_path'] ?? '');
                  $cap = (string) ($item['caption'] ?? '');
                  ?>
                <div class="col-12 col-sm-6 col-lg-4">
                  <?php if ($href !== ''): ?>
                    <a href="<?= $cms->e($href) ?>" class="cafeteria-gallery-carousel-card" target="_blank" rel="noopener noreferrer">
                  <?php else: ?>
                    <figure class="cafeteria-gallery-carousel-card">
                  <?php endif; ?>
                    <img src="<?= $cms->e($img) ?>" alt="<?= $cms->e($cap !== '' ? $cap : 'Coffee Break Ichtus') ?>" loading="lazy" width="640" height="640">
                    <?php if ($cap !== ''): ?>
                      <span class="cafeteria-gallery-carousel-caption"><?= $cms->e($cap) ?></span>
                    <?php endif; ?>
                  <?php if ($href !== ''): ?>
                    </a>
                  <?php else: ?>
                    </figure>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (count($slides) > 1): ?>
        <button class="carousel-control-prev hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#<?= $cms->e($carouselId) ?>" data-bs-slide="prev" aria-label="Anterior">
          <span class="hero-carousel-control-icon"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next hero-carousel-control convenios-logo-carousel-control" type="button" data-bs-target="#<?= $cms->e($carouselId) ?>" data-bs-slide="next" aria-label="Siguiente">
          <span class="hero-carousel-control-icon"><i class="bi bi-chevron-right"></i></span>
        </button>
      <?php endif; ?>
    </div>
  </div>
</section>
