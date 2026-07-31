<?php
/** @var IchtusCms $cms */
$mapEmbed = $cms->setting('map_embed_casa_matriz', '');
if ($mapEmbed === '') {
    return;
}
?>
<section class="home-map-section reveal" aria-label="Ubicación Casa Matriz">
  <iframe
    class="map-embed map-embed--home map-embed--la-copa"
    loading="lazy"
    referrerpolicy="no-referrer-when-downgrade"
    title="Mapa Casa Matriz (Pasaje Doce) — Clínica Ichtus Colina"
    src="<?= $cms->e($mapEmbed) ?>"
  ></iframe>
</section>
