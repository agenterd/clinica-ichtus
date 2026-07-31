<?php
/** @var IchtusCms $cms */
$slides = $heroSlides ?? $cms->heroSlides('index');
if (! $slides) {
    $slides = [
        ['image_path' => 'assets/img/banner1.webp', 'alt' => 'Clínica Ichtus'],
        ['image_path' => 'assets/img/banner2.webp', 'alt' => 'Clínica Ichtus'],
        ['image_path' => 'assets/img/banner3.webp', 'alt' => 'Clínica Ichtus'],
    ];
}
?>
<section class="hero-section hero-section--banners">
  <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators">
      <?php foreach ($slides as $i => $slide): ?>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $i ?>" class="<?= $i === 0 ? 'active' : '' ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?> aria-label="Banner <?= $i + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
      <?php foreach ($slides as $i => $slide): ?>
        <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>">
          <img src="<?= $cms->e($slide['image_path']) ?>" alt="<?= $cms->e($slide['alt'] ?? 'Clínica Ichtus') ?>" width="1600" height="592" <?= $i === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev hero-carousel-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Anterior"><span class="hero-carousel-control-icon"><i class="bi bi-chevron-left"></i></span></button>
    <button class="carousel-control-next hero-carousel-control" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Siguiente"><span class="hero-carousel-control-icon"><i class="bi bi-chevron-right"></i></span></button>
  </div>
</section>
