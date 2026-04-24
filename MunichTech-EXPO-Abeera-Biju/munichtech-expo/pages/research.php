<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Research &amp; Innovation</div>
    <h1>An applied research stage, not another academic poster session.</h1>
    <p class="lead">
      MunichTech EXPO's Research Track exists for the moment between the paper and the
      product. We want researchers whose work is about to meet an industry problem —
      and the industry people most likely to run with it.
    </p>
    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn" href="#submit">Submit research</a>
      <a class="btn btn--ghost" href="<?= url('/tickets') ?>#research">Research Speaker Ticket · €499</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid grid--3">
      <div class="card">
        <div class="card__meta">Formats</div>
        <h3 class="card__title">Research Stage · Day 2–3</h3>
        <p class="muted">20-minute applied research talks. Mandatory "from bench to production" angle. No survey papers.</p>
      </div>
      <div class="card">
        <div class="card__meta">Formats</div>
        <h3 class="card__title">Poster session · Hall A3</h3>
        <p class="muted">80+ posters · 2 hours · industrial attendees + investors walking the floor actively recruiting for projects.</p>
      </div>
      <div class="card">
        <div class="card__meta">Formats</div>
        <h3 class="card__title">Research → Industry bridge</h3>
        <p class="muted">Curated 1:1 slots between research speakers and corporate R&amp;D heads — pre-booked via the platform.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="eyebrow">Disciplines · 2027 call</div>
    <h2>Six applied research tracks.</h2>

    <div class="grid grid--3" style="margin-top: var(--s-6);">
      <?php
      $tracks = [
        ['AI Safety &amp; Alignment', 'Industrial deployment · regulated AI · red-teaming'],
        ['Applied Quantum', 'Sensing · simulation · early algorithmic wins'],
        ['Biotech / Protein Design', 'Generative models · cell biology · drug discovery'],
        ['Climate Hardware', 'Batteries · carbon capture · materials science'],
        ['Robotics &amp; Embodied AI', 'Warehouse · surgical · outdoor'],
        ['Semiconductors &amp; Hardware', 'Fabless design · edge accelerators · RISC-V'],
      ];
      foreach ($tracks as $t): ?>
        <article class="card">
          <div class="card__meta">Track</div>
          <h3 class="card__title" style="font-size: var(--step-2);"><?= $t[0] ?></h3>
          <p class="muted" style="margin: 0;"><?= e($t[1]) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section id="submit" class="section">
  <div class="shell">
    <div class="grid" style="grid-template-columns: 1.2fr .8fr; gap: var(--s-7);">
      <form class="form" action="<?= url('/api/submit-contact.php') ?>" method="post" data-ajax="yes">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="category" value="Research">

        <div class="eyebrow">Research submission</div>
        <div class="field--row">
          <div class="field"><label>Researcher name *</label><input required name="name"></div>
          <div class="field"><label>Email *</label><input required type="email" name="email"></div>
        </div>
        <div class="field--row">
          <div class="field"><label>Affiliation</label><input name="university" placeholder="TUM · Fraunhofer · MPI · ETH · Inria…"></div>
          <div class="field"><label>Format *</label>
            <select required name="looking_for">
              <option value="">Select…</option>
              <option>20-min talk</option>
              <option>Poster session</option>
              <option>Both (we'll decide)</option>
            </select>
          </div>
        </div>
        <div class="field"><label>Topic + industrial angle *</label>
          <textarea required name="message" placeholder="One paragraph: what the work is, what industrial problem it addresses, which companies should care."></textarea>
        </div>
        <div class="flex flex--between">
          <p class="muted" style="font-size: .85rem; margin: 0;">Research Speaker Ticket is €499 and includes Day 2–3 access plus the poster session.</p>
          <button class="btn btn--spark" type="submit">Submit <span class="btn__arrow">→</span></button>
        </div>
        <div data-form-status aria-live="polite" class="mono" style="font-size: .85rem; color: var(--ink-soft);"></div>
      </form>

      <aside class="stack stack--lg">
        <div class="card">
          <div class="card__meta">Review</div>
          <ul class="stack mono-row" style="list-style: none; padding: 0; margin: 0;">
            <li>◆ Reviewed by a 9-person committee</li>
            <li>◆ Two rounds · industrial relevance weighted</li>
            <li>◆ Decision by 15 October 2026 (for 2027 edition)</li>
          </ul>
        </div>
        <div class="card">
          <div class="card__meta">Publication</div>
          <p class="muted" style="margin: 0;">Every accepted talk is recorded and released open-access · posters appear in the MunichTech research archive.</p>
        </div>
      </aside>
    </div>
  </div>
</section>
