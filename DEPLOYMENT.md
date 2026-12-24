# Deployment — cPanel / shared PHP hosting

This is a server-rendered Laravel 12 application. It requires PHP and MySQL and
**cannot** be deployed to a static host or an edge/serverless platform without
significant rework.

## Requirements

- PHP **8.2** or newer
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- PHP extensions: `bcmath`, `ctype`, `curl`, `dom`, `fileinfo`, `gd`, `json`,
  `mbstring`, `openssl`, `pcre`, `pdo_mysql`, `tokenizer`, `xml`, `zip`
  - `gd` and `dom` are required by `barryvdh/laravel-dompdf` for quote PDFs.

**Node.js is not required.** The front end loads prebuilt CSS/JS from
`public/assets/`, and the admin panel loads its libraries from CDNs. Nothing in
the application references Vite, so there is no build step to run on the server.

## 1. Get the code onto the server

Either cPanel → Git Version Control, pointing at this repository, or upload the
project over SFTP. Keep the directory structure intact.

## 2. Point the domain at `public/`

**Preferred:** set the domain's document root to `.../geetee-web/public`. This
keeps application code, `.env` and `storage/` outside the web root.

**If the host won't let you change the document root:** place the application
outside `public_html`, copy the contents of `public/` into `public_html/`, and
edit `public_html/index.php` so the two `require` paths point at the application
directory, for example:

```php
require __DIR__.'/../geetee-web/vendor/autoload.php';
$app = require_once __DIR__.'/../geetee-web/bootstrap/app.php';
```

Never serve the project root itself — that would expose `.env` and `storage/`.

## 3. Install dependencies

```bash
composer install --no-dev --optimize-autoloader
```

`vendor/` is intentionally not in version control.

## 4. Configure the environment

```bash
cp .env.example .env
```

Then set, at minimum:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=
MAIL_PORT=
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
ADMIN_EMAIL=
```

`APP_DEBUG=false` is important in production — leaving it on exposes stack
traces, environment values and database details on any error page.

### APP_KEY

```bash
php artisan key:generate
```

**Reuse the existing `APP_KEY` instead if you are restoring a database from a
previous deployment.** Generating a new key makes any previously encrypted
column unreadable and invalidates existing sessions.

## 5. Database

The application ships 49 migrations:

```bash
php artisan migrate --force
```

`--force` is required because migrating in production prompts otherwise.

`database/schema.sql` documents the production schema (structure only, no rows).
To restore real content, import your own database backup — it is deliberately
not in this repository, because it contains password hashes and subscriber
email addresses.

## 6. Storage symlink

```bash
php artisan storage:link
```

This creates `public/storage` → `storage/app/public`, which is how uploaded
media is served. The symlink is not in version control and must be created on
each new environment. If the host blocks symlinks, create `public/storage` as a
directory and sync `storage/app/public` into it instead.

## 7. Permissions

```bash
chmod -R 775 storage bootstrap/cache
```

These must be writable by the web server user, or every request will fail.

## 8. Cache for production

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Re-run these after any change to `.env`, routes or views. To undo:
`php artisan optimize:clear`.

## Deploying updates

```bash
git pull
composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

## Notes

- Uploaded media under `storage/app/public` **is** tracked in this repository so
  a fresh clone renders the real site. Files uploaded later through the admin
  panel will appear as untracked changes; commit them deliberately or sync them
  separately.
- `storage/app/private/` holds generated quote PDFs and is not tracked.
- `.env` is never committed. Configure it per environment.
