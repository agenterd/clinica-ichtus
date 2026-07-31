<?php
/** @var IchtusCms $cms */
/** @var array<string, mixed> $cfg */
/** @var list<array<string, mixed>> $reels */

$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$featured = (string) ($cfg['featured_instagram_url'] ?? '');
$featured = $featured !== '' ? $featured : 'https://www.instagram.com/reel/C85KpuSh-25/';
$featuredClean = preg_replace('#\?.*$#', '', $featured) ?? $featured;

$reelsList = $reels;
$hasFeaturedInList = false;
foreach ($reelsList as $r) {
    if (($r['link_url'] ?? '') === $featured || str_contains((string) ($r['link_url'] ?? ''), 'C85KpuSh-25')) {
        $hasFeaturedInList = true;
        break;
    }
}
if (! $hasFeaturedInList) {
    array_unshift($reelsList, [
        'image_path' => 'assets/img/cafeteria/instagram-reel-como-llegar.jpg',
        'caption' => '¿Cómo llegar? Te esperamos en Aconcagua #291',
        'link_url' => $featuredClean,
    ]);
}

$thumbFeatured = 'assets/img/cafeteria/instagram-reel-como-llegar.jpg';
$featAbs = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $thumbFeatured);
if (! is_file($featAbs)) {
    $thumbFeatured = (string) ($reelsList[0]['image_path'] ?? '');
}
?>
<section class="cafeteria-instagram-section py-4">
  <div class="row g-4 align-items-start">
    <div class="col-lg-7 order-lg-1 order-2">
      <h2 class="section-title-left h4 mb-3">Reels y publicaciones</h2>
      <div class="cafeteria-reels-grid" id="cafeteriaReelsGrid">
        <?php foreach ($reelsList as $reel):
            $href = trim((string) ($reel['link_url'] ?? ''));
            if ($href === '') {
                $href = $instagram;
            }
            $img = (string) ($reel['image_path'] ?? '');
            $cap = (string) ($reel['caption'] ?? 'Ver en Instagram');
            ?>
          <a class="cafeteria-reel-card specialty-youtube-card" href="<?= $cms->e($href) ?>" target="_blank" rel="noopener noreferrer">
            <div class="specialty-youtube-card-thumb cafeteria-reel-card-thumb">
              <img src="<?= $cms->e($img) ?>" alt="<?= $cms->e($cap) ?>" loading="lazy" decoding="async" width="480" height="640">
              <span class="specialty-youtube-card-play" aria-hidden="true"><i class="bi bi-instagram"></i></span>
            </div>
            <div class="specialty-youtube-card-body">
              <span class="specialty-youtube-card-topic">Instagram</span>
              <span class="specialty-youtube-card-title"><?= $cms->e($cap) ?></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
      <p class="text-muted small mt-3 mb-0">Síguenos para ver novedades, reels y promociones de la cafetería.</p>
    </div>
    <div class="col-lg-5 order-lg-2 order-1">
      <div class="cafeteria-instagram-panel cafeteria-instagram-panel--featured">
        <div class="cafeteria-instagram-panel-head">
          <h3><i class="bi bi-play-btn"></i> Reel destacado</h3>
          <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer" class="cafeteria-instagram-panel-link">Ver perfil</a>
        </div>
        <a class="cafeteria-featured-reel-link" href="<?= $cms->e($featuredClean) ?>" target="_blank" rel="noopener noreferrer">
          <img src="<?= $cms->e($thumbFeatured) ?>" alt="Reel Coffee Break Ichtus en Instagram" class="cafeteria-featured-reel-thumb" loading="lazy" width="640" height="1137">
          <span class="cafeteria-featured-reel-play"><i class="bi bi-play-fill"></i> Ver reel en Instagram</span>
        </a>
        <div class="cafeteria-instagram-embed-wrap mt-3" data-cafeteria-embed>
          <blockquote class="instagram-media" data-instgrm-permalink="<?= $cms->e($featuredClean) ?>/?utm_source=ig_embed&amp;utm_campaign=loading" data-instgrm-version="14"></blockquote>
        </div>
      </div>
    </div>
  </div>
</section>
