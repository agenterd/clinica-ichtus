<?php

declare(strict_types=1);

require __DIR__.'/includes/public-page.php';

renderPublicPage([
    'script' => 'nuestra-clinica.php',
    'slug' => 'nuestra-clinica',
    'legacyHtml' => 'nuestra-clinica.html',
    'bodyClass' => 'page-nuestra-clinica',
    'title' => 'Nuestra Clínica | Clínica Ichtus Colina',
    'description' => 'Conoce Clínica Ichtus: misión, visión y equipo en Colina.',
    'legacySectionReplacements' => [
        'profesionales' => 'professionals-section-nuestra-clinica.php',
    ],
]);
