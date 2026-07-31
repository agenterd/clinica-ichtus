<?php
/**
 * Flow.cl — Clínica Ichtus.
 * Obtén tu apiKey en: https://www.flow.cl/app/web/misDatos.php
 */
declare(strict_types=1);

return [
    'apiKey' => 'PENDIENTE_API_KEY',
    'secretKey' => 'PENDIENTE_SECRET_KEY',
    'sandbox' => false,
    'site_url' => 'https://clinicaichtus.cl',
    'currency' => 'CLP',
    'plans' => [
        'ortodonciaMora' => [
            'label' => 'Ortodoncia — Dr. Jose Mora Arce',
            'subject' => 'Ortodoncia Dr. Mora — cuota inicial Clínica Ichtus',
            'amount' => 125000,
        ],
        'ortodonciaAndrei' => [
            'label' => 'Ortodoncia — Dr. Andrei Morgado Ibar',
            'subject' => 'Ortodoncia Dr. Andrei — cuota inicial Clínica Ichtus',
            'amount' => 125000,
        ],
        'limpiezaNitroso' => [
            'label' => 'Limpieza + Óxido Nitroso',
            'subject' => 'Limpieza dental + Óxido Nitroso — Clínica Ichtus',
            'amount' => 70000,
        ],
        'blanqueamiento' => [
            'label' => 'Blanqueamiento Dental',
            'subject' => 'Blanqueamiento dental — Clínica Ichtus',
            'amount' => 125000,
        ],
    ],
];
