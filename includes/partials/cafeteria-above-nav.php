<?php
/** @var IchtusCms $cms */

require_once __DIR__.'/../cafeteria-gallery.php';

$cfg = ichtus_cafeteria_cfg_or_defaults($cms);
if (! ($cfg['is_active'] ?? true)) {
    return;
}

$title = (string) ($cfg['title'] ?? 'Coffee Break Ichtus');
$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$igUser = ichtus_cafeteria_instagram_username($instagram);
$logoSrc = ichtus_cafeteria_logo_src($cfg);
$hours = (string) $cms->setting('hours', 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00');
$address = (string) $cms->setting('address_aconcagua', 'Av. Aconcagua 291, 2° Piso, Local 6, Colina');
?>
<div class="cafeteria-top-strip" role="region" aria-label="Coffee Break Ichtus">
  <div class="container">
    <div class="cafeteria-top-strip-inner">
      <div class="cafeteria-top-strip-brand">
        <?php if ($logoSrc !== ''): ?>
          <img src="<?= $cms->e($logoSrc) ?>" alt="" class="cafeteria-top-strip-logo" width="48" height="48" loading="eager">
        <?php else: ?>
          <span class="cafeteria-top-strip-logo cafeteria-top-strip-logo--icon" aria-hidden="true"><i class="bi bi-cup-hot"></i></span>
        <?php endif; ?>
        <div class="cafeteria-top-strip-titles">
          <span class="cafeteria-top-strip-kicker">Cafetería en Clínica Ichtus</span>
          <strong class="cafeteria-top-strip-name"><?= $cms->e($title) ?></strong>
        </div>
      </div>
      <div class="cafeteria-top-strip-meta">
        <span class="cafeteria-top-strip-meta-item"><i class="bi bi-geo-alt" aria-hidden="true"></i> Aconcagua · <?= $cms->e($address) ?></span>
        <span class="cafeteria-top-strip-meta-item"><i class="bi bi-clock" aria-hidden="true"></i> <?= $cms->e($hours) ?></span>
        <a class="cafeteria-top-strip-meta-item cafeteria-top-strip-ig" href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer"><i class="bi bi-instagram" aria-hidden="true"></i> @<?= $cms->e($igUser) ?></a>
      </div>
    </div>
  </div>
</div>
