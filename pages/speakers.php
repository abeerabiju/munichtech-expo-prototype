<?php
$speakers = load_data('speakers');

// Sort by edition then name
usort($speakers, fn($a, $b) => ($a['year'] <=> $b['year']) ?: strcmp($a['name'], $b['name']));
$tracks = array_unique(array_column($speakers, 'track'));
sort($tracks);
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Speakers</div>
    <h1>Program, not pitches.</h1>
    <p class="lead">
      Every speaker here is confirmed — with a topic, a track, and a slot. Filter by
      edition or topic area. Full bios link through to their session in the agenda.
    </p>
    <p class="mono muted" style="margin-top: var(--s-4);">
      <?= count($speakers) ?> confirmed speakers · six tracks · two editions
    </p>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="filters" data-filter-group data-filter-target="[data-speaker]">
      <button class="filter is-active" data-filter="all">Everyone</button>
      <button class="filter" data-filter="2026">2026 · Local</button>
      <button class="filter" data-filter="2027">2027 · Flagship</button>
      <span style="flex:1"></span>
      <?php foreach ($tracks as $t): ?>
        <button class="filter" data-filter="t-<?= e(str_replace(' ', '-', strtolower($t))) ?>"><?= e($t) ?></button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid grid--3">
      <?php foreach ($speakers as $s):
        $initials = '';
        foreach (preg_split('/\s+/', $s['name']) as $part) $initials .= mb_substr($part, 0, 1);
        $tags = [$s['year'], 't-' . str_replace(' ', '-', strtolower($s['track']))];
      ?>
      <article class="speaker reveal" data-speaker data-tags="<?= e(implode(' ', $tags)) ?>">
        <div class="speaker__photo"><?= e(mb_substr($initials, 0, 2)) ?></div>
        <div class="flex flex--between" style="align-items: center;"><?= edition_chip($s['year']) ?><span class="mono muted"><?= e($s['track']) ?></span></div>
        <h3 class="speaker__name"><?= e($s['name']) ?></h3>
        <div class="speaker__role"><?= e($s['title']) ?> · <?= e($s['org']) ?></div>
        <p class="muted" style="font-size: .9rem; margin: 0;"><?= e($s['bio']) ?></p>
        <div class="speaker__topic"><?= e($s['topic']) ?></div>
        <div class="mono muted" style="font-size: .72rem;"><?= e($s['session']) ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section--tight">
  <div class="shell">
    <div class="callout">
      <div class="mono muted">Open call</div>
      <h3 style="margin: var(--s-2) 0;">Applications for the 2027 speaker program close 15 October 2026.</h3>
      <p class="muted">Two rounds of review · applied topics only · no sales pitches.</p>
      <div class="flex flex--gap wrap" style="margin-top: var(--s-4);">
        <a class="btn" href="<?= url('/contact') ?>?category=Speaker">Apply to speak</a>
        <a class="btn btn--link" href="<?= url('/research') ?>">Apply as research speaker</a>
      </div>
    </div>
  </div>
</section>
