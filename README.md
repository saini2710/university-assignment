# University Programs Theme

Custom WordPress classic theme built for the **University Website & Programs Module** practical assessment. Implements the four Figma screens (**Home**, **Programmes / Related Program**, **Lead Form Popup**, **Thank You**), the `program` CPT + `program-type` taxonomy, a custom-styled React (`@wordpress/element`) metabox with repeater, conflict-free routing, a reusable Program Card component, WordPress Interactivity API filtering, and delegated click tracking written in JSON Lines format.

---

## Theme Choice: Classic Theme vs. Block Theme

I chose a **custom classic theme** (`Requires at least: 6.5`, `Requires PHP: 8.0`) instead of a block theme because:
1. Classic PHP templates (`front-page.php`, `archive-program.php`, `taxonomy-program-type.php`, `single-program.php`) provide deterministic control over grouped taxonomy queries, custom rewrite resolution, dynamic breadcrumbs, and `get_template_part()` card reuse without block markup serialization overhead.
2. WordPress 6.5+ natively supports the **Interactivity API** (`wp_interactivity_data_wp_context()`, `wp_enqueue_script_module()`, `@wordpress/interactivity`) inside classic themes, giving full modern frontend reactivity alongside lean classic templates.

---

## Setup & Installation

1. **Requirements**: WordPress `6.5+` (tested on WordPress `7.1.5`), PHP `8.0+` (tested on PHP `8.2.29`), MySQL `8.0+`, Apache `mod_rewrite` enabled, Node.js `18+` (for rebuilding assets).
2. Place the theme in `wp-content/themes/university-programs/`.
3. Activate **University Programs** in **Appearance → Themes** (automatically flushes rewrite rules via `after_switch_theme`).
4. Ensure WordPress **Settings → Permalinks** is set to **Post name** (`/%postname%/`).
5. **Sample Data**:
   - **Option A (WP-CLI)**: Run `wp programs seed` to create 10 sample programs (5 Undergraduate, 5 Postgraduate) with Media Library featured images, meta fields, and repeater sections.
   - **Option B (WXR / SQL Export)**: Import `exports/programs-sample-data.xml` via **Tools → Import → WordPress** or restore `exports/assignment_wp.sql`.

---

## Build Instructions

All source assets live in `src/` and compile via `@wordpress/scripts` (`webpack.config.js`) into `build/`:

```bash
npm install
npm run build
```

- `src/admin/index.js` + `admin.scss` → `build/admin.js`, `build/admin.css`, `build/admin.asset.php`
- `src/frontend/main.js` + `styles/main.scss` → `build/frontend.js`, `build/frontend.css`, `build/frontend.asset.php`
- `src/frontend/tracking.js` → `build/tracking.js`, `build/tracking.asset.php`
- `src/frontend/interactivity-filter.js` → `build/modules/interactivity-filter.js`, `build/modules/interactivity-filter.asset.php`

### Why `build/` is Committed to Git
Compiled assets in `build/` are committed to the repository so reviewers and deployment environments can activate the theme immediately without requiring Node.js or running `npm run build`. `node_modules/` and `*.log` remain excluded in `.gitignore`.

---

## Folder Structure

```text
university-programs/
├── .gitignore
├── package.json
├── package-lock.json
├── webpack.config.js
├── TASK-UNDERSTANDING.md
├── AI-PROMPTS.md
├── README.md
├── style.css
├── functions.php
├── header.php
├── footer.php
├── index.php
├── front-page.php                  # Home Page (Figma Desktop P1)
├── archive-program.php             # /programmes (grouped by program-type)
├── taxonomy-program-type.php       # /programmes/undergraduate & /postgraduate (Figma Desktop P2)
├── single-program.php              # /programmes/{program-slug}
├── inc/
│   ├── setup.php                   # Theme supports, menus, conditional asset & module loading
│   ├── customizer.php              # Theme Customizer settings for hero, careers, header & footer
│   ├── post-types.php              # 'program' CPT, 'program-type' taxonomy, default terms
│   ├── meta-fields.php             # register_post_meta (show_in_rest), React metabox & save handler
│   ├── rewrite-rules.php           # Conflict-free /programmes routing, titles, activation flush
│   ├── breadcrumbs.php             # Dynamic context-aware breadcrumb generator
│   ├── template-tags.php           # university_render_program_card() helper & card data formatter
│   ├── lead-admin.php              # Enquiries DB table & WP Admin Programs -> Enquiries table
│   ├── tracking-helper.php         # Single program_track_attr() helper
│   ├── tracking-endpoint.php       # POST /wp-json/programs/v1/track & LOCK_EX JSONL logger
│   ├── programmes-endpoint.php     # GET /wp-json/programs/v1/list & POST /wp-json/programs/v1/lead
│   └── seeder.php                  # WP-CLI 'wp programs seed' command (optional bonus)
├── template-parts/
│   ├── breadcrumbs.php             # Tracked breadcrumb markup
│   ├── program-card.php            # Single reusable card (image, title, academic year, duration)
│   ├── filter-bar.php              # Interactivity API filter links + non-JS URL fallback
│   ├── dynamic-program-grid.php    # Interactivity <template data-wp-each> dynamic grid
│   └── modal-lead-form.php         # Lead form popup & Thank You screen (Figma screens 3 & 4)
├── src/
│   ├── admin/                      # @wordpress/element metabox & custom SCSS
│   └── frontend/                   # Interactivity API module, tracking.js, UI JS & Figma SCSS
├── build/                          # Compiled production scripts, modules & CSS
├── assets/images/                  # Theme imagery and fallback SVG
└── exports/                        # Sample data WXR XML & MySQL export
```

---

## Technical Decisions, Conflicting Requirements & Security

### 1. Tracking Log Location & Filename Resolution
The specification referenced both daily filenames (`tracking-2026-10-01.log`) and a fixed path (`uploads/logs/data-track.log`). To satisfy the explicit filename requirement cleanly while preserving flexibility:
- Default path: `wp-content/uploads/logs/data-track.log`
- Protected automatically on creation with `.htaccess` (`Require all denied` / `Deny from all`) and `index.php` (`// Silence is golden.`). Direct HTTP requests return `403 Forbidden`.
- Filterable via `apply_filters( 'programs_tracking_log_path', $default_path )` so an environment outside the web root or a daily `tracking-YYYY-MM-DD.log` convention can be configured without editing core code.
- Writes use `fopen(..., 'ab')` with `flock(..., LOCK_EX)` and fail gracefully without disrupting frontend UX.

### 2. Why `POST /wp-json/programs/v1/track` is Public & What Protects It
Click tracking runs for anonymous public visitors using `navigator.sendBeacon()` (with `fetch(..., { keepalive: true })` fallback). Because `navigator.sendBeacon()` does not support custom HTTP headers (`X-WP-Nonce`) and full-page caching can serve stale nonces to logged-out visitors, the route uses a custom `permission_callback` (`university_programs_track_permission_check`) rather than requiring `edit_posts`:
- **Payload size cap**: Rejects bodies `> 2048` bytes with HTTP `413`.
- **Origin / Referer check**: Rejects cross-origin requests that do not match the site host (`403`).
- **Transient rate limiting**: Limits requests per anonymized HMAC IP hash (`120` hits/minute, `429`), without ever writing raw IP addresses, cookies, or PII to the log.
- **Strict schema & allowlist validation**: Enforces `type === "click"`, allowlisted `event` (`link` | `button`), slug-sanitized `label`, sanitized `content_data.sectionName` and `content_data.uiComponent`, strips all unknown keys, and derives a clean relative `page_url`.

### 3. Lead Form & Apply Now Behaviour
- Clicking **Enquire now** (or header **Apply Now**) opens the **Register your interest** modal (`template-parts/modal-lead-form.php`), with `Level of interest` and `Programme of interest` dynamically populated from WordPress taxonomy/CPT data and linked client-side filtering.
- Submitting validates all 9 required fields client- and server-side (`POST /wp-json/programs/v1/lead` with `X-WP-Nonce`), stores the enquiry in `wp_program_enquiries` (viewable under **Programs → Enquiries** in WP Admin), sends a `wp_mail()` admin notification, and switches to the **Thank you!** confirmation banner without logging personal data to `data-track.log`.
- **Apply now** on the programme detail page links dynamically to the **Admission** page (filterable via `apply_filters( 'university_program_apply_url', $default_apply, $post_id )`).

---

## Sample Tracking Log Entries (from `wp-content/uploads/logs/data-track.log`)

```json
{"timestamp":"2026-12-04T15:30:38+00:00","page_url":"/","payload":{"type":"click","event":"button","button":{"label":"hero-next-slide"},"content_data":{"sectionName":"hero-slideshow","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-04T15:30:39+00:00","page_url":"/","payload":{"type":"click","event":"link","link":{"label":"home-undergraduate-see-more"},"content_data":{"sectionName":"our-programmes","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:31:02+00:00","page_url":"/programmes/undergraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-postgraduate"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:31:19+00:00","page_url":"/programmes/postgraduate/","payload":{"type":"click","event":"link","link":{"label":"filter-all"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:31:20+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"filter-undergraduate"},"content_data":{"sectionName":"programme-filter","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:31:42+00:00","page_url":"/programmes/","payload":{"type":"click","event":"link","link":{"label":"bachelor-of-computer-applications-bca"},"content_data":{"sectionName":"programme-listing","uiComponent":"componentCard"}}}
{"timestamp":"2026-12-04T15:31:58+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"link","link":{"label":"breadcrumb-undergraduate"},"content_data":{"sectionName":"breadcrumbs","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:32:34+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"link","link":{"label":"apply-now"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentLink"}}}
{"timestamp":"2026-12-04T15:32:38+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"button","button":{"label":"open-enquiry-form"},"content_data":{"sectionName":"programme-overview","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-04T15:34:09+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"button","button":{"label":"submit-lead-form"},"content_data":{"sectionName":"lead-form-modal","uiComponent":"componentButton"}}}
{"timestamp":"2026-12-04T15:34:35+00:00","page_url":"/programmes/bachelor-of-computer-applications-bca/","payload":{"type":"click","event":"button","button":{"label":"close-enquiry-modal"},"content_data":{"sectionName":"lead-form-modal","uiComponent":"componentButton"}}}
```

---

## Git Workflow

- **Branch hierarchy**: `main` → `uat` → `dev` → `feature/programs-module`
- All implementation commits were made exclusively on `feature/programs-module` using small, logical conventional commits (`chore:`, `docs:`, `feat:`, `fix:`).
- **Promotion / PR order**:
  1. `feature/programs-module` → `dev`
  2. `dev` → `uat`
  3. `uat` → `main`

---

## Plan vs. Actual Summary

- **Theme Architecture**: Planned classic theme + `@wordpress/scripts`; added a small `webpack.config.js` extending `@wordpress/scripts` (`--experimental-modules`) so classic scripts (`admin`, `frontend`, `tracking`) and the ES module (`modules/interactivity-filter`) compile together in one `npm run build`.
- **Interactivity API Bonus**: Implemented REST-backed filtering (`GET /wp-json/programs/v1/list`) with `<template data-wp-each>` instead of pre-rendering all hidden DOM nodes, keeping initial page HTML lightweight while preserving working no-JS anchor links.
- **WP-CLI Seeder Bonus**: Added `inc/seeder.php` (`wp programs seed`) to generate all 10 programmes with Media Library attachments and repeater metadata reproducibly, plus WXR and SQL exports in `exports/`.
- **Deferred Optional Bonuses**: JSON-LD schema markup, PHPUnit suite, and WP-Cron 30-day log cleanup were omitted to stay focused on full verification of mandatory requirements within the 8-hour scope.

---

## Final Testing Checklist

- [x] `program` CPT, `program-type` taxonomy, `Undergraduate` & `Postgraduate` terms registered and active
- [x] 10 published programs (5 Undergraduate, 5 Postgraduate) with featured images, Academic Year, Duration, and Content Sections
- [x] Custom-styled React admin metabox (`@wordpress/element`) with add, remove, drag/button reorder, collapse/expand, `wp.media`, nonce & capability checks
- [x] Routes `/programmes/`, `/programmes/undergraduate/`, `/programmes/postgraduate/`, and `/programmes/{slug}/` resolve with HTTP `200`, dynamic titles, and breadcrumbs
- [x] Reusable `template-parts/program-card.php` renders image, title, academic year, duration in a responsive 3/2/1 grid
- [x] Interactivity API filter updates URL via `history.pushState`, fetches via REST, handles loading/empty states, and falls back to working links without JS
- [x] Lead Form Popup validates inputs and transitions to the Thank You screen
- [x] Delegated click tracking logs valid payloads to protected `wp-content/uploads/logs/data-track.log` (`403` direct HTTP, `400`/`413` on malformed/oversized POSTs)
