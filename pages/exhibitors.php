<?php
$ex2026 = [
  ['Startup Table / Mini-Showcase', '€149',  'One high-top table + chair · 1 day presence · 2 passes.',                       false],
  ['Startup Demo Slot',             '€99',   '10-minute demo slot on the community stage + lanyard visibility.',              false],
  ['Startup Pitch Slot',            '€79',   '3-minute pitch on Day 2 · invited investor audience · video recording.',         true],
];
$ex2027 = [
  ['Startup Pod (2×2m)',            '€2,500',   'Plug-and-play pod · 3-day presence · 5 exhibitor passes · listing in guide.', true],
  ['Growth Booth (3×3m)',           '€6,000',   'Custom branding · 8 passes · demo screen · investor-hour priority.',          false],
  ['Scaleup Booth (4×3m)',          '€9,500',   'Lounge-style booth · 12 passes · branded hour on Day 2 expo stage.',          false],
  ['Corporate Showcase',            'from €15,000', 'Large custom design · branded track adjacency · 25+ passes · brand lounge.', false],
  ['Custom Enterprise Pavilion',    'from €25,000', 'Dedicated pavilion footprint · co-designed with MunichTech studio team.',    false],
];
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Exhibitors</div>
    <h1>Built for exhibitors who actually want conversations.</h1>
    <p class="lead">
      Booths at MunichTech EXPO are grouped by theme, not by price tier, so attendees walk
      paths that make sense. Whether you need a €149 table or a €25k pavilion — the foot traffic
      is curated, not random.
    </p>
    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn btn--ghost" href="#e2026">2026 · showcases</a>
      <a class="btn" href="#e2027">2027 · booths &amp; pavilions</a>
    </div>
  </div>
</section>

<section id="e2026" class="section">
  <div class="shell">
    <?= edition_chip('2026') ?>
    <h2 style="margin-top: var(--s-4);">Local edition · startup-only showcase.</h2>
    <p class="muted">A compact showcase floor aimed at pre-seed and seed startups from the DACH region. No large enterprise booths — this is a builders' floor.</p>

    <div class="stack" style="margin-top: var(--s-6);">
      <?php foreach ($ex2026 as $e): ?>
        <article class="ticket <?= $e[3] ? 'ticket--feature' : '' ?>">
          <div>
            <div class="ticket__name"><?= e($e[0]) ?></div>
            <div class="ticket__desc"><?= e($e[2]) ?></div>
          </div>
          <div class="ticket__price"><?= price($e[1]) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="e2027" class="section" style="background: var(--ink); color: var(--paper);">
  <div class="shell">
    <?= edition_chip('2027') ?>
    <h2 style="margin-top: var(--s-4); color: var(--paper);">Flagship · full expo floor · four halls.</h2>
    <p style="color: color-mix(in srgb, var(--paper) 80%, transparent);">
      Pods through to pavilions. Hall A2 is the dedicated expo floor; themed clusters group AI, Climate, Biotech, Mobility, Industrial and Deep Tech.
    </p>

    <div class="stack" style="margin-top: var(--s-6);">
      <?php foreach ($ex2027 as $e): ?>
        <article class="ticket" style="background: color-mix(in srgb, var(--paper) 10%, transparent); border-color: <?= $e[3] ? 'var(--edition-2027-accent)' : 'color-mix(in srgb, var(--paper) 30%, transparent)' ?>; color: var(--paper);">
          <div>
            <div class="ticket__name" style="color: var(--paper);"><?= e($e[0]) ?></div>
            <div class="ticket__desc" style="color: color-mix(in srgb, var(--paper) 75%, transparent);"><?= e($e[2]) ?></div>
          </div>
          <div class="ticket__price" style="color: <?= $e[3] ? 'var(--edition-2027-accent)' : 'var(--paper)' ?>;"><?= price($e[1]) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid grid--3">
      <div class="card">
        <div class="card__meta">Included · every booth</div>
        <p class="muted" style="margin: 0;">Electricity, wifi, listing in the digital + print guide, pre-event 1:1 intros via the matchmaking platform, social amplification.</p>
      </div>
      <div class="card">
        <div class="card__meta">Booth design</div>
        <p class="muted" style="margin: 0;">Bring your own or use our partner build team. Pods &amp; Growth booths have a plug-and-play kit · larger footprints are co-designed.</p>
      </div>
      <div class="card">
        <div class="card__meta">Positioning</div>
        <p class="muted" style="margin: 0;">Booths placed by theme cluster, not alphabetical — so you get relevant neighbours, not random ones.</p>
      </div>
    </div>

    <div class="callout" style="margin-top: var(--s-6);">
      <div class="mono muted">Ready to book?</div>
      <h3 style="margin: var(--s-2) 0;">Exhibitor onboarding takes about 2 weeks.</h3>
      <p class="muted">We confirm availability, share the layout, scope your booth brief and issue invoicing.</p>
      <div class="flex flex--gap wrap" style="margin-top: var(--s-4);">
        <a class="btn btn--spark" href="<?= url('/contact') ?>?category=Exhibitor">Start onboarding</a>
        <a class="btn btn--link" href="mailto:expo@munichtechexpo.com">expo@munichtechexpo.com</a>
      </div>
    </div>
  </div>
</section>
