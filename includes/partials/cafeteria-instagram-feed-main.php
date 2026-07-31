<?php
/** @var IchtusCms $cms */
/** @var array<string, mixed> $cfg */

require_once __DIR__.'/../cafeteria-gallery.php';

$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$profileEmbed = ichtus_cafeteria_instagram_profile_embed_url($instagram);
$customEmbed = trim((string) ($cfg['instagram_feed_embed_html'] ?? ''));
?>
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
        title="Feed de Instagram @<?= $cms->e(ichtus_cafeteria_instagram_username($instagram)) ?>"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowtransparency="true"
        scrolling="no"
      ></iframe>
    </div>
    <p class="cafeteria-instagram-feed-note text-muted small mt-2 mb-0">
      Publicaciones de
      <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer">@coffebreak.ichtus</a>
      en Instagram.
    </p>
  <?php endif; ?>
</div>
