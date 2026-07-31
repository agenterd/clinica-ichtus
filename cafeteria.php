<?php

declare(strict_types=1);

require __DIR__.'/includes/public-page.php';

renderPublicPage([
    'script' => 'cafeteria.php',
    'slug' => 'cafeteria',
    'legacyHtml' => 'cafeteria.html',
    'bodyClass' => 'page-cafeteria',
    'title' => 'Coffee Break Ichtus | Cafetería en Colina',
    'description' => 'Cafetería Coffee Break en Clínica Ichtus, sucursal Aconcagua. Café, ambiente acogedor e Instagram @coffebreak.ichtus.',
    'legacyInjections' => [
        'cafeteria-main' => 'cafeteria-main.php',
    ],
]);
