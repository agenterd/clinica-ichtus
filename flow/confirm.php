<?php
declare(strict_types=1);

require __DIR__ . '/../includes/flow-client.php';
require __DIR__ . '/../includes/venta-store.php';

$token = trim((string) ($_POST['token'] ?? ''));

if ($token === '') {
    http_response_code(400);
    exit('Token requerido');
}

try {
    $status = flowGetPaymentStatus($token);
    ichtus_venta_update_from_flow_status($status);
    $logLine = date('c') . ' Flow confirm token=' . $token . ' status=' . json_encode($status, JSON_UNESCAPED_UNICODE) . PHP_EOL;
    $logFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'ichtus_flow_payments.log';
    file_put_contents($logFile, $logLine, FILE_APPEND | LOCK_EX);
} catch (Throwable $e) {
    error_log('Flow confirm: ' . $e->getMessage());
    http_response_code(500);
    exit('Error');
}

echo 'OK';
