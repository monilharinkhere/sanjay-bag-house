# Manual Hostinger Shared & Cloud Hosting Setup Guide

**Platform:** Sanjay Bag House Luxury eCommerce Platform (Laravel 13 + Precompiled Vite Assets)  
**Target Environments:** Hostinger Premium / Business Shared Hosting, Hostinger Cloud Hosting, or any cPanel/LiteSpeed PHP 8.2–8.4 server.  
**Note:** There is **no web installer (`/install`)** — setup is 100% manual via `.env` + standard Laravel CLI / SSH for maximum production security.

---

## Precompiled Frontend Assets (No Node.js Needed on Hostinger)

All Tailwind CSS v4, Alpine.js, and SortableJS assets are **pre-built and committed inside `public/build/`**. You do **not** need Node.js or `npm` on Hostinger.

---

## Step-by-Step Manual Setup on Hostinger

### 1. Select PHP 8.3 or 8.4 in Hostinger hPanel
- Open **hPanel → Advanced → PHP Configuration** and select **PHP 8.3** or **PHP 8.4**.
- Ensure standard extensions (`pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `zip`) are enabled.

### 2. Create Your MySQL Database in hPanel
- Open **hPanel → Databases → Management** and create a new MySQL database, username, and password (e.g. `u123456789_sanjaybag` / `u123456789_sanjayuser`).

### 3. Upload or Clone the Code into `public_html`
- **Option A (Upload Ready-to-Run ZIP via hPanel File Manager):**
  Upload `sanjay-bag-house-hostinger-ready.zip` (includes `vendor/` and `public/build/`) into `domains/yourdomain.com/public_html/` and extract it.
- **Option B (Git Clone via Hostinger SSH):**
  ```bash
  cd ~/domains/yourdomain.com/public_html
  git clone -b arena/d73e7e8b-sanjay-bag-house https://github.com/monilharinkhere/sanjay-bag-house.git .
  composer install --no-dev --prefer-dist --optimize-autoloader
  ```
- Both `public_html/public` document root AND direct `public_html/` root work automatically via the included root `.htaccess` rewrite & security rules (which block web access to `.env`, `storage/`, `vendor/`, `database/`, etc.).

### 4. Configure `.env` Manually
Copy `.env.example` to `.env` and fill in your domain, MySQL credentials, and initial Super Admin login:

```bash
cp .env.example .env
nano .env
```

Key fields in `.env`:
```ini
APP_NAME="Sanjay Bag House"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456789_sanjaybag
DB_USERNAME=u123456789_sanjayuser
DB_PASSWORD=your_mysql_password_here

ADMIN_NAME="Sanjay Harinkhere"
ADMIN_EMAIL=admin@yourdomain.com
ADMIN_PASSWORD=YourStrongPassword@2026
SEED_DEMO_DATA=true
```
*(Set `SEED_DEMO_DATA=false` if you do not want the demo catalog seeded initially.)*

### 5. Run Key Generation, Migrations, Seeders & Production Caches (via Hostinger SSH)

Connect via Hostinger SSH (`ssh -p 65002 u123456789@your-server-ip`), `cd ~/domains/yourdomain.com/public_html`, and run:

```bash
chmod -R 775 storage bootstrap/cache
php artisan key:generate --force
php artisan migrate --seed --force
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
*(Or simply run `bash scripts/deploy-hostinger.sh` which executes all of the above automatically.)*

> **If Your Hostinger Plan Does Not Have SSH:**
> 1. Run `php artisan key:generate --show` locally and paste that `APP_KEY=base64:...` into `.env` on Hostinger.
> 2. Run migrations & seeders against a local MySQL database (`php artisan migrate --seed`), export `.sql`, and import it via **hPanel → Databases → phpMyAdmin → Import**.
> 3. Ensure `storage/` and `bootstrap/cache/` permissions are set to `775` in File Manager.

---

## Cron Scheduler Configuration (hPanel → Cron Jobs)

Add one cron job running every minute for scheduled product publishing and flash sale expirations:

```bash
* * * * * /usr/bin/php /home/u123456789/domains/yourdomain.com/public_html/artisan schedule:run >> /dev/null 2>&1
```

---

## Payment Gateway Webhooks (Razorpay & Stripe)

Configure API keys in **Admin → Payments** (`/admin/payments`) and register these webhook URLs in your gateway dashboards:
- **Razorpay Webhook URL:** `https://yourdomain.com/webhooks/razorpay`
- **Stripe Webhook URL:** `https://yourdomain.com/webhooks/stripe`

---

## Removing Demo Data Later (1 Click)

If you seeded with `SEED_DEMO_DATA=true`, you can delete all demo products, demo categories, demo coupons, and demo orders at any time without touching your store settings, theme customization, or real orders:
- Log into `/admin/login` → **System & Backups (`/admin/maintenance`) → Purge Demo Data Only (Go-Live Clean)**.
