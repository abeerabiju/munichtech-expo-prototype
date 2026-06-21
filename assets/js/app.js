/* MunichTech EXPO — small JS layer.
 * Vanilla only. Scoped behaviors only where they add real value.
 */

(() => {
  'use strict';

  // Mobile nav toggle -----------------------------------------------------
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // Reveal-on-scroll ------------------------------------------------------
  const revealTargets = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealTargets.length) {
    const io = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in');
          io.unobserve(entry.target);
        }
      }
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealTargets.forEach(el => io.observe(el));
  } else {
    revealTargets.forEach(el => el.classList.add('is-in'));
  }

  // Agenda / speaker filtering -------------------------------------------
  document.querySelectorAll('[data-filter-group]').forEach(group => {
    const buttons = group.querySelectorAll('[data-filter]');
    const targetSel = group.getAttribute('data-filter-target');
    const items = document.querySelectorAll(targetSel);

    buttons.forEach(btn => {
      btn.addEventListener('click', () => {
        const value = btn.getAttribute('data-filter');
        buttons.forEach(b => b.classList.toggle('is-active', b === btn));

        items.forEach(item => {
          const tags = (item.getAttribute('data-tags') || '').split(/\s+/);
          const show = value === 'all' || tags.includes(value);
          item.style.display = show ? '' : 'none';
        });
      });
    });
  });

  // Countdown to next edition --------------------------------------------
  const cd = document.querySelector('[data-countdown]');
  if (cd) {
    const target = new Date(cd.getAttribute('data-countdown')).getTime();
    const render = () => {
      const diff = target - Date.now();
      if (diff < 0) { cd.textContent = 'Live now'; return; }
      const d = Math.floor(diff / 86400000);
      const h = Math.floor((diff % 86400000) / 3600000);
      const m = Math.floor((diff % 3600000) / 60000);
      cd.textContent = `${d}d · ${h}h · ${m}m`;
    };
    render();
    setInterval(render, 30000);
  }

  // Form AJAX-lite (progressive enhancement) ------------------------------
  document.querySelectorAll('form[data-ajax]').forEach(form => {
    form.addEventListener('submit', async (ev) => {
      // Let non-JS fallback work too; only enhance if this is a "real" submit
      if (form.getAttribute('data-ajax') !== 'yes') return;
      ev.preventDefault();
      const btn = form.querySelector('button[type="submit"]');
      if (btn) { btn.disabled = true; btn.dataset.label = btn.textContent; btn.textContent = 'Sending…'; }
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'fetch' } });
        const json = await res.json().catch(() => ({}));
        const status = form.querySelector('[data-form-status]');
        if (res.ok && json.ok) {
          form.reset();
          if (status) { status.textContent = json.message || 'Received — we\'ll be in touch.'; status.dataset.state = 'ok'; }
        } else {
          if (status) { status.textContent = json.message || 'Something went wrong. Please try again.'; status.dataset.state = 'err'; }
        }
      } catch (e) {
        const status = form.querySelector('[data-form-status]');
        if (status) { status.textContent = 'Network error. Please try again.'; status.dataset.state = 'err'; }
      } finally {
        if (btn) { btn.disabled = false; btn.textContent = btn.dataset.label || 'Submit'; }
      }
    });
  });

})();
