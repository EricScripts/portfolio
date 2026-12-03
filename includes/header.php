<!DOCTYPE html>
<html lang="en">
<head>
<?php
$siteName = trim((string)($cfg['name_first'] ?? '') . ' ' . (string)($cfg['name_last'] ?? ''));
$siteRole = (string)($cfg['role'] ?? '');
$siteTitle = $siteName !== '' ? $siteName . ' — ' . $siteRole : $siteRole;
$siteDescription = (string)($cfg['tagline'] ?? '');
$canonicalUrl = site_url();
$ogImageUrl = site_url('assets/img/photo.png');
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="description" content="<?= e($siteDescription) ?>">
<meta name="theme-color" content="#0b1210">
<meta property="og:type" content="website">
<?php if (is_http_url($canonicalUrl)): ?>
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<?php endif; ?>
<meta property="og:title" content="<?= e($siteTitle) ?>">
<meta property="og:description" content="<?= e($siteDescription) ?>">
<meta property="og:image" content="<?= e($ogImageUrl) ?>">
<title><?= e($siteTitle) ?></title>
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8E%A8%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Playfair+Display:wght@500;600&family=Manrope:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css?v=20261204">
</head>
<body>
<div class="scroll-progress" id="scroll-progress" role="progressbar" aria-label="Page reading progress" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"></div>
<a class="skip-link" href="#main">Skip to content</a>
<a class="logo" href="#top" aria-label="Back to introduction"><?= e($cfg['initials'] ?? '') ?><i aria-hidden="true">_</i></a>
<div class="top"><nav class="pill" aria-label="Main navigation">
  <span class="nav-indicator" aria-hidden="true"></span>
  <a class="on" href="#top" aria-current="location">Intro</a>
  <a href="#projects">Projects</a>
  <a href="#creative">Creative</a>
  <a href="#skills">Skills</a>
  <a href="#contact">Contact</a>
</nav></div>
