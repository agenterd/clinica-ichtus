<?php

declare(strict_types=1);

require __DIR__.'/../includes/flow-client.php';
require __DIR__.'/../includes/venta-store.php';

$planId = trim((string) ($_GET['plan'] ?? ''));
$plan = $planId !== '' ? flowGetPlan($planId) : null;

if ($plan === null) {
    http_response_code(404);
    exit('Plan no encontrado.');
}

$error = '';
$form = [
    'full_name' => trim((string) ($_POST['full_name'] ?? '')),
    'email' => trim((string) ($_POST['email'] ?? '')),
    'phone' => trim((string) ($_POST['phone'] ?? '')),
    'region' => trim((string) ($_POST['region'] ?? '')),
    'commune' => trim((string) ($_POST['commune'] ?? '')),
    'street' => trim((string) ($_POST['street'] ?? '')),
    'street_number' => trim((string) ($_POST['street_number'] ?? '')),
    'note' => trim((string) ($_POST['note'] ?? '')),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($form['full_name'] === '') {
            throw new InvalidArgumentException('Ingresa tu nombre completo.');
        }
        if ($form['email'] === '' || ! filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Correo electrónico no válido.');
        }
        if ($form['phone'] === '' || strlen(preg_replace('/\D/', '', $form['phone'])) < 8) {
            throw new InvalidArgumentException('Ingresa un teléfono válido.');
        }
        if ($form['region'] === '' || $form['commune'] === '') {
            throw new InvalidArgumentException('Selecciona región y comuna.');
        }
        if ($form['street'] === '' || $form['street_number'] === '') {
            throw new InvalidArgumentException('Ingresa calle y número.');
        }

        $amount = (int) ($plan['amount'] ?? 0);
        $label = (string) ($plan['label'] ?? 'Plan Clínica Ichtus');
        $commerceOrder = flowNewCommerceOrder($planId);

        ichtus_venta_create([
            'commerce_order' => $commerceOrder,
            'flow_plan_id' => $planId,
            'plan_label' => $label,
            'amount_clp' => $amount,
            'full_name' => $form['full_name'],
            'email' => $form['email'],
            'phone' => $form['phone'],
            'region' => $form['region'],
            'commune' => $form['commune'],
            'street' => $form['street'],
            'street_number' => $form['street_number'],
            'note' => $form['note'] !== '' ? $form['note'] : null,
        ]);

        $buyer = [
            'nombre' => $form['full_name'],
            'telefono' => $form['phone'],
            'region' => $form['region'],
            'comuna' => $form['commune'],
            'calle' => $form['street'],
            'numero' => $form['street_number'],
        ];
        if ($form['note'] !== '') {
            $buyer['nota'] = $form['note'];
        }

        $result = flowCreatePayment($planId, $form['email'], $buyer, $commerceOrder);
        $redirectUrl = (string) ($result['url'] ?? '');
        $token = (string) ($result['token'] ?? '');
        if ($redirectUrl === '' || $token === '') {
            throw new RuntimeException('Flow no devolvió URL de pago.');
        }

        ichtus_venta_set_flow_token($commerceOrder, $token);

        header('Location: '.$redirectUrl.'?token='.rawurlencode($token), true, 302);
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$amount = (int) ($plan['amount'] ?? 0);
$label = (string) ($plan['label'] ?? 'Plan Clínica Ichtus');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pagar con Flow | Clínica Ichtus</title>
  <link rel="icon" type="image/x-icon" href="../assets/img/logo/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <style>
    .flow-pay-page { min-height: 100vh; background: linear-gradient(180deg, #f0fbfd 0%, #fff 55%); padding: 2.5rem 1rem; }
    .flow-pay-card { max-width: 560px; margin: 0 auto; background: #fff; border-radius: 16px; box-shadow: 0 16px 40px rgba(0,119,227,.12); border: 1px solid rgba(0,212,232,.15); padding: 2rem; }
    .flow-pay-card h1 { font-size: 1.35rem; font-weight: 800; margin-bottom: .35rem; }
    .flow-pay-amount { font-size: 2rem; font-weight: 800; color: var(--ichtus-blue); margin: 1rem 0; }
    .flow-pay-note { font-size: .85rem; color: #666; }
    .flow-pay-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 8px; padding: .85rem 1rem; margin-bottom: 1rem; font-size: .9rem; }
    .flow-pay-section { font-size: .78rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: #64748b; margin: 1.25rem 0 .65rem; }
  </style>
</head>
<body class="flow-pay-page">
  <div class="flow-pay-card">
    <a href="../planes.php" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left"></i> Volver a planes</a>
    <h1 class="mt-3">Pago seguro con Flow</h1>
    <p class="text-muted mb-0"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="flow-pay-amount"><?= htmlspecialchars(flowFormatCLP($amount), ENT_QUOTES, 'UTF-8') ?></div>
    <p class="flow-pay-note">Completa tus datos de contacto y dirección. Luego serás redirigido a Flow.cl para el pago (sin ingresar tarjeta en este sitio).</p>

    <?php if ($error !== ''): ?>
      <div class="flow-pay-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="post" action="" id="flowBuyerForm" novalidate>
      <p class="flow-pay-section">Datos del comprador</p>
      <div class="mb-3">
        <label class="ict-form-label" for="full_name">Nombre completo</label>
        <input type="text" class="form-control ict-form-control" id="full_name" name="full_name" value="<?= htmlspecialchars($form['full_name'], ENT_QUOTES, 'UTF-8') ?>" required autocomplete="name" placeholder="Nombre y apellido">
      </div>
      <div class="mb-3">
        <label class="ict-form-label" for="email">Correo electrónico</label>
        <input type="email" class="form-control ict-form-control" id="email" name="email" value="<?= htmlspecialchars($form['email'], ENT_QUOTES, 'UTF-8') ?>" required autocomplete="email" placeholder="correo@ejemplo.cl">
      </div>
      <div class="mb-3">
        <label class="ict-form-label" for="phone">Teléfono</label>
        <input type="tel" class="form-control ict-form-control" id="phone" name="phone" value="<?= htmlspecialchars($form['phone'], ENT_QUOTES, 'UTF-8') ?>" required autocomplete="tel" placeholder="+56 9 1234 5678">
      </div>

      <p class="flow-pay-section">Dirección</p>
      <div class="mb-3">
        <label class="ict-form-label" for="region">Región</label>
        <select class="form-select ict-form-control" id="region" name="region" required data-selected="<?= htmlspecialchars($form['region'], ENT_QUOTES, 'UTF-8') ?>">
          <option value="">Cargando regiones…</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="ict-form-label" for="commune">Comuna</label>
        <select class="form-select ict-form-control" id="commune" name="commune" required disabled data-selected="<?= htmlspecialchars($form['commune'], ENT_QUOTES, 'UTF-8') ?>">
          <option value="">Selecciona región primero</option>
        </select>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-md-8">
          <label class="ict-form-label" for="street">Calle</label>
          <input type="text" class="form-control ict-form-control" id="street" name="street" value="<?= htmlspecialchars($form['street'], ENT_QUOTES, 'UTF-8') ?>" required autocomplete="address-line1" placeholder="Nombre de la calle">
        </div>
        <div class="col-md-4">
          <label class="ict-form-label" for="street_number">Número</label>
          <input type="text" class="form-control ict-form-control" id="street_number" name="street_number" value="<?= htmlspecialchars($form['street_number'], ENT_QUOTES, 'UTF-8') ?>" required placeholder="1234">
        </div>
      </div>
      <div class="mb-4">
        <label class="ict-form-label" for="note">Nota <span class="text-muted fw-normal">(opcional)</span></label>
        <textarea class="form-control ict-form-control" id="note" name="note" rows="2" placeholder="Indicaciones para la clínica"><?= htmlspecialchars($form['note'], ENT_QUOTES, 'UTF-8') ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary-custom w-100 ict-form-submit">
        <i class="bi bi-credit-card"></i> Continuar al pago
      </button>
    </form>
  </div>
  <script src="../js/chile-locations.js"></script>
</body>
</html>
