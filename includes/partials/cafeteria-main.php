<?php
/** @var IchtusCms $cms */

require_once __DIR__.'/../cafeteria-gallery.php';

$cfg = ichtus_cafeteria_cfg_or_defaults($cms);
if (! ($cfg['is_active'] ?? true)) {
    echo '<main class="container py-5"><p class="text-muted">Cafetería no disponible.</p></main>';

    return;
}

$title = (string) ($cfg['title'] ?? 'Coffee Break Ichtus');
$intro = (string) ($cfg['intro'] ?? '');
$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$igUser = ichtus_cafeteria_instagram_username($instagram);
$profileEmbed = ichtus_cafeteria_instagram_profile_embed_url($instagram);
$customEmbed = trim((string) ($cfg['instagram_feed_embed_html'] ?? ''));
$featuredClean = ichtus_cafeteria_featured_post_url_clean($cfg);
$reelImg = ichtus_cafeteria_reel_image_path();
$reelOk = is_file(ichtus_cafeteria_image_abs($reelImg));
?>
<!-- cafeteria-layout-v20260761 -->
<main class="cafeteria-page-main">
      <section class="cafeteria-hero-band py-4 border-bottom">
        <div class="container">
          <nav class="specialty-breadcrumb reveal mb-3" aria-label="Breadcrumb">
            <a href="index.php">Inicio</a> <span>/</span>
            <span>Cafetería</span>
          </nav>
          <div class="cafeteria-intro cafeteria-intro--hero reveal">
            <h1 class="section-title-left mb-2"><?= $cms->e($title) ?></h1>
            <?php if ($intro !== ''): ?><p class="cafeteria-lead mb-0"><?= $cms->e($intro) ?></p><?php endif; ?>
          </div>
        </div>
      </section>

      <section class="py-4 py-lg-5 cafeteria-page-section cafeteria-page-section--body">
        <div class="container py-2">
          <div class="row g-4 align-items-start cafeteria-content-row cafeteria-content-row--feed-reel">
            <div class="col-lg-5 order-lg-2 order-1">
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
            </div>
            <div class="col-lg-7 order-lg-1 order-2">
              <div class="cafeteria-instagram-panel cafeteria-instagram-panel--feed cafeteria-instagram-panel--main">
                <div class="cafeteria-instagram-panel-head">
                  <h2 class="h4 mb-0"><i class="bi bi-instagram"></i> En Instagram</h2>
                  <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer" class="cafeteria-instagram-panel-link">Ver perfil</a>
                </div>
                <?php if ($customEmbed !== ''): ?>
                  <div class="cafeteria-instagram-widget-wrap">
                    <?= $customEmbed ?>
                  </div>
                <?php else: ?>
                  <div class="cafeteria-instagram-profile-embed-wrap cafeteria-instagram-profile-embed-wrap--main">
                    <iframe
                      src="<?= $cms->e($profileEmbed) ?>"
                      class="cafeteria-instagram-profile-iframe cafeteria-instagram-profile-iframe--main"
                      title="Feed de Instagram @<?= $cms->e($igUser) ?>"
                      loading="lazy"
                      referrerpolicy="no-referrer-when-downgrade"
                      allowtransparency="true"
                      scrolling="no"
                    ></iframe>
                  </div>
                  <p class="cafeteria-instagram-feed-note text-muted small mt-2 mb-0">
                    Publicaciones de
                    <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer">@<?= $cms->e($igUser) ?></a>
                    en Instagram.
                  </p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </section>
</main>
<script async src="https://www.instagram.com/embed.js"></script>
<!-- cafeteria-render-complete -->
