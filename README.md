# ONG TAUF

Site institutionnel et administration CMS de l'ONG TAUF au Bénin.

## Technologies

- PHP 8.3+
- Laravel 13
- SQLite par défaut
- Vite 8
- Tailwind CSS 4
- Quill

## Installation

```powershell
composer setup
php artisan storage:link
php artisan serve
```

`composer setup` crée `.env`, génère la clé d'application, exécute les migrations et construit les assets frontend.

## Comptes de démonstration

- Super-administrateur : `admin@ongtauf.org`
- Mot de passe : `password`
- Éditeur : `editeur@ongtauf.org`
- Mot de passe : `password`

Les identifiants de démonstration ne doivent pas être utilisés en production.

## Développement

```powershell
composer test
npm run dev
```

Pour construire les assets de production :

```powershell
npm run build
```

Avant le déploiement, vérifiez au minimum :

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL` doit utiliser l'URL publique
- `FILESYSTEM_DISK=public`
- `php artisan storage:link`
- `php artisan migrate --force`
- `php artisan config:clear`
