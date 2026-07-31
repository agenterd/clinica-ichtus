<?php

declare(strict_types=1);

require __DIR__.'/includes/public-page.php';

renderPublicPage([
    'script' => 'testimonios.php',
    'slug' => 'testimonios',
    'legacyHtml' => 'testimonios.html',
    'legacySectionReplacements' => [
        'testimonios-carrusel' => 'testimonials-section-testimonios.php',
    ],
]);
