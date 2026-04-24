<?php
$startups = load_data('startups');
$sectors = array_unique(array_column($startups, 'sector'));
sort($sectors);
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Startups</div>
    <h1>A curated European deal-flow — built into the event itself.</h1>
    <p class="lead">
      MunichTech EXPO curates a short list of early-stage startups across each edition:
      an exhibitor floor in 2027, a scrappy mini-showcase in 2026, and matchmaking with
      investors and corporate BD teams in both.
    </p>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="filters" data-filter-group data-filter-target="[data-startup]">
      <button class="filter is-active" data-filter="all">All startups</button>
      <button class="filter" data-filter="2026">2026 edition</button>
      <button class="filter" data-filter="2027">2027 edition</button>
      <span style="flex:1"></span>
      <?php foreach ($sectors as $s): ?>
        <button class="filter" data-filter="s-<?= e(strtolower(str_replace([' ', '/'], ['-', '-'], $s))) ?>"><?= e($s) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid grid--2">
      <?php foreach ($startups as $s):
        $stag = 's-' . strtolower(str_replace([' ', '/'], ['-', '-'], $s['sector']));
        $tags = [$s['year'], $stag];
      ?>
      <article class="card reveal" data-startup data-tags="<?= e(implode(' ', $tags)) ?>">
        <div class="card__head">
          <span class="card__meta"><?= e($s['sector']) ?> · <?= e($s['stage']) ?></span>
          <?= edition_chip($s['year']) ?>
        </div>
        <h3 class="card__title"><?= e($s['name']) ?></h3>
        <p class="muted" style="margin: 0;"><?= e($s['blurb']) ?></p>
        <div class="flex flex--between" style="margin-top: auto;">
          <span class="mono muted"><?= e($s['city']) ?></span>
          <a class="btn btn--link" href="<?= url('/contact') ?>?category=Startup">Intro request →</a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="split">
      <div class="split__cell split__cell--2026">
        <span class="chip chip--2026">2026 · Startup options</span>
        <h3 style="font-size: var(--step-3);">Showcase tables, demo slots, pitch slots.</h3>
        <ul class="stack mono-row" style="list-style: none; padding: 0;">
          <li>◆ Startup Table / Mini-Showcase · <b style="color: var(--ink);">€149</b></li>
          <li>◆ Startup Demo Slot · <b style="color: var(--ink);">€99</b></li>
          <li>◆ Startup Pitch Slot · <b style="color: var(--ink);">€79</b></li>
        </ul>
        <a class="btn" href="<?= url('/exhibitors') ?>#e2026">View full 2026 options</a>
      </div>
      <div class="split__cell split__cell--2027">
        <span class="chip chip--2027">2027 · Startup options</span>
        <h3 style="font-size: var(--step-3); color: var(--paper);">Pods, booths, pavilions.</h3>
        <ul class="stack mono-row" style="list-style: none; padding: 0; color: color-mix(in srgb, var(--paper) 80%, transparent);">
          <li>◆ Startup Pod (2×2m) · <b style="color: var(--paper);">€2,500</b></li>
          <li>◆ Growth Booth (3×3m) · <b style="color: var(--paper);">€6,000</b></li>
          <li>◆ Scaleup Booth (4×3m) · <b style="color: var(--paper);">€9,500</b></li>
          <li>◆ Corporate Showcase · <b style="color: var(--paper);">from €15,000</b></li>
        </ul>
        <a class="btn" href="<?= url('/exhibitors') ?>#e2027">View full 2027 options</a>
      </div>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="callout">
      <div class="mono muted">Not exhibiting — just want a pass?</div>
      <h3 style="margin: var(--s-2) 0;">Startup Founder Pass · €39 (2026) · €499 (2027)</h3>
      <p class="muted" style="margin: 0;">
        Full access to investor lounges, main-stage tracks and the Talent Hub — without committing to a booth.
      </p>
      <div class="flex flex--gap wrap" style="margin-top: var(--s-4);">
        <a class="btn" href="<?= url('/tickets') ?>">Compare passes</a>
        <a class="btn btn--ghost" href="<?= url('/contact') ?>?category=Startup">Apply as startup</a>
      </div>
    </div>
  </div>
</section>
