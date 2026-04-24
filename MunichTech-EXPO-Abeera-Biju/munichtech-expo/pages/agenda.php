<?php
$agenda = load_data('agenda');
$speakers = load_data('speakers');
$speakerById = [];
foreach ($speakers as $s) $speakerById[$s['id']] = $s;

// Build set of tracks for filter chips
$allTracks = [];
foreach ($agenda as $day) {
    foreach ($day['sessions'] as $s) $allTracks[$s['track']] = true;
}
$allTracks = array_keys($allTracks);
sort($allTracks);
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Agenda</div>
    <h1>A complete, filterable program.</h1>
    <p class="lead">
      The 2026 local edition and the 2027 flagship share a single agenda feed. Filter by
      edition or track — every session links back to its speaker and stage.
    </p>
    <p class="mono muted" style="margin-top: var(--s-4);">
      Data source · <a href="<?= url('/data/agenda.json') ?>">/data/agenda.json</a> · editable without touching templates.
    </p>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="filters" data-filter-group data-filter-target="[data-agenda-item]">
      <button class="filter is-active" data-filter="all">All sessions</button>
      <button class="filter" data-filter="2026">2026 · Local</button>
      <button class="filter" data-filter="2027">2027 · Flagship</button>
      <span style="flex: 1;"></span>
      <?php foreach ($allTracks as $t): ?>
        <button class="filter" data-filter="track-<?= e($t) ?>"><?= e(ucfirst($t)) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <?php foreach ($agenda as $day): ?>
      <div class="agenda">
        <header class="agenda__day">
          <?= edition_chip($day['year']) ?>
          <h3 style="font-size: var(--step-3);">Day <?= (int)$day['day'] ?> · <?= e($day['date']) ?></h3>
          <span class="mono muted">· <?= e($day['label']) ?></span>
        </header>

        <?php foreach ($day['sessions'] as $sess):
          $tags = [$day['year'], 'track-' . $sess['track']];
          $speaker = $sess['speaker'] ?? null;
          $speakerRow = $speaker && isset($speakerById[$speaker]) ? $speakerById[$speaker] : null;
        ?>
        <div class="agenda__row" data-agenda-item data-tags="<?= e(implode(' ', $tags)) ?>">
          <div class="agenda__time"><?= e($sess['time']) ?></div>
          <div class="agenda__title"><?= e($sess['title']) ?></div>
          <div class="agenda__who">
            <?= e($sess['who']) ?>
            <?php if ($speakerRow): ?>
              <span class="mono muted" style="display: block; margin-top: 2px;"><?= e($speakerRow['track']) ?> · <?= e($speakerRow['topic']) ?></span>
            <?php endif; ?>
          </div>
          <div class="agenda__tag">
            <?= edition_chip($day['year']) ?>
            <span class="chip" style="margin-top: 6px; display: inline-flex;"><?= e($sess['track']) ?></span>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="callout">
      <div class="mono muted">Dynamic by design</div>
      <h3 style="margin: var(--s-2) 0;">The agenda is driven by a single JSON file.</h3>
      <p class="muted" style="margin: 0;">
        The same template renders both editions. Sessions automatically inherit their
        speaker data via an <span class="mono">id</span> lookup, so edits propagate across
        the site. A lightweight migration to MySQL would swap <span class="mono">load_data()</span>
        for a PDO call — no template changes.
      </p>
    </div>
  </div>
</section>
