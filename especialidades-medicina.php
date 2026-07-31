<?php

declare(strict_types=1);

require __DIR__.'/includes/public-page.php';

renderPublicPage([
    'script' => 'especialidades-medicina.php',
    'slug' => 'especialidades-medicina',
    'legacyHtml' => 'especialidades-medicina.html',
    'specialtyArea' => 'medicina',
    'legacyInjections' => [
        'specialty-subnav-extra' => 'specialty-subnav-extra.php',
        'specialty-dynamic-content' => 'specialty-dynamic-content.php',
    ],
]);
