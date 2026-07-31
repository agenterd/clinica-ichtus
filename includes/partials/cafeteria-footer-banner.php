<?php
/** @var IchtusCms $cms */
$cfg = $cms->cafeteriaSettings();
if (! $cfg || ! ($cfg['footer_banner_enabled'] ?? false)) {
    return;
}

require_once __DIR__.'/../cafeteria-gallery.php';

$title = (string) ($cfg['footer_banner_title'] ?? '');
$text = (string) ($cfg['footer_banner_text'] ?? '');
$btnLabel = (string) ($cfg['footer_banner_button_label'] ?? 'Conocer la cafetería');
$btnUrl = (string) ($cfg['footer_banner_button_url'] ?? 'cafeteria.php');
$logoSrc = ichtus_cafeteria_logo_src($cfg);
if ($title === '' && $text === '') {
    return;
}
?>
<section class="cafeteria-footer-banner reveal" aria-label="Invitación Coffee Break">
  <div class="container">
    <div class="cafeteria-footer-banner-inner">
      <?php if ($logoSrc !== ''): ?>
        <img src="<?= $cms->e($logoSrc) ?>" alt="" class="cafeteria-footer-banner-logo" loading="lazy" width="120" height="120">
      <?php else: ?>
        <div class="cafeteria-footer-banner-logo cafeteria-footer-banner-logo--icon" aria-hidden="true"><i class="bi bi-cup-hot"></i></div>
      <?php endif; ?>
      <div class="cafeteria-footer-banner-text">
        <?php if ($title !== ''): ?><h2><?= $cms->e($title) ?></h2><?php endif; ?>
        <?php if ($text !== ''): ?><p><?= $cms->e($text) ?></p><?php endif; ?>
      </div>
      <a href="<?= $cms->e($btnUrl) ?>" class="btn btn-primary-custom cafeteria-footer-banner-btn"><?= $cms->e($btnLabel) ?></a>
    </div>
  </div>
</section>
