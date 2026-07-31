<?php
declare(strict_types=1);

require __DIR__ . '/php-compat.php';

function flowLoadConfig(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }

    $path = __DIR__ . '/flow-config.php';
    if (!is_readable($path)) {
        $path = __DIR__ . '/flow-config.example.php';
    }
    if (!is_readable($path)) {
        throw new RuntimeException('Configuración Flow no disponible.');
    }

    /** @var array<string, mixed> $loaded */
    $loaded = require $path;
    $config = $loaded;

    return $config;
}

function flowSiteBaseUrl(): string
{
    $config = flowLoadConfig();
    $configured = trim((string) ($config['site_url'] ?? ''));
    if ($configured !== '') {
        return rtrim($configured, '/');
    }

    return 'https://clinicaichtus.cl';
}

function flowApiBaseUrl(): string
{
    $config = flowLoadConfig();
    $sandbox = !empty($config['sandbox']);

    return $sandbox ? 'https://sandbox.flow.cl/api' : 'https://www.flow.cl/api';
}

function flowSignParams(array $params, string $secretKey): string
{
    unset($params['s']);
    ksort($params);
    $toSign = '';
    foreach ($params as $key => $value) {
        if ($value === null || $value === '') {
            continue;
        }
        $toSign .= $key . $value;
    }

    return hash_hmac('sha256', $toSign, $secretKey);
}

function flowRequest(string $method, string $endpoint, array $params): array
{
    $config = flowLoadConfig();
    $apiKey = trim((string) ($config['apiKey'] ?? ''));
    $secretKey = trim((string) ($config['secretKey'] ?? ''));

    if ($apiKey === '' || str_starts_with($apiKey, 'PENDIENTE')) {
        throw new RuntimeException('Configura tu apiKey de Flow en includes/flow-config.php');
    }
    if ($secretKey === '') {
        throw new RuntimeException('Configura tu secretKey de Flow en includes/flow-config.php');
    }

    $params['apiKey'] = $apiKey;
    $params['s'] = flowSignParams($params, $secretKey);

    $url = flowApiBaseUrl() . $endpoint;
    $ch = curl_init();

    if (strtoupper($method) === 'GET') {
        $url .= '?' . http_build_query($params);
        curl_setopt($ch, CURLOPT_HTTPGET, true);
        curl_setopt($ch, CURLOPT_URL, $url);
    } else {
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
    }

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $raw = curl_exec($ch);
    if ($raw === false) {
        $err = curl_error($ch);
        curl_close($ch);
        throw new RuntimeException('Error de conexión con Flow: ' . $err);
    }

    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    /** @var array<string, mixed>|null $json */
    $json = json_decode($raw, true);
    if (!is_array($json)) {
        throw new RuntimeException('Respuesta inválida de Flow (HTTP ' . $httpCode . ').');
    }

    if ($httpCode >= 400) {
        $msg = (string) ($json['message'] ?? $json['code'] ?? 'Error Flow HTTP ' . $httpCode);
        throw new RuntimeException($msg);
    }

    return $json;
}

function flowGetPlan(string $planId): ?array
{
    $config = flowLoadConfig();
    $plans = $config['plans'] ?? [];
    if (!is_array($plans) || !isset($plans[$planId]) || !is_array($plans[$planId])) {
        return null;
    }

    return $plans[$planId];
}

function flowNewCommerceOrder(string $planId): string
{
    return 'ICT-'.strtoupper(preg_replace('/[^a-z0-9]/i', '', $planId)).'-'.date('YmdHis').'-'.random_int(100, 999);
}

function flowCreatePayment(string $planId, string $email, array $buyer = [], ?string $commerceOrder = null): array
{
    $plan = flowGetPlan($planId);
    if ($plan === null) {
        throw new InvalidArgumentException('Plan de pago no válido.');
    }

    $email = trim($email);
    if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Correo electrónico no válido.');
    }

    $amount = (int) ($plan['amount'] ?? 0);
    if ($amount <= 0) {
        throw new RuntimeException('Monto del plan no configurado.');
    }

    $base = flowSiteBaseUrl();
    $commerceOrder = $commerceOrder !== null && $commerceOrder !== ''
        ? $commerceOrder
        : flowNewCommerceOrder($planId);

    $optional = array_merge(['plan' => $planId], $buyer);

    $params = [
        'commerceOrder' => $commerceOrder,
        'subject' => (string) ($plan['subject'] ?? $plan['label'] ?? 'Pago Clínica Ichtus'),
        'currency' => (string) (flowLoadConfig()['currency'] ?? 'CLP'),
        'amount' => $amount,
        'email' => $email,
        'urlConfirmation' => $base.'/flow/confirm.php',
        'urlReturn' => $base.'/flow/return.php?plan='.rawurlencode($planId),
        'optional' => json_encode($optional, JSON_UNESCAPED_UNICODE),
        'paymentMethod' => 9,
    ];

    $result = flowRequest('POST', '/payment/create', $params);
    $result['commerceOrder'] = $commerceOrder;

    return $result;
}

function flowGetPaymentStatus(string $token): array
{
    $token = trim($token);
    if ($token === '') {
        throw new InvalidArgumentException('Token de pago vacío.');
    }

    return flowRequest('GET', '/payment/getStatus', ['token' => $token]);
}

function flowFormatCLP(int $amount): string
{
    return '$' . number_format($amount, 0, ',', '.');
}
