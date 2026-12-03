# dikky-porto

Portfolio website Dikky — Laravel + MySQL CMS untuk profile, projects, services, testimonials, traffic analytics, sitemap, dan Google Analytics.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
# sesuaikan DB + set ADMIN_EMAIL / ADMIN_PASSWORD di .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Login admin memakai `ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env` (jangan commit nilai production).

Sitemap: `/sitemap.xml` · Robots: `/robots.txt`
