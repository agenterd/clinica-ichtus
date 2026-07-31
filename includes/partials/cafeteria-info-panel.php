<?php
/** @var IchtusCms $cms */
/** @var array<string, mixed> $cfg */
/** @var string $logoSrc */

require_once __DIR__.'/../cafeteria-gallery.php';

$title = (string) ($cfg['title'] ?? 'Coffee Break Ichtus');
$instagram = (string) ($cfg['instagram_url'] ?? 'https://www.instagram.com/coffebreak.ichtus');
$hours = (string) $cms->setting('hours', 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00');
$address = (string) $cms->setting('address_aconcagua', 'Av. Aconcagua 291, 2° Piso, Local 6, Colina');
$logoSrc = $logoSrc ?? ichtus_cafeteria_logo_src($cfg);
$hoursShort = str_replace(' · ', ' · ', $hours);
?>
<aside class="cafeteria-info-panel cafeteria-info-panel--compact" aria-label="Información Coffee Break">
  <div class="cafeteria-info-panel-compact-head">
    <?php if ($logoSrc !== ''): ?>
      <img src="<?= $cms->e($logoSrc) ?>" alt="" class="cafeteria-info-panel-logo-sm" loading="lazy" width="72" height="72">
    <?php else: ?>
      <div class="cafeteria-info-panel-logo-sm cafeteria-info-panel-logo-sm--icon" aria-hidden="true"><i class="bi bi-cup-hot"></i></div>
    <?php endif; ?>
    <div class="cafeteria-info-panel-compact-titles">
      <p class="cafeteria-info-panel-compact-kicker">Cafetería en Clínica Ichtus</p>
      <h2 class="cafeteria-info-panel-compact-name"><?= $cms->e($title) ?></h2>
    </div>
  </div>
  <ul class="cafeteria-info-panel-compact-list">
    <li class="cafeteria-info-panel-compact-item">
      <span class="cafeteria-info-panel-compact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
      <div>
        <strong>Sucursal Aconcagua</strong>
        <span><?= $cms->e($address) ?></span>
      </div>
    </li>
    <li class="cafeteria-info-panel-compact-item">
      <span class="cafeteria-info-panel-compact-icon" aria-hidden="true"><i class="bi bi-clock"></i></span>
      <div>
        <strong>Horario clínica</strong>
        <span><?= $cms->e($hoursShort) ?></span>
      </div>
    </li>
    <li class="cafeteria-info-panel-compact-item mb-0">
      <span class="cafeteria-info-panel-compact-icon" aria-hidden="true"><i class="bi bi-instagram"></i></span>
      <div>
        <strong>Instagram</strong>
        <a href="<?= $cms->e($instagram) ?>" target="_blank" rel="noopener noreferrer">@coffebreak.ichtus</a>
      </div>
    </li>
  </ul>
</aside>
