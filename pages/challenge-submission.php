<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Challenge Submission</div>
    <h1>Post a challenge. Get a scoped solution in 48 hours.</h1>
    <p class="lead">
      Submissions are reviewed weekly by the MunichTech program team. Approved challenges are
      announced on the site at least 60 days before the relevant edition.
    </p>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid" style="grid-template-columns: 1.3fr .9fr; gap: var(--s-7);">

      <form class="form" action="<?= url('/api/submit-challenge.php') ?>" method="post" data-ajax="yes">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="eyebrow">Your company</div>

        <div class="field--row">
          <div class="field">
            <label for="company">Company name *</label>
            <input required id="company" name="company" type="text" autocomplete="organization">
          </div>
          <div class="field">
            <label for="website">Company website</label>
            <input id="website" name="website" type="url" placeholder="https://">
          </div>
        </div>

        <div class="field--row">
          <div class="field">
            <label for="contact">Contact person *</label>
            <input required id="contact" name="contact" type="text" autocomplete="name">
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input required id="email" name="email" type="email" autocomplete="email">
          </div>
        </div>

        <hr>

        <div class="eyebrow">The challenge</div>

        <div class="field">
          <label for="title">Challenge title *</label>
          <input required id="title" name="title" type="text" placeholder="e.g. Real-time defect classification on the paint line">
        </div>

        <div class="field">
          <label for="description">Challenge description *</label>
          <textarea required id="description" name="description" placeholder="What is the problem? What does a successful solution look like? What data / APIs / hardware can you provide?"></textarea>
        </div>

        <div class="field--row">
          <div class="field">
            <label for="sector">Sector *</label>
            <select required id="sector" name="sector">
              <option value="">Select…</option>
              <option>Applied AI</option>
              <option>Industrial AI</option>
              <option>Mobility</option>
              <option>Climate &amp; Energy</option>
              <option>Biotech / HealthTech</option>
              <option>Fintech / Insurtech</option>
              <option>GovTech</option>
              <option>Hardware / Robotics</option>
              <option>Other</option>
            </select>
          </div>
          <div class="field">
            <label for="edition">Edition *</label>
            <select required id="edition" name="edition">
              <option value="">Select…</option>
              <option value="2026">2026 · Local (Sept 2026)</option>
              <option value="2027">2027 · Flagship (March 2027)</option>
              <option value="both">Both editions</option>
            </select>
          </div>
        </div>

        <div class="field--row">
          <div class="field">
            <label for="solution">Expected solution type *</label>
            <select required id="solution" name="solution">
              <option value="">Select…</option>
              <option>Prototype / MVP</option>
              <option>Research proof-of-concept</option>
              <option>Business model / pilot</option>
              <option>Hardware demonstrator</option>
              <option>Open — we want to be surprised</option>
            </select>
          </div>
          <div class="field">
            <label for="participants">Preferred participant type *</label>
            <select required id="participants" name="participants">
              <option value="">Select…</option>
              <option>Students</option>
              <option>Startups</option>
              <option>Students &amp; Startups</option>
              <option>Researchers</option>
              <option>Any</option>
            </select>
          </div>
        </div>

        <div class="field--row">
          <div class="field">
            <label for="mentor">Mentor availability *</label>
            <select required id="mentor" name="mentor">
              <option value="">Select…</option>
              <option>Yes — one or more mentors on-site</option>
              <option>Remote mentor on Slack only</option>
              <option>No mentor — we'll just score submissions</option>
            </select>
          </div>
          <div class="field">
            <label for="prize">Prize offered *</label>
            <input required id="prize" name="prize" type="text" placeholder="€10,000 cash / €5k + pilot contract / scholarship etc.">
          </div>
        </div>

        <div class="field">
          <label for="followup">Follow-up interest</label>
          <select id="followup" name="followup">
            <option>Open to hiring winning team members</option>
            <option>Open to paid pilot with winning startup</option>
            <option>Open to equity / convertible note</option>
            <option>Not sure yet — let's talk</option>
          </select>
        </div>

        <div class="flex flex--between wrap" style="gap: var(--s-4); align-items: center;">
          <p class="muted" style="font-size: .85rem; margin: 0; max-width: 36ch;">
            By submitting, you agree to your challenge being listed publicly after review.
            Personal data stored in Germany · GDPR-compliant.
          </p>
          <button type="submit" class="btn btn--spark">Submit challenge <span class="btn__arrow">→</span></button>
        </div>

        <div data-form-status aria-live="polite" class="mono" style="font-size: .85rem; margin-top: var(--s-3); color: var(--ink-soft);"></div>
      </form>

      <aside class="stack stack--lg">
        <div class="card">
          <div class="card__meta">What happens next</div>
          <ul class="stack mono-row" style="list-style: none; padding: 0; margin: 0;">
            <li>◆ Team reviews within 7 working days</li>
            <li>◆ Short call to scope + confirm prize</li>
            <li>◆ Published on /hackathon with your branding</li>
            <li>◆ Teams matched to your challenge pre-event</li>
          </ul>
        </div>

        <div class="card">
          <div class="card__meta">Not sure where to start?</div>
          <h3 class="card__title" style="font-size: var(--step-2);">Here are good challenge shapes.</h3>
          <p class="muted" style="margin: 0;">
            Something a scoped student+startup team can meaningfully attack in 34 hours.
            Real data beats fake personas. Clear evaluation criteria beat vague "be creative".
          </p>
        </div>

        <div class="card" style="background: var(--ink); color: var(--paper);">
          <div class="card__meta" style="color: var(--edition-2027-accent);">Already a sponsor?</div>
          <p style="color: color-mix(in srgb, var(--paper) 80%, transparent); margin: 0;">
            Hackathon sponsorship includes an automatic challenge slot.
            <a style="color: var(--paper); border-bottom: 1px solid var(--paper);" href="<?= url('/sponsors') ?>">See sponsor packages →</a>
          </p>
        </div>
      </aside>

    </div>
  </div>
</section>
