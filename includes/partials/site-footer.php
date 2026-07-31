<?php
/** @var IchtusCms $cms */
$hours = $cms->setting('hours', '');
?>
<?php require __DIR__.'/cafeteria-footer-banner.php'; ?>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4"><h5>Contacto</h5><p><a href="mailto:<?= $cms->e($cms->setting('email', 'contacto@clinicaichtus.cl')) ?>"><?= $cms->e($cms->setting('email', 'contacto@clinicaichtus.cl')) ?></a></p><p class="mb-0"><strong>Horario</strong><br><?= $cms->e(str_replace(' · ', '<br>', $hours)) ?></p></div>
      <div class="col-md-4"><h5>Casa Matriz (Pasaje Doce)</h5><p><?= $cms->e($cms->setting('address_casa_matriz', '')) ?></p><p><a href="https://wa.me/<?= $cms->e($cms->setting('whatsapp_float', '56983749487')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_casa_matriz', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div>
      <div class="col-md-4"><h5>Sucursal Aconcagua</h5><p><?= $cms->e($cms->setting('address_aconcagua', '')) ?></p><p><a href="<?= $cms->e(ichtus_whatsapp_href((string) $cms->setting('phone_aconcagua', ''), '56934005411')) ?>" class="wa-link" target="_blank" rel="noopener">WhatsApp: <?= $cms->e($cms->setting('phone_aconcagua', '')) ?><img src="assets/img/whatsapp.svg" alt="" class="wa-icon" width="18" height="18"></a></p></div>
    </div>
    <div class="text-center mt-4">
      <a href="<?= $cms->e($cms->setting('facebook', '#')) ?>" target="_blank" rel="noopener" class="social-link"><i class="bi bi-facebook"></i></a>
      <a href="<?= $cms->e($cms->setting('instagram', '#')) ?>" target="_blank" rel="noopener" class="social-link"><i class="bi bi-instagram"></i></a>
      <a href="<?= $cms->e($cms->setting('youtube', 'https://www.youtube.com/@clinicaichtus')) ?>" target="_blank" rel="noopener" class="social-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
    </div>
    <div class="copyright">
      <p>&copy; Ichtus SpA desde 2022 - <?= date('Y') ?></p>
      <p class="copyright-credit">desarrollado por <a href="https://www.i-tech.cl/" target="_blank" rel="noopener">AGENCIA I-TECH</a></p>
    </div>
  </div>
</footer>
<a href="https://wa.me/<?= $cms->e($cms->setting('whatsapp_float', '56983749487')) ?>" class="whatsapp-float" target="_blank" rel="noopener" aria-label="WhatsApp"><img src="assets/img/whatsapp.svg" alt="WhatsApp"></a>
