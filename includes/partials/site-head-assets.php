<?php
/** @var IchtusCms $cms */
$cssVer = $cssVer ?? '20260771';
?>
  <link rel="icon" type="image/x-icon" href="assets/img/logo/favicon.ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css?v=<?= $cms->e($cssVer) ?>" rel="stylesheet">
