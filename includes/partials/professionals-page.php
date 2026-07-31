<?php
/** @var IchtusCms $cms */
$grouped = $cms->professionalsGroupedOrdered();
?>
<header class="page-hero page-hero--profesionales reveal">
  <h1><span class="page-title-green">NUESTROS</span> PROFESIONALES</h1>
  <p>Especialistas en salud dental y médica que te acompañan con experiencia y calidez.</p>
</header>

<section id="profesionales" class="py-5 bg-light">
  <div class="container py-4">
    <h2 class="section-title reveal">Equipo Ichtus</h2>
    <p class="text-center text-muted mb-4 reveal">Profesionales clínicos y administrativos según nómina oficial de la clínica.</p>

    <?php if ($grouped === []): ?>
      <p class="text-center text-muted">Estamos actualizando el listado de profesionales.</p>
    <?php else: ?>
      <?php require __DIR__.'/professionals-cards.php'; ?>
    <?php endif; ?>
  </div>
</section>

<section class="cta-banner reveal">
  <div class="container">
    <h2>¿Listo para agendar tu consulta?</h2>
    <p class="lead mb-0">Contáctanos o revisa nuestros planes con precios especiales.</p>
    <div class="cta-banner-actions">
      <a href="contacto.php" class="btn btn-light">Contactar</a>
      <a href="planes.php" class="btn btn-outline-light">Ver Planes</a>
    </div>
  </div>
</section>
