<?php
/** @var IchtusCms $cms */
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'] ?? 'index.php');
$menuItems = $cms->menuItems('main');
$bookingUrl = $cms->setting('booking_url', '#');
$adminLoginUrl = 'login';
$adminUserIcon = 'assets/img/profesionales/user.png';
?>
<nav class="main-nav navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand d-lg-none" href="index.php">
      <img src="assets/img/logo/logo.png" alt="<?= $cms->e($cms->setting('site_name', 'Clínica Ichtus')) ?>" class="logo-img-sm">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavCollapse" aria-controls="mainNavCollapse" aria-expanded="false" aria-label="Abrir menú">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavCollapse">
      <ul class="navbar-nav me-lg-auto">
        <?php foreach ($menuItems as $item): ?>
          <?php
            $itemUrl = (string) ($item['url'] ?? '');
            $itemLabel = ichtus_nav_menu_label($itemUrl, (string) ($item['label'] ?? ''));
            $active = ($currentPage === $itemUrl) ? ' active' : '';
          ?>
          <?php if (! empty($item['children'])): ?>
            <li class="nav-item dropdown nav-specialty-dropdown">
              <a class="nav-link dropdown-toggle<?= $active ?>" href="<?= $cms->e($itemUrl ?: '#') ?>" data-page="<?= $cms->e($itemUrl) ?>"><?= $cms->e($itemLabel) ?></a>
              <ul class="dropdown-menu nav-specialty-menu">
                <?php foreach ($item['children'] as $child): ?>
                  <?php
                    $childUrl = (string) ($child['url'] ?? '');
                    $childLabel = ichtus_nav_menu_label($childUrl, (string) ($child['label'] ?? ''));
                    $childIcon = trim((string) ($child['icon'] ?? ''));
                    $childActive = ($currentPage === $childUrl) ? ' active' : '';
                  ?>
                  <li><a class="dropdown-item<?= $childActive ?>" href="<?= $cms->e($childUrl ?: '#') ?>" data-page="<?= $cms->e($childUrl) ?>"><?php if ($childIcon !== ''): ?><i class="bi <?= $cms->e($childIcon) ?> me-1"></i><?php endif; ?><?= $cms->e($childLabel) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php else: ?>
            <li class="nav-item<?= $itemUrl === 'cafeteria.php' ? ' nav-item--cafeteria-admin' : '' ?>">
              <?php if ($itemUrl === 'cafeteria.php'): ?>
                <div class="nav-cafeteria-admin-wrap">
                  <a class="nav-link<?= $active ?>" href="<?= $cms->e($itemUrl ?: '#') ?>" data-page="<?= $cms->e($itemUrl) ?>"><?= $cms->e($itemLabel) ?></a>
                  <a href="<?= $cms->e($adminLoginUrl) ?>" class="nav-admin-login" aria-label="Acceso administrador" title="Acceso administrador">
                    <img src="<?= $cms->e($adminUserIcon) ?>" alt="" class="nav-admin-login-icon" width="26" height="26" loading="lazy">
                  </a>
                </div>
              <?php else: ?>
                <a class="nav-link<?= $active ?>" href="<?= $cms->e($itemUrl ?: '#') ?>" data-page="<?= $cms->e($itemUrl) ?>"><?= $cms->e($itemLabel) ?></a>
              <?php endif; ?>
            </li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
      <div class="nav-actions d-flex align-items-center flex-wrap gap-2">
        <a href="<?= $cms->e($bookingUrl) ?>" class="btn-reserva" target="_blank" rel="noopener"><i class="bi bi-calendar-check"></i> Reserva tu hora</a>
        <a href="<?= $cms->e($cms->setting('facebook', '#')) ?>" target="_blank" rel="noopener" class="social-link" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
        <a href="<?= $cms->e($cms->setting('instagram', '#')) ?>" target="_blank" rel="noopener" class="social-link" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
        <a href="<?= $cms->e($cms->setting('youtube', 'https://www.youtube.com/@clinicaichtus')) ?>" target="_blank" rel="noopener" class="social-link" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
      </div>
    </div>
  </div>
</nav>
