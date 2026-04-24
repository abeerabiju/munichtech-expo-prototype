</main>

<footer class="footer">
  <div class="shell footer__grid">
    <div>
      <div class="brand" style="color: var(--paper); margin-bottom: var(--s-4);">
        <span class="brand__mark" style="background: var(--paper); color: var(--ink);">M</span>
        <span>MunichTech·EXPO</span>
      </div>
      <p style="max-width: 34ch; color: color-mix(in srgb, var(--paper) 70%, transparent);">
        A two-step innovation platform. Local edition in September 2026. Flagship in March 2027.
        Built in Munich for Europe's builders, operators, investors and researchers.
      </p>
    </div>

    <div>
      <h4>Attend</h4>
      <ul>
        <li><a href="<?= url('/tickets') ?>">Tickets</a></li>
        <li><a href="<?= url('/agenda') ?>">Agenda</a></li>
        <li><a href="<?= url('/speakers') ?>">Speakers</a></li>
        <li><a href="<?= url('/event') ?>">Event details</a></li>
      </ul>
    </div>

    <div>
      <h4>Participate</h4>
      <ul>
        <li><a href="<?= url('/hackathon') ?>">Hackathon</a></li>
        <li><a href="<?= url('/startups') ?>">Startups</a></li>
        <li><a href="<?= url('/talent') ?>">Talent Hub</a></li>
        <li><a href="<?= url('/research') ?>">Research &amp; Innovation</a></li>
      </ul>
    </div>

    <div>
      <h4>Partner</h4>
      <ul>
        <li><a href="<?= url('/sponsors') ?>">Sponsor</a></li>
        <li><a href="<?= url('/exhibitors') ?>">Exhibit</a></li>
        <li><a href="<?= url('/hackathon/submit') ?>">Submit a challenge</a></li>
        <li><a href="<?= url('/contact') ?>">Press &amp; media</a></li>
      </ul>
    </div>

    <div>
      <h4>Contact</h4>
      <ul>
        <li><a href="mailto:hello@munichtechexpo.com">hello@munichtechexpo.com</a></li>
        <li><a href="<?= url('/contact') ?>">Contact form</a></li>
        <li>Messe München · Halle A1–A4</li>
        <li>Munich, Germany</li>
      </ul>
    </div>
  </div>

  <div class="shell footer__bottom">
    <div>© <?= date('Y') ?> MunichTech EXPO · Built in Munich</div>
    <div>Local Edition · 20–21 Sept 2026 &nbsp;◆&nbsp; Flagship · 3–5 March 2027</div>
    <div>
      <a href="<?= url('/about') ?>">Imprint</a>
      &nbsp;·&nbsp;
      <a href="<?= url('/about') ?>">Privacy</a>
    </div>
  </div>
</footer>

<script src="<?= url('/assets/js/app.js') ?>?v=1" defer></script>
</body>
</html>
