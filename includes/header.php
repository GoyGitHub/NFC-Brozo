<?php
require_once __DIR__ . '/init.php';

$pageTitle = $pageTitle ?? 'Nearfield';
$pageDescription = $pageDescription ?? 'A field guide to NFC, passive RFID, and the beep card.';
$bodyClass = $bodyClass ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="assets/fonts/google-fonts.css">
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip" href="#content">Skip to content</a>
<header class="mast">
    <div class="mast-inner">
        <a class="brand" href="index.php">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 36 36" width="36" height="36">
                    <rect x="1" y="1" width="34" height="34" rx="8" fill="none" stroke="currentColor" stroke-width="1.4"/>
                    <path d="M13 23c2.2-2.4 3.4-4.4 3.4-6.6S15.2 12.2 13 9.8" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <path d="M17.2 25.4c3-3.2 4.6-5.8 4.6-9s-1.6-5.8-4.6-9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    <path d="M21.4 27.6c3.8-4 5.8-7.2 5.8-11.2S25.2 9.2 21.4 5.2" fill="none" stroke="#e3a04a" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="brand-type">
                <strong>Nearfield</strong>
                <small>NFC &amp; the beep card</small>
            </span>
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span class="nav-toggle-lines" aria-hidden="true"></span>
            <span class="sr">Menu</span>
        </button>
        <nav class="site-nav" id="site-nav" aria-label="Primary">
            <?php foreach (nav_items() as $href => $label): ?>
                <a href="<?= e($href) ?>"<?= current_page() === $href ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main id="content">
