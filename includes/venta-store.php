<?php

declare(strict_types=1);

require_once __DIR__.'/chile-locations.php';

/**
 * @param array{
 *   commerce_order: string,
 *   flow_plan_id: string,
 *   plan_label: string,
 *   amount_clp: int,
 *   full_name: string,
 *   email: string,
 *   phone: string,
 *   region: string,
 *   commune: string,
 *   street: string,
 *   street_number: string,
 *   note?: string|null
 * } $data
 */
function ichtus_venta_create(array $data): int
{
    if (! ichtus_chile_valid_commune($data['region'], $data['commune'])) {
        throw new InvalidArgumentException('Región o comuna no válida.');
    }

    $cfg = require __DIR__.'/cms-config.php';
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['db_host'], $cfg['db_port'], $cfg['db_name'], $cfg['charset']);
    $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);

    $stmt = $pdo->prepare(
        'INSERT INTO ventas (
            commerce_order, flow_plan_id, plan_label, amount_clp, currency,
            full_name, email, phone, region, commune, street, street_number, note,
            payment_status, created_at, updated_at
        ) VALUES (
            :commerce_order, :flow_plan_id, :plan_label, :amount_clp, :currency,
            :full_name, :email, :phone, :region, :commune, :street, :street_number, :note,
            :payment_status, NOW(), NOW()
        )'
    );

    $stmt->execute([
        'commerce_order' => $data['commerce_order'],
        'flow_plan_id' => $data['flow_plan_id'],
        'plan_label' => $data['plan_label'],
        'amount_clp' => $data['amount_clp'],
        'currency' => 'CLP',
        'full_name' => $data['full_name'],
        'email' => $data['email'],
        'phone' => $data['phone'],
        'region' => $data['region'],
        'commune' => $data['commune'],
        'street' => $data['street'],
        'street_number' => $data['street_number'],
        'note' => ($data['note'] ?? '') !== '' ? $data['note'] : null,
        'payment_status' => 'pending',
    ]);

    return (int) $pdo->lastInsertId();
}

function ichtus_venta_set_flow_token(string $commerceOrder, string $token): void
{
    $cfg = require __DIR__.'/cms-config.php';
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['db_host'], $cfg['db_port'], $cfg['db_name'], $cfg['charset']);
    $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);
    $pdo->prepare('UPDATE ventas SET flow_token = :token, updated_at = NOW() WHERE commerce_order = :order LIMIT 1')
        ->execute(['token' => $token, 'order' => $commerceOrder]);
}

/**
 * @param array<string, mixed> $statusPayload
 */
function ichtus_venta_update_from_flow_status(array $statusPayload): void
{
    $commerceOrder = (string) ($statusPayload['commerceOrder'] ?? '');
    $token = (string) ($statusPayload['token'] ?? '');
    if ($commerceOrder === '' && $token === '') {
        return;
    }

    $flowStatus = (string) ($statusPayload['status'] ?? '');
    $paymentStatus = match ($flowStatus) {
        '2' => 'paid',
        '1' => 'pending',
        '3' => 'rejected',
        '4' => 'cancelled',
        default => 'pending',
    };

    $cfg = require __DIR__.'/cms-config.php';
    $dsn = sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $cfg['db_host'], $cfg['db_port'], $cfg['db_name'], $cfg['charset']);
    $pdo = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci',
    ]);

    $sql = 'UPDATE ventas SET payment_status = :payment_status, flow_status = :flow_status,
            flow_payload = :flow_payload, flow_token = COALESCE(flow_token, :token),
            updated_at = NOW()';
    if ($paymentStatus === 'paid') {
        $sql .= ', paid_at = COALESCE(paid_at, NOW())';
    }
    $sql .= ' WHERE '.($commerceOrder !== '' ? 'commerce_order = :key' : 'flow_token = :key').' LIMIT 1';

    $pdo->prepare($sql)->execute([
        'payment_status' => $paymentStatus,
        'flow_status' => $flowStatus,
        'flow_payload' => json_encode($statusPayload, JSON_UNESCAPED_UNICODE),
        'token' => $token !== '' ? $token : null,
        'key' => $commerceOrder !== '' ? $commerceOrder : $token,
    ]);
}
