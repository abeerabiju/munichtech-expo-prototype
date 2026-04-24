<?php
/** @var array $EDITIONS */
/** @var array $PERSONAS */
$speakers = load_data('speakers');
$startups = load_data('startups');
$challenges = load_data('challenges');
$featuredSpeakers = array_slice($speakers, 0, 4);
$featuredStartups = array_slice($startups, 0, 6);
?>

<!-- HERO ================================================================ -->
<section class="hero">
  <div class="shell">
    <div class="hero__grid">
      <div>
        <div class="flex flex--gap wrap" style="margin-bottom: var(--s-4);">
          <span class="chip chip--live">Applications open</span>
          <span class="chip chip--2026">2026 · Local Edition</span>
          <span class="chip chip--2027">2027 · Flagship</span>
        </div>

        <div class="eyebrow">Europe's applied innovation stage · Munich</div>

        <h1 class="hero__title">
          Two editions.<br>
          One ecosystem where <em>builders</em><br>
          actually meet <em>buyers</em>.
        </h1>

        <p class="lead">
          MunichTech EXPO is a two-step platform: a compact, hackathon-led local
          edition in September 2026, and a full flagship conference &amp; expo in March 2027.
          One narrative. One network. Priced so that students, founders and enterprise can share a room.
        </p>

        <div class="flex flex--gap wrap" style="margin-top: var(--s-6);">
          <a class="btn" href="<?= url('/tickets') ?>">Get tickets <span class="btn__arrow">→</span></a>
          <a class="btn btn--ghost" href="<?= url('/hackathon') ?>">Join the hackathon</a>
          <a class="btn btn--link" href="<?= url('/hackathon/submit') ?>">Submit a challenge</a>
        </div>
      </div>

      <aside class="hero__facts">
        <div class="hero__fact">
          <span class="k">Next up · Local Edition</span>
          <span class="v">20–21 Sept 2026</span>
          <span class="mono muted" data-countdown="2026-09-20T09:00:00+02:00">—</span>
        </div>
        <div class="hero__fact">
          <span class="k">Flagship · 2027</span>
          <span class="v">3–5 March 2027</span>
          <span class="mono muted">Messe München · A1–A4</span>
        </div>
        <div class="hero__fact">
          <span class="k">Current ecosystem</span>
          <span class="v">27 sponsors · 12 challenges · 80+ startups</span>
        </div>
      </aside>
    </div>
  </div>
</section>

<!-- PERSONA STRIP ======================================================= -->
<section class="section--flush">
  <div class="shell" style="padding-top: var(--s-7); padding-bottom: var(--s-4);">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-5);">
      <div>
        <div class="eyebrow">Enter the ecosystem</div>
        <h2 style="margin-top: var(--s-3);">Pick your role. We'll match the rest.</h2>
      </div>
      <p class="muted" style="max-width: 36ch;">
        MunichTech EXPO is a matchmaking platform first, a conference second.
        Everything on this site is filtered by how you want to participate.
      </p>
    </div>
  </div>

  <div class="shell">
    <div class="personas">
      <?php
      $i = 0;
      foreach ($PERSONAS as $slug => $p):
        $i++;
      ?>
      <a class="persona" href="<?= url($p['href']) ?>">
        <span class="persona__num">0<?= $i ?> / 08</span>
        <span class="persona__label">I'm a <?= e(strtolower($p['label'])) ?></span>
        <span class="persona__verb"><?= e($p['verb']) ?> <span aria-hidden="true">→</span></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- EDITION SPLIT ======================================================= -->
<section class="section">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <div class="eyebrow">Two-step platform</div>
        <h2 style="margin-top: var(--s-3);">The warm-up and the main event.</h2>
      </div>
      <p class="muted" style="max-width: 40ch;">
        The 2026 local edition is deliberately small and hackathon-led. The 2027
        flagship is the full ecosystem — expo, conference, investors, research, talent.
      </p>
    </div>

    <article class="split reveal">
      <!-- 2026 cell -->
      <div class="split__cell split__cell--2026">
        <div class="flex flex--between wrap" style="gap: var(--s-3);">
          <span class="chip chip--2026">2026 · Local Edition</span>
          <span class="mono muted">20–21 Sept 2026</span>
        </div>

        <h3 style="font-size: var(--step-4); margin-top: var(--s-3);">
          Compact. Affordable. Hackathon-led.
        </h3>

        <p>
          A two-day local-first warm-up: six curated talks, six corporate challenges,
          200 hackers, 120 startups, community night at a Munich biergarten.
          Designed to be unintimidating — €9 for students, free for speakers and volunteers.
        </p>

        <ul class="stack mono-row" style="list-style: none; padding: 0; margin: var(--s-3) 0;">
          <li>◆ Hackathon with 6 corporate challenges (€10k prize pool)</li>
          <li>◆ Curated talks · 6 speakers · community focus</li>
          <li>◆ Startup mini-showcase · €149 tables</li>
          <li>◆ Tickets from <b style="color: var(--ink);">€9</b> (student) · from <b style="color: var(--ink);">€29</b> (general)</li>
        </ul>

        <div class="flex flex--gap wrap" style="margin-top: auto;">
          <a class="btn" href="<?= url('/event') ?>#e2026">View the 2026 edition</a>
          <a class="btn btn--link" href="<?= url('/tickets') ?>#e2026">See 2026 pricing</a>
        </div>
      </div>

      <!-- 2027 cell -->
      <div class="split__cell split__cell--2027">
        <div class="flex flex--between wrap" style="gap: var(--s-3);">
          <span class="chip chip--2027">2027 · Flagship</span>
          <span class="mono">3–5 March 2027</span>
        </div>

        <h3 style="font-size: var(--step-4); margin-top: var(--s-3);">
          Three days. Full ecosystem. Premium positioning.
        </h3>

        <p>
          The flagship brings together 12,000 attendees across conference, expo,
          investor track, research stage and talent hub. Six tracks, 120+ speakers,
          40+ sponsors, a dedicated hiring floor and the €50k main hackathon final.
        </p>

        <ul class="stack mono-row" style="list-style: none; padding: 0; margin: var(--s-3) 0;">
          <li>◆ Main stage · 6 tracks · 120+ speakers</li>
          <li>◆ Full expo floor (4 halls) · startup pods to enterprise pavilions</li>
          <li>◆ Investor Day · VIP dinner · Research poster session</li>
          <li>◆ Tickets from <b>€99</b> (student) · Investor <b>€1,499</b> · VIP <b>€2,499</b></li>
        </ul>

        <div class="flex flex--gap wrap" style="margin-top: auto;">
          <a class="btn" href="<?= url('/event') ?>#e2027">View the 2027 edition</a>
          <a class="btn btn--link" style="color: var(--paper); border-color: var(--paper);" href="<?= url('/tickets') ?>#e2027">See 2027 pricing</a>
        </div>
      </div>
    </article>
  </div>
</section>

<!-- KPI STRIP =========================================================== -->
<section>
  <div class="shell">
    <div class="kpi-row reveal">
      <div class="kpi"><span class="kpi__n">12,000</span><span class="kpi__k">expected attendees · 2027</span></div>
      <div class="kpi"><span class="kpi__n">120+</span><span class="kpi__k">speakers across 6 tracks</span></div>
      <div class="kpi"><span class="kpi__n">40+</span><span class="kpi__k">confirmed sponsors &amp; partners</span></div>
      <div class="kpi"><span class="kpi__n">€50k</span><span class="kpi__k">hackathon prize pool</span></div>
    </div>
  </div>
</section>

<!-- WHY JOIN ============================================================ -->
<section class="section">
  <div class="shell">
    <div class="eyebrow">Why MunichTech</div>
    <h2>Munich, not Berlin or Lisbon — and here's why that matters.</h2>

    <div class="grid grid--3 reveal" style="margin-top: var(--s-6);">

      <article class="card">
        <div class="card__head">
          <span class="card__meta">01 · Density</span>
          <span class="chip">Industrial</span>
        </div>
        <h3 class="card__title">The right people are already here.</h3>
        <p class="muted">
          TUM, Fraunhofer, Max Planck, UnternehmerTUM, plus BMW, Siemens, Allianz,
          Munich Re, SAP Labs, Celonis, Isar Aerospace and the largest concentration
          of applied-AI talent in Europe — all within one S-Bahn ride.
        </p>
      </article>

      <article class="card">
        <div class="card__head">
          <span class="card__meta">02 · Matchmaking</span>
          <span class="chip">Platform</span>
        </div>
        <h3 class="card__title">A platform, not a poster.</h3>
        <p class="muted">
          Every attendee picks a role: company, startup, investor, researcher, student.
          The agenda, sponsor areas, hackathon pairings and hiring floor are filtered
          against those roles — before, during and after the event.
        </p>
      </article>

      <article class="card">
        <div class="card__head">
          <span class="card__meta">03 · Price</span>
          <span class="chip">Inclusive</span>
        </div>
        <h3 class="card__title">Priced so everyone shows up.</h3>
        <p class="muted">
          Student, researcher and job-seeker passes start at €9 in 2026 and €99 in 2027.
          Volunteers and speakers attend free. Premium passes support the subsidy —
          not the other way around.
        </p>
      </article>

    </div>
  </div>
</section>

<!-- HACKATHON CALLOUT =================================================== -->
<section class="section--tight">
  <div class="shell">
    <div class="callout reveal">
      <div class="flex flex--between wrap" style="gap: var(--s-5); align-items: flex-end;">
        <div style="max-width: 60ch;">
          <div class="eyebrow" style="color: var(--munich-blue);">Hackathon · both editions</div>
          <h3 style="margin: var(--s-3) 0;">Real problems from real companies. €50k in prizes, pilot contracts and mentor time.</h3>
          <p class="muted" style="margin: 0;">
            In 2026 we run six corporate challenges with a €10k pool. In 2027 the hackathon
            scales to twelve challenges, a €50k prize pool and a dedicated main-stage final.
            Students team with startups. Startups get pilots. Companies get solutions.
          </p>
        </div>
        <div class="flex flex--gap wrap">
          <a class="btn" href="<?= url('/hackathon') ?>">Join the hackathon</a>
          <a class="btn btn--ghost" href="<?= url('/hackathon/submit') ?>">Submit a challenge</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURED SPEAKERS =================================================== -->
<section class="section">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <div class="eyebrow">Speakers · wave one</div>
        <h2 style="margin-top: var(--s-3);">Program, not pitches.</h2>
      </div>
      <a class="btn btn--link" href="<?= url('/speakers') ?>">See the full program →</a>
    </div>

    <div class="grid grid--2 reveal">
      <?php foreach ($featuredSpeakers as $s):
        $initials = '';
        foreach (preg_split('/\s+/', $s['name']) as $part) $initials .= mb_substr($part, 0, 1);
      ?>
      <article class="speaker">
        <div class="speaker__photo"><?= e(mb_substr($initials, 0, 2)) ?></div>
        <div class="flex flex--between" style="align-items: center;"><?= edition_chip($s['year']) ?><span class="mono muted"><?= e($s['track']) ?></span></div>
        <h3 class="speaker__name"><?= e($s['name']) ?></h3>
        <div class="speaker__role"><?= e($s['title']) ?> · <?= e($s['org']) ?></div>
        <div class="speaker__topic"><?= e($s['topic']) ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FEATURED STARTUPS =================================================== -->
<section class="section--tight">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-5);">
      <div>
        <div class="eyebrow">Startups · exhibiting</div>
        <h2 style="margin-top: var(--s-3);">Early signals, already.</h2>
      </div>
      <a class="btn btn--link" href="<?= url('/startups') ?>">Full startup list →</a>
    </div>

    <div class="grid grid--3 reveal">
      <?php foreach ($featuredStartups as $s): ?>
      <article class="card">
        <div class="card__head">
          <span class="card__meta"><?= e($s['sector']) ?> · <?= e($s['stage']) ?></span>
          <?= edition_chip($s['year']) ?>
        </div>
        <h3 class="card__title" style="font-size: var(--step-2);"><?= e($s['name']) ?></h3>
        <p class="muted" style="margin: 0;"><?= e($s['blurb']) ?></p>
        <div class="mono muted"><?= e($s['city']) ?></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA STRIP =========================================================== -->
<section class="section">
  <div class="shell">
    <div class="split reveal" style="border-color: var(--ink);">
      <div class="split__cell" style="background: var(--ink); color: var(--paper);">
        <div class="eyebrow" style="color: var(--edition-2027-accent);">Ready?</div>
        <h2 style="color: var(--paper); margin-top: var(--s-3);">Three ways to get on the map this week.</h2>
        <p style="color: color-mix(in srgb, var(--paper) 75%, transparent); max-width: 46ch;">
          Tickets are live. Hackathon is open. Companies can post a challenge in under ten minutes.
        </p>
      </div>
      <div class="split__cell">
        <ul class="stack stack--lg" style="list-style: none; padding: 0; margin: 0;">
          <li class="flex flex--between" style="align-items: baseline; gap: var(--s-4);">
            <div>
              <div class="mono muted">Individual</div>
              <div style="font-family: var(--font-display); font-size: var(--step-2);">Get a ticket</div>
            </div>
            <a class="btn" href="<?= url('/tickets') ?>">Tickets →</a>
          </li>
          <li class="flex flex--between" style="align-items: baseline; gap: var(--s-4);">
            <div>
              <div class="mono muted">Company</div>
              <div style="font-family: var(--font-display); font-size: var(--step-2);">Submit a challenge</div>
            </div>
            <a class="btn btn--ghost" href="<?= url('/hackathon/submit') ?>">Submit →</a>
          </li>
          <li class="flex flex--between" style="align-items: baseline; gap: var(--s-4);">
            <div>
              <div class="mono muted">Startup · investor · speaker</div>
              <div style="font-family: var(--font-display); font-size: var(--step-2);">Apply as participant</div>
            </div>
            <a class="btn btn--ghost" href="<?= url('/contact') ?>">Apply →</a>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>
