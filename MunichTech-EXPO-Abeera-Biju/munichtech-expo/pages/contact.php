<?php
$categories = ['Partnership','Sponsorship','Exhibitor','Speaker','Research','Startup','Talent','Hackathon','Media','General'];
$preset = isset($_GET['category']) && in_array($_GET['category'], $categories, true) ? $_GET['category'] : 'General';
?>

<section class="page-head">
  <div class="shell">
    <div class="eyebrow">Contact</div>
    <h1>Tell us which track you're on — we'll route you to the right person.</h1>
    <p class="lead">
      We triage the contact form every weekday. Sponsorship and press get a reply within 48h;
      everything else within 5 working days.
    </p>
  </div>
</section>

<section class="section">
  <div class="shell">
    <div class="grid" style="grid-template-columns: 1.2fr .8fr; gap: var(--s-7);">

      <form class="form" action="<?= url('/api/submit-contact.php') ?>" method="post" data-ajax="yes">
        <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">

        <div class="eyebrow">Message</div>

        <div class="field">
          <label for="category">I'm reaching out about *</label>
          <select required id="category" name="category">
            <?php foreach ($categories as $c): ?>
              <option <?= $c === $preset ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="field--row">
          <div class="field"><label>Your name *</label><input required name="name" type="text" autocomplete="name"></div>
          <div class="field"><label>Email *</label><input required name="email" type="email" autocomplete="email"></div>
        </div>

        <div class="field--row">
          <div class="field"><label>Company / organization</label><input name="company" type="text" autocomplete="organization"></div>
          <div class="field"><label>Role</label><input name="role" type="text"></div>
        </div>

        <div class="field">
          <label for="message">Message *</label>
          <textarea required id="message" name="message" placeholder="Short context helps us route quickly — what you want, which edition, and any deadline you're working against."></textarea>
        </div>

        <div class="flex flex--between wrap" style="gap: var(--s-4); align-items: center;">
          <p class="muted" style="font-size: .85rem; margin: 0; max-width: 36ch;">
            Data stays in Germany · no marketing emails · we reply from a human account.
          </p>
          <button type="submit" class="btn btn--spark">Send message <span class="btn__arrow">→</span></button>
        </div>

        <div data-form-status aria-live="polite" class="mono" style="font-size: .85rem; color: var(--ink-soft);"></div>
      </form>

      <aside class="stack stack--lg">
        <div class="card">
          <div class="card__meta">Direct emails</div>
          <ul class="stack" style="list-style: none; padding: 0; margin: 0; font-size: .95rem;">
            <li>Press · <a href="mailto:press@munichtechexpo.com">press@munichtechexpo.com</a></li>
            <li>Sponsors · <a href="mailto:partners@munichtechexpo.com">partners@munichtechexpo.com</a></li>
            <li>Exhibitors · <a href="mailto:expo@munichtechexpo.com">expo@munichtechexpo.com</a></li>
            <li>Speakers · <a href="mailto:speakers@munichtechexpo.com">speakers@munichtechexpo.com</a></li>
            <li>Talent · <a href="mailto:talent@munichtechexpo.com">talent@munichtechexpo.com</a></li>
            <li>General · <a href="mailto:hello@munichtechexpo.com">hello@munichtechexpo.com</a></li>
          </ul>
        </div>

        <div class="card" style="background: var(--ink); color: var(--paper);">
          <div class="card__meta" style="color: var(--edition-2027-accent);">Office</div>
          <p style="color: color-mix(in srgb, var(--paper) 80%, transparent); margin: 0;">
            MunichTech EXPO GmbH i.G.<br>
            c/o UnternehmerTUM<br>
            Lichtenbergstraße 6<br>
            85748 Garching bei München
          </p>
        </div>
      </aside>

    </div>
  </div>
</section>
