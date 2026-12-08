# Mimi Ni Kiongozi — PHP / Laravel website

Four independent, responsive pages built with Laravel 12 and Blade:

| Page | URL | Template |
|---|---|---|
| Landing / Welcome | `/` | `resources/views/pages/landing.blade.php` |
| Home | `/home` | `resources/views/pages/home.blade.php` |
| About us | `/about` | `resources/views/pages/about.blade.php` |
| Contact | `/contact` | `resources/views/pages/contact.blade.php` |

## Requirements

PHP 8.2.12 or later (below PHP 9), Composer 2, and Laravel-required extensions (Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML). The website itself uses file sessions/cache and does not need a database, Node.js or a frontend build. The included default Laravel migrations are unused by these pages.

## Run locally

```sh
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Open `http://localhost:8000`. Run the automated checks with `php artisan test`.

## Production / shared hosting

1. Upload the project outside your publicly accessible directory where possible.
2. Run `composer install --no-dev --optimize-autoloader`.
3. Copy `.env.example` to `.env`, generate a unique key with `php artisan key:generate`, set `APP_ENV=production`, `APP_DEBUG=false`, and `APP_URL=https://your-domain`.
4. Set the web server document root to the project's **public/** folder. Never expose the project root, `.env`, vendor or storage to the web. Apache's `public/.htaccess` is included; ensure mod_rewrite and AllowOverride are enabled. For Nginx, use `try_files $uri $uri/ /index.php?$query_string;` and a configured PHP-FPM handler.
5. Ensure `storage/` and `bootstrap/cache/` are writable by the PHP/web-server user. Do not use world-writable permissions.
6. Run `php artisan optimize` after configuring the environment.
7. Enable HTTPS. Test all four pages, mobile navigation, call and WhatsApp links on your domain.

The PHP development server is for local testing only. No hosting, domain or publication has been performed.

## Editing

- Name, exact vision/mission, contact details, and program copy: `config/ngo.php`.
- Shared navigation/footer: `resources/views/layouts/site.blade.php`.
- Styling and breakpoints: `public/css/site.css`.
- Mobile menu behavior: `public/js/site.js`.
- Photography and provided logo: `public/images/`.
- Font: locally hosted Poppins in `public/fonts/` (SIL Open Font License).

Contact: **Halima Mbaruku Masudi · +255672 723 258**. Calls use `tel:`; WhatsApp uses `https://wa.me/255672723258`. No message is sent automatically. There is no inquiry form or email service because no public email address was supplied. No invented address, statistics, testimonials, payment service or donation processing is included.

## Asset notes

The original supplied logo photograph is shown on the About page. The navigation uses a readable typographic wordmark and a simplified, brand-inspired mark. For sharper official branding, replace these with an original transparent logo when available.

Community photographs were sourced through Unsplash image search and are labeled as illustrative, not as actual Mimi Ni Kiongozi programs. Replace them with your own approved NGO photographs before publication if preferred. Sources: https://unsplash.com/s/photos/african-community . Unsplash license: https://unsplash.com/license . Check rights appropriate to your use before publication.

Default Laravel framework code is MIT-licensed. Third-party dependencies retain their own licenses.

## PHP 8.2.12 compatibility

This edition uses Laravel 12 instead of Laravel 13. Composer resolves dependencies with `config.platform.php` set to `8.2.12`; the included lock file must be kept. Do not use `--ignore-platform-reqs`. Run `composer check-platform-reqs` on your hosting server after installation to verify the actual PHP version and extensions.

PHP 8.2.12 is an old patch release. A current patched PHP 8.2 release is recommended for a public production site when hosting allows it.

### Verification

Dependencies were resolved for the exact PHP 8.2.12 platform target. All 7 automated tests (21 assertions) and browser checks at 1440, 768, 390 and 320 pixels passed on the sandbox's PHP 8.4.27 runtime. Execution on an actual PHP 8.2.12 runtime was not available here; run `composer check-platform-reqs` and `php artisan test` on your server after installation.
