<?php
/** @var IchtusCms $cms */
$hours = $cms->setting('hours', 'Lunes a Viernes 08:30 - 20:30 · Sábado 09:00 - 18:00');
?>
<aside class="branch-info-panel" aria-label="Información de sucursales">
  <h3 class="branch-info-panel-title"><i class="bi bi-building"></i> Sucursales</h3>
  <div class="branch-info-panel-block">
    <h4><i class="bi bi-clock"></i> Horario</h4>
    <p><?= str_replace(' · ', '<br>', $cms->e($hours)) ?></p>
  </div>
  <div class="branch-info-panel-block">
    <h4><i class="bi bi-geo-alt"></i> Casa Matriz (Pasaje Doce)</h4>
    <p><?= $cms->e($cms->setting('address_casa_matriz', '')) ?></p>
    <p class="mb-0"><a href="https://wa.me/<?= $cms->e($cms->setting('whatsapp_float', '56983749487')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_casa_matriz', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p>
  </div>
  <div class="branch-info-panel-block">
    <h4><i class="bi bi-geo-alt"></i> Sucursal Aconcagua</h4>
    <p><?= $cms->e($cms->setting('address_aconcagua', '')) ?></p>
    <p class="mb-0"><a href="<?= $cms->e(ichtus_whatsapp_href((string) $cms->setting('phone_aconcagua', ''), '56934005411')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_aconcagua', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p>
  </div>
</aside>
