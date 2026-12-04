# AI Usage & Prompts Disclosure

- **AI Tool Used**: Antigravity (Google DeepMind)

## Prompt Log

1. **Assessment Analysis & Phase 1 Planning**
   - *Context*: Reviewed the 7-page WordPress Practical Test PDF, inspected the local WAMP workspace, identified conflicting log-path instructions (`tracking-YYYY-MM-DD.log` vs `uploads/logs/data-track.log`) and Figma asset gaps, and drafted `TASK-UNDERSTANDING.md`, folder architecture, and an 8-hour phased plan.
2. **WordPress WAMP Installation & Phase 2 Theme Setup**
   - *Context*: Installed WordPress in `c:\wamp64\www\assignment`, configured Apache `.htaccess` and MySQL `assignment_wp`, initialized the compulsory Git workflow (`main -> uat -> dev -> feature/theme-setup`), and scaffolded the `university-programs` classic theme with `@wordpress/scripts`.
3. **Figma Design Inspection & Asset Generation**
   - *Context*: Inspected the provided Figma file across `Desktop P1`, `Desktop P2` (Undergraduate & Postgraduate), `Lead Form W/o Check`, and `Thank you!` screens to capture exact color tokens, layouts, form fields, and copy; generated local editorial imagery into `assets/images/`.
4. **Phase 3 & 4: CPT, Taxonomy, REST Meta & React Admin UI**
   - *Context*: Implemented `inc/post-types.php` and `inc/meta-fields.php` (`register_post_meta` with `show_in_rest => true`, nonce + capability checks, sanitization) and built the custom-styled `@wordpress/element` metabox (`ProgramMetaApp.js`, `SectionItem.js`, `admin.scss`) with repeater add/remove/reorder/collapse and `wp.media`.
5. **Phase 5 & 6: Custom Routing, Reusable Card & Figma Frontend**
   - *Context*: Implemented conflict-free `/programmes/` routing (`inc/rewrite-rules.php`), context-aware breadcrumbs, `university_render_program_card()`, Home/Listing/Detail templates, Lead Form modal + Thank You screen, and responsive SCSS.
6. **Phase 7 & 8: WordPress Interactivity API & Click Tracking**
   - *Context*: Built the `@wordpress/interactivity` filter module (`interactivity-filter.js` + `GET /wp-json/programs/v1/list`), single `program_track_attr()` helper, delegated vanilla JS tracker (`tracking.js`), and secured `POST /wp-json/programs/v1/track` writing `LOCK_EX` JSON Lines to `wp-content/uploads/logs/data-track.log`.
7. **Phase 9 & 10: Sample Data Seeding, E2E Verification & Documentation**
   - *Context*: Created WP-CLI seeder (`wp programs seed`) for 10 programmes, exported WXR (`programs-sample-data.xml`) and SQL (`assignment_wp.sql`), verified routes, REST validation, live browser flows, and generated genuine click-tracking log entries before finalizing `README.md`.
