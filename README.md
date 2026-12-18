# Sanjay Bag House — Enterprise Luxury eCommerce Platform & Visual Builder

A complete, self-hosted, multi-user luxury luggage, handcrafted leather bags, and travel carry eCommerce platform engineered with **Laravel 13**, **Tailwind CSS v4**, **Alpine.js**, **SortableJS**, and **MySQL / SQLite** — purpose-built for **Sanjay Bag House** and white-label adaptable to any retail brand from the Admin Panel without touching code.

---

## Key Capabilities

### 1. Luxury Editorial Storefront & Customer Experience
- Bespoke warm-ivory, obsidian, saddle-cognac & brushed-brass aesthetic with **6 built-in Theme Presets** and a **Live CSS Token Theme Studio**.
- **27-Section Drag-and-Drop Visual Website Builder** with multiple layout variants per section, desktop/tablet/mobile preview, draft vs. publish workflow, reusable templates, and revision rollback.
- Full catalog browsing: Home, Shop with faceted filters, Category & Automatic/Manual Collection pages, Product Detail Pages (zoom gallery, color/size variant matrix, verified reviews, specs, JSON-LD `Product` schema), Instant Search Suggest, Quick View modal, Persistent Wishlist, Guest Order Tracking, and Customer Account Dashboard.

### 2. Cart, GST Tax Engine, Shipping Zones & Modular Payments
- Slide-over AJAX Cart Drawer & full Shopping Bag page with live stock-ceiling enforcement, percentage/fixed/free-shipping coupons, and PIN-code delivery estimator.
- **Indian GST Tax Engine:** Intra-state (`CGST + SGST`) vs. Inter-state (`IGST`) automatic calculation, HSN codes, customer GSTIN capture, and printable GST Tax Invoices.
- **4 Modular Payment Drivers:** Cash on Delivery (COD), Manual Bank/NEFT/UPI with UTR reference capture, **Razorpay** (real Orders API + HMAC-SHA256 signature & webhook verification), and **Stripe** (real Checkout Sessions API + `Stripe-Signature` HMAC verification) — zero fake payment confirmations.

### 3. Enterprise Admin Control Center & RBAC
- **Business Intelligence Dashboard:** Real database KPIs, revenue & order charts, low-stock alerts, pending return requests, top products, and CSV exports.
- **11-Stage Order Lifecycle:** `Pending` → `Confirmed` → `Processing` → `Packed` → `Shipped` → `Out for Delivery` → `Delivered` / `Cancelled` / `Return Requested` / `Returned` / `Refunded`, with atomic row-locked stock deduction & automatic stock restoration on cancellation/return.
- **7 Default RBAC Roles + Custom Role Matrix + Optional TOTP 2FA + Immutable Admin Activity Audit Logs.**
- **Marketing, CMS, SEO & Maintenance:** Coupons, Flash Sales, Promo Banners, Newsletter CSV export, Abandoned Carts, CMS & Legal Policy Pages, Editorial Blog/Journal, FAQs, Contact Inbox, Mega-Menu Navigation Builder, XML Sitemap, Robots.txt, 301/302 Redirects, Portable JSON Database Backups, and 1-Click Safe Demo Data Installer/Cleaner.
- **Hostinger Shared & Cloud Ready:** Precompiled Vite production assets (`public/build/`), root `.htaccess` security & rewrite rules, zero Node.js/Docker requirement on server, and clean manual `.env` + `artisan migrate --seed` deployment.

---

## Zero-Configuration Quick Start (Hostinger or Local)

No `composer install`, no `npm build`, no `.env` setup, and no MySQL configuration required — `vendor/`, `public/build/`, and `database/starter.sqlite` are bundled directly in the repository, and `ZeroConfigBootstrap` provisions `.env`, `APP_KEY`, and `database/database.sqlite` automatically on first request:

```bash
# Local 1-command launch:
php -S localhost:8000
```

Or simply extract the repository ZIP directly into **Hostinger `public_html/`** and open your domain!

### Default Seeded Credentials (Local / Demo Seed)
- **Admin Control Panel (`/admin/login`):** `admin@sanjaybaghouse.com` / `Admin@12345`
- **Sample Storefront Customer (`/login`):** `aarav.patel@example.com` / `Customer@12345`

---

## Automated Test Suite

Run all Feature & Integration tests across Phases 1–8:

```bash
php scripts/run-tests.php
```

For production deployment on Hostinger Shared or Cloud Hosting, see **[DEPLOYMENT_HOSTINGER.md](DEPLOYMENT_HOSTINGER.md)** and **[ARCHITECTURE.md](ARCHITECTURE.md)**.
