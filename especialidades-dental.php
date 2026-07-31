<?php

declare(strict_types=1);

require __DIR__.'/includes/public-page.php';

renderPublicPage([
    'script' => 'especialidades-dental.php',
    'slug' => 'especialidades-dental',
    'legacyHtml' => 'especialidades-dental.html',
    'specialtyArea' => 'dental',
    'legacyInjections' => [
        'specialty-subnav-extra' => 'specialty-subnav-extra.php',
        'specialty-dynamic-content' => 'specialty-dynamic-content.php',
    ],
]);
