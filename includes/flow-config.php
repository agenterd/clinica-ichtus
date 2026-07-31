<?php
/**
 * Flow.cl — Clínica Ichtus.
 * apiKey: https://www.flow.cl/app/web/misDatos.php
 */
declare(strict_types=1);

return [
    'apiKey' => '553BBF6D-1609-4666-8E10-2EL4D4467C36',
    'secretKey' => '6eb74e4e3cd1bd0740b3e3ca31ca0d9bd0eecebd',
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
