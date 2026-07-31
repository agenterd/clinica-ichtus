<?php
/** @var IchtusCms $cms */
$grouped = $cms->professionalsGroupedOrdered();
?>
<section id="profesionales" class="py-5 bg-light">
  <div class="container py-4">
    <h2 class="section-title reveal">Nuestros Profesionales</h2>
    <p class="text-center text-muted mb-4 reveal">Equipo clínico y administrativo de Clínica Ichtus — datos según nómina oficial.</p>
    <?php if ($grouped === []): ?>
      <p class="text-center text-muted">Estamos actualizando el listado de profesionales.</p>
    <?php else: ?>
      <?php require __DIR__.'/professionals-cards.php'; ?>
    <?php endif; ?>
  </div>
</section>
