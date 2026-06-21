<?php /** @var array $pageMeta */ ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageMeta['title']) ?></title>
  <meta name="description" content="<?= e($pageMeta['description']) ?>">
  <meta name="theme-color" content="#0B1622">

  <!-- Social / OG -->
  <meta property="og:title" content="<?= e($pageMeta['title']) ?>">
  <meta property="og:description" content="<?= e($pageMeta['description']) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="MunichTech EXPO">

  <!-- Fonts (subset for performance) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="<?= url('/assets/css/app.css') ?>?v=1">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='8' fill='%230B1622'/><text x='50%25' y='55%25' font-family='monospace' font-weight='700' font-size='34' fill='%23F4F1EA' text-anchor='middle' dominant-baseline='middle'>M</text></svg>">
</head>
<body data-page="<?= e($pageMeta['slug']) ?>">

<!-- Skinny ticker — gives the site that "live platform" feel -->
<div class="ribbon" aria-hidden="true">
  <div class="ribbon__track">
    <span>Local Edition · 20–21 Sept 2026</span>
    <span>Flagship · 3–5 March 2027</span>
    <span>Hackathon applications open</span>
    <span>Call for speakers · 2027</span>
    <span>Early-bird tickets live</span>
    <span>Challenge submissions open</span>
    <!-- duplicated for seamless scroll -->
    <span>Local Edition · 20–21 Sept 2026</span>
    <span>Flagship · 3–5 March 2027</span>
    <span>Hackathon applications open</span>
    <span>Call for speakers · 2027</span>
    <span>Early-bird tickets live</span>
    <span>Challenge submissions open</span>
  </div>
</div>

<header class="topbar">
  <div class="shell topbar__inner">
    <a class="brand" href="<?= url('/') ?>">
      <span class="brand__mark">M</span>
      <span>MunichTech<span style="color:var(--munich-blue);">·</span>EXPO</span>
    </a>

    <button class="nav__toggle" data-nav-toggle aria-controls="primary-nav" aria-expanded="false">Menu</button>

    <nav id="primary-nav" class="nav" data-nav aria-label="Primary">
      <a href="<?= url('/about') ?>" class="<?= is_active($pageMeta['slug'], 'about') ?>">About</a>
      <a href="<?= url('/agenda') ?>" class="<?= is_active($pageMeta['slug'], 'agenda') ?>">Agenda</a>
      <a href="<?= url('/speakers') ?>" class="<?= is_active($pageMeta['slug'], 'speakers') ?>">Speakers</a>
      <a href="<?= url('/hackathon') ?>" class="<?= is_active($pageMeta['slug'], 'hackathon') ?>">Hackathon</a>
      <a href="<?= url('/startups') ?>" class="<?= is_active($pageMeta['slug'], 'startups') ?>">Startups</a>
      <a href="<?= url('/talent') ?>" class="<?= is_active($pageMeta['slug'], 'talent') ?>">Talent</a>
      <a href="<?= url('/research') ?>" class="<?= is_active($pageMeta['slug'], 'research') ?>">Research</a>
      <a href="<?= url('/sponsors') ?>" class="<?= is_active($pageMeta['slug'], 'sponsors') ?>">Sponsors</a>
      <a href="<?= url('/tickets') ?>" class="btn btn--spark nav__cta">Get Tickets <span class="btn__arrow">→</span></a>
    </nav>
  </div>
</header>

<main id="main">
