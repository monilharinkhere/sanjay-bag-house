# Zero-Configuration Deployment Guide (Hostinger, cPanel, XAMPP & Local PHP)

**Sanjay Bag House** is engineered for **100% Zero-Configuration Drop-and-Run Deployment**:

- **No Composer Needed:** Production `vendor/` packages are pre-bundled in the repository.
- **No Node.js / NPM Needed:** Vibrant Tailwind CSS v4 + Alpine.js + SortableJS bundles are precompiled in `public/build/`.
- **No `.env` Editing Needed:** On first visit, `ZeroConfigBootstrap` automatically creates `.env` and generates a unique 256-bit `APP_KEY`.
- **No MySQL / phpMyAdmin Setup Needed:** Uses an embedded, zero-setup **SQLite** database (`database/starter.sqlite` → `database/database.sqlite` provisioned automatically in ~2ms on first load, protected by multi-layer `.htaccess` rules).

---

## 60-Second Hostinger Deployment (Truly Zero Configuration!)

1. **Ensure PHP 8.2, 8.3, or 8.4 is active** in **Hostinger hPanel → Advanced → PHP Configuration** (with `pdo_sqlite` / `sqlite3` enabled, which is enabled by default on Hostinger).
2. **Download & Upload the Project ZIP** into `domains/yourdomain.com/public_html/` via **hPanel File Manager** and click **Extract** (moving files directly into `public_html/`).
3. **Open `https://yourdomain.com` in your browser — Done!**
   - `.env`, `APP_KEY`, writable `storage/` folders, and your embedded database (`database/database.sqlite`) are created automatically on the very first visit.

---

## Default Login Credentials

- **Admin Panel (`/admin/login`):** `admin@sanjaybaghouse.com` / `Admin@12345`  
  *(Change your admin email & password immediately after logging in under **Admin → Roles & Staff**!)*
- **Sample Customer (`/login`):** `aarav.patel@example.com` / `Customer@12345`
- **Remove Demo Products in 1 Click:** Go to **Admin → System & Backups (`/admin/maintenance`) → Purge Demo Data Only**.

---

## Running Locally in 1 Command (Zero Setup)

Unzip anywhere and run:

```bash
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser!

---

## Optional: Switching to MySQL Later

If you ever choose to switch from embedded SQLite to external MySQL/MariaDB on Hostinger, ready-to-import SQL dumps are still included in `database/sql/sanjay_bag_house_hostinger_full.sql` and `database/sql/sanjay_bag_house_hostinger_clean.sql` — simply import one in phpMyAdmin and set `DB_CONNECTION=mysql` in `.env`.
