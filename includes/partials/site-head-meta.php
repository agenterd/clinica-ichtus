<?php
/** @var IchtusCms $cms */
/** @var string $metaTitle */
/** @var string $metaDescription */
/** @var string $currentPage */

require_once __DIR__.'/../site-meta.php';

$ogTitle = ichtus_public_meta_title($cms, $metaTitle ?? null);
$ogDescription = ichtus_public_meta_description($cms, $metaDescription ?? null);
$ogUrl = ichtus_public_page_url($cms, $currentPage ?? 'index.php');
$ogImage = ichtus_public_og_image_url($cms);
$siteName = ichtus_public_meta_title($cms, (string) $cms->setting('site_name', 'Clínica Ichtus'));
?>
  <link rel="canonical" href="<?= $cms->e($ogUrl) ?>">
  <meta property="og:type" content="website">
  <meta property="og:locale" content="es_CL">
  <meta property="og:site_name" content="<?= $cms->e($siteName) ?>">
  <meta property="og:title" content="<?= $cms->e($ogTitle) ?>">
  <meta property="og:description" content="<?= $cms->e($ogDescription) ?>">
  <meta property="og:url" content="<?= $cms->e($ogUrl) ?>">
  <meta property="og:image" content="<?= $cms->e($ogImage) ?>">
  <meta property="og:image:secure_url" content="<?= $cms->e($ogImage) ?>">
  <meta property="og:image:alt" content="<?= $cms->e($siteName) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $cms->e($ogTitle) ?>">
  <meta name="twitter:description" content="<?= $cms->e($ogDescription) ?>">
  <meta name="twitter:image" content="<?= $cms->e($ogImage) ?>">
