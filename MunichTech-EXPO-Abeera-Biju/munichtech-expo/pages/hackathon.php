<?php
$challenges = load_data('challenges');
$by2026 = array_values(array_filter($challenges, fn($c) => $c['edition'] === '2026'));
$by2027 = array_values(array_filter($challenges, fn($c) => $c['edition'] === '2027'));
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Hackathon</div>
    <h1>Real problems from real companies. €50k in prizes. Pilot contracts on the table.</h1>
    <p class="lead">
      The MunichTech hackathon isn't a branded side room. It's the spine the rest of the
      platform is built on: companies post problems, students team with startups, solutions
      become pilots, pilots become companies.
    </p>

    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn" href="<?= url('/hackathon/submit') ?>">Submit a challenge</a>
      <a class="btn btn--ghost" href="<?= url('/contact') ?>?category=Hackathon">Join as hacker</a>
      <a class="btn btn--link" href="<?= url('/contact') ?>?category=Hackathon">Apply as mentor / judge</a>
    </div>
  </div>
</section>

<!-- HOW IT WORKS ======================================================== -->
<section class="section">
  <div class="shell">
    <div class="eyebrow">How it works</div>
    <h2>Three roles. One platform.</h2>

    <div class="grid grid--3" style="margin-top: var(--s-6);">

      <article class="card">
        <div class="card__head"><span class="card__meta">For · companies</span><span class="chip">Submit</span></div>
        <h3 class="card__title">Submit a real challenge.</h3>
        <ul class="stack mono-row" style="padding: 0; list-style: none;">
          <li>◆ Post a concrete, scoped problem</li>
          <li>◆ Offer a prize (cash, pilot or both)</li>
          <li>◆ Provide one mentor + one jury seat</li>
          <li>◆ Meet teams pre-vetted for you</li>
        </ul>
        <a class="btn btn--link" href="<?= url('/hackathon/submit') ?>" style="margin-top: var(--s-3);">Open submission form →</a>
      </article>

      <article class="card">
        <div class="card__head"><span class="card__meta">For · startups</span><span class="chip">Build</span></div>
        <h3 class="card__title">Turn the challenge into your next pilot.</h3>
        <ul class="stack mono-row" style="padding: 0; list-style: none;">
          <li>◆ Pair with a student team for execution</li>
          <li>◆ Demo live on day two</li>
          <li>◆ Walk out with a signed pilot, not a t-shirt</li>
          <li>◆ Showcase on the expo floor (2027)</li>
        </ul>
        <a class="btn btn--link" href="<?= url('/startups') ?>" style="margin-top: var(--s-3);">Apply as startup →</a>
      </article>

      <article class="card">
        <div class="card__head"><span class="card__meta">For · students</span><span class="chip">Solve</span></div>
        <h3 class="card__title">Work on problems nobody's solved yet.</h3>
        <ul class="stack mono-row" style="padding: 0; list-style: none;">
          <li>◆ Free-to-cheap tickets (€9 / €99)</li>
          <li>◆ Team formation matched by skill-set</li>
          <li>◆ Direct exposure to hiring partners</li>
          <li>◆ Mentors from BMW, Celonis, Fraunhofer</li>
        </ul>
        <a class="btn btn--link" href="<?= url('/talent') ?>" style="margin-top: var(--s-3);">Join Talent Hub →</a>
      </article>

    </div>
  </div>
</section>

<!-- CHALLENGES ========================================================== -->
<section class="section">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <div class="eyebrow">Challenges · confirmed</div>
        <h2 style="margin-top: var(--s-3);">Here's what hackers will actually be working on.</h2>
      </div>
      <a class="btn btn--link" href="<?= url('/hackathon/submit') ?>">Submit your own →</a>
    </div>

    <div class="grid grid--2">
      <div>
        <div class="flex flex--gap" style="align-items: center; margin-bottom: var(--s-4);">
          <?= edition_chip('2026') ?>
          <span class="mono muted">4 challenges · €10k pool</span>
        </div>
        <div class="stack">
          <?php foreach ($by2026 as $c): ?>
          <div class="ticket">
            <div>
              <div class="ticket__name"><?= e($c['title']) ?></div>
              <div class="ticket__desc"><?= e($c['company']) ?> · <?= e($c['sector']) ?> · for <?= e($c['participants']) ?></div>
            </div>
            <div class="ticket__price mono" style="font-size: .9rem;"><?= e($c['prize']) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div>
        <div class="flex flex--gap" style="align-items: center; margin-bottom: var(--s-4);">
          <?= edition_chip('2027') ?>
          <span class="mono muted">First 2 of 12 announced · €50k pool</span>
        </div>
        <div class="stack">
          <?php foreach ($by2027 as $c): ?>
          <div class="ticket ticket--feature">
            <div>
              <div class="ticket__name"><?= e($c['title']) ?></div>
              <div class="ticket__desc"><?= e($c['company']) ?> · <?= e($c['sector']) ?> · for <?= e($c['participants']) ?></div>
            </div>
            <div class="ticket__price mono" style="font-size: .9rem;"><?= e($c['prize']) ?></div>
          </div>
          <?php endforeach; ?>
          <div class="ticket" style="border-style: dashed;">
            <div>
              <div class="ticket__name muted">10 more challenges announced between Oct 2026 – Feb 2027</div>
              <div class="ticket__desc">Want yours on this list? Submission form closes 15 January 2027.</div>
            </div>
            <a class="btn btn--link" href="<?= url('/hackathon/submit') ?>">Submit →</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TIMELINE ============================================================ -->
<section class="section">
  <div class="shell">
    <div class="eyebrow">Timeline</div>
    <h2>What the hackathon weekend actually looks like.</h2>

    <div class="grid grid--2" style="margin-top: var(--s-6);">
      <div class="agenda">
        <header class="agenda__day">
          <?= edition_chip('2026') ?>
          <h3 style="font-size: var(--step-2);">20–21 September · 34 hours</h3>
        </header>
        <div class="agenda__row"><div class="agenda__time">Fri 08:30</div><div class="agenda__title">Team formation</div><div class="agenda__who">Skill-matching by platform + mentors on the floor</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Fri 10:15</div><div class="agenda__title">Challenge reveal</div><div class="agenda__who">Six corporate partners present problems live</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Fri 12:00</div><div class="agenda__title">Hack begins</div><div class="agenda__who">Mentors rotate every 2h · catering on-site</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Sat 13:00</div><div class="agenda__title">Submissions close</div><div class="agenda__who">GitHub + 90-second video deck</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Sat 14:00</div><div class="agenda__title">Demo Day</div><div class="agenda__who">Top 12 on stage · 3 min each</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Sat 16:30</div><div class="agenda__title">Awards</div><div class="agenda__who">Per-challenge winners + grand prize</div><div></div></div>
      </div>

      <div class="agenda">
        <header class="agenda__day">
          <?= edition_chip('2027') ?>
          <h3 style="font-size: var(--step-2);">3–5 March · 60 hours</h3>
        </header>
        <div class="agenda__row"><div class="agenda__time">Tue 09:00</div><div class="agenda__title">Hackathon Village opens · Hall A4</div><div class="agenda__who">12 challenge stations, 60 teams, 300 hackers</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Tue 11:00</div><div class="agenda__title">Challenge briefings on main stage</div><div class="agenda__who">All 12 sponsors present live</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Wed 10:00</div><div class="agenda__title">Mid-hack check-in</div><div class="agenda__who">Jury drops by · investor office hours</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Thu 09:00</div><div class="agenda__title">Submissions close</div><div class="agenda__who">Panel selects 20 finalists</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Thu 14:30</div><div class="agenda__title">Main-stage final</div><div class="agenda__who">Top 6 pitch in front of 2,500 attendees</div><div></div></div>
        <div class="agenda__row"><div class="agenda__time">Thu 16:30</div><div class="agenda__title">MunichTech Awards</div><div class="agenda__who">Grand prize €30k + pilot contract</div><div></div></div>
      </div>
    </div>
  </div>
</section>
