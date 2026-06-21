<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Talent Hub</div>
    <h1>For students, graduates and job seekers — MunichTech EXPO is a door, not a booth.</h1>
    <p class="lead">
      A dedicated floor, a hiring pipeline, a hackathon to prove yourself on, and a
      ticket price that won't stop you from showing up. 2026 is €9. 2027 is €49.
    </p>

    <div class="flex flex--gap wrap" style="margin-top: var(--s-5);">
      <a class="btn" href="<?= url('/tickets') ?>#talent">Talent ticket · €49</a>
      <a class="btn btn--ghost" href="#apply">Apply to Talent Hub</a>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid grid--3">
      <div class="card">
        <div class="card__meta">Why join</div>
        <h3 class="card__title">Real companies. Direct conversations.</h3>
        <p class="muted">BMW, Celonis, Siemens, Allianz, Helsing, SAP, Speedinvest and a dozen more actively hire from the Talent Hub. No career-fair queues — booked 1:1 slots.</p>
      </div>
      <div class="card">
        <div class="card__meta">How it works</div>
        <h3 class="card__title">Upload a CV, get matched.</h3>
        <p class="muted">Pre-event: our platform matches you to 3–5 hiring partners. On-site: 20-minute slots in private interview zones. Post-event: CV database stays live for 90 days.</p>
      </div>
      <div class="card">
        <div class="card__meta">What's different</div>
        <h3 class="card__title">The hackathon is your portfolio.</h3>
        <p class="muted">Hiring partners sit in the jury. Many first-round offers after MunichTech come from what teams built on-site — not from CVs.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="eyebrow">For companies</div>
    <h2>Hiring packages · both editions</h2>

    <div class="grid grid--2" style="margin-top: var(--s-6);">
      <div>
        <div class="flex flex--gap" style="align-items: center; margin-bottom: var(--s-4);">
          <?= edition_chip('2026') ?><span class="mono muted">Small, focused, Munich-first pool.</span>
        </div>
        <div class="stack">
          <div class="ticket">
            <div><div class="ticket__name">Talent Booth (small)</div><div class="ticket__desc">One 2×2m booth · two interview chairs · branded totem</div></div>
            <div class="ticket__price">€250</div>
          </div>
          <div class="ticket">
            <div><div class="ticket__name">Job Listing Package</div><div class="ticket__desc">Up to 5 active job postings on the MunichTech board</div></div>
            <div class="ticket__price">€99</div>
          </div>
          <div class="ticket">
            <div><div class="ticket__name">CV Access Add-on</div><div class="ticket__desc">Filtered CV database access for 30 days post-event</div></div>
            <div class="ticket__price">€149</div>
          </div>
        </div>
      </div>

      <div>
        <div class="flex flex--gap" style="align-items: center; margin-bottom: var(--s-4);">
          <?= edition_chip('2027') ?><span class="mono muted">Full hiring floor · 4,000 candidate pool.</span>
        </div>
        <div class="stack">
          <div class="ticket ticket--feature">
            <div><div class="ticket__name">Hiring Booth</div><div class="ticket__desc">Hall A3 · dedicated interview pods · 3-day presence</div></div>
            <div class="ticket__price">€3,000</div>
          </div>
          <div class="ticket">
            <div><div class="ticket__name">Employer Branding Package</div><div class="ticket__desc">Logo on hub · printed shortlist in attendee bag · lounge branding</div></div>
            <div class="ticket__price">€5,000</div>
          </div>
          <div class="ticket">
            <div><div class="ticket__name">Resume Database Access</div><div class="ticket__desc">Unlimited filtered search for 90 days post-event</div></div>
            <div class="ticket__price">€1,000</div>
          </div>
          <div class="ticket">
            <div><div class="ticket__name">Interview Zone Add-on</div><div class="ticket__desc">Private branded interview room on Day 2</div></div>
            <div class="ticket__price">€1,500</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="apply" class="section">
  <div class="shell">
    <div class="grid" style="grid-template-columns: 1.2fr .8fr; gap: var(--s-7);">
      <form class="form" action="<?= url('/api/submit-contact.php') ?>" method="post" data-ajax="yes">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
        <input type="hidden" name="category" value="Talent">

        <div class="eyebrow">Join the Talent Hub</div>
        <div class="field--row">
          <div class="field"><label>Name *</label><input required name="name"></div>
          <div class="field"><label>Email *</label><input required type="email" name="email"></div>
        </div>
        <div class="field--row">
          <div class="field"><label>University / Program</label><input name="university" placeholder="TUM · LMU · your program"></div>
          <div class="field"><label>Looking for *</label>
            <select required name="looking_for">
              <option value="">Select…</option>
              <option>Internship</option>
              <option>Working-student role</option>
              <option>Full-time · graduate</option>
              <option>Full-time · experienced</option>
              <option>Research / PhD</option>
            </select>
          </div>
        </div>
        <div class="field"><label>Short profile</label>
          <textarea name="message" placeholder="What you work on · stack · fields you care about"></textarea>
        </div>
        <div class="flex flex--between">
          <p class="muted" style="font-size: .85rem; margin: 0;">By submitting you agree to your profile being matched with hiring partners.</p>
          <button class="btn btn--spark" type="submit">Join the hub <span class="btn__arrow">→</span></button>
        </div>
        <div data-form-status aria-live="polite" class="mono" style="font-size: .85rem; color: var(--ink-soft);"></div>
      </form>

      <aside class="stack stack--lg">
        <div class="card">
          <div class="card__meta">Eligibility</div>
          <p class="muted" style="margin: 0;">Open to students (any institution), graduates within 3 years, and experienced job-seekers across engineering, data, product, design and research.</p>
        </div>
        <div class="card" style="background: var(--ink); color: var(--paper);">
          <div class="card__meta" style="color: var(--edition-2027-accent);">Ticket subsidy</div>
          <p style="color: color-mix(in srgb, var(--paper) 80%, transparent); margin: 0;">Students from Ukrainian and non-EU displaced programs qualify for free passes both years. <a style="color: var(--paper); border-bottom: 1px solid var(--paper);" href="<?= url('/contact') ?>">Ask us →</a></p>
        </div>
      </aside>
    </div>
  </div>
</section>
