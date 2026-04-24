# MunichTech EXPO — Prototype

A PHP full-stack prototype of a two-edition innovation platform:
a compact **Local Edition** in September 2026 and the **Flagship** in March 2027.
Built in 24 hours for the MunichTech EXPO technical evaluation.

Live-feel features: persona-driven matchmaking, JSON-backed agenda & speakers,
functional challenge / contact / talent / research submissions, exact pricing for
tickets / sponsors / exhibitors / talent, CSRF-protected forms with progressive
enhancement, edition-aware theming throughout.

---

## 1 · Run it locally (2 minutes)

### Option A — PHP built-in server (fastest)

    cd munichtech-expo
    php -S localhost:8000 router.php

Then open <http://localhost:8000>.

### Option B — XAMPP / MAMP / shared hosting

1. Drop the `munichtech-expo/` folder into `htdocs/`.
2. Make sure `mod_rewrite` is enabled (XAMPP: default; on shared hosting check .htaccess support).
3. Open <http://localhost/munichtech-expo/>.

The included `.htaccess` handles clean URL routing, blocks access to `/data` and `/storage`,
and sets basic security headers.

### Requirements

* PHP 8.1+
* No Composer, no npm, no database — all state lives in `/data` (read-only seed) and
  `/storage` (submissions, auto-created).

---

## 2 · What's in the box

| Path | What it does |
|---|---|
| `index.php` | Front controller — single entry point, clean-URL router |
| `router.php` | Tiny helper for `php -S` (the dev server) |
| `.htaccess` | Apache rewrite + lockdown rules |
| `config/app.php` | App-wide config, editions config, personas config |
| `includes/helpers.php` | Escaping, JSON data loaders, CSRF, submission storage, chip renderer |
| `includes/header.php` | Top ticker, sticky nav, brand, global chrome |
| `includes/footer.php` | Editorial footer, back-link map |
| `pages/*.php` | 15 route templates (one per page in the brief) |
| `api/submit-challenge.php` | Challenge-submission endpoint (POST, CSRF, JSON persist) |
| `api/submit-contact.php` | Contact / Talent / Research / Speaker intake |
| `data/*.json` | Seed content — speakers, agenda, sponsors, challenges, startups |
| `storage/*.json` | Appended on each form submission (created on first POST) |
| `assets/css/app.css` | Design system — all theming / layout / components |
| `assets/js/app.js` | Mobile nav, filters, reveal-on-scroll, AJAX form progressive enhancement |

Nothing else to install. Total: **24 PHP files, ~2,400 lines**, 1 CSS file, 1 JS file.

---

## 3 · Routing map

    /                       Home (hero, dual-edition split, personas, featured speakers + startups)
    /about                  About, thesis, founding team
    /event                  Event details with per-edition anchors
    /agenda                 Full programme — filterable by edition & track (JSON-driven)
    /speakers               Speaker grid — filterable by edition & track
    /sponsors               Sponsor tiers for both editions + confirmed-partners grid
    /exhibitors             Booth / pod / pavilion options, both editions
    /tickets                Exact prices from the brief, both editions
    /hackathon              Overview, three personas, confirmed challenges, timeline
    /hackathon/submit       Company challenge-submission form (functional)
    /startups               Filterable directory + showcase options
    /talent                 Talent Hub (students) + hiring packages (companies) + intake form
    /research               Research & Innovation track + researcher submission form
    /contact                General-purpose categorised contact form
    /thank-you              Post-submission confirmation
    (anything else)         404 fallback

---

## 4 · Architecture notes

**Single entry point.** Every request passes through `index.php`, which maps a clean URL
to a `pages/<slug>.php` template and wraps it in `includes/header.php` + `includes/footer.php`.
Pages are pure templates — no controller class hierarchy.
This is deliberate: a 24-hour prototype should be auditable in one sitting.

**Data layer.** Speakers, agenda, sponsors, startups and confirmed challenges live in
`/data/*.json`. Pages load them via `load_data()` — a thin wrapper that returns an array or
an empty array. Swapping this for PDO + MySQL is a one-function change; templates are
already shape-agnostic.

**Forms.** Submissions go to `/api/submit-*.php`. Both endpoints:

* verify the CSRF token (`includes/helpers.php` generates session tokens)
* validate required fields and email format
* persist to `/storage/*.json` (atomic append with a generated id + timestamp + IP)
* respond with JSON when called via `fetch` (the JS progressive-enhancement path) or
  redirect to `/thank-you` on a plain POST

**Theming.** All spacing, type, colours and component styles live in
`assets/css/app.css` under CSS custom properties. The 2026 edition uses a cream-on-blue
palette; 2027 flips to ink-on-paper with a warm gold accent — the same `.split` component
renders both via `.split__cell--2026` / `.split__cell--2027`.

**Matchmaking-style UX.** The home page is organised around *who* the visitor is
(`$PERSONAS` in `config/app.php`), not around pages. Every persona card links to the
participation page relevant for them. Forms everywhere include a `category` field so
the operations team can route replies.

**No framework, no Composer.** On purpose. Everything this project does fits in plain PHP 8.
A real production version would introduce Symfony HttpFoundation (or Slim), a proper
template engine (Twig) and Doctrine — but that's not what a 24-hour evaluation is for.

---

## 5 · What's complete vs. prototype-level

**Complete:**
* All 14 pages from the brief, with realistic content.
* Exact ticket / sponsor / exhibitor / talent prices as specified.
* Functional challenge submission (validates, persists, responds as JSON or redirect).
* Functional contact form used for multiple categories (Contact, Talent, Research, Speaker).
* JSON-driven agenda + speaker grid with working client-side filters.
* Mobile nav, reveal-on-scroll, CSRF-protected forms, progressive-enhanced AJAX.
* Responsive across phone / tablet / desktop breakpoints.
* Basic security — CSRF tokens, server-side validation, XSS escaping everywhere (`e()` helper),
  Apache security headers, storage folder locked down.

**Prototype-level (documented trade-offs):**
* **No real payment.** "Buy ticket" CTAs link to the contact form (pre-filled category).
  Production would wire Stripe Checkout or Adyen — the ticket card shape already supports the handoff.
* **JSON instead of MySQL.** Demonstrates data-driven templates without the setup overhead.
  `load_data()` is the only seam to replace.
* **Speaker images.** Rendered as initials on an ink tile instead of photos. Deliberate for a
  prototype — keeps the design cohesive without stock-photo tells.
* **No user accounts.** Not in the brief; a full platform would need them for persona dashboards.
* **Email delivery is a write-to-JSON.** Production would enqueue via Symfony Mailer or a transactional API.

---

## 6 · What was AI-assisted

Every sensible 2026 developer uses AI. For this brief it was explicitly expected. Below is an
honest breakdown of where AI helped vs. where it didn't.

**AI-assisted:**
* CSS design system — typography pairing, custom properties, component scaffolding.
* First drafts of long-form copy across the home, about, event, hackathon and sponsor pages.
* JSON seed data (speakers, agenda, sponsors, startups) — plausible names and topics.
* README structure and the submission guide.

**Human-curated / authored:**
* Information architecture — the route map, persona mapping, which data lives where.
* The decision to split 2026 from 2027 visually via the `split` component rather than text-only.
* Price table accuracy (cross-checked against the brief line-by-line).
* Form UX flow — CSRF, progressive enhancement, JSON vs. redirect response shape.
* Every route / internal link / filter value was hand-traced to make sure the site
  works end-to-end, not just looks good screenshot-by-screenshot.
* The editorial tone — deliberately less generic than most AI-generated copy.

The goal was not to minimise AI; it was to make the result feel intentional. Every page
was re-read, re-edited and cross-checked after the first AI draft.

---

## 7 · Performance & security snapshot

* No JavaScript framework. `app.js` is ~90 lines, vanilla.
* Page weight: fonts load from Google Fonts (preconnect hints); everything else is first-party.
* CSS is a single file (~19KB gzipped, estimated). Single HTTP/2 connection otherwise.
* CSRF tokens on every form.
* All user-facing output escaped via `e()`.
* `/data/*` and `/storage/*` blocked at .htaccess level.
* Security headers: `X-Content-Type-Options`, `Referrer-Policy`, `X-Frame-Options`.
* Error display off in production (`APP_ENV=prod` env var).

---

## 8 · How to extend

Adding a new page takes four steps:

1. Add a route → `$routes` in `index.php`
2. Create a `pages/my-new-page.php` template
3. (If dynamic) drop JSON into `data/my-data.json` and `load_data('my-data')`
4. Add nav link → `includes/header.php`

Swapping JSON for MySQL takes one function: replace `load_data()` in `includes/helpers.php`
with a PDO call. Templates don't change.

---

Built in Munich (in spirit). Prototype by Abeera Biju.
