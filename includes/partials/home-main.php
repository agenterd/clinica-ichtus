<?php
/** @var IchtusCms $cms */
$welcomeTitle = 'Bienvenidos a Clínica Ichtus';
$welcomeBody = 'Atención dental y médica de excelencia en Colina. Cuidamos de ti y tu familia con profesionalismo, calidez y un equipo clínico comprometido.';

if (isset($page) && is_array($page) && isset($page['id'])) {
    foreach ($cms->pageSections((int) $page['id']) as $section) {
        if (($section['section_key'] ?? '') === 'welcome') {
            $welcomeTitle = ichtus_fix_mojibake((string) ($section['title'] ?? $welcomeTitle));
            $welcomeBody = ichtus_fix_mojibake((string) ($section['content']['body'] ?? $welcomeBody));
            break;
        }
    }
}

$homeYoutubeVideos = $cms->homeYoutubeVideos();
$hasHomeYoutube = $homeYoutubeVideos !== [];
$welcomeColClass = $hasHomeYoutube ? 'col-lg-6' : 'col-lg-8 mx-auto';
?>
<section class="py-5 about-section home-welcome-section">
  <div class="container py-4">
    <div class="row g-4 align-items-start home-welcome-row">
      <div class="<?= $welcomeColClass ?> home-welcome-left">
        <div class="reveal">
          <img src="assets/img/page-nuestra-clinica.webp" alt="Instalaciones de Clínica Ichtus en Colina" class="about-img rounded shadow-sm" loading="lazy" width="1920" height="1280">
        </div>
        <div class="about-text reveal reveal-delay-1 home-welcome-copy">
          <h3><?= $cms->e($welcomeTitle) ?></h3>
          <p><?= $cms->e($welcomeBody) ?></p>
          <div class="about-actions">
            <a href="nuestra-clinica.php" class="btn btn-primary-custom me-2 mb-2">Conocer más</a>
            <a href="planes.php" class="btn btn-outline-custom mb-2">Ver promociones</a>
          </div>
        </div>
      </div>
      <?php if ($hasHomeYoutube): ?>
      <div class="col-lg-6 home-welcome-youtube">
        <?php require __DIR__.'/home-youtube-panel.php'; ?>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require __DIR__.'/specialty-areas-hub.php'; ?>

<?php require __DIR__.'/convenios-carousel.php'; ?>

<?php require __DIR__.'/home-contact-mailto.php'; ?>

<?php
$homeFeaturedOnly = true;
require __DIR__.'/testimonials-carousel.php';
?>

<?php require __DIR__.'/home-map.php'; ?>
