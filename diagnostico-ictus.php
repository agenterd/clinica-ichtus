<?php
header('Content-Type: text/plain; charset=utf-8');
echo "=== Diagnostico ClÃ­nica Ichtus (PRODUCCION) ===\n\n";
echo 'PHP: '.PHP_VERSION."\n";
echo 'Carpeta: '.__DIR__."\n\n";
foreach ([
    'index.php' => 'Home',
    'includes/cms-config.php' => 'BD sitio publico',
    'plataforma-ictus/.env' => 'Laravel',
    'plataforma-ictus/vendor/autoload.php' => 'Composer vendor',
    '.htaccess' => 'Apache',
] as $path => $label) {
    echo (is_file(__DIR__.'/'.$path) ? '[OK] ' : '[FALTA] ').$path.' â€” '.$label."\n";
}
