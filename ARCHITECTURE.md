# Platform Architecture & Engineering Specification

## 1. Executive Summary

This platform is a standalone, single-business, enterprise-grade e-commerce system built on **Laravel 13**, **PHP 8.3+**, **MySQL/MariaDB** (with full SQLite compatibility for automated testing and portable previews), **Laravel Blade**, **Tailwind CSS v4**, **Alpine.js**, and **Vite**.

It delivers:
- **Luxury Editorial Storefront** powered by a CSS-variable Theme Customization Studio (6 built-in presets + granular design tokens) and a 27-section Visual Website Builder with draft/publish workflow and revision rollback.
- **Enterprise Administration Operating System** with collapsible navigation, `Cmd/Ctrl+K` command palette, dark/light modes, customizable BI analytics widgets, role-based access control (RBAC), audit logging, and optional TOTP two-factor authentication.
- **Zero-Hardcoding Dynamic Architecture** where branding, navigation, homepage & landing layouts, catalog, pricing, GST/taxation, shipping zones/PIN codes, payment gateways, promotions, CMS pages, SEO metadata, and email notifications are 100% database-driven.
- **Hostinger Production Readiness** requiring no persistent Node.js server, Docker container, or Redis cluster—using precompiled Vite assets, database/file sessions & caching, secure storage isolation, and a 7-step browser-based Installation Wizard.

---

## 2. Layered Application Architecture

```
app/
├── Console/Commands/           # Demo installer/cleaner, scheduled maintenance & backups
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # 22 modular admin controllers (Dashboard, Catalog, Builder, etc.)
│   │   ├── Auth/               # Customer & Admin auth, password recovery, 2FA challenge
│   │   ├── Installer/          # 7-step browser installation wizard
│   │   └── Storefront/         # Dynamic pages, Shop, Product, Cart, Checkout, Webhooks, Account
│   ├── Middleware/
│   │   ├── CheckInstalled.php          # Redirects to /install prior to lock; guards /install after lock
│   │   ├── EnsureAdminAccess.php       # Enforces active admin status, optional 2FA & RBAC permissions
│   │   ├── HandleSeoRedirects.php      # 301/302 database-driven URL redirect engine
│   │   └── StorefrontMaintenance.php   # Storefront maintenance gate allowing admin bypass
├── Models/                     # 38 Eloquent models with strict casts, scopes & relationships
├── Services/
│   ├── AuditLogService.php     # Immutable administrative activity trail
│   ├── BackupService.php       # Portable SQL/JSON database backups + SHA-256 verification
│   ├── BuilderService.php      # 27-section schema registry, draft/publish & revision rollback
│   ├── CartService.php         # Session + authenticated cart sync, coupon & stock validation
│   ├── CheckoutService.php     # Atomic DB-transactional order creation & inventory deduction
│   ├── CollectionService.php   # Manual & rule-based automatic collection query resolver
│   ├── InventoryService.php    # Stock adjustments, reservations, movement ledger & alerts
│   ├── MediaService.php        # Upload validation, GD resize/compression, WebP & usage checks
│   ├── NotificationService.php # In-app + configurable SMTP template dispatcher
│   ├── PaymentService.php      # Modular COD, Manual Bank/UPI, Razorpay & Stripe verification
│   ├── SettingsService.php     # Cached key-value business configuration store
│   ├── ShippingService.php     # Zone & PIN-code matching + flat/free/value/weight/pickup rates
│   ├── TaxService.php          # Inclusive/exclusive tax & Indian GST (CGST/SGST/IGST) engine
│   ├── ThemeService.php        # 6 presets + runtime CSS custom property compiler
│   └── TotpService.php         # RFC 6238 HMAC-SHA1 TOTP 2FA generator & verifier
└── View/Components/            # Reusable Storefront & Admin Blade components
```

---

## 3. Normalized Relational Database Schema

### 3.1 Identity, RBAC & Audit
- `users` — Customers & administrators (`is_admin`, `status`, `customer_group_id`, `tags`, `two_factor_enabled`, encrypted `two_factor_secret` & `two_factor_recovery_codes`).
- `roles` — 7 system roles (`super-admin`, `store-manager`, `product-manager`, `order-manager`, `marketing-manager`, `content-manager`, `customer-support`) + custom roles.
- `permissions` — Granular `module.action` permissions (`view`, `create`, `edit`, `delete`, `export`, `publish`, `manage`).
- `role_user`, `permission_role` — Many-to-many RBAC pivot tables.
- `customer_groups` — Tiered customer segments with optional group discount rules.
- `customer_addresses` — Saved billing/shipping addresses with GSTIN & default flags.
- `admin_activity_logs` — Tamper-evident audit log recording actor, IP, module, subject, and JSON diffs.
- `dashboard_preferences` — Per-administrator customizable widget visibility, ordering & date range.

### 3.2 Dynamic Configuration, Theme Studio & Visual Builder
- `settings` — Grouped typed settings (`general`, `branding`, `contact`, `currency`, `tax`, `invoice`, `checkout`, `smtp`, `social`, `legal`, `analytics`, `seo`, `maintenance`).
- `theme_presets` — 6 built-in presets + live custom token configuration (`tokens` JSON, `custom_css`).
- `page_sections` — Structured visual builder sections (`page_key`, `section_type`, `layout_variant`, `content`, `design`, `published_snapshot`, `status`, `sort_order`, `is_enabled`).
- `section_templates` — Reusable administrator-saved section configurations.
- `builder_revisions` — Point-in-time full-page section snapshots enabling instant rollback.
- `navigation_menus`, `navigation_items` — Nested menus, dropdowns, badges & multi-column mega menus.

### 3.3 Catalog, Media & Inventory
- `media_folders`, `media_files` — Centralized asset library with dimensions, alt text, WebP derivatives & safe-delete usage tracking.
- `brands` — Brand profiles, logos & SEO metadata.
- `categories` — Unlimited self-referencing hierarchy (`parent_id`), banners, custom layout modes & SEO.
- `collections`, `collection_product` — Manual curated collections & rule-based automatic collections (`rules` JSON).
- `product_attributes` — Swatch/button/dropdown option definitions (`Color`, `Size`, `Material`, etc.).
- `products` — Simple & variable products, pricing, sale windows, cost, HSN/tax class, dimensions, stock/reservation counters, specs, tags, scheduled publishing & SEO.
- `category_product` — Multi-category assignment pivot.
- `product_images` — Ordered gallery with primary image & WebP paths.
- `product_variants` — SKU-level variant matrix with option JSON, independent price, stock, reservation & image.
- `product_relations` — Related, upsell & cross-sell product links.
- `product_reviews` — Verified-purchase customer ratings, moderation states & admin replies.
- `inventory_movements` — Immutable ledger of every stock change (`initial`, `sale`, `adjustment`, `cancellation_restore`, `return_restore`, `bulk_update`, `csv_import`).

### 3.4 Cart, Promotions, Checkout, Orders, Payments & Shipping
- `carts`, `cart_items` — Persistent guest/customer carts with abandoned-cart tracking.
- `wishlists` — Customer & session wishlists.
- `coupons` — Percentage, fixed-amount & free-shipping coupons with product/category scopes, min order & per-user/total usage caps.
- `flash_sales` — Time-windowed campaign discounts with storefront countdowns.
- `promotional_banners` — Scheduled announcement bars & campaign banners.
- `newsletter_subscribers` — Opt-in subscriber list with source tracking.
- `shipping_zones`, `shipping_methods` — Country/state/PIN-code & restricted-PIN rules with flat, free, order-value, weight-based & local-pickup calculators.
- `payment_methods` — Modular gateway configurations (`cod`, `manual_bank`, `razorpay`, `stripe`) with encrypted credentials.
- `orders`, `order_items` — Full 11-status order lifecycle (`pending` -> `confirmed` -> `processing` -> `packed` -> `shipped` -> `out_for_delivery` -> `delivered` / `cancelled` / `return_requested` / `returned` / `refunded`), itemized GST breakdown & invoice numbers.
- `order_timelines` — Audit & customer-visible order status history.
- `payment_transactions` — Verifiable payment & refund ledger with webhook validation signatures.
- `return_requests` — Customer return/refund workflow integrated with inventory restoration.

### 3.5 CMS, SEO, Notifications & Maintenance
- `cms_pages` — Rich-text legal, corporate & promotional pages with draft/publish & SEO controls.
- `blog_posts` — Editorial journal with categories, reading time & featured stories.
- `faqs` — Categorized FAQ entries.
- `contact_submissions` — Customer inquiry inbox with status workflow.
- `seo_redirects` — 301/302 redirect table with hit counters.
- `email_templates`, `system_notifications` — Configurable event templates & in-app notification center.
- `system_backups` — Private backup metadata with SHA-256 checksums & retention management.

---

## 4. Security & Deployment Invariants
1. **Zero Secret Exposure**: Payment gateway secrets and 2FA secrets use Laravel's AES-256-CBC `encrypted` casts; `.env` and backups live outside public web reach.
2. **Authentic Payment Verification**: Online gateways (`Razorpay`, `Stripe`) verify server-side HMAC-SHA256 signatures and webhooks (`hash_equals`); unverified online payments remain `pending` and never spoof completion.
3. **Concurrency-Safe Inventory**: Checkout wraps stock verification (`lockForUpdate()`) and deduction inside database transactions to prevent overselling.
4. **Installer Lock**: Completion writes `storage/installed.lock`; subsequent requests to `/install*` return HTTP 404/redirect unless explicitly unlocked via CLI in local recovery.
