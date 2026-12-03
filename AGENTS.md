# AGENTS.md

Institutional website + admin CMS for ONG TAUF (Benin). Laravel 13, PHP 8.3+, SQLite, Vite + Tailwind CSS v4, Quill rich-text. Site content and routes are in French.

## Commands

- Setup from scratch: `composer setup` (installs PHP deps, copies `.env`, generates key, migrates, `npm install --ignore-scripts`, `npm run build`), then `php artisan storage:link`. Seeding is **not** part of `composer setup`: run `php artisan db:seed` when demo data/accounts are needed.
- Run tests: `composer test` (clears config cache first — stale `config:cached` breaks tests). Directly: `php artisan test`
- Single test: `php artisan test --filter=AdminPagesTest` or `php artisan test --filter="test_admin_can_login"`
- Format PHP: `vendor/bin/pint` (Laravel preset)
- Frontend: `npm run build` for production assets; `npm run dev` for HMR. Blade views use `@vite` — a missing `public/build/manifest.json` means assets were never built, not that Vite should run in prod.

## Architecture

- `routes/web.php` is the URL source of truth. Front-office routes are hand-written (French slugs, e.g. `/a-propos`, `/programmes/{program}`, `/formations/{formation}`, `/dictee-pgl`, `/test`, `/bibliographie`). Admin routes are `Route::resource(...)->except('show')` under `/admin`.
- Controllers: `app/Http/Controllers/Front\*` (public pages) and `app/Http/Controllers/Admin\*` (CMS). `app/Http/Controllers/Concerns\HandlesUploads.php` is the shared upload trait.
- Views: `resources/views/front/*`, `resources/views/admin/*`, shared form components in `resources/views/components/admin/*` (`x-admin.editor`, `x-admin.input`, …) and `resources/views/components/front/*` (`x-front.banner`, `x-front.person-card`, …). Rich-text fields render via Quill on a `data-editor` div bound to a hidden `#<name>-input` textarea — keep that convention when adding fields.
- Preview helper: `public/preview-desktop.html` renders the site in a 1440 px iframe for desktop layout checks.
- Several front routes are redirects, not distinct pages: `/a-propos/notre-histoire`, `/a-propos/mission-vision-valeurs`, `/a-propos/organisation` go to anchors on `/a-propos`; `/evenements` → `/actualites`; `/mediatheque` → `/realisations`; `/bibliographie-du-president` → `/bibliographie`. Detail routes still render (`/evenements/{event}`, `/mediatheque/albums/{album}`).

## Settings system (easy to break)

- `Setting` model caches everything forever (`Cache::rememberForever('tauf_settings')`). After writing settings outside the admin controller (seeders, tinker), call `Setting::flush()`. The admin Settings controller flushes on update.
- `config/tauf.php` is the whitelist of settings editable in the back-office. A new setting key must be added to **both** `config/tauf.php` and `database/seeders/DatabaseSeeder.php`, or it will be silently rejected on save. Current keys include ONG info (`registration_number`, `ifu_number`, `intervention_domains`, `contact_phone2/3`), positioning (`about_mission`, `about_vision`, `president_name/photo/bio/message`), and standard site/contact/social fields.
- Every view receives `$tauf` (all settings) via a view composer; use `tauf_setting('key')` helper. Other global helpers in `app/Support/helpers.php`: `upload_url()` (passes through absolute URLs and `images/`/`build/`, otherwise resolves on the `public` disk, falls back to `images/placeholder.svg`), `french_date()`, `program_url()`.
- Admin forms intentionally have **no SEO or slug fields**. `seo_keywords` is seeded and read by the front layout but is not in the `config/tauf.php` whitelist, so the settings UI cannot change it; the analytics group is labelled “Analytics & cookies”.

## Auth & roles

Roles on `users.role`: `super_admin`, `admin`, `editeur`, `contributeur`.
- `admin` middleware (`EnsureUserIsAdmin`): requires auth, `is_active`, and `canManageContent()` (`super_admin`/`admin`/`editeur`); `contributeur` and inactive users are logged out with an error.
- `superadmin` middleware: `canManageUsers()` = `super_admin` or `admin` only — `editeur` gets 403 on user management.
- Login throttle: contact and newsletter POSTs are `throttle:10,1`.

## Content model

- `HasSlug` trait: auto-generates a unique slug on save from the `slugSource` attribute (defaults to `title`; `Category`/`Album` use `name`) — don't set slugs manually.
- `HasViews` trait: `recordView()` increments `views`; front detail pages call it.
- Never `deleteFile()` paths starting with `images/` or `build/` — those are committed seed/public assets, not uploads. Real uploads live on the `public` disk.
- Image fields use `x-admin.image` (hidden path input + file input + “Choisir dans la médiathèque” button bound to `admin.media.library`, which returns JSON `images`). Keep that component/convention rather than adding ad-hoc image inputs. `HandlesUploads::resolveUpload()` accepts either an uploaded file or an existing media path; `storeFile()` writes to `public` disk under `uploads/`.
- Team members: `TeamMember` with `group` (`conseil`, `volontaires`, `bureau`/others). First council member (`order 0`) renders as the organigram leader. Volunteers render in a grid of `person-card` (240 × 352 px).
- Formations: dedicated `Formation` model/CRUD (admin + front). Test TAUF: registration-only, in-person; `TestRegistration` model. Both seeded in `DatabaseSeeder`.

## Layout / responsive notes

- `<html>` and `<body>` use `overflow-x-clip`, **not** `overflow-x-hidden` — the latter breaks the sticky header (`layouts/front.blade.php`). Because overflow is clipped, a section can still be wider than the viewport with no document scrollbar; check element rects/`scrollWidth`, not just `document.scrollWidth`.
- Desktop header menu must fit on one line at 1280 px (xl breakpoint): keep link padding at `px-2.5`, `text-[13px]`, nav gap `gap-px`, and `whitespace-nowrap` on every link and the donate button (`!px-4`). Actualités and Réalisations are separate menu items (not fused).
- On the home page the “Prochains événements / Témoignages” section uses `grid gap-12 lg:grid-cols-2`; on mobile the testimonial column’s intrinsic width can make the single auto track ~453 px inside a 375–390 px viewport, clipping cards. `min-w-0` on the grid children restores ~342 px columns — re-check when editing this section.
- `person-card` dimensions are fixed at 240 × 352 px.

## Tests

- PHPUnit 12, in-memory SQLite (`phpunit.xml`), `RefreshDatabase`, seeded via `DatabaseSeeder` in `setUp()`.
- Seed credentials: `admin@ongtauf.org` / `password` (super_admin), `editeur@ongtauf.org` / `password` (editeur).
- Tests assert pages render `assertOk()` — when adding an admin CRUD view, mirror the existing pattern (`index`/`create`/`form.blade.php`) or `AdminPagesTest` data providers will fail.
- Content factories don't exist (only `UserFactory`); seed demo data through the seeder with `updateOrCreate`, never `factory()->create()` for content models.
- Key test files: `FrontPagesTest`, `AdminPagesTest`, `TeamDisplayTest`, `TestRegistrationAndBibliographyTest`, `DocumentDownloadTest`, `MediaLibraryTest`. The bibliography test expects `/bibliographie` (redirect from `/bibliographie-du-president`) to render.
