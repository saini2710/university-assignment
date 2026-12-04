# Task Understanding

## Summary

I will build a custom, responsive WordPress classic theme implementing a university website and a complete **Programs** module based on the provided Figma screens. The module will register a `program` custom post type and a hierarchical `program-type` taxonomy (`Undergraduate` and `Postgraduate`), populated with at least 10 programs with featured images and custom metadata. On the backend, I will build a custom-styled React (`@wordpress/element` + `@wordpress/scripts`) metabox featuring Academic Year, Duration, and a reorderable, collapsible Content Sections repeater integrated with the WordPress Media Library. On the frontend, I will implement conflict-free custom routing (`/programmes`, `/programmes/undergraduate`, `/programmes/postgraduate`, `/programmes/{slug}`), dynamic breadcrumbs, a single reusable Program Card component, Interactivity API filtering with `history.pushState` and non-JS fallbacks, a Lead form popup with a Thank You state, and delegated click-event tracking logged in JSON Lines format via a secured REST endpoint.

## Task Breakdown & Time Estimate (8 Hours)

1. **Task Understanding & Environment Check (0.5 h)** – Inspect requirements, flag ambiguities, prepare plan and `TASK-UNDERSTANDING.md`.
2. **WordPress, Theme & Git Setup (0.5 h)** – Set up WordPress in WAMP, initialize Git workflow (`main -> uat -> dev -> feature/*`), configure `@wordpress/scripts` and `.gitignore`.
3. **CPT, Taxonomy & Meta Registration (0.5 h)** – Register `program` CPT, `program-type` taxonomy, default terms, and REST-enabled post meta.
4. **React Admin UI & Repeater (1.5 h)** – Build custom-styled `@wordpress/element` metabox with add/remove/reorder/collapse repeater rows, `wp.media` integration, nonce, capability check, and sanitization.
5. **Frontend Routing, Breadcrumbs & Program Card (0.75 h)** – Implement conflict-free rewrite rules, rewrite flush on theme switch, dynamic titles/breadcrumbs, and reusable `program-card.php`.
6. **Figma Screens & Responsive UI (1.75 h)** – Build Home page, Programmes listing/taxonomy archives, Program Detail page, Lead form popup, and Thank You screen.
7. **Interactivity API Filtering (0.75 h)** – Implement `All / Undergraduate / Postgraduate` filtering with `store()`, `history.pushState`, loading/empty states, REST fetching, and link fallbacks.
8. **Click Tracking & Log File (0.75 h)** – Create single PHP `data-track` helper, delegated vanilla JS tracker (`sendBeacon`/`fetch keepalive`), and strictly validated REST endpoint writing JSON Lines with `LOCK_EX`.
9. **Sample Data, Testing & Log Capture (0.5 h)** – Seed 10+ programs (5 per type), verify all routes/UI/no-JS/security, generate 10+ real tracking log lines, export WXR/DB.
10. **Documentation & PR Workflow (0.5 h)** – Finalize `README.md` (with Plan vs Actual), `AI-PROMPTS.md`, and complete PR merges (`feature/* -> dev -> uat -> main`).

## Architecture & Planned Folder Structure

A **custom classic theme** is used instead of a block theme so PHP template hierarchy, custom rewrite resolution, `get_template_part()` reuse, breadcrumbs, and responsive Figma layouts remain direct and lightweight while using WordPress core script modules for the Interactivity API. All custom code lives inside the theme (zero third-party or custom plugins).

```text
university-programs/
├── style.css
├── functions.php
├── header.php / footer.php / index.php
├── front-page.php
├── archive-program.php
├── taxonomy-program-type.php
├── single-program.php
├── inc/
│   ├── setup.php
│   ├── post-types.php
│   ├── rewrite-rules.php
│   ├── meta-fields.php
│   ├── breadcrumbs.php
│   ├── tracking-helper.php
│   ├── tracking-endpoint.php
│   └── programmes-endpoint.php
├── template-parts/
│   ├── program-card.php
│   ├── filter-bar.php
│   ├── breadcrumbs.php
│   └── modal-lead-form.php
├── src/
│   ├── admin/
│   └── frontend/
└── build/
```

## Technical Approach

- **(a) Theme & Module Build**: Register CPT, taxonomy, and `register_post_meta()` (`show_in_rest => true`) in `inc/`. Compile the React metabox and frontend/interactivity assets via `@wordpress/scripts` (`src/` -> `build/`), enqueueing admin assets strictly on `program` edit screens. Route `/programmes` and `/programmes/{term|slug}` via explicit rewrite priority so taxonomy terms never collide with single program slugs.
- **(b) Data Tracking**: A single PHP helper builds and escapes `data-track` JSON via `esc_attr( wp_json_encode() )` across all templates. A single delegated document click listener parses `[data-track]` safely in `try/catch` and dispatches non-blocking requests via `navigator.sendBeacon()` (with `fetch(..., { keepalive: true })` fallback) to `POST /wp-json/programs/v1/track`. The endpoint enforces strict schema/type/slug/size validation, drops unknown keys, adds server `timestamp` and `page_url`, and appends JSON Lines using `flock(..., LOCK_EX)` to a protected, filterable log file.
- **(c) Interactivity API Usage**: The `/programmes` filter bar uses a registered ES script module with `@wordpress/interactivity` (`store()`, `data-wp-interactive`, `data-wp-on--click`, `data-wp-bind`). Clicking a filter fetches matching programs via REST (with loading and empty states), updates the DOM and URL via `history.pushState()`, and leaves standard `<a href>` links intact for full non-JS functionality.

## Assumptions

- **Log file path**: Because the brief mentions both daily logs (`tracking-YYYY-MM-DD.log`) and `uploads/logs/data-track.log`, the default path will be `wp-content/uploads/logs/data-track.log` protected by `.htaccess` + `index.php` and wrapped in `apply_filters( 'programs_tracking_log_path', ... )`.
- **Public tracking endpoint**: `POST /wp-json/programs/v1/track` allows public click tracking (`navigator.sendBeacon()` compatibility without custom headers), protected by strict payload validation, size caps, origin check, and transient IP-hash rate limiting, with zero PII logged.
- **Lead Form & Apply Now**: `"Enquire now"` opens the Lead Form popup, validates input, and transitions to the Thank You screen without logging personal data to the tracking log. `"Apply now"` links to a configurable URL or fallback `#apply` anchor.
- **Build directory in Git**: Compiled `build/` files are committed and documented in `README.md` so reviewers can activate the theme immediately.

## Risks & Mitigation

- **Rewrite rule collisions** between `/programmes/{program-type}` and `/programmes/{program-slug}`: Mitigate early by testing both URL types and 404 edge cases immediately after flushing rewrites.
- **Interactivity API + dynamic card HTML sync**: Keep card markup consistent with REST output so dynamically filtered cards preserve styling, accessibility, and `data-track` attributes.
- **Time overrun on optional bonuses**: Prioritize all mandatory functional, security, and Git workflow requirements before optional bonuses.
