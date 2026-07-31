<?php
/** @var IchtusCms $cms */
$email = $cms->setting('email', 'contacto@clinicaichtus.cl');
?>
<section class="py-5 bg-white home-contact-section">
  <div class="container py-2">
    <div class="row g-4 align-items-center">
      <div class="col-lg-6 reveal">
        <div class="contact-mailto-panel contact-mailto-panel--home">
          <div class="contact-mailto-icon" aria-hidden="true"><i class="bi bi-envelope-heart"></i></div>
          <h2 class="section-title-left h3 mb-3">Escríbenos directamente</h2>
          <p class="lead text-muted">Para consultas, coordinación de horas o información general, envíanos un correo y te responderemos a la brevedad.</p>
          <div class="contact-mailto-actions">
            <a href="mailto:<?= $cms->e($email) ?>" class="btn btn-primary-custom contact-mailto-btn">
              <i class="bi bi-envelope"></i> <?= $cms->e($email) ?>
            </a>
          </div>
          <p class="contact-mailto-note">Se abrirá tu aplicación de correo con nuestro email listo para escribir.</p>
        </div>
      </div>
      <div class="col-lg-6 reveal reveal-delay-1">
        <img src="assets/img/contact-form-care.webp" alt="Atención al paciente Clínica Ichtus" class="img-fluid rounded shadow-sm" loading="lazy" width="800" height="600">
      </div>
    </div>
  </div>
</section>
