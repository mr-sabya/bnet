# BNET — ISP website & admin panel

Laravel 10 + Livewire 3. Public website (home, about, services, news, contact, get-a-quote, bKash payment guide) with an admin panel at `/admin`.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# set DB_*, APP_URL, MAIL_* and ADMIN_EMAIL / ADMIN_PASSWORD in .env
php artisan migrate --seed
php artisan storage:link
```

`php artisan db:seed` creates the district/city, demo packages (only if none exist), site settings, home/about/FAQ content and the **admin user from `ADMIN_EMAIL` / `ADMIN_PASSWORD`** (no default password exists; change it later at `/admin/profile`).

Login: `/admin/login`.

## Admin panel

| Area | Path |
|---|---|
| Dashboard (request stats) | `/admin` |
| Connection requests (status, notes) | `/admin/quote` |
| District / City / FTP / Live TV / Package / Service | `/admin/...` |
| News posts, FAQ, Brands, Media | `/admin/post`, `/admin/faq`, `/admin/brand`, `/admin/media` |
| Home page sections, About page + list | sidebar menus |
| Site settings (logo, contacts, map embed, bKash number, popup on/off) | `/admin/setting/site` |
| Profile / password | `/admin/profile` |

New connection requests also email the address in Site Settings (needs working `MAIL_*`; failures are only logged).

## Production checklist

- `APP_ENV=production`, `APP_DEBUG=false`, real `APP_URL` (used by sitemap/robots/canonical links)
- Real SMTP in `MAIL_*`
- `php artisan config:cache && php artisan route:cache && php artisan view:cache`
- `php artisan storage:link`; HTTPS; DB backups
- The Site Settings row is cached (`Setting::current()`); it is cleared automatically when saved from the admin panel.

## Tests

```bash
php artisan test
```

Tests run on an in-memory SQLite database (configured in `phpunit.xml`) and never touch your MySQL data.

## SEO

`/sitemap.xml` and `/robots.txt` are generated dynamically. Pages set `<title>`, description, canonical and Open Graph tags (override per page with the `title`, `meta_description`, `meta_image` sections).
