<?php
declare(strict_types=1);

require __DIR__ . '/../includes/flow-client.php';

$planId = trim((string) ($_GET['plan'] ?? ''));
$token = trim((string) ($_GET['token'] ?? $_POST['token'] ?? ''));
$plan = $planId !== '' ? flowGetPlan($planId) : null;
$label = is_array($plan) ? (string) ($plan['label'] ?? 'Plan Clínica Ichtus') : 'Plan Clínica Ichtus';
$amount = is_array($plan) ? (int) ($plan['amount'] ?? 0) : 0;

$state = 'unknown';
$headline = 'Verificando pago';
$message = 'Estamos confirmando tu transacción. Si ya pagaste, recibirás un comprobante por correo.';
$detail = '';
$retryUrl = $planId !== '' ? 'pagar.php?plan=' . rawurlencode($planId) : '../planes.html';

if ($token !== '') {
    try {
        $status = flowGetPaymentStatus($token);
        $code = (int) ($status['status'] ?? -999);

        if ($code === 2) {
            $state = 'paid';
            $headline = '¡Gracias por preferirnos!';
            $message = 'Tu pago fue recibido con éxito. Pronto nos pondremos en contacto contigo para coordinar tu atención.';
        } elseif ($code === 1) {
            $state = 'pending';
            $headline = 'Pago en proceso';
            $message = 'Tu pago está siendo confirmado. Te avisaremos por correo en cuanto quede aprobado.';
        } elseif ($code === 3 || $code === 4) {
            $state = 'failed';
            $headline = 'Pago no completado';
            $message = 'La transacción no se finalizó. Puedes intentarlo nuevamente cuando quieras.';
        }

        if (!empty($status['commerceOrder'])) {
            $detail = (string) $status['commerceOrder'];
        }
        if ($amount <= 0 && !empty($status['amount'])) {
            $amount = (int) $status['amount'];
        }
    } catch (Throwable $e) {
        $state = 'error';
        $headline = 'No pudimos verificar el pago';
        $message = 'Si se descontó el monto, contáctanos y te ayudamos de inmediato.';
    }
}

$waNumber = '56934005411';
$waText = rawurlencode('Hola, acabo de realizar un pago en Clínica Ichtus y quiero coordinar mi hora.');
$waUrl = 'https://wa.me/' . $waNumber . '?text=' . $waText;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $state === 'paid' ? '¡Gracias por preferirnos!' : 'Resultado del pago' ?> | Clínica Ichtus</title>
  <link rel="icon" type="image/x-icon" href="../assets/img/logo/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="../css/style.css" rel="stylesheet">
  <style>
    .flow-thanks-page {
      min-height: 100vh;
      background: linear-gradient(165deg, #e8fafc 0%, #f8fcfd 45%, #fff 100%);
      padding: 1.5rem 1rem 2.5rem;
    }
    .flow-thanks-shell {
      max-width: 560px;
      margin: 0 auto;
    }
    .flow-thanks-header {
      text-align: center;
      padding: 1.25rem 0 1.75rem;
    }
    .flow-thanks-header img {
      width: 72px;
      height: auto;
      margin-bottom: .5rem;
    }
    .flow-thanks-card {
      background: #fff;
      border-radius: 20px;
      box-shadow: 0 20px 50px rgba(0, 119, 227, .12);
      border: 1px solid rgba(0, 212, 232, .18);
      overflow: hidden;
      animation: flowThanksIn .55s ease-out both;
    }
    @keyframes flowThanksIn {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .flow-thanks-banner {
      background: var(--ichtus-gradient);
      padding: 2rem 1.75rem 1.5rem;
      text-align: center;
      color: #fff;
      position: relative;
    }
    .flow-thanks-banner::after {
      content: "";
      position: absolute;
      left: 0;
      right: 0;
      bottom: -1px;
      height: 28px;
      background: #fff;
      border-radius: 28px 28px 0 0;
    }
    .flow-thanks-icon {
      width: 76px;
      height: 76px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 2.35rem;
      margin-bottom: 1rem;
      background: rgba(255, 255, 255, .22);
      border: 3px solid rgba(255, 255, 255, .45);
      animation: flowCheckPop .6s .2s ease-out both;
    }
    @keyframes flowCheckPop {
      from { transform: scale(.6); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .flow-thanks-banner.is-pending .flow-thanks-icon { background: rgba(255,255,255,.2); }
    .flow-thanks-banner.is-failed .flow-thanks-icon,
    .flow-thanks-banner.is-error .flow-thanks-icon { background: rgba(255,255,255,.15); }
    .flow-thanks-banner h1 {
      font-size: clamp(1.35rem, 4vw, 1.65rem);
      font-weight: 800;
      margin: 0 0 .35rem;
      line-height: 1.25;
    }
    .flow-thanks-banner p {
      margin: 0;
      font-size: .95rem;
      opacity: .95;
      line-height: 1.5;
    }
    .flow-thanks-body {
      padding: 1.75rem 1.75rem 2rem;
    }
    .flow-thanks-plan {
      background: linear-gradient(135deg, rgba(0,212,232,.08) 0%, rgba(0,119,227,.06) 100%);
      border: 1px solid rgba(0, 212, 232, .2);
      border-radius: 12px;
      padding: 1rem 1.15rem;
      margin-bottom: 1.25rem;
    }
    .flow-thanks-plan-label {
      font-size: .78rem;
      font-weight: 700;
      letter-spacing: .06em;
      text-transform: uppercase;
      color: var(--ichtus-blue);
      margin-bottom: .25rem;
    }
    .flow-thanks-plan-name {
      font-weight: 700;
      color: #222;
      font-size: .98rem;
      margin-bottom: .15rem;
    }
    .flow-thanks-plan-amount {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--ichtus-blue);
    }
    .flow-thanks-order {
      display: inline-flex;
      align-items: center;
      gap: .4rem;
      font-size: .82rem;
      color: #666;
      background: #f4f8fa;
      border-radius: 999px;
      padding: .35rem .85rem;
      margin-bottom: 1.25rem;
    }
    .flow-thanks-steps {
      background: #fafcfd;
      border-radius: 12px;
      padding: 1.1rem 1.15rem;
      margin-bottom: 1.5rem;
    }
    .flow-thanks-steps h2 {
      font-size: .82rem;
      font-weight: 800;
      letter-spacing: .05em;
      text-transform: uppercase;
      color: #555;
      margin: 0 0 .75rem;
    }
    .flow-thanks-steps ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .flow-thanks-steps li {
      display: flex;
      gap: .65rem;
      align-items: flex-start;
      font-size: .88rem;
      color: #555;
      margin-bottom: .55rem;
      line-height: 1.45;
    }
    .flow-thanks-steps li:last-child { margin-bottom: 0; }
    .flow-thanks-steps li i {
      color: var(--ichtus-teal);
      font-size: 1rem;
      margin-top: .1rem;
      flex-shrink: 0;
    }
    .flow-thanks-actions {
      display: flex;
      flex-direction: column;
      gap: .65rem;
    }
    .flow-thanks-actions .btn-wa {
      background: #25d366;
      border: none;
      color: #fff;
      font-weight: 700;
      padding: .75rem 1.25rem;
      border-radius: 4px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: .5rem;
      transition: opacity .2s;
    }
    .flow-thanks-actions .btn-wa:hover {
      opacity: .92;
      color: #fff;
    }
    .flow-thanks-footer {
      text-align: center;
      margin-top: 1.25rem;
      font-size: .82rem;
      color: #888;
    }
    .flow-thanks-footer a {
      color: var(--ichtus-blue);
      font-weight: 600;
    }
  </style>
</head>
<body class="flow-thanks-page">
  <div class="flow-thanks-shell">
    <div class="flow-thanks-header">
      <a href="../index.html">
        <img src="../assets/img/logo/logo.png" alt="Clínica Ichtus">
      </a>
    </div>

    <div class="flow-thanks-card">
      <div class="flow-thanks-banner is-<?= htmlspecialchars($state, ENT_QUOTES, 'UTF-8') ?>">
        <?php if ($state === 'paid'): ?>
          <div class="flow-thanks-icon"><i class="bi bi-heart-fill"></i></div>
        <?php elseif ($state === 'pending'): ?>
          <div class="flow-thanks-icon"><i class="bi bi-hourglass-split"></i></div>
        <?php elseif ($state === 'failed' || $state === 'error'): ?>
          <div class="flow-thanks-icon"><i class="bi bi-exclamation-circle-fill"></i></div>
        <?php else: ?>
          <div class="flow-thanks-icon"><i class="bi bi-info-circle-fill"></i></div>
        <?php endif; ?>

        <h1><?= htmlspecialchars($headline, ENT_QUOTES, 'UTF-8') ?></h1>
        <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
      </div>

      <div class="flow-thanks-body">
        <div class="flow-thanks-plan">
          <div class="flow-thanks-plan-label">Detalle del plan</div>
          <div class="flow-thanks-plan-name"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></div>
          <?php if ($amount > 0): ?>
            <div class="flow-thanks-plan-amount"><?= htmlspecialchars(flowFormatCLP($amount), ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>
        </div>

        <?php if ($detail !== ''): ?>
          <div class="flow-thanks-order">
            <i class="bi bi-receipt"></i>
            Orden <?= htmlspecialchars($detail, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <?php if ($state === 'paid'): ?>
          <div class="flow-thanks-steps">
            <h2>Próximos pasos</h2>
            <ul>
              <li><i class="bi bi-envelope-check"></i> Recibirás un comprobante en tu correo electrónico.</li>
              <li><i class="bi bi-calendar-check"></i> Nuestro equipo te contactará para agendar tu hora.</li>
              <li><i class="bi bi-whatsapp"></i> También puedes escribirnos por WhatsApp para coordinar más rápido.</li>
            </ul>
          </div>
        <?php elseif ($state === 'pending'): ?>
          <div class="flow-thanks-steps">
            <h2>¿Qué sigue?</h2>
            <ul>
              <li><i class="bi bi-clock"></i> Flow está confirmando tu pago; puede tomar unos minutos.</li>
              <li><i class="bi bi-envelope"></i> Te llegará un correo cuando quede aprobado.</li>
            </ul>
          </div>
        <?php endif; ?>

        <div class="flow-thanks-actions">
          <?php if ($state === 'paid'): ?>
            <a href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn-wa" target="_blank" rel="noopener">
              <img src="../assets/img/whatsapp.svg" alt="" width="20" height="20" style="filter:brightness(0) invert(1)">
              Agendar hora por WhatsApp
            </a>
            <a href="../index.html" class="btn btn-primary-custom w-100">Volver al inicio</a>
          <?php elseif ($state === 'failed' || $state === 'error'): ?>
            <a href="<?= htmlspecialchars($retryUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-primary-custom w-100">
              <i class="bi bi-arrow-repeat"></i> Intentar pago nuevamente
            </a>
            <a href="../contacto.html" class="btn btn-outline-secondary w-100">Contactar clínica</a>
          <?php else: ?>
            <a href="../planes.html" class="btn btn-primary-custom w-100">Volver a planes</a>
            <a href="<?= htmlspecialchars($waUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn-wa" target="_blank" rel="noopener">
              <img src="../assets/img/whatsapp.svg" alt="" width="20" height="20" style="filter:brightness(0) invert(1)">
              Escribir por WhatsApp
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <p class="flow-thanks-footer">
      ¿Necesitas ayuda? <a href="../contacto.html">Contáctanos</a> · <a href="mailto:contacto@clinicaichtus.cl">contacto@clinicaichtus.cl</a>
    </p>
  </div>
</body>
</html>
