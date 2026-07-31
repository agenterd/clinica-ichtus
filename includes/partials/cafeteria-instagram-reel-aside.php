<?php
/** @var IchtusCms $cms */
/** @var array<string, mixed> $cfg */

require_once __DIR__.'/../cafeteria-gallery.php';

$featuredClean = ichtus_cafeteria_featured_post_url_clean($cfg);
$reelImg = ichtus_cafeteria_reel_image_path();
$reelOk = is_file(ichtus_cafeteria_image_abs($reelImg));
?>
<aside class="cafeteria-reel-column" aria-label="Reel Coffee Break">
  <div class="cafeteria-instagram-panel cafeteria-instagram-panel--featured cafeteria-instagram-panel--reel-top">
    <div class="cafeteria-instagram-panel-head">
      <h2 class="h5 mb-0"><i class="bi bi-play-btn"></i> Reel — ¿Cómo llegar?</h2>
      <a href="<?= $cms->e($featuredClean) ?>" target="_blank" rel="noopener noreferrer" class="cafeteria-instagram-panel-link">Ver en Instagram</a>
    </div>
    <?php if ($reelOk): ?>
      <a class="cafeteria-featured-reel-link cafeteria-featured-reel-link--compact" href="<?= $cms->e($featuredClean) ?>" target="_blank" rel="noopener noreferrer">
        <img src="<?= $cms->e($reelImg) ?>" alt="¿Cómo llegar a nuestra cafetería? Aconcagua #291" class="cafeteria-featured-reel-thumb" loading="lazy" width="640" height="1137">
        <span class="cafeteria-featured-reel-play"><i class="bi bi-play-fill"></i> Reproducir reel</span>
      </a>
    <?php endif; ?>
    <div class="cafeteria-instagram-embed-wrap mt-3" data-cafeteria-reel-embed>
      <blockquote
        class="instagram-media"
        data-instgrm-permalink="<?= $cms->e($featuredClean) ?>/?utm_source=ig_embed&amp;utm_campaign=loading"
        data-instgrm-version="14"
        style="background:#FFF; border:0; margin:0; max-width:100%; min-width:0; width:100%;"
      ></blockquote>
    </div>
  </div>
</aside>
