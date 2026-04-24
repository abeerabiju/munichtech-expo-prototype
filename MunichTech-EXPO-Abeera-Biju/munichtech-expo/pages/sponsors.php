<?php
$data = load_data('sponsors');
$editions = [
  '2026' => ['label' => 'Local Edition · 20–21 Sept 2026', 'intro' => 'Compact sponsor programme — five tiers, sharp differentiation, designed to be legible from the room.'],
  '2027' => ['label' => 'Flagship Edition · 3–5 March 2027', 'intro' => 'Full sponsor portfolio — nine tiers, including dedicated track / hackathon / research / talent partnerships.'],
];
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Sponsors</div>
    <h1>Sponsorship that shows up in the product, not just the lanyard.</h1>
    <p class="lead">
      Every sponsor tier at MunichTech EXPO is tied to a concrete surface: a track, a stage,
      a hackathon challenge, a lounge, a track name. We'd rather have ten tiers that mean something
      than thirty that don't.
    </p>

    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn btn--ghost" href="#e2026">2026 · packages</a>
      <a class="btn" href="#e2027">2027 · packages</a>
      <a class="btn btn--link" href="<?= url('/contact') ?>?category=Sponsorship">Talk to partnerships →</a>
    </div>
  </div>
</section>

<!-- Editions ============================================================ -->
<?php foreach ($editions as $year => $meta):
    $ed = $data[$year] ?? null;
    if (!$ed) continue;
    $dark = ($year === '2027');
?>
<section id="e<?= $year ?>" class="section" <?= $dark ? 'style="background: var(--ink); color: var(--paper);"' : '' ?>>
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <?= edition_chip($year) ?>
        <h2 style="margin-top: var(--s-4); <?= $dark ? 'color: var(--paper);' : '' ?>"><?= e($meta['label']) ?></h2>
        <p class="<?= $dark ? '' : 'muted' ?>" style="<?= $dark ? 'color: color-mix(in srgb, var(--paper) 80%, transparent);' : '' ?>"><?= e($meta['intro']) ?></p>
      </div>
      <div class="mono" style="<?= $dark ? 'color: var(--edition-2027-accent);' : 'color: var(--ink-muted);' ?> align-self: end;">
        <?= count($ed['tiers']) ?> tiers · <?= count($ed['confirmed']) ?> confirmed
      </div>
    </div>

    <div class="grid grid--2">
      <?php foreach ($ed['tiers'] as $tier):
        $left = $tier['seats'] - $tier['taken'];
        $cardStyle = $dark
          ? 'background: color-mix(in srgb, var(--paper) 10%, transparent); border-color: color-mix(in srgb, var(--paper) 30%, transparent); color: var(--paper);'
          : '';
      ?>
      <article class="card" style="<?= $cardStyle ?>">
        <div class="card__head">
          <span class="card__meta" style="<?= $dark ? 'color: var(--edition-2027-accent);' : '' ?>">
            <?= e($tier['label']) ?>
          </span>
          <span class="chip" style="<?= $dark ? 'background: transparent; border-color: color-mix(in srgb, var(--paper) 40%, transparent); color: var(--paper);' : '' ?>">
            <?= $left <= 0 ? 'Sold out' : $left . ' left of ' . $tier['seats'] ?>
          </span>
        </div>
        <h3 class="card__title" style="<?= $dark ? 'color: var(--paper);' : '' ?>"><?= e($tier['price']) ?></h3>
        <ul class="stack mono-row" style="list-style: none; padding: 0; margin: 0; <?= $dark ? 'color: color-mix(in srgb, var(--paper) 80%, transparent);' : '' ?>">
          <?php foreach ($tier['perks'] as $perk): ?>
            <li>◆ <?= e($perk) ?></li>
          <?php endforeach; ?>
        </ul>
        <a class="btn btn--link" style="<?= $dark ? 'color: var(--paper); border-color: var(--paper);' : '' ?>" href="<?= url('/contact') ?>?category=Sponsorship">
          Request the deck →
        </a>
      </article>
      <?php endforeach; ?>
    </div>

    <h3 style="margin: var(--s-8) 0 var(--s-4); <?= $dark ? 'color: var(--paper);' : '' ?>">Confirmed for <?= $year ?></h3>
    <div class="sponsor-grid" style="<?= $dark ? 'border-color: color-mix(in srgb, var(--paper) 25%, transparent);' : '' ?>">
      <?php foreach ($ed['confirmed'] as $c): ?>
        <div class="cell" style="<?= $dark ? 'border-color: color-mix(in srgb, var(--paper) 20%, transparent); color: var(--paper);' : '' ?>">
          <?= e($c['name']) ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

<section class="section">
  <div class="shell">
    <div class="callout">
      <div class="mono muted">Custom partnership</div>
      <h3 style="margin: var(--s-2) 0;">Don't see the right tier? We'll build one.</h3>
      <p class="muted">Track naming, dedicated curated dinners, academic collaborations, regional pavilions — partnerships at MunichTech are designed, not catalogued.</p>
      <div class="flex flex--gap wrap" style="margin-top: var(--s-4);">
        <a class="btn btn--spark" href="<?= url('/contact') ?>?category=Partnership">Talk to partnerships</a>
        <a class="btn btn--link" href="mailto:partners@munichtechexpo.com">partners@munichtechexpo.com</a>
      </div>
    </div>
  </div>
</section>
