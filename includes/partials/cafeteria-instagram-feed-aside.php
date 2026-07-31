<?php
/** @var IchtusCms $cms */
/** @var array<string, mixed> $cfg */

require_once __DIR__.'/../cafeteria-gallery.php';

$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$featuredClean = ichtus_cafeteria_featured_post_url_clean($cfg);
$profileEmbed = ichtus_cafeteria_instagram_profile_embed_url($instagram);
$customEmbed = trim((string) ($cfg['instagram_feed_embed_html'] ?? ''));

$reelImg = ichtus_cafeteria_reel_image_path();
$reelOk = is_file(ichtus_cafeteria_image_abs($reelImg));
?>
<aside class="cafeteria-side-stack cafeteria-instagram-stack" aria-label="Instagram Coffee Break">
  <div class="cafeteria-instagram-panel cafeteria-instagram-panel--feed">
    <div class="cafeteria-instagram-panel-head">
      <h3><i class="bi bi-instagram"></i> En Instagram</h3>
      <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer" class="cafeteria-instagram-panel-link">Ver perfil</a>
    </div>
    <?php if ($customEmbed !== ''): ?>
      <div class="cafeteria-instagram-widget-wrap">
        <?= $customEmbed ?>
      </div>
    <?php else: ?>
      <div class="cafeteria-instagram-profile-embed-wrap">
        <iframe
          src="<?= $cms->e($profileEmbed) ?>"
          class="cafeteria-instagram-profile-iframe"
          title="Feed de Instagram @<?= $cms->e(ichtus_cafeteria_instagram_username($instagram)) ?>"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowtransparency="true"
          scrolling="no"
        ></iframe>
      </div>
      <p class="cafeteria-instagram-feed-note text-muted small mt-2 mb-0">
        Feed oficial embebido de Instagram. Si no carga, abre
        <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer">@coffebreak.ichtus</a>.
      </p>
    <?php endif; ?>
  </div>

  <div class="cafeteria-instagram-panel cafeteria-instagram-panel--featured">
    <div class="cafeteria-instagram-panel-head">
      <h3><i class="bi bi-play-btn"></i> Reel — ¿Cómo llegar?</h3>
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
