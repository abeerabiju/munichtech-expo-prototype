<?php
$tix2026 = [
    ['General Local Pass',                     '€29',  'Two-day access · all talks · hackathon demo day · community night.', false],
    ['Hackathon Participant Pass',             '€19',  'For team members actively hacking. Includes food and a bed slot.',    false],
    ['Startup Founder Pass',                   '€39',  'Founders of early-stage startups. Fast-tracked investor intros.',     true],
    ['Student / Researcher / Job Seeker Pass', '€9',   'Valid ID at entry. The pass we want most of the room to have.',       false],
    ['Community / Volunteer Pass',             'Free', 'For community leaders and on-site volunteers.',                       false],
    ['Speaker Pass',                           'Free', 'Included for all confirmed speakers.',                                false],
    ['Mentor / Judge Pass',                    'Free', 'Included for all 2026 hackathon mentors and jurors.',                 false],
    ['Partner Guest Pass',                     '€49',  'For partner-invited guests with broad access.',                       false],
];
$tix2027 = [
    ['General Pass',                           '€799',   'Three-day full-conference access · expo · stages · parties.',      false],
    ['Startup Pass',                           '€499',   'Founders only. Includes investor lounge + hiring floor.',          true],
    ['Investor Pass',                          '€1,499', 'VC / angel / corporate VC. Closed-door investor day + dinner.',   false],
    ['VIP Pass',                               '€2,499', 'All-access · reserved front rows · VIP lounges · speaker dinners.',false],
    ['Student / Researcher / Job Seeker Pass', '€99',    'Subsidised. Full three-day access + Talent Hub + hackathon.',     false],
    ['Research Speaker Ticket',                '€499',   'For confirmed research-track speakers + poster presenters.',      false],
    ['Talent Pass',                            '€49',    'Job-seeker-only pass · Talent Hub priority + 1:1 match slots.',   false],
];
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Tickets</div>
    <h1>Pricing that reflects the platform, not a brochure.</h1>
    <p class="lead">
      Student and researcher passes are intentionally low. Premium passes subsidise them.
      Jump to the edition you're attending.
    </p>
    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn btn--ghost" href="#e2026">2026 · Local Edition</a>
      <a class="btn" href="#e2027">2027 · Flagship Edition</a>
    </div>
  </div>
</section>

<!-- 2026 PASSES ========================================================= -->
<section id="e2026" class="section">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <?= edition_chip('2026') ?>
        <h2 style="margin-top: var(--s-4);">Local Edition · 20–21 September 2026</h2>
        <p class="muted">All passes include both days. Hackathon participants must hold a Hackathon or above pass.</p>
      </div>
      <div class="mono muted" style="align-self: end;">Early-bird pricing · all passes valid through 1 Aug 2026</div>
    </div>

    <div class="stack">
      <?php foreach ($tix2026 as $t): ?>
        <article class="ticket <?= $t[3] ? 'ticket--feature' : '' ?>">
          <div>
            <div class="ticket__name"><?= e($t[0]) ?></div>
            <div class="ticket__desc"><?= e($t[2]) ?></div>
          </div>
          <div class="ticket__price"><?= price($t[1]) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 2027 PASSES ========================================================= -->
<section id="e2027" class="section" style="background: var(--ink); color: var(--paper);">
  <div class="shell">
    <div class="flex flex--between wrap" style="gap: var(--s-4); margin-bottom: var(--s-6);">
      <div>
        <?= edition_chip('2027') ?>
        <h2 style="margin-top: var(--s-4); color: var(--paper);">Flagship Edition · 3–5 March 2027</h2>
        <p style="color: color-mix(in srgb, var(--paper) 75%, transparent);">Three-day passes. Investor and VIP passes are subject to vetting; we'll confirm within 72h of purchase.</p>
      </div>
      <div class="mono" style="color: var(--edition-2027-accent); align-self: end;">Prices rise on 1 Dec 2026</div>
    </div>

    <div class="stack">
      <?php foreach ($tix2027 as $t): ?>
        <article class="ticket" style="background: color-mix(in srgb, var(--paper) 10%, transparent); border-color: color-mix(in srgb, var(--paper) 30%, transparent); color: var(--paper);">
          <div>
            <div class="ticket__name" style="color: var(--paper);"><?= e($t[0]) ?></div>
            <div class="ticket__desc" style="color: color-mix(in srgb, var(--paper) 75%, transparent);"><?= e($t[2]) ?></div>
          </div>
          <div class="ticket__price" style="color: <?= $t[3] ? 'var(--edition-2027-accent)' : 'var(--paper)' ?>;"><?= price($t[1]) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- FAQ / FOOTNOTES ==================================================== -->
<section class="section">
  <div class="shell">
    <div class="grid grid--3">
      <div class="card">
        <div class="card__meta">Payment</div>
        <p class="muted" style="margin: 0;">Card, SEPA, Klarna, invoice. VAT-invoiced on request. Ticket issued by MunichTech EXPO GmbH i.G.</p>
      </div>
      <div class="card">
        <div class="card__meta">Refunds</div>
        <p class="muted" style="margin: 0;">Full refund up to 30 days before the event. After that, name transfer is free; cash refunds are case-by-case.</p>
      </div>
      <div class="card">
        <div class="card__meta">Group rates</div>
        <p class="muted" style="margin: 0;">Teams of 5+ get 15% off. Universities bringing 20+ students get 40%. <a href="<?= url('/contact') ?>?category=General">Get in touch</a>.</p>
      </div>
    </div>

    <div class="callout" style="margin-top: var(--s-6);">
      <div class="mono muted">Prototype note</div>
      <p class="muted" style="margin: 0;">
        For this prototype, "Buy" actions link to the contact form (category pre-selected).
        A production integration would wire Stripe Checkout or Adyen — the ticket card
        structure is already shaped to accept the handoff.
      </p>
    </div>
  </div>
</section>
