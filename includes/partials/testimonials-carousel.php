<?php
/** @var IchtusCms $cms */
require_once __DIR__.'/../testimonial-photo.php';

$testimonials = ! empty($homeFeaturedOnly)
    ? $cms->testimonialsFeatured()
    : $cms->testimonials();
$testimonials = array_slice($testimonials, 0, ! empty($homeFeaturedOnly) ? 5 : 9999);
if ($testimonials === []) {
    return;
}
$siteRoot = dirname(__DIR__, 2);
$pageClass = ! empty($isPageVariant) ? ' testimonial-section--page' : '';
?>
<section id="testimonios-carrusel" class="testimonial-section<?= $pageClass ?>">
  <div class="testimonial-photo-strip" aria-hidden="true">
    <?php foreach ($testimonials as $i => $t):
        $photo = ichtus_resolve_testimonial_photo($t['photo_path'] ?? null, $t['slug'] ?? null, $siteRoot);
        if ($photo['src'] === null) {
            continue;
        }
        ?>
      <img src="<?= $cms->e($photo['src']) ?>" alt="" class="testimonial-strip-img<?= $i === 0 ? ' is-active' : '' ?>" data-slide="<?= (int) $i ?>">
    <?php endforeach; ?>
  </div>
  <div class="testimonial-overlay"></div>
  <div class="container testimonial-content-wrap reveal">
    <div id="testimonialCarousel" class="carousel slide testimonial-carousel" data-bs-ride="carousel" data-bs-interval="7000">
      <div class="carousel-inner">
        <?php foreach ($testimonials as $i => $t):
            $photo = ichtus_resolve_testimonial_photo($t['photo_path'] ?? null, $t['slug'] ?? null, $siteRoot);
            $stars = max(1, min(5, (int) ($t['stars'] ?? 5)));
            ?>
          <div class="carousel-item<?= $i === 0 ? ' active' : '' ?>" data-slide="<?= (int) $i ?>">
            <?php if ($photo['src'] !== null): ?>
              <div class="testimonial-avatar">
                <img src="<?= $cms->e($photo['src']) ?>" alt="<?= $cms->e($t['author']).', paciente' ?>">
              </div>
            <?php endif; ?>
            <div class="quote-icon">&ldquo;</div>
            <blockquote><?= $cms->e($t['quote']) ?></blockquote>
            <div class="testimonial-stars" aria-label="<?= $stars ?> estrellas">
              <?php for ($s = 0; $s < $stars; $s++): ?>
                <i class="bi bi-star-fill"></i>
              <?php endfor; ?>
            </div>
            <p class="author"><?= $cms->e($t['author']) ?></p>
            <?php if (! empty($t['role'])): ?>
              <p class="testimonial-role"><?= $cms->e($t['role']) ?></p>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (count($testimonials) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
      <?php endif; ?>
    </div>
  </div>
</section>
