# AGENTS.md

Site institutionnel + CMS admin de l’ONG TAUF (Bénin). Laravel 13, PHP 8.3+, SQLite, Vite 8 + Tailwind CSS 4, Quill. Contenu et routes en français.

## Commandes

- Setup: `composer setup` (composer install, copie `.env`, clé, migrations, `npm install --ignore-scripts`, `npm run build`), puis `php artisan storage:link`. Le seed n’est pas inclus: `php artisan db:seed`.
- Serveur: `php artisan serve` (ou `composer dev`).
- Tests: `composer test` (fait `php artisan config:clear` avant `artisan test` — un cache de config obsolète casse les tests). Sinon: `php artisan test`. Filtre: `--filter=AdminPagesTest`.
- Format: `vendor/bin/pint` (preset Laravel).
- Frontend: `npm run dev` / `npm run build`. `@vite` : absence de `public/build/manifest.json` → les assets n’ont jamais été construits.

## Architecture

- `routes/web.php` est la source de vérité. Front: slugs FR maintenus à la main (`/a-propos`, `/programmes/{program}`, `/formations/{formation}`, `/dictee-pgl`, `/test`, `/bibliographie`). Admin: `Route::resource(...)->except('show')` sous `/admin`.
- Contrôleurs `Front\*` / `Admin\*`; upload partagé via `Concerns\HandlesUploads`.
- Vues: `resources/views/front/*`, `resources/views/admin/*`, composants `x-admin.*` / `x-front.*`. Rich text Quill: div `data-editor` + textarea cachée `#<name>-input`.
- Preview: `public/preview-desktop.html` (iframe 1440 px).
- Plusieurs front routes sont des redirects: `/a-propos/notre-histoire`, `/a-propos/mission-vision-valeurs`, `/a-propos/organisation` → ancres sur `/a-propos`; `/evenements` → `/actualites`; `/mediatheque` → `/realisations`; `/bibliographie-du-president` → `/bibliographie`. Les routes de détail existent toujours (`/evenements/{event}`, `/mediatheque/albums/{album}`).

## Paramètres

- `Setting` met en cache `tauf_settings` en dur (`Cache::rememberForever`). Écrire hors admin (seeders, tinker) → `Setting::flush()`. Le controller admin Settings fait le flush à la sauvegarde.
- Clé whitelist: `config/tauf.php`. Ajouter une clé = la mettre aussi dans `database/seeders/DatabaseSeeder.php`, sinon rejet silencieux au save.
- `$tauf` passé aux vues via view composer; helper `tauf_setting('key')`. Helpers globaux: `upload_url()`, `french_date()`, `program_url()`.
- Pas de champs SEO/slug dans les forms admin. `seo_keywords` seeded + lu par le layout mais absent de la whitelist.

## Auth & rôles

- Rôles: `super_admin`, `admin`, `editeur`, `contributeur` (`User::ROLES`).
- Middleware: `admin` (`EnsureUserIsAdmin`), `superadmin` (`EnsureUserIsSuperAdmin`), aliasés dans `bootstrap/app.php`.
- `admin` = auth + `is_active` + `canManageContent()` (super_admin/admin/editeur). `superadmin` = `canManageUsers()` (super_admin/admin seulement — l’editeur reçoit un 403).
- Throttle: contact & newsletter POST: `throttle:10,1`.

## Contenu

- `HasSlug`: slug unique auto-généré depuis `slugSource` (défaut `title`; `Category`/`Album` → `name`) — ne pas saisir de slug manuellement, suffixe numérique en cas de collision.
- `HasViews::recordView()`.
- Ne jamais `deleteFile()` un chemin commençant par `images/` ou `build/` (assets seedés, pas uploads). Uploads: disque `public` sous `uploads/`.
- Images via composant `x-admin.image` (input caché + file input + bouton médiathèque `admin.media.library`). `HandlesUploads::resolveUpload()` accepte fichier uploadé ou chemin média existant.

## Layout / responsive

- `<html>`/`<body>`: `overflow-x-clip` (et non `overflow-x-hidden` — casserait le sticky header).
- Header desktop: une seule ligne à 1280 px → `px-2.5`, `text-[13px]`, nav `gap-px`, `whitespace-nowrap` sur chaque lien et le bouton donate (`!px-4`).
- Accueil, section « Prochains événements / Témoignages »: `grid gap-12 lg:grid-cols-2`; mobile: colonne témoignage ~453 px dans un viewport 375–390 px → `min-w-0` sur les enfants du grid.
- `person-card`: 240 × 352 px fixes.

## Tests

- PHPUnit 12, SQLite in-memory (`phpunit.xml`), `RefreshDatabase`, seed via `DatabaseSeeder` dans `setUp()`.
- Factories: seule `UserFactory`; contenus via seeder (`updateOrCreate`), pas `factory()->create()`.
- Pages doivent passer `assertOk()`. Nouveau CRUD admin: pattern `index`/`create`/`form.blade.php` ou les data providers de `AdminPagesTest` échouent.
- Comptes seed: `admin@ongtauf.org` / `password` (super_admin), `editeur@ongtauf.org` / `password` (editeur).

## Déploiement (minimum)

- `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` = URL publique, `FILESYSTEM_DISK=public`, `php artisan storage:link`, `php artisan migrate --force`, `php artisan config:clear`.
