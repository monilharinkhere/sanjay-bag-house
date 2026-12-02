# Hostinger Shared Hosting + GitHub Auto-Deployment Guide

**Sanjay Bag House** (`Laravel 13` · `PHP 8.4` · `MySQL 8 / MariaDB` or `SQLite`) is engineered specifically to deploy cleanly onto **Hostinger Shared or Cloud Hosting** directly from GitHub (`public_html` root extraction) without paid third-party deployment services, Node.js build servers, or destructive database resets.

---

## 1. Why Hostinger + GitHub Works Out-of-the-Box

1. **Root Entrypoint & `.htaccess` Hardening**:
   - Hostinger's Git integration clones the repository directly into `public_html`.
   - Root `.htaccess` and `index.php` route public traffic cleanly through `public/` while returning **HTTP 403 Forbidden** for `.env`, `.git`, `composer.*`, `artisan`, `database/`, `vendor/`, `app/`, `config/`, and private `storage/(app|framework|logs)` paths.
   - Uploaded media (`/storage/...`) passes safely to `public/storage` (or Laravel's built-in zero-symlink `/storage/{path}` fallback when `symlink()` is restricted on shared hosting), while `storage/app/public/.htaccess` blocks PHP/script execution inside uploads.
2. **Pre-Built Vite Assets & Production `vendor/`**:
   - Production-minified CSS & JS (`public/build/`) and `--no-dev` Composer `vendor/` are pre-packaged so Hostinger never needs Node.js or SSH `npm run build` during GitHub webhook pulls.
3. **Automatic Non-Destructive Schema Upgrader (`SchemaAutoUpgrader`)**:
   - Whenever GitHub pushes a new commit containing additive migrations (such as `2026_12_02_000060_production_schema_integrity_and_developer_credit`), the very first web request detects the updated schema version flag, acquires a file lock, executes `php artisan migrate --force` safely, clears stale settings caches, and records `storage/framework/schema_version.flag` — **without SSH and without touching existing products, orders, customers, or settings**.

---

## 2. One-Time Hostinger Setup (MySQL Production Store)

1. **Select PHP 8.4**:
   - In **Hostinger hPanel → Advanced → PHP Configuration**, select **PHP 8.4** (compatible with `8.4.28`).
2. **Create MySQL Database**:
   - In **hPanel → Databases → Management**, create a MySQL database, username, and strong password.
3. **Connect GitHub Repository**:
   - In **hPanel → Advanced → Git**, add your GitHub repository URL and branch, leaving the install path empty (`public_html`), and click **Deploy** (enable **Auto-Deployment** webhook if desired).
4. **Configure `.env` or Run `/install` Once**:
   - **Option A — Guided Web Installer**: Visit `https://yourdomain.com/install`, verify all green environment checks, test your Hostinger MySQL credentials, enter your Store Name & Super Admin password, leave demo data unchecked for a clean production store, and click **Complete Setup & Lock Installer**. Once completed, `/install` is **permanently locked (`HTTP 403`)**.
   - **Option B — Manual `.env` + SSH**: Copy `.env.example` to `.env`, set `APP_URL=https://yourdomain.com`, uncomment `DB_CONNECTION=mysql` with your Hostinger `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD`, and run:
     ```bash
     bash scripts/deploy-hostinger.sh
     ```

---

## 3. Ongoing GitHub Updates (Zero Data Loss)

Whenever you push verified changes to GitHub:
1. Hostinger pulls the updated files into `public_html` (`.env`, `storage/app/public` uploads, and `storage/installed.lock` are git-ignored and remain untouched).
2. On the next page visit (or if you run `bash scripts/deploy-hostinger.sh` over SSH), any new additive migrations run automatically via `migrate --force`.
3. Existing products, categories, customers, orders, media uploads, and Admin Website Settings (including Footer Developer Credit) are **100% preserved**.
