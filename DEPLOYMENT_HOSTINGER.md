# Hostinger Deployment Guide (With Ready-to-Import MySQL `.sql` Database Files)

**Platform:** Sanjay Bag House Luxury eCommerce Platform (Laravel 13 + Precompiled Vite Assets)  
**Target Environments:** Hostinger Single / Premium / Business Shared Hosting & Hostinger Cloud Hosting (PHP 8.2–8.4 + MySQL / MariaDB).

---

## Included Ready-to-Import MySQL / MariaDB Database Files

Inside **`database/sql/`**, two production-ready phpMyAdmin SQL files are included:

1. **`database/sql/sanjay_bag_house_hostinger_full.sql` *(Recommended)***
   - Creates all **60 database tables**, foreign keys, indexes, and Laravel migration records.
   - Pre-loaded with Super Admin (`admin@sanjaybaghouse.com` / `Admin@12345`), 7 RBAC roles, 6 Theme Presets (Vibrant Royal Luxury active), 11-section Homepage Visual Builder layout, payment/shipping configs, legal pages, menus, **plus the vibrant showcase catalog & sample orders** (removable in 1 click anytime from Admin → System & Backups).
2. **`database/sql/sanjay_bag_house_hostinger_clean.sql` *(Clean Go-Live Edition)***
   - Same 60 tables, Super Admin (`admin@sanjaybaghouse.com` / `Admin@12345`), Theme Studio presets, Homepage Builder layout, menus, and legal pages — **with zero demo products, demo coupons, or demo orders**.

---

## 5-Minute Hostinger Setup (hPanel File Manager + phpMyAdmin — Zero SSH Needed!)

### Step 1: Select PHP 8.3 or 8.4 in Hostinger hPanel
- Open **hPanel → Advanced → PHP Configuration** and select **PHP 8.3** or **PHP 8.4**.

### Step 2: Create MySQL Database & Import `.sql` File in phpMyAdmin
1. Open **hPanel → Databases → Management** and create a new MySQL database, username, and password (e.g. `u123456789_sanjaybag` / `u123456789_sanjayuser`).
2. Click **Enter phpMyAdmin** next to your new database.
3. Click the **Import** tab at the top, choose **`database/sql/sanjay_bag_house_hostinger_full.sql`** (or `sanjay_bag_house_hostinger_clean.sql`), and click **Import / Go**.

### Step 3: Upload Code to `public_html`
- **If uploading via File Manager (no SSH):** Upload `sanjay-bag-house-hostinger-ready.zip` (which already includes `vendor/` and `public/build/`) into `domains/yourdomain.com/public_html/` and extract it.
- **If deploying from GitHub via SSH:**
  ```bash
  cd ~/domains/yourdomain.com/public_html
  git clone -b arena/d73e7e8b-sanjay-bag-house https://github.com/monilharinkhere/sanjay-bag-house.git .
  composer install --no-dev --prefer-dist --optimize-autoloader
  ```
- Both `public_html/public` document root AND direct `public_html/` root work automatically via the included root `.htaccess` (which also blocks public web access to `.env`, `.sql`, `database/`, `storage/`, and `vendor/`).
- Uploaded product & media images work automatically even without `php artisan storage:link` thanks to the built-in `/storage/{path}` media route.

### Step 4: Rename `.env.example` → `.env` & Add Your MySQL Credentials
In **hPanel → Files → File Manager** inside `public_html/`, copy/rename `.env.example` to **`.env`** and update these 5 lines:

```ini
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u123456789_sanjaybag
DB_USERNAME=u123456789_sanjayuser
DB_PASSWORD=your_mysql_password_here
```
*(Note: `.env.example` already includes a valid `APP_KEY`, so your site loads immediately with zero SSH commands required. If you have SSH, you can optionally rotate it anytime with `php artisan key:generate --force`.)*

### Step 5: Sign In & Customize Your Store!
- **Storefront:** `https://yourdomain.com`
- **Admin Control Panel:** `https://yourdomain.com/admin/login`
  - **Default Email:** `admin@sanjaybaghouse.com`
  - **Default Password:** `Admin@12345` *(Change immediately after first login under Admin → Roles & Staff or Account!)*

---

## Optional: Cron Job & Payment Webhooks

- **Cron Scheduler (hPanel → Advanced → Cron Jobs, Once Per Minute):**
  ```bash
  * * * * * /usr/bin/php /home/u123456789/domains/yourdomain.com/public_html/artisan schedule:run >> /dev/null 2>&1
  ```
- **Payment Gateway Webhooks (Configure keys in `/admin/payments`):**
  - Razorpay: `https://yourdomain.com/webhooks/razorpay`
  - Stripe: `https://yourdomain.com/webhooks/stripe`
