# Hostinger Shared & Cloud Hosting Deployment Guide

**Platform:** Sanjay Bag House Luxury eCommerce Platform (Laravel 13 + Precompiled Vite Assets)  
**Target Environments:** Hostinger Premium / Business Shared Hosting, Hostinger Cloud Hosting, or any cPanel/LiteSpeed PHP 8.2–8.4 server.

---

## Precompiled Frontend Assets (No Node.js Needed on Server)

All Tailwind CSS v4, Alpine.js, and SortableJS assets are **pre-built and committed inside `public/build/`**. You do **not** need Node.js or `npm` on Hostinger Shared Hosting.

---

## Method A — Zero-SSH Browser Setup (ZIP Upload + `/install` Wizard)

1. **Select PHP 8.3 or 8.4 in Hostinger hPanel**
   - Open **hPanel → Advanced → PHP Configuration** and select **PHP 8.3** or **PHP 8.4**.
   - Ensure standard extensions (`pdo_mysql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `curl`, `zip`) are enabled.
2. **Create MySQL Database**
   - Open **hPanel → Databases → Management** and create a new MySQL database, username, and strong password.
3. **Upload Files**
   - Upload the project archive (including `vendor/` if not using SSH, or run `composer install --no-dev` via SSH) into `domains/yourdomain.com/public_html/`.
   - Both `public_html/public` document root AND direct `public_html/` root are supported automatically via the root `.htaccess` rewrite & security rules.
4. **Launch the 7-Step Browser Installer**
   - Visit `https://yourdomain.com/install` in your browser.
   - Complete Steps 1–7:
     1. Welcome
     2. PHP & Extension Verification
     3. Writable Directory Check (`storage/`, `bootstrap/cache/`)
     4. Live MySQL Connection Test & `.env` Generation
     5. Automatic 45+ Table Migration & Core System Seed
     6. Store Branding, Currency, Super Admin Credentials & Optional Luxury Demo Catalog
     7. Automatic Lock (`storage/installed.lock` — `/install` immediately returns `404` once completed)

---

## Method B — Git Auto-Deploy + SSH on Hostinger

```bash
cd ~/domains/yourdomain.com/public_html
git clone https://github.com/monilharinkhere/sanjay-bag-house.git .
bash scripts/deploy-hostinger.sh
```

Then visit `https://yourdomain.com/install` once to configure your MySQL database, create your Super Admin account, and lock the installer. For subsequent updates:

```bash
git pull origin main
bash scripts/deploy-hostinger.sh
```

---

## Cron Scheduler Configuration (hPanel → Cron Jobs)

Add one cron job running every minute for scheduled product publishing, flash sale expirations, and session cleanup:

```bash
* * * * * /usr/bin/php /home/u123456789/domains/yourdomain.com/public_html/artisan schedule:run >> /dev/null 2>&1
```

---

## Payment Gateway Webhooks (Razorpay & Stripe)

Configure in **Admin → Payments** and register these live webhook endpoints in your gateway dashboards:
- **Razorpay Webhook URL:** `https://yourdomain.com/webhooks/razorpay` (verified via `X-Razorpay-Signature` HMAC-SHA256)
- **Stripe Webhook URL:** `https://yourdomain.com/webhooks/stripe` (verified via `Stripe-Signature` HMAC-SHA256)

---

## Going Live From Demo Mode

If you installed the **Sanjay Bag House Showcase Demo Catalog** during `/install`, you can remove all demo products, demo categories, demo coupons, and demo orders in **one click** without losing your store settings, theme customization, or real orders:
- Navigate to **Admin → System & Backups → Purge Demo Data Only (Go-Live Clean)**.
