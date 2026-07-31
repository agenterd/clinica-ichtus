<?php
/** @var IchtusCms $cms */

require_once __DIR__.'/../topbar-coffee.php';

$hours = $cms->setting('hours', 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00');
$coffee = ichtus_topbar_coffee_data($cms);
?>
<!-- top-bar-unified-v20260770 -->
<div class="top-bar top-bar--unified">
  <div class="container">
    <div class="row align-items-center g-2 g-lg-3 top-bar-unified-row">
      <div class="col-12 col-md-auto d-none d-lg-block text-center text-md-start top-bar-unified-logo">
        <a href="index.php"><img src="assets/img/logo/logo.png" alt="<?= $cms->e($cms->setting('site_name', 'Clínica Ichtus')) ?>" class="logo-img"></a>
      </div>
      <div class="col-12 col-md-4 col-lg-2 top-bar-unified-clinic top-bar-unified-hours">
        <div class="info-item"><i class="bi bi-clock"></i><div><strong>Horario</strong><?= str_replace(' · ', '<br>', $cms->e($hours)) ?></div></div>
      </div>
      <div class="col-12 col-md-4 col-lg-3 top-bar-unified-clinic">
        <div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>Casa Matriz (Pasaje Doce)</strong><?= $cms->e($cms->setting('address_casa_matriz', '')) ?><br>
          <a href="https://wa.me/<?= $cms->e($cms->setting('whatsapp_float', '56983749487')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_casa_matriz', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>
        </div></div>
      </div>
      <div class="col-12 col-md-4 col-lg-3 top-bar-unified-clinic">
        <div class="info-item"><i class="bi bi-geo-alt"></i><div><strong>Sucursal Aconcagua</strong><?= $cms->e($cms->setting('address_aconcagua', '')) ?><br>
          <a href="<?= $cms->e(ichtus_whatsapp_href((string) $cms->setting('phone_aconcagua', ''), '56934005411')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_aconcagua', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a>
        </div></div>
      </div>
      <?php if ($coffee['show']): ?>
      <div class="col-12 col-lg-auto ms-lg-auto top-bar-coffee-corner-wrap">
        <div class="top-bar-coffee-corner">
          <div class="top-bar-coffee-logo-stack">
            <a href="cafeteria.php" class="top-bar-coffee-logo-link" title="<?= $cms->e($coffee['title']) ?>">
              <?php if ($coffee['logo'] !== ''): ?>
                <img src="<?= $cms->e($coffee['logo']) ?>" alt="" class="top-bar-coffee-logo-sm" width="56" height="56" loading="lazy">
              <?php else: ?>
                <span class="top-bar-coffee-logo-sm top-bar-coffee-logo-sm--icon" aria-hidden="true"><i class="bi bi-cup-hot"></i></span>
              <?php endif; ?>
            </a>
            <a href="<?= $cms->e($coffee['instagram']) ?>" class="top-bar-coffee-ig-under" target="_blank" rel="noopener noreferrer">
              <i class="bi bi-instagram" aria-hidden="true"></i> @<?= $cms->e($coffee['ig_user']) ?>
            </a>
          </div>
          <a href="cafeteria.php" class="top-bar-coffee-corner-text">
            <span class="top-bar-coffee-kicker"><?= $cms->e($coffee['kicker']) ?></span>
            <strong class="top-bar-coffee-name"><?= $cms->e($coffee['title']) ?></strong>
          </a>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
