-- ==========================================================================
-- Sanjay Bag House — Hostinger MySQL 8.0 / MariaDB 10.6+ Database Dump
-- Edition: FULL EDITION (Includes Super Admin, Theme Presets, Builder Layout & Vibrant Demo Catalog)
-- Default Admin Login: admin@sanjaybaghouse.com / Admin@12345
-- Import directly via Hostinger hPanel -> Databases -> phpMyAdmin -> Import
-- ==========================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Migration Repository Table
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Core Platform & eCommerce Tables (60 tables)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `customer_groups`;
create table `customer_groups` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `discount_percentage` decimal(5, 2) not null default '0', `description` text null, `is_default` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `users`;
create table `users` (`id` bigint unsigned not null auto_increment primary key, `customer_group_id` bigint unsigned null, `name` varchar(255) not null, `email` varchar(255) not null, `phone` varchar(30) null, `avatar_path` varchar(255) null, `email_verified_at` timestamp null, `password` varchar(255) not null, `is_admin` tinyint(1) not null default '0', `status` varchar(24) not null default 'active', `tags` json null, `internal_notes` text null, `two_factor_enabled` tinyint(1) not null default '0', `two_factor_secret` text null, `two_factor_recovery_codes` text null, `last_login_at` timestamp null, `last_login_ip` varchar(45) null, `remember_token` varchar(100) null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `roles`;
create table `roles` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `description` varchar(255) null, `is_system` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `permissions`;
create table `permissions` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `module` varchar(40) not null, `action` varchar(30) not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `role_user`;
create table `role_user` (`role_id` bigint unsigned not null, `user_id` bigint unsigned not null, primary key (`role_id`, `user_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `permission_role`;
create table `permission_role` (`permission_id` bigint unsigned not null, `role_id` bigint unsigned not null, primary key (`permission_id`, `role_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `customer_addresses`;
create table `customer_addresses` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned not null, `label` varchar(50) not null default 'Home', `type` varchar(20) not null default 'both', `recipient_name` varchar(255) not null, `phone` varchar(30) not null, `company` varchar(255) null, `gstin` varchar(30) null, `line1` varchar(255) not null, `line2` varchar(255) null, `city` varchar(100) not null, `state` varchar(100) not null, `postal_code` varchar(20) not null, `country_code` varchar(5) not null default 'IN', `is_default_shipping` tinyint(1) not null default '0', `is_default_billing` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `admin_activity_logs`;
create table `admin_activity_logs` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `action` varchar(60) not null, `module` varchar(50) not null, `subject_type` varchar(255) null, `subject_id` bigint unsigned null, `description` varchar(255) not null, `properties` json null, `ip_address` varchar(45) null, `user_agent` varchar(500) null, `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `dashboard_preferences`;
create table `dashboard_preferences` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned not null, `visible_widgets` json null, `widget_order` json null, `default_range` varchar(20) not null default '30d', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `password_reset_tokens`;
create table `password_reset_tokens` (`email` varchar(255) not null, `token` varchar(255) not null, `created_at` timestamp null, primary key (`email`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `sessions`;
create table `sessions` (`id` varchar(255) not null, `user_id` bigint unsigned null, `ip_address` varchar(45) null, `user_agent` text null, `payload` longtext not null, `last_activity` int not null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `cache`;
create table `cache` (`key` varchar(255) not null, `value` mediumtext not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `cache_locks`;
create table `cache_locks` (`key` varchar(255) not null, `owner` varchar(255) not null, `expiration` bigint not null, primary key (`key`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `jobs`;
create table `jobs` (`id` bigint unsigned not null auto_increment primary key, `queue` varchar(255) not null, `payload` longtext not null, `attempts` smallint unsigned not null, `reserved_at` int unsigned null, `available_at` int unsigned not null, `created_at` int unsigned not null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `job_batches`;
create table `job_batches` (`id` varchar(255) not null, `name` varchar(255) not null, `total_jobs` int not null, `pending_jobs` int not null, `failed_jobs` int not null, `failed_job_ids` longtext not null, `options` mediumtext null, `cancelled_at` int null, `created_at` int not null, `finished_at` int null, primary key (`id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `failed_jobs`;
create table `failed_jobs` (`id` bigint unsigned not null auto_increment primary key, `uuid` varchar(255) not null, `connection` varchar(255) not null, `queue` varchar(255) not null, `payload` longtext not null, `exception` longtext not null, `failed_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `settings`;
create table `settings` (`id` bigint unsigned not null auto_increment primary key, `group` varchar(40) not null, `key` varchar(120) not null, `value` longtext null, `type` varchar(24) not null default 'string', `is_public` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `theme_presets`;
create table `theme_presets` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `description` varchar(255) null, `is_active` tinyint(1) not null default '0', `is_system` tinyint(1) not null default '1', `tokens` json not null, `custom_css` longtext null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `page_sections`;
create table `page_sections` (`id` bigint unsigned not null auto_increment primary key, `page_key` varchar(80) not null default 'home', `section_type` varchar(60) not null, `title` varchar(255) not null, `layout_variant` varchar(50) not null default 'default', `sort_order` int not null default '0', `is_enabled` tinyint(1) not null default '1', `status` varchar(20) not null default 'published', `content` json not null, `design` json not null, `published_snapshot` json null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `section_templates`;
create table `section_templates` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `section_type` varchar(60) not null, `layout_variant` varchar(50) not null default 'default', `content` json not null, `design` json not null, `created_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `builder_revisions`;
create table `builder_revisions` (`id` bigint unsigned not null auto_increment primary key, `page_key` varchar(80) not null, `label` varchar(255) not null, `sections_snapshot` json not null, `created_by` bigint unsigned null, `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `media_folders`;
create table `media_folders` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `parent_id` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `media_files`;
create table `media_files` (`id` bigint unsigned not null auto_increment primary key, `folder_id` bigint unsigned null, `original_name` varchar(255) not null, `file_name` varchar(255) not null, `disk` varchar(30) not null default 'public', `path` varchar(255) not null, `webp_path` varchar(255) null, `thumbnail_path` varchar(255) null, `mime_type` varchar(100) not null, `file_type` varchar(24) not null default 'image', `size_bytes` bigint unsigned not null default '0', `width` int unsigned null, `height` int unsigned null, `alt_text` varchar(255) null, `title` varchar(255) null, `caption` text null, `uploaded_by` bigint unsigned null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `brands`;
create table `brands` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `logo_path` varchar(255) null, `description` text null, `website_url` varchar(255) null, `is_featured` tinyint(1) not null default '0', `is_active` tinyint(1) not null default '1', `is_visible` tinyint(1) not null default '1', `sort_order` int not null default '0', `meta_title` varchar(255) null, `meta_description` text null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `categories`;
create table `categories` (`id` bigint unsigned not null auto_increment primary key, `parent_id` bigint unsigned null, `name` varchar(255) not null, `slug` varchar(255) not null, `description` text null, `image_path` varchar(255) null, `banner_path` varchar(255) null, `layout_style` varchar(30) not null default 'editorial', `sort_order` int not null default '0', `is_featured` tinyint(1) not null default '0', `is_visible` tinyint(1) not null default '1', `meta_title` varchar(255) null, `meta_description` text null, `canonical_url` varchar(255) null, `og_image` varchar(255) null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `collections`;
create table `collections` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `description` text null, `image_path` varchar(255) null, `banner_path` varchar(255) null, `type` varchar(20) not null default 'manual', `rules` json null, `sort_order` int not null default '0', `is_featured` tinyint(1) not null default '0', `is_visible` tinyint(1) not null default '1', `meta_title` varchar(255) null, `meta_description` text null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `product_attributes`;
create table `product_attributes` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `display_type` varchar(24) not null default 'button', `values` json not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `products`;
create table `products` (`id` bigint unsigned not null auto_increment primary key, `brand_id` bigint unsigned null, `primary_category_id` bigint unsigned null, `name` varchar(255) not null, `slug` varchar(255) not null, `sku` varchar(80) not null, `barcode` varchar(80) null, `product_type` varchar(20) not null default 'simple', `status` varchar(20) not null default 'published', `visibility` varchar(20) not null default 'visible', `published_at` timestamp null, `short_description` text null, `description` longtext null, `regular_price` decimal(12, 2) not null default '0', `sale_price` decimal(12, 2) null, `sale_starts_at` timestamp null, `sale_ends_at` timestamp null, `cost_price` decimal(12, 2) null, `tax_class` varchar(24) not null default 'standard', `tax_rate_override` decimal(5, 2) null, `hsn_code` varchar(24) null, `manage_stock` tinyint(1) not null default '1', `stock_quantity` int not null default '0', `reserved_quantity` int not null default '0', `low_stock_threshold` int not null default '5', `allow_backorders` tinyint(1) not null default '0', `stock_status` varchar(24) not null default 'in_stock', `weight_grams` int unsigned not null default '500', `length_cm` decimal(8, 2) null, `width_cm` decimal(8, 2) null, `height_cm` decimal(8, 2) null, `material` varchar(180) null, `dimensions` varchar(180) null, `featured_image` varchar(255) null, `video_url` varchar(255) null, `attributes_config` json null, `specifications` json null, `tags` json null, `sort_order` int not null default '0', `is_featured` tinyint(1) not null default '0', `is_new` tinyint(1) not null default '0', `is_trending` tinyint(1) not null default '0', `sales_count` int unsigned not null default '0', `views_count` int unsigned not null default '0', `rating_avg` decimal(3, 2) not null default '0', `rating_count` int unsigned not null default '0', `meta_title` varchar(255) null, `meta_description` text null, `canonical_url` varchar(255) null, `og_image` varchar(255) null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `category_product`;
create table `category_product` (`category_id` bigint unsigned not null, `product_id` bigint unsigned not null, primary key (`category_id`, `product_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `collection_product`;
create table `collection_product` (`collection_id` bigint unsigned not null, `product_id` bigint unsigned not null, `sort_order` int not null default '0', primary key (`collection_id`, `product_id`)) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `product_images`;
create table `product_images` (`id` bigint unsigned not null auto_increment primary key, `product_id` bigint unsigned not null, `media_file_id` bigint unsigned null, `path` varchar(255) not null, `webp_path` varchar(255) null, `alt_text` varchar(255) null, `sort_order` int not null default '0', `is_primary` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `product_variants`;
create table `product_variants` (`id` bigint unsigned not null auto_increment primary key, `product_id` bigint unsigned not null, `name` varchar(255) not null, `sku` varchar(80) not null, `barcode` varchar(80) null, `option_values` json not null, `regular_price` decimal(12, 2) not null, `sale_price` decimal(12, 2) null, `cost_price` decimal(12, 2) null, `stock_quantity` int not null default '0', `reserved_quantity` int not null default '0', `low_stock_threshold` int not null default '3', `weight_grams` int unsigned null, `image_path` varchar(255) null, `is_active` tinyint(1) not null default '1', `sort_order` int not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `product_relations`;
create table `product_relations` (`id` bigint unsigned not null auto_increment primary key, `product_id` bigint unsigned not null, `related_product_id` bigint unsigned not null, `relation_type` varchar(24) not null default 'related', `sort_order` int not null default '0') default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `product_reviews`;
create table `product_reviews` (`id` bigint unsigned not null auto_increment primary key, `product_id` bigint unsigned not null, `user_id` bigint unsigned null, `order_id` bigint unsigned null, `reviewer_name` varchar(255) not null, `reviewer_email` varchar(255) not null, `rating` tinyint unsigned not null, `title` varchar(255) null, `comment` text not null, `is_verified_purchase` tinyint(1) not null default '0', `status` varchar(20) not null default 'approved', `admin_reply` text null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `inventory_movements`;
create table `inventory_movements` (`id` bigint unsigned not null auto_increment primary key, `product_id` bigint unsigned not null, `product_variant_id` bigint unsigned null, `order_id` bigint unsigned null, `created_by` bigint unsigned null, `type` varchar(32) not null, `quantity_change` int not null, `quantity_before` int not null, `quantity_after` int not null, `reason` varchar(255) null, `reference` varchar(255) null, `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `carts`;
create table `carts` (`id` bigint unsigned not null auto_increment primary key, `session_id` varchar(120) null, `user_id` bigint unsigned null, `coupon_code` varchar(50) null, `customer_email` varchar(255) null, `customer_name` varchar(255) null, `marketing_consent` tinyint(1) not null default '0', `currency` varchar(10) not null default 'INR', `abandoned_notified_at` timestamp null, `converted_order_id` bigint unsigned null, `last_activity_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `cart_items`;
create table `cart_items` (`id` bigint unsigned not null auto_increment primary key, `cart_id` bigint unsigned not null, `product_id` bigint unsigned not null, `product_variant_id` bigint unsigned null, `quantity` int unsigned not null default '1', `unit_price` decimal(12, 2) not null, `options` json null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `wishlists`;
create table `wishlists` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `session_id` varchar(120) null, `product_id` bigint unsigned not null, `product_variant_id` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `coupons`;
create table `coupons` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(50) not null, `name` varchar(255) not null, `description` text null, `type` varchar(24) not null default 'percentage', `value` decimal(12, 2) not null default '0', `max_discount_amount` decimal(12, 2) null, `min_order_amount` decimal(12, 2) not null default '0', `applies_to` varchar(30) not null default 'all', `applicable_ids` json null, `usage_limit_total` int unsigned null, `usage_limit_per_customer` int unsigned null, `used_count` int unsigned not null default '0', `starts_at` timestamp null, `expires_at` timestamp null, `is_active` tinyint(1) not null default '1', `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `flash_sales`;
create table `flash_sales` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `slug` varchar(255) not null, `subtitle` varchar(255) null, `banner_path` varchar(255) null, `discount_type` varchar(24) not null default 'percentage', `discount_value` decimal(12, 2) not null default '10', `product_ids` json null, `starts_at` timestamp null, `ends_at` timestamp null, `is_active` tinyint(1) not null default '1', `show_countdown` tinyint(1) not null default '1', `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `promotional_banners`;
create table `promotional_banners` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `placement` varchar(40) not null default 'announcement_bar', `title` varchar(255) not null, `subtitle` varchar(255) null, `cta_text` varchar(80) null, `cta_url` varchar(255) null, `bg_color` varchar(24) null, `text_color` varchar(24) null, `image_path` varchar(255) null, `starts_at` timestamp null, `expires_at` timestamp null, `is_active` tinyint(1) not null default '1', `sort_order` int not null default '0', `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `newsletter_subscribers`;
create table `newsletter_subscribers` (`id` bigint unsigned not null auto_increment primary key, `email` varchar(255) not null, `name` varchar(255) null, `status` varchar(20) not null default 'subscribed', `source` varchar(40) not null default 'footer', `subscribed_at` timestamp not null default CURRENT_TIMESTAMP, `unsubscribed_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `shipping_zones`;
create table `shipping_zones` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `countries` json null, `states` json null, `pin_codes` text null, `restricted_pin_codes` text null, `is_active` tinyint(1) not null default '1', `sort_order` int not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `shipping_methods`;
create table `shipping_methods` (`id` bigint unsigned not null auto_increment primary key, `shipping_zone_id` bigint unsigned not null, `name` varchar(255) not null, `code` varchar(60) not null, `calculation_type` varchar(30) not null default 'flat_rate', `cost` decimal(12, 2) not null default '0', `min_order_amount` decimal(12, 2) null, `max_order_amount` decimal(12, 2) null, `free_above_amount` decimal(12, 2) null, `rate_per_kg` decimal(12, 2) null, `estimated_days_min` tinyint unsigned not null default '2', `estimated_days_max` tinyint unsigned not null default '5', `is_taxable` tinyint(1) not null default '0', `is_active` tinyint(1) not null default '1', `sort_order` int not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `payment_methods`;
create table `payment_methods` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(40) not null, `name` varchar(255) not null, `display_name` varchar(255) not null, `description` text null, `instructions` text null, `driver` varchar(30) not null, `is_enabled` tinyint(1) not null default '0', `is_sandbox` tinyint(1) not null default '1', `min_order_amount` decimal(12, 2) null, `max_order_amount` decimal(12, 2) null, `extra_fee` decimal(12, 2) not null default '0', `config` longtext null, `sort_order` int not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `orders`;
create table `orders` (`id` bigint unsigned not null auto_increment primary key, `order_number` varchar(50) not null, `invoice_number` varchar(50) null, `user_id` bigint unsigned null, `status` varchar(30) not null default 'pending', `payment_status` varchar(30) not null default 'pending', `shipping_status` varchar(30) not null default 'unfulfilled', `customer_name` varchar(255) not null, `customer_email` varchar(255) not null, `customer_phone` varchar(30) not null, `customer_gstin` varchar(30) null, `billing_address` json not null, `shipping_address` json not null, `currency` varchar(10) not null default 'INR', `subtotal` decimal(12, 2) not null default '0', `discount_total` decimal(12, 2) not null default '0', `coupon_code` varchar(50) null, `shipping_method_id` bigint unsigned null, `shipping_method_name` varchar(255) null, `shipping_total` decimal(12, 2) not null default '0', `payment_fee` decimal(12, 2) not null default '0', `tax_total` decimal(12, 2) not null default '0', `tax_breakdown` json null, `grand_total` decimal(12, 2) not null default '0', `refunded_total` decimal(12, 2) not null default '0', `payment_method_code` varchar(40) not null, `payment_method_title` varchar(255) not null, `courier_name` varchar(100) null, `tracking_number` varchar(120) null, `tracking_url` varchar(255) null, `estimated_delivery_date` date null, `customer_notes` text null, `internal_notes` text null, `stock_deducted` tinyint(1) not null default '0', `stock_restored` tinyint(1) not null default '0', `placed_at` timestamp null, `confirmed_at` timestamp null, `shipped_at` timestamp null, `delivered_at` timestamp null, `cancelled_at` timestamp null, `cancellation_reason` varchar(255) null, `ip_address` varchar(45) null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `order_items`;
create table `order_items` (`id` bigint unsigned not null auto_increment primary key, `order_id` bigint unsigned not null, `product_id` bigint unsigned null, `product_variant_id` bigint unsigned null, `product_name` varchar(255) not null, `variant_name` varchar(255) null, `sku` varchar(80) not null, `hsn_code` varchar(24) null, `options` json null, `image_path` varchar(255) null, `quantity` int unsigned not null, `returned_quantity` int unsigned not null default '0', `unit_price` decimal(12, 2) not null, `cost_price` decimal(12, 2) null, `discount_amount` decimal(12, 2) not null default '0', `tax_rate` decimal(5, 2) not null default '0', `tax_amount` decimal(12, 2) not null default '0', `line_total` decimal(12, 2) not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `order_timelines`;
create table `order_timelines` (`id` bigint unsigned not null auto_increment primary key, `order_id` bigint unsigned not null, `created_by` bigint unsigned null, `status_from` varchar(30) null, `status_to` varchar(30) null, `title` varchar(255) not null, `note` text null, `is_customer_visible` tinyint(1) not null default '1', `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `payment_transactions`;
create table `payment_transactions` (`id` bigint unsigned not null auto_increment primary key, `order_id` bigint unsigned not null, `payment_method_code` varchar(40) not null, `transaction_reference` varchar(120) null, `gateway_order_id` varchar(120) null, `gateway_payment_id` varchar(120) null, `type` varchar(24) not null default 'charge', `status` varchar(24) not null default 'pending', `amount` decimal(12, 2) not null, `currency` varchar(10) not null default 'INR', `gateway_response` json null, `verified_at` timestamp null, `recorded_by` bigint unsigned null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `return_requests`;
create table `return_requests` (`id` bigint unsigned not null auto_increment primary key, `return_number` varchar(50) not null, `order_id` bigint unsigned not null, `user_id` bigint unsigned null, `status` varchar(24) not null default 'requested', `reason` varchar(255) not null, `customer_explanation` text null, `items` json null, `resolution_type` varchar(24) not null default 'refund', `refund_amount` decimal(12, 2) not null default '0', `restock_items` tinyint(1) not null default '1', `items_restocked` tinyint(1) not null default '0', `admin_notes` text null, `processed_by` bigint unsigned null, `processed_at` timestamp null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `cms_pages`;
create table `cms_pages` (`id` bigint unsigned not null auto_increment primary key, `title` varchar(255) not null, `slug` varchar(255) not null, `page_type` varchar(24) not null default 'standard', `excerpt` text null, `content` longtext null, `featured_image` varchar(255) null, `template` varchar(30) not null default 'default', `status` varchar(20) not null default 'published', `published_at` timestamp null, `meta_title` varchar(255) null, `meta_description` text null, `canonical_url` varchar(255) null, `og_image` varchar(255) null, `is_system` tinyint(1) not null default '0', `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `blog_posts`;
create table `blog_posts` (`id` bigint unsigned not null auto_increment primary key, `author_id` bigint unsigned null, `title` varchar(255) not null, `slug` varchar(255) not null, `category_name` varchar(80) not null default 'Journal', `excerpt` text null, `content` longtext not null, `featured_image` varchar(255) null, `tags` json null, `reading_time_minutes` smallint unsigned not null default '4', `status` varchar(20) not null default 'published', `is_featured` tinyint(1) not null default '0', `published_at` timestamp null, `views_count` int unsigned not null default '0', `meta_title` varchar(255) null, `meta_description` text null, `og_image` varchar(255) null, `is_demo` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `faqs`;
create table `faqs` (`id` bigint unsigned not null auto_increment primary key, `category` varchar(80) not null default 'General', `question` varchar(255) not null, `answer` text not null, `sort_order` int not null default '0', `is_active` tinyint(1) not null default '1', `is_featured` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `contact_submissions`;
create table `contact_submissions` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `email` varchar(255) not null, `phone` varchar(30) null, `subject` varchar(255) not null, `order_number` varchar(50) null, `message` text not null, `status` varchar(24) not null default 'new', `admin_notes` text null, `replied_at` timestamp null, `ip_address` varchar(45) null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `navigation_menus`;
create table `navigation_menus` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null, `location` varchar(50) not null, `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `navigation_items`;
create table `navigation_items` (`id` bigint unsigned not null auto_increment primary key, `navigation_menu_id` bigint unsigned not null, `parent_id` bigint unsigned null, `label` varchar(255) not null, `item_type` varchar(24) not null default 'custom', `url` varchar(255) not null default '/', `reference_id` bigint unsigned null, `badge_text` varchar(30) null, `badge_color` varchar(24) null, `is_mega_menu` tinyint(1) not null default '0', `mega_menu_columns` json null, `open_in_new_tab` tinyint(1) not null default '0', `sort_order` int not null default '0', `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `seo_redirects`;
create table `seo_redirects` (`id` bigint unsigned not null auto_increment primary key, `source_path` varchar(255) not null, `target_url` varchar(255) not null, `status_code` smallint unsigned not null default '301', `hits_count` int unsigned not null default '0', `last_hit_at` timestamp null, `is_active` tinyint(1) not null default '1', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `email_templates`;
create table `email_templates` (`id` bigint unsigned not null auto_increment primary key, `event_key` varchar(60) not null, `name` varchar(255) not null, `subject` varchar(255) not null, `heading` varchar(255) null, `body_html` longtext not null, `is_enabled` tinyint(1) not null default '1', `send_in_app` tinyint(1) not null default '1', `send_email` tinyint(1) not null default '0', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `system_notifications`;
create table `system_notifications` (`id` bigint unsigned not null auto_increment primary key, `user_id` bigint unsigned null, `audience` varchar(20) not null default 'admin', `event_type` varchar(60) not null, `title` varchar(255) not null, `message` text not null, `action_url` varchar(255) null, `severity` varchar(20) not null default 'info', `meta` json null, `read_at` timestamp null, `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

DROP TABLE IF EXISTS `system_backups`;
create table `system_backups` (`id` bigint unsigned not null auto_increment primary key, `file_name` varchar(255) not null, `storage_path` varchar(255) not null, `size_bytes` bigint unsigned not null default '0', `backup_type` varchar(30) not null default 'database', `tables_count` int unsigned not null default '0', `rows_count` int unsigned not null default '0', `checksum_sha256` varchar(64) null, `created_by` bigint unsigned null, `notes` varchar(255) null, `created_at` timestamp not null default CURRENT_TIMESTAMP) default character set utf8mb4 collate 'utf8mb4_unicode_ci' engine = InnoDB;

-- --------------------------------------------------------
-- Indexes, Unique Constraints & Foreign Keys
-- --------------------------------------------------------
alter table `customer_groups` add unique `customer_groups_slug_unique`(`slug`);
alter table `users` add constraint `users_customer_group_id_foreign` foreign key (`customer_group_id`) references `customer_groups` (`id`) on delete set null;
alter table `users` add unique `users_email_unique`(`email`);
alter table `users` add index `users_phone_index`(`phone`);
alter table `users` add index `users_is_admin_index`(`is_admin`);
alter table `users` add index `users_status_index`(`status`);
alter table `roles` add unique `roles_slug_unique`(`slug`);
alter table `permissions` add unique `permissions_slug_unique`(`slug`);
alter table `permissions` add index `permissions_module_index`(`module`);
alter table `permissions` add index `permissions_action_index`(`action`);
alter table `role_user` add constraint `role_user_role_id_foreign` foreign key (`role_id`) references `roles` (`id`) on delete cascade;
alter table `role_user` add constraint `role_user_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `permission_role` add constraint `permission_role_permission_id_foreign` foreign key (`permission_id`) references `permissions` (`id`) on delete cascade;
alter table `permission_role` add constraint `permission_role_role_id_foreign` foreign key (`role_id`) references `roles` (`id`) on delete cascade;
alter table `customer_addresses` add constraint `customer_addresses_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `customer_addresses` add index `customer_addresses_postal_code_index`(`postal_code`);
alter table `admin_activity_logs` add constraint `admin_activity_logs_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `admin_activity_logs` add index `admin_activity_logs_action_index`(`action`);
alter table `admin_activity_logs` add index `admin_activity_logs_module_index`(`module`);
alter table `admin_activity_logs` add index `admin_activity_logs_created_at_index`(`created_at`);
alter table `dashboard_preferences` add constraint `dashboard_preferences_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `dashboard_preferences` add unique `dashboard_preferences_user_id_unique`(`user_id`);
alter table `sessions` add index `sessions_user_id_index`(`user_id`);
alter table `sessions` add index `sessions_last_activity_index`(`last_activity`);
alter table `cache` add index `cache_expiration_index`(`expiration`);
alter table `cache_locks` add index `cache_locks_expiration_index`(`expiration`);
alter table `jobs` add index `jobs_queue_index`(`queue`);
alter table `failed_jobs` add index `failed_jobs_connection_queue_failed_at_index`(`connection`, `queue`, `failed_at`);
alter table `failed_jobs` add unique `failed_jobs_uuid_unique`(`uuid`);
alter table `settings` add index `settings_group_index`(`group`);
alter table `settings` add unique `settings_key_unique`(`key`);
alter table `theme_presets` add unique `theme_presets_slug_unique`(`slug`);
alter table `theme_presets` add index `theme_presets_is_active_index`(`is_active`);
alter table `page_sections` add index `page_sections_page_key_index`(`page_key`);
alter table `page_sections` add index `page_sections_section_type_index`(`section_type`);
alter table `page_sections` add index `page_sections_sort_order_index`(`sort_order`);
alter table `page_sections` add index `page_sections_is_enabled_index`(`is_enabled`);
alter table `page_sections` add index `page_sections_status_index`(`status`);
alter table `section_templates` add constraint `section_templates_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;
alter table `builder_revisions` add constraint `builder_revisions_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;
alter table `builder_revisions` add index `builder_revisions_page_key_index`(`page_key`);
alter table `media_folders` add constraint `media_folders_parent_id_foreign` foreign key (`parent_id`) references `media_folders` (`id`) on delete set null;
alter table `media_folders` add unique `media_folders_slug_unique`(`slug`);
alter table `media_files` add constraint `media_files_folder_id_foreign` foreign key (`folder_id`) references `media_folders` (`id`) on delete set null;
alter table `media_files` add constraint `media_files_uploaded_by_foreign` foreign key (`uploaded_by`) references `users` (`id`) on delete set null;
alter table `media_files` add index `media_files_file_type_index`(`file_type`);
alter table `brands` add unique `brands_slug_unique`(`slug`);
alter table `brands` add index `brands_is_featured_index`(`is_featured`);
alter table `brands` add index `brands_is_active_index`(`is_active`);
alter table `brands` add index `brands_is_visible_index`(`is_visible`);
alter table `categories` add constraint `categories_parent_id_foreign` foreign key (`parent_id`) references `categories` (`id`) on delete set null;
alter table `categories` add unique `categories_slug_unique`(`slug`);
alter table `categories` add index `categories_sort_order_index`(`sort_order`);
alter table `categories` add index `categories_is_featured_index`(`is_featured`);
alter table `categories` add index `categories_is_visible_index`(`is_visible`);
alter table `collections` add unique `collections_slug_unique`(`slug`);
alter table `collections` add index `collections_type_index`(`type`);
alter table `collections` add index `collections_is_featured_index`(`is_featured`);
alter table `collections` add index `collections_is_visible_index`(`is_visible`);
alter table `product_attributes` add unique `product_attributes_slug_unique`(`slug`);
alter table `products` add constraint `products_brand_id_foreign` foreign key (`brand_id`) references `brands` (`id`) on delete set null;
alter table `products` add constraint `products_primary_category_id_foreign` foreign key (`primary_category_id`) references `categories` (`id`) on delete set null;
alter table `products` add unique `products_slug_unique`(`slug`);
alter table `products` add unique `products_sku_unique`(`sku`);
alter table `products` add index `products_barcode_index`(`barcode`);
alter table `products` add index `products_product_type_index`(`product_type`);
alter table `products` add index `products_status_index`(`status`);
alter table `products` add index `products_visibility_index`(`visibility`);
alter table `products` add index `products_published_at_index`(`published_at`);
alter table `products` add index `products_regular_price_index`(`regular_price`);
alter table `products` add index `products_sale_price_index`(`sale_price`);
alter table `products` add index `products_stock_quantity_index`(`stock_quantity`);
alter table `products` add index `products_stock_status_index`(`stock_status`);
alter table `products` add index `products_sort_order_index`(`sort_order`);
alter table `products` add index `products_is_featured_index`(`is_featured`);
alter table `products` add index `products_is_new_index`(`is_new`);
alter table `products` add index `products_is_trending_index`(`is_trending`);
alter table `products` add index `products_sales_count_index`(`sales_count`);
alter table `category_product` add constraint `category_product_category_id_foreign` foreign key (`category_id`) references `categories` (`id`) on delete cascade;
alter table `category_product` add constraint `category_product_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `collection_product` add constraint `collection_product_collection_id_foreign` foreign key (`collection_id`) references `collections` (`id`) on delete cascade;
alter table `collection_product` add constraint `collection_product_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `product_images` add constraint `product_images_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `product_images` add constraint `product_images_media_file_id_foreign` foreign key (`media_file_id`) references `media_files` (`id`) on delete set null;
alter table `product_variants` add constraint `product_variants_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `product_variants` add unique `product_variants_sku_unique`(`sku`);
alter table `product_variants` add index `product_variants_stock_quantity_index`(`stock_quantity`);
alter table `product_variants` add index `product_variants_is_active_index`(`is_active`);
alter table `product_relations` add constraint `product_relations_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `product_relations` add constraint `product_relations_related_product_id_foreign` foreign key (`related_product_id`) references `products` (`id`) on delete cascade;
alter table `product_relations` add unique `prod_rel_unique`(`product_id`, `related_product_id`, `relation_type`);
alter table `product_relations` add index `product_relations_relation_type_index`(`relation_type`);
alter table `product_reviews` add constraint `product_reviews_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `product_reviews` add constraint `product_reviews_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `product_reviews` add index `product_reviews_status_index`(`status`);
alter table `inventory_movements` add constraint `inventory_movements_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `inventory_movements` add constraint `inventory_movements_product_variant_id_foreign` foreign key (`product_variant_id`) references `product_variants` (`id`) on delete set null;
alter table `inventory_movements` add constraint `inventory_movements_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;
alter table `inventory_movements` add index `inventory_movements_order_id_index`(`order_id`);
alter table `inventory_movements` add index `inventory_movements_type_index`(`type`);
alter table `inventory_movements` add index `inventory_movements_created_at_index`(`created_at`);
alter table `carts` add constraint `carts_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `carts` add index `carts_session_id_index`(`session_id`);
alter table `carts` add index `carts_customer_email_index`(`customer_email`);
alter table `carts` add index `carts_last_activity_at_index`(`last_activity_at`);
alter table `cart_items` add constraint `cart_items_cart_id_foreign` foreign key (`cart_id`) references `carts` (`id`) on delete cascade;
alter table `cart_items` add constraint `cart_items_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `cart_items` add constraint `cart_items_product_variant_id_foreign` foreign key (`product_variant_id`) references `product_variants` (`id`) on delete cascade;
alter table `wishlists` add constraint `wishlists_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `wishlists` add constraint `wishlists_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete cascade;
alter table `wishlists` add constraint `wishlists_product_variant_id_foreign` foreign key (`product_variant_id`) references `product_variants` (`id`) on delete cascade;
alter table `wishlists` add index `wishlists_session_id_index`(`session_id`);
alter table `coupons` add unique `coupons_code_unique`(`code`);
alter table `coupons` add index `coupons_is_active_index`(`is_active`);
alter table `flash_sales` add unique `flash_sales_slug_unique`(`slug`);
alter table `flash_sales` add index `flash_sales_is_active_index`(`is_active`);
alter table `promotional_banners` add index `promotional_banners_placement_index`(`placement`);
alter table `promotional_banners` add index `promotional_banners_is_active_index`(`is_active`);
alter table `newsletter_subscribers` add unique `newsletter_subscribers_email_unique`(`email`);
alter table `newsletter_subscribers` add index `newsletter_subscribers_status_index`(`status`);
alter table `shipping_zones` add index `shipping_zones_is_active_index`(`is_active`);
alter table `shipping_methods` add constraint `shipping_methods_shipping_zone_id_foreign` foreign key (`shipping_zone_id`) references `shipping_zones` (`id`) on delete cascade;
alter table `shipping_methods` add index `shipping_methods_is_active_index`(`is_active`);
alter table `payment_methods` add unique `payment_methods_code_unique`(`code`);
alter table `payment_methods` add index `payment_methods_is_enabled_index`(`is_enabled`);
alter table `orders` add constraint `orders_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `orders` add constraint `orders_shipping_method_id_foreign` foreign key (`shipping_method_id`) references `shipping_methods` (`id`) on delete set null;
alter table `orders` add unique `orders_order_number_unique`(`order_number`);
alter table `orders` add unique `orders_invoice_number_unique`(`invoice_number`);
alter table `orders` add index `orders_status_index`(`status`);
alter table `orders` add index `orders_payment_status_index`(`payment_status`);
alter table `orders` add index `orders_shipping_status_index`(`shipping_status`);
alter table `orders` add index `orders_customer_email_index`(`customer_email`);
alter table `orders` add index `orders_coupon_code_index`(`coupon_code`);
alter table `orders` add index `orders_grand_total_index`(`grand_total`);
alter table `orders` add index `orders_payment_method_code_index`(`payment_method_code`);
alter table `orders` add index `orders_tracking_number_index`(`tracking_number`);
alter table `orders` add index `orders_placed_at_index`(`placed_at`);
alter table `order_items` add constraint `order_items_order_id_foreign` foreign key (`order_id`) references `orders` (`id`) on delete cascade;
alter table `order_items` add constraint `order_items_product_id_foreign` foreign key (`product_id`) references `products` (`id`) on delete set null;
alter table `order_items` add constraint `order_items_product_variant_id_foreign` foreign key (`product_variant_id`) references `product_variants` (`id`) on delete set null;
alter table `order_timelines` add constraint `order_timelines_order_id_foreign` foreign key (`order_id`) references `orders` (`id`) on delete cascade;
alter table `order_timelines` add constraint `order_timelines_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;
alter table `payment_transactions` add constraint `payment_transactions_order_id_foreign` foreign key (`order_id`) references `orders` (`id`) on delete cascade;
alter table `payment_transactions` add constraint `payment_transactions_recorded_by_foreign` foreign key (`recorded_by`) references `users` (`id`) on delete set null;
alter table `payment_transactions` add index `payment_transactions_payment_method_code_index`(`payment_method_code`);
alter table `payment_transactions` add index `payment_transactions_transaction_reference_index`(`transaction_reference`);
alter table `payment_transactions` add index `payment_transactions_gateway_order_id_index`(`gateway_order_id`);
alter table `payment_transactions` add index `payment_transactions_gateway_payment_id_index`(`gateway_payment_id`);
alter table `payment_transactions` add index `payment_transactions_status_index`(`status`);
alter table `return_requests` add constraint `return_requests_order_id_foreign` foreign key (`order_id`) references `orders` (`id`) on delete cascade;
alter table `return_requests` add constraint `return_requests_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete set null;
alter table `return_requests` add constraint `return_requests_processed_by_foreign` foreign key (`processed_by`) references `users` (`id`) on delete set null;
alter table `return_requests` add unique `return_requests_return_number_unique`(`return_number`);
alter table `return_requests` add index `return_requests_status_index`(`status`);
alter table `cms_pages` add unique `cms_pages_slug_unique`(`slug`);
alter table `cms_pages` add index `cms_pages_page_type_index`(`page_type`);
alter table `cms_pages` add index `cms_pages_status_index`(`status`);
alter table `blog_posts` add constraint `blog_posts_author_id_foreign` foreign key (`author_id`) references `users` (`id`) on delete set null;
alter table `blog_posts` add unique `blog_posts_slug_unique`(`slug`);
alter table `blog_posts` add index `blog_posts_category_name_index`(`category_name`);
alter table `blog_posts` add index `blog_posts_status_index`(`status`);
alter table `blog_posts` add index `blog_posts_is_featured_index`(`is_featured`);
alter table `blog_posts` add index `blog_posts_published_at_index`(`published_at`);
alter table `faqs` add index `faqs_category_index`(`category`);
alter table `faqs` add index `faqs_is_active_index`(`is_active`);
alter table `contact_submissions` add index `contact_submissions_email_index`(`email`);
alter table `contact_submissions` add index `contact_submissions_status_index`(`status`);
alter table `navigation_menus` add unique `navigation_menus_location_unique`(`location`);
alter table `navigation_items` add constraint `navigation_items_navigation_menu_id_foreign` foreign key (`navigation_menu_id`) references `navigation_menus` (`id`) on delete cascade;
alter table `navigation_items` add constraint `navigation_items_parent_id_foreign` foreign key (`parent_id`) references `navigation_items` (`id`) on delete cascade;
alter table `navigation_items` add index `navigation_items_sort_order_index`(`sort_order`);
alter table `navigation_items` add index `navigation_items_is_active_index`(`is_active`);
alter table `seo_redirects` add unique `seo_redirects_source_path_unique`(`source_path`);
alter table `seo_redirects` add index `seo_redirects_is_active_index`(`is_active`);
alter table `email_templates` add unique `email_templates_event_key_unique`(`event_key`);
alter table `system_notifications` add constraint `system_notifications_user_id_foreign` foreign key (`user_id`) references `users` (`id`) on delete cascade;
alter table `system_notifications` add index `system_notifications_audience_index`(`audience`);
alter table `system_notifications` add index `system_notifications_event_type_index`(`event_type`);
alter table `system_notifications` add index `system_notifications_read_at_index`(`read_at`);
alter table `system_notifications` add index `system_notifications_created_at_index`(`created_at`);
alter table `system_backups` add constraint `system_backups_created_by_foreign` foreign key (`created_by`) references `users` (`id`) on delete set null;
select exists (select 1 from information_schema.tables where table_schema = schema() and table_name = 'brands' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED')) as `exists`;
select exists (select 1 from information_schema.tables where table_schema = schema() and table_name = 'products' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED')) as `exists`;
select exists (select 1 from information_schema.tables where table_schema = schema() and table_name = 'categories' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED')) as `exists`;
select exists (select 1 from information_schema.tables where table_schema = schema() and table_name = 'orders' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED')) as `exists`;
select exists (select 1 from information_schema.tables where table_schema = schema() and table_name = 'settings' and table_type in ('BASE TABLE', 'SYSTEM VERSIONED')) as `exists`;

-- --------------------------------------------------------
-- Recorded Laravel Migrations
-- --------------------------------------------------------
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000010_create_settings_theme_and_builder_tables', 1),
(5, '2026_01_01_000020_create_media_and_catalog_tables', 1),
(6, '2026_01_01_000030_create_cart_marketing_shipping_payment_tables', 1),
(7, '2026_01_01_000040_create_orders_and_returns_tables', 1),
(8, '2026_01_01_000050_create_cms_navigation_seo_and_system_tables', 1),
(9, '2026_12_02_000060_production_schema_integrity_and_developer_credit', 1);

-- --------------------------------------------------------
-- Data for table `customer_groups` (3 rows)
-- --------------------------------------------------------
INSERT INTO `customer_groups` (`id`, `name`, `slug`, `discount_percentage`, `description`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 'Standard Client', 'standard-client', '0', 'Default storefront client tier.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(2, 'Private Salon VIP', 'private-salon-vip', '10', 'Repeat collectors enjoying 10% atelier privilege.', 0, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(3, 'Corporate & Gifting', 'corporate-gifting', '15', 'Verified corporate and bespoke monogram accounts.', 0, '2026-12-03 11:15:01', '2026-12-03 11:15:01');

-- --------------------------------------------------------
-- Data for table `users` (2 rows)
-- --------------------------------------------------------
INSERT INTO `users` (`id`, `customer_group_id`, `name`, `email`, `phone`, `avatar_path`, `email_verified_at`, `password`, `is_admin`, `status`, `tags`, `internal_notes`, `two_factor_enabled`, `two_factor_secret`, `two_factor_recovery_codes`, `last_login_at`, `last_login_ip`, `remember_token`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Sanjay Harinkhere', 'admin@sanjaybaghouse.com', '+91 98250 09200', NULL, '2026-12-03 11:15:01', '$2y$12$/2pkQgOZMCT2loiEnAnWne1iprMp6/FWLoKl4Qj/IWESRtHznZhXm', 1, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 0, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(2, NULL, 'Aarav Patel', 'aarav.patel@example.com', '+91 98251 44100', NULL, '2026-12-03 11:15:02', '$2y$12$L6XvEno7EEwxCkgSzWMuY.mLkiAjVRvFYKOfFxDcGanl8xIk/RY4S', 0, 'active', NULL, NULL, 0, NULL, NULL, NULL, NULL, NULL, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `roles` (7 rows)
-- --------------------------------------------------------
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES
(1, 'Super Administrator', 'super-admin', 'Unrestricted control across every module, security configuration, role, and backup.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(2, 'Store Manager', 'store-manager', 'Full operational management of catalog, orders, customers, marketing, builder, shipping, and settings.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(3, 'Product Manager', 'product-manager', 'Manages products, variants, categories, collections, inventory, and media assets.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(4, 'Order Manager', 'order-manager', 'Processes customer orders, invoices, packing slips, shipments, returns, and refunds.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(5, 'Marketing Manager', 'marketing-manager', 'Runs coupons, flash sales, promotional banners, SEO, newsletters, and campaigns.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(6, 'Content Manager', 'content-manager', 'Creates and publishes CMS pages, blog posts, FAQs, navigation menus, builder sections, and media.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(7, 'Customer Support', 'customer-support', 'Assists customers with order inquiries, tracking, returns, contact messages, and account support.', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01');

-- --------------------------------------------------------
-- Data for table `permissions` (84 rows)
-- --------------------------------------------------------
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `action`, `created_at`, `updated_at`) VALUES
(1, 'View Business Dashboard', 'dashboard.view', 'dashboard', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(2, 'Export Business Dashboard', 'dashboard.export', 'dashboard', 'export', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(3, 'View Products', 'products.view', 'products', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(4, 'Create Products', 'products.create', 'products', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(5, 'Edit Products', 'products.edit', 'products', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(6, 'Delete Products', 'products.delete', 'products', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(7, 'Export Products', 'products.export', 'products', 'export', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(8, 'Publish Products', 'products.publish', 'products', 'publish', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(9, 'Manage Products', 'products.manage', 'products', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(10, 'View Categories & Collections', 'categories.view', 'categories', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(11, 'Create Categories & Collections', 'categories.create', 'categories', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(12, 'Edit Categories & Collections', 'categories.edit', 'categories', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(13, 'Delete Categories & Collections', 'categories.delete', 'categories', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(14, 'Manage Categories & Collections', 'categories.manage', 'categories', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(15, 'View Inventory Management', 'inventory.view', 'inventory', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(16, 'Edit Inventory Management', 'inventory.edit', 'inventory', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(17, 'Export Inventory Management', 'inventory.export', 'inventory', 'export', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(18, 'Manage Inventory Management', 'inventory.manage', 'inventory', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(19, 'View Order Management', 'orders.view', 'orders', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(20, 'Create Order Management', 'orders.create', 'orders', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(21, 'Edit Order Management', 'orders.edit', 'orders', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(22, 'Delete Order Management', 'orders.delete', 'orders', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(23, 'Export Order Management', 'orders.export', 'orders', 'export', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(24, 'Manage Order Management', 'orders.manage', 'orders', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(25, 'View Customer Management', 'customers.view', 'customers', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(26, 'Create Customer Management', 'customers.create', 'customers', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(27, 'Edit Customer Management', 'customers.edit', 'customers', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(28, 'Delete Customer Management', 'customers.delete', 'customers', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(29, 'Export Customer Management', 'customers.export', 'customers', 'export', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(30, 'Manage Customer Management', 'customers.manage', 'customers', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(31, 'View Marketing & Promotions', 'marketing.view', 'marketing', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(32, 'Create Marketing & Promotions', 'marketing.create', 'marketing', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(33, 'Edit Marketing & Promotions', 'marketing.edit', 'marketing', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(34, 'Delete Marketing & Promotions', 'marketing.delete', 'marketing', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(35, 'Publish Marketing & Promotions', 'marketing.publish', 'marketing', 'publish', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(36, 'Manage Marketing & Promotions', 'marketing.manage', 'marketing', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(37, 'View CMS Pages, Blog & FAQ', 'cms.view', 'cms', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(38, 'Create CMS Pages, Blog & FAQ', 'cms.create', 'cms', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(39, 'Edit CMS Pages, Blog & FAQ', 'cms.edit', 'cms', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(40, 'Delete CMS Pages, Blog & FAQ', 'cms.delete', 'cms', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(41, 'Publish CMS Pages, Blog & FAQ', 'cms.publish', 'cms', 'publish', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(42, 'Manage CMS Pages, Blog & FAQ', 'cms.manage', 'cms', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(43, 'View Visual Website Builder', 'builder.view', 'builder', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(44, 'Edit Visual Website Builder', 'builder.edit', 'builder', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(45, 'Publish Visual Website Builder', 'builder.publish', 'builder', 'publish', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(46, 'Manage Visual Website Builder', 'builder.manage', 'builder', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(47, 'View Theme Customization Studio', 'themes.view', 'themes', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(48, 'Edit Theme Customization Studio', 'themes.edit', 'themes', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(49, 'Publish Theme Customization Studio', 'themes.publish', 'themes', 'publish', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(50, 'Manage Theme Customization Studio', 'themes.manage', 'themes', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(51, 'View Media Library', 'media.view', 'media', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(52, 'Create Media Library', 'media.create', 'media', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(53, 'Edit Media Library', 'media.edit', 'media', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(54, 'Delete Media Library', 'media.delete', 'media', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(55, 'Manage Media Library', 'media.manage', 'media', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(56, 'View Navigation & Menus', 'navigation.view', 'navigation', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(57, 'Edit Navigation & Menus', 'navigation.edit', 'navigation', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(58, 'Manage Navigation & Menus', 'navigation.manage', 'navigation', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(59, 'View SEO & Redirects', 'seo.view', 'seo', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(60, 'Edit SEO & Redirects', 'seo.edit', 'seo', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(61, 'Manage SEO & Redirects', 'seo.manage', 'seo', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(62, 'View Payment Gateways', 'payments.view', 'payments', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(63, 'Edit Payment Gateways', 'payments.edit', 'payments', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(64, 'Manage Payment Gateways', 'payments.manage', 'payments', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(65, 'View Shipping & Delivery', 'shipping.view', 'shipping', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(66, 'Create Shipping & Delivery', 'shipping.create', 'shipping', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(67, 'Edit Shipping & Delivery', 'shipping.edit', 'shipping', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(68, 'Delete Shipping & Delivery', 'shipping.delete', 'shipping', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(69, 'Manage Shipping & Delivery', 'shipping.manage', 'shipping', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(70, 'View Notifications & Templates', 'notifications.view', 'notifications', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(71, 'Edit Notifications & Templates', 'notifications.edit', 'notifications', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(72, 'Manage Notifications & Templates', 'notifications.manage', 'notifications', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(73, 'View Business Settings', 'settings.view', 'settings', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(74, 'Edit Business Settings', 'settings.edit', 'settings', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(75, 'Manage Business Settings', 'settings.manage', 'settings', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(76, 'View Roles, Permissions & Audit Logs', 'roles.view', 'roles', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(77, 'Create Roles, Permissions & Audit Logs', 'roles.create', 'roles', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(78, 'Edit Roles, Permissions & Audit Logs', 'roles.edit', 'roles', 'edit', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(79, 'Delete Roles, Permissions & Audit Logs', 'roles.delete', 'roles', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(80, 'Manage Roles, Permissions & Audit Logs', 'roles.manage', 'roles', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(81, 'View Backups & System Maintenance', 'backups.view', 'backups', 'view', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(82, 'Create Backups & System Maintenance', 'backups.create', 'backups', 'create', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(83, 'Delete Backups & System Maintenance', 'backups.delete', 'backups', 'delete', '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(84, 'Manage Backups & System Maintenance', 'backups.manage', 'backups', 'manage', '2026-12-03 11:15:01', '2026-12-03 11:15:01');

-- --------------------------------------------------------
-- Data for table `role_user` (1 rows)
-- --------------------------------------------------------
INSERT INTO `role_user` (`role_id`, `user_id`) VALUES
(1, 1);

-- --------------------------------------------------------
-- Data for table `permission_role` (242 rows)
-- --------------------------------------------------------
INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(42, 1),
(43, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(58, 1),
(59, 1),
(60, 1),
(61, 1),
(62, 1),
(63, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(69, 1),
(70, 1),
(71, 1),
(72, 1),
(73, 1),
(74, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(81, 1),
(82, 1),
(83, 1),
(84, 1),
(1, 2),
(2, 2),
(9, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(14, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(18, 2),
(15, 2);

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(16, 2),
(17, 2),
(24, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(30, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(36, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(42, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(41, 2),
(46, 2),
(43, 2),
(44, 2),
(45, 2),
(50, 2),
(47, 2),
(48, 2),
(49, 2),
(55, 2),
(51, 2),
(52, 2),
(53, 2),
(54, 2),
(58, 2),
(56, 2),
(57, 2),
(61, 2),
(59, 2),
(60, 2),
(69, 2),
(65, 2),
(66, 2),
(67, 2),
(68, 2),
(72, 2),
(70, 2),
(71, 2),
(73, 2),
(74, 2),
(1, 3),
(9, 3),
(3, 3),
(4, 3),
(5, 3),
(6, 3),
(7, 3),
(8, 3),
(14, 3),
(10, 3),
(11, 3),
(12, 3),
(13, 3),
(18, 3),
(15, 3),
(16, 3),
(17, 3),
(55, 3),
(51, 3),
(52, 3),
(53, 3),
(54, 3),
(59, 3),
(60, 3),
(1, 4),
(24, 4),
(19, 4),
(20, 4),
(21, 4),
(22, 4),
(23, 4),
(15, 4),
(16, 4),
(25, 4),
(65, 4),
(67, 4),
(1, 5),
(2, 5),
(36, 5),
(31, 5),
(32, 5),
(33, 5),
(34, 5),
(35, 5),
(61, 5);

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(59, 5),
(60, 5),
(37, 5),
(39, 5),
(41, 5),
(43, 5),
(44, 5),
(51, 5),
(52, 5),
(3, 5),
(1, 6),
(42, 6),
(37, 6),
(38, 6),
(39, 6),
(40, 6),
(41, 6),
(46, 6),
(43, 6),
(44, 6),
(45, 6),
(47, 6),
(48, 6),
(55, 6),
(51, 6),
(52, 6),
(53, 6),
(54, 6),
(58, 6),
(56, 6),
(57, 6),
(59, 6),
(60, 6),
(1, 7),
(19, 7),
(21, 7),
(25, 7),
(27, 7),
(37, 7),
(3, 7),
(15, 7),
(70, 7);

-- --------------------------------------------------------
-- Data for table `settings` (77 rows)
-- --------------------------------------------------------
INSERT INTO `settings` (`id`, `group`, `key`, `value`, `type`, `is_public`, `created_at`, `updated_at`) VALUES
(1, 'footer', 'developer_credit_enabled', '1', 'boolean', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(2, 'footer', 'developer_credit_prefix', 'Designed & Developed by', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(3, 'footer', 'developer_credit_name', 'Sanjay Studio Digital', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(4, 'footer', 'developer_credit_url', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(5, 'footer', 'developer_credit_open_new_tab', '1', 'boolean', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(6, 'footer', 'developer_credit_rel_nofollow', '0', 'boolean', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(7, 'footer', 'developer_credit_show_heart', '0', 'boolean', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(8, 'footer', 'developer_credit_custom_note', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(9, 'footer', 'developer_credit_year', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(10, 'footer', 'developer_credit_alignment', 'split', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(11, 'footer', 'developer_credit_text_color', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(12, 'footer', 'developer_credit_hover_color', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(13, 'footer', 'developer_credit_logo_path', '', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(14, 'footer', 'developer_credit_visibility', 'all_pages', 'string', 1, '2026-12-03 11:15:01', '2026-12-03 11:15:01'),
(15, 'general', 'store_name', 'Sanjay Bag House', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(16, 'general', 'store_tagline', 'Architectural Leather Goods & Fine Travel Carry', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(17, 'general', 'store_description', 'Handcrafted full-grain leather bags, modular travel luggage, and executive briefcases designed for discerning modern travellers.', 'text', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(18, 'branding', 'logo_path', '/images/brand/nsb6-horizontal.png', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(19, 'branding', 'logo_dark_path', '/images/brand/nsb6-stacked.png', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(20, 'branding', 'favicon_path', '/images/brand/nsb6-favicon.png', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(21, 'branding', 'announcement_enabled', '1', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(22, 'branding', 'announcement_text', 'Complimentary Express Insured Delivery Across India on Orders Above ₹4,999 · Code ATELIER10 for 10% Off First Order', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(23, 'branding', 'announcement_url', '/shop', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(24, 'contact', 'store_email', 'concierge@sanjaybaghouse.com', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(25, 'contact', 'support_phone', '+91 79 4008 9200', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(26, 'contact', 'whatsapp_number', '+919825009200', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(27, 'contact', 'business_legal_name', 'Sanjay Bag House Pvt. Ltd.', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(28, 'contact', 'business_address_line1', '402 Heritage Arcade, CG Road, Navrangpura', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(29, 'contact', 'business_city', 'Ahmedabad', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(30, 'contact', 'business_state', 'Gujarat', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(31, 'contact', 'business_postal_code', '380009', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(32, 'contact', 'business_country', 'IN', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(33, 'contact', 'store_hours', 'Mon – Sat: 10:30 AM – 8:30 PM IST', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(34, 'currency', 'currency_code', 'INR', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(35, 'currency', 'currency_symbol', '₹', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(36, 'currency', 'currency_position', 'before', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(37, 'currency', 'timezone', 'Asia/Kolkata', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(38, 'currency', 'default_language', 'en', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(39, 'tax', 'tax_enabled', '1', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(40, 'tax', 'prices_include_tax', '0', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(41, 'tax', 'default_tax_rate', '18', 'float', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(42, 'tax', 'reduced_tax_rate', '12', 'float', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(43, 'tax', 'gst_enabled', '1', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(44, 'tax', 'business_gstin', '24AABCS9200R1Z5', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(45, 'tax', 'business_origin_state', 'Gujarat', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(46, 'invoice', 'invoice_prefix', 'INV-2026-', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(47, 'invoice', 'order_prefix', 'SBH-', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(48, 'invoice', 'invoice_footer_note', 'Thank you for choosing handcrafted excellence. Every piece carries our 5-Year Craftsmanship Warranty.', 'text', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(49, 'checkout', 'guest_checkout_enabled', '1', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(50, 'customer', 'customer_registration_enabled', '1', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(51, 'checkout', 'free_shipping_threshold', '4999', 'float', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(52, 'checkout', 'min_order_amount', '0', 'float', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(53, 'checkout', 'low_stock_global_threshold', '5', 'integer', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(54, 'social', 'social_instagram', 'https://instagram.com/sanjaybaghouse', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(55, 'social', 'social_facebook', 'https://facebook.com/sanjaybaghouse', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(56, 'social', 'social_pinterest', 'https://pinterest.com/sanjaybaghouse', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(57, 'social', 'social_youtube', 'https://youtube.com/@sanjaybaghouse', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(58, 'social', 'social_x', '', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(59, 'footer', 'footer_about', 'Crafted in small batches from vegetable-tanned full-grain hides and aerospace-grade polycarbonate shells.', 'text', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(60, 'footer', 'footer_copyright', '© 2026 Sanjay Bag House. All rights reserved.', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(61, 'seo', 'seo_default_title', 'Sanjay Bag House — Handcrafted Luxury Bags, Luggage & Fine Leather Carry', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(62, 'seo', 'seo_default_description', 'Discover architectural leather totes, cabin luggage, executive briefcases, and handcrafted travel accessories.', 'text', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(63, 'seo', 'seo_og_image', '/images/brand/nsb6-og.png', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(64, 'seo', 'robots_txt', 'User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /checkout\nDisallow: /cart\nSitemap: /sitemap.xml', 'text', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(65, 'analytics', 'google_analytics_id', '', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(66, 'analytics', 'google_search_console_verification', '', 'string', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(67, 'smtp', 'smtp_enabled', '0', 'boolean', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(68, 'smtp', 'smtp_host', 'smtp.hostinger.com', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(69, 'smtp', 'smtp_port', '587', 'integer', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(70, 'smtp', 'smtp_encryption', 'tls', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(71, 'smtp', 'smtp_username', '', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(72, 'smtp', 'smtp_password', '', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(73, 'smtp', 'mail_from_address', 'concierge@sanjaybaghouse.com', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(74, 'smtp', 'mail_from_name', 'Sanjay Bag House', 'string', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(75, 'maintenance', 'maintenance_mode', '0', 'boolean', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(76, 'maintenance', 'maintenance_message', 'Our digital atelier is preparing a new seasonal collection. We will return shortly.', 'text', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(77, 'maintenance', 'backup_retention_count', '10', 'integer', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `theme_presets` (6 rows)
-- --------------------------------------------------------
INSERT INTO `theme_presets` (`id`, `name`, `slug`, `description`, `is_active`, `is_system`, `tokens`, `custom_css`, `created_at`, `updated_at`) VALUES
(1, 'Modern Luxury', 'modern-luxury', 'Kinetic Typography Commerce — bold oversized grotesque headlines, Swiss architectural hairlines, dark heritage olive contrast, and floating studio cutouts.', 1, 1, '{\"primary_color\":\"#141F17\",\"secondary_color\":\"#283C2C\",\"accent_color\":\"#9E7B42\",\"background_color\":\"#F2F1EC\",\"surface_color\":\"#FFFFFF\",\"surface_alt_color\":\"#E7E9E2\",\"text_color\":\"#111813\",\"text_muted_color\":\"#545E56\",\"border_color\":\"#D2D7CD\",\"dark_background_color\":\"#0D130F\",\"dark_surface_color\":\"#151F18\",\"dark_text_color\":\"#F2F4F0\",\"dark_border_color\":\"#263429\",\"appearance_mode\":\"light\",\"heading_font\":\"\'Syne\', \'Space Grotesk\', system-ui, sans-serif\",\"body_font\":\"\'Space Grotesk\', \'Plus Jakarta Sans\', system-ui, sans-serif\",\"base_font_size\":\"16px\",\"button_style\":\"pill\",\"border_radius\":\"16px\",\"shadow_intensity\":\"elevated\",\"container_width\":\"1440px\",\"product_card_style\":\"elevated\",\"header_style\":\"centered-luxury\",\"sticky_header\":true,\"footer_style\":\"editorial-dark\",\"nav_style\":\"uppercase-tracked\",\"animation_intensity\":\"cinematic\",\"section_spacing\":\"spacious\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Futuristic Commerce', 'futuristic-commerce', 'Obsidian noir interface with precision titanium surfaces, cobalt energy accents, and sleek geometric display type.', 0, 1, '{\"primary_color\":\"#3B82F6\",\"secondary_color\":\"#1E293B\",\"accent_color\":\"#06B6D4\",\"background_color\":\"#090B10\",\"surface_color\":\"#111520\",\"surface_alt_color\":\"#171C2B\",\"text_color\":\"#F3F6FC\",\"text_muted_color\":\"#94A3B8\",\"border_color\":\"#232B3E\",\"dark_background_color\":\"#090B10\",\"dark_surface_color\":\"#111520\",\"dark_text_color\":\"#F3F6FC\",\"dark_border_color\":\"#232B3E\",\"appearance_mode\":\"dark\",\"heading_font\":\"\'Space Grotesk\', system-ui, sans-serif\",\"body_font\":\"\'Inter\', system-ui, sans-serif\",\"base_font_size\":\"15px\",\"button_style\":\"pill\",\"border_radius\":\"12px\",\"shadow_intensity\":\"elevated\",\"container_width\":\"1440px\",\"product_card_style\":\"framed\",\"header_style\":\"minimal-left\",\"sticky_header\":true,\"footer_style\":\"atelier-4col\",\"nav_style\":\"clean-modern\",\"animation_intensity\":\"cinematic\",\"section_spacing\":\"balanced\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Minimalist Premium', 'minimalist-premium', 'Pure gallery white space, razor-sharp zero-radius framing, carbon typography, and quiet museum-grade restraint.', 0, 1, '{\"primary_color\":\"#121212\",\"secondary_color\":\"#3F3F46\",\"accent_color\":\"#52525B\",\"background_color\":\"#FFFFFF\",\"surface_color\":\"#FAFAFA\",\"surface_alt_color\":\"#F4F4F5\",\"text_color\":\"#111111\",\"text_muted_color\":\"#71717A\",\"border_color\":\"#E4E4E7\",\"dark_background_color\":\"#0A0A0A\",\"dark_surface_color\":\"#141414\",\"dark_text_color\":\"#FAFAFA\",\"dark_border_color\":\"#27272A\",\"appearance_mode\":\"light\",\"heading_font\":\"\'Inter\', system-ui, sans-serif\",\"body_font\":\"\'Inter\', system-ui, sans-serif\",\"base_font_size\":\"15px\",\"button_style\":\"sharp\",\"border_radius\":\"0px\",\"shadow_intensity\":\"none\",\"container_width\":\"1400px\",\"product_card_style\":\"minimal\",\"header_style\":\"minimal-left\",\"sticky_header\":true,\"footer_style\":\"minimal-2col\",\"nav_style\":\"uppercase-tracked\",\"animation_intensity\":\"subtle\",\"section_spacing\":\"spacious\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'Bold Editorial', 'bold-editorial', 'Warm parchment backdrop paired with rich espresso ink, vermilion editorial accents, and high-contrast serif headlines.', 0, 1, '{\"primary_color\":\"#1C120C\",\"secondary_color\":\"#432818\",\"accent_color\":\"#C2410C\",\"background_color\":\"#F5EFE6\",\"surface_color\":\"#FCF9F4\",\"surface_alt_color\":\"#EBE1D3\",\"text_color\":\"#1C120C\",\"text_muted_color\":\"#6C584C\",\"border_color\":\"#D6C7B2\",\"dark_background_color\":\"#140E0A\",\"dark_surface_color\":\"#1F1610\",\"dark_text_color\":\"#F5EFE6\",\"dark_border_color\":\"#36271E\",\"appearance_mode\":\"light\",\"heading_font\":\"\'Playfair Display\', Georgia, serif\",\"body_font\":\"\'Plus Jakarta Sans\', system-ui, sans-serif\",\"base_font_size\":\"16px\",\"button_style\":\"solid\",\"border_radius\":\"4px\",\"shadow_intensity\":\"subtle\",\"container_width\":\"1440px\",\"product_card_style\":\"framed\",\"header_style\":\"editorial-split\",\"sticky_header\":true,\"footer_style\":\"editorial-dark\",\"nav_style\":\"uppercase-tracked\",\"animation_intensity\":\"cinematic\",\"section_spacing\":\"spacious\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 'Elegant Classic', 'elegant-classic', 'Heritage cream linen, deep midnight navy, antique brass accents, and timeless literary typography.', 0, 1, '{\"primary_color\":\"#0F172A\",\"secondary_color\":\"#1E293B\",\"accent_color\":\"#A16207\",\"background_color\":\"#FCFBF7\",\"surface_color\":\"#FFFFFF\",\"surface_alt_color\":\"#F3EFE6\",\"text_color\":\"#0F172A\",\"text_muted_color\":\"#475569\",\"border_color\":\"#E2DDD2\",\"dark_background_color\":\"#0B1120\",\"dark_surface_color\":\"#131C31\",\"dark_text_color\":\"#F8FAFC\",\"dark_border_color\":\"#1E293B\",\"appearance_mode\":\"light\",\"heading_font\":\"\'Cormorant Garamond\', Georgia, serif\",\"body_font\":\"\'Plus Jakarta Sans\', system-ui, sans-serif\",\"base_font_size\":\"16px\",\"button_style\":\"outline-luxury\",\"border_radius\":\"4px\",\"shadow_intensity\":\"subtle\",\"container_width\":\"1320px\",\"product_card_style\":\"editorial\",\"header_style\":\"centered-luxury\",\"sticky_header\":true,\"footer_style\":\"atelier-4col\",\"nav_style\":\"serif-classic\",\"animation_intensity\":\"subtle\",\"section_spacing\":\"balanced\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 'Contemporary Retail', 'contemporary-retail', 'Crisp pearl surfaces, deep forest pine accents, approachable rounded geometry, and conversion-focused clarity.', 0, 1, '{\"primary_color\":\"#0F766E\",\"secondary_color\":\"#0F172A\",\"accent_color\":\"#D97706\",\"background_color\":\"#F8FAFC\",\"surface_color\":\"#FFFFFF\",\"surface_alt_color\":\"#F1F5F9\",\"text_color\":\"#0F172A\",\"text_muted_color\":\"#64748B\",\"border_color\":\"#E2E8F0\",\"dark_background_color\":\"#0F172A\",\"dark_surface_color\":\"#1E293B\",\"dark_text_color\":\"#F8FAFC\",\"dark_border_color\":\"#334155\",\"appearance_mode\":\"light\",\"heading_font\":\"\'Plus Jakarta Sans\', system-ui, sans-serif\",\"body_font\":\"\'Plus Jakarta Sans\', system-ui, sans-serif\",\"base_font_size\":\"16px\",\"button_style\":\"solid\",\"border_radius\":\"10px\",\"shadow_intensity\":\"medium\",\"container_width\":\"1380px\",\"product_card_style\":\"elevated\",\"header_style\":\"minimal-left\",\"sticky_header\":true,\"footer_style\":\"atelier-4col\",\"nav_style\":\"clean-modern\",\"animation_intensity\":\"subtle\",\"section_spacing\":\"balanced\"}', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `page_sections` (11 rows)
-- --------------------------------------------------------
INSERT INTO `page_sections` (`id`, `page_key`, `section_type`, `title`, `layout_variant`, `sort_order`, `is_enabled`, `status`, `content`, `design`, `published_snapshot`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'home', 'hero_fullscreen', 'Full-Screen Hero Banner', 'left_editorial', 0, 1, 'published', '{\"eyebrow\":\"New Season Flagship Atelier\",\"title\":\"Vibrant Craft for Remarkable Journeys\",\"subtitle\":\"Hand-burnished Tuscan leather bags, sapphire cabin spinners, and architectural carry handcrafted in Ahmedabad.\",\"image_url\":\"\\/demo-assets\\/atelier-hero.jpg\",\"cta_text\":\"Explore Collection\",\"cta_url\":\"\\/shop\",\"secondary_cta_text\":\"Our Craftsmanship\",\"secondary_cta_url\":\"\\/page\\/about-us\"}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"left_editorial\",\"content\":{\"eyebrow\":\"New Season Flagship Atelier\",\"title\":\"Vibrant Craft for Remarkable Journeys\",\"subtitle\":\"Hand-burnished Tuscan leather bags, sapphire cabin spinners, and architectural carry handcrafted in Ahmedabad.\",\"image_url\":\"\\/demo-assets\\/atelier-hero.jpg\",\"cta_text\":\"Explore Collection\",\"cta_url\":\"\\/shop\",\"secondary_cta_text\":\"Our Craftsmanship\",\"secondary_cta_url\":\"\\/page\\/about-us\"},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'home', 'trust_badges', 'Trust & Craftsmanship Badges', 'icon_row_4', 1, 1, 'published', '{\"items\":[{\"title\":\"5-Year Structural Warranty\",\"desc\":\"Comprehensive coverage on shells, zippers, wheels, and handles.\"},{\"title\":\"Insured Express Dispatch\",\"desc\":\"Tracked doorstep delivery in protective dust bags & rigid cartons.\"},{\"title\":\"100% Secure Checkout\",\"desc\":\"256-bit encrypted payments via UPI, Cards, Netbanking & COD.\"},{\"title\":\"7-Day Effortless Returns\",\"desc\":\"Complimentary pickup & swift refunds on unused pieces.\"}]}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"icon_row_4\",\"content\":{\"items\":[{\"title\":\"5-Year Structural Warranty\",\"desc\":\"Comprehensive coverage on shells, zippers, wheels, and handles.\"},{\"title\":\"Insured Express Dispatch\",\"desc\":\"Tracked doorstep delivery in protective dust bags & rigid cartons.\"},{\"title\":\"100% Secure Checkout\",\"desc\":\"256-bit encrypted payments via UPI, Cards, Netbanking & COD.\"},{\"title\":\"7-Day Effortless Returns\",\"desc\":\"Complimentary pickup & swift refunds on unused pieces.\"}]},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'home', 'poster_carousel', 'Sliding Campaign Posters Gallery', 'cinema_rail', 2, 1, 'published', '{\"eyebrow\":\"Seasonal Lookbook Posters\",\"title\":\"Campaign Editions\",\"subtitle\":\"Slide through our seasonal studio posters, limited colourways, and private privileges.\",\"slides\":[{\"tag\":\"EDITION 01 \\/\\/ HERITAGE LEATHER\",\"offer\":\"CODE ATELIER10\",\"title\":\"The Boardroom & Weekender Edit\",\"subtitle\":\"Full-grain cognac attach\\u00e9s & espresso cabin holdalls.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-heritage-atelier.jpg\",\"cta_text\":\"Shop Leather Edit\",\"cta_url\":\"\\/shop\"},{\"tag\":\"EDITION 02 \\/\\/ FIRST-CLASS TRANSIT\",\"offer\":\"SILENT HINOMOTO\\u00ae 360\\u00b0\",\"title\":\"Obsidian Hard-Shell Travel Suite\",\"subtitle\":\"Cabin 55cm & Continental 75cm trunks built for 50,000+ air miles.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-grand-tour-luggage.jpg\",\"cta_text\":\"Shop Travel Trunks\",\"cta_url\":\"\\/collection\\/bestsellers\"},{\"tag\":\"EDITION 03 \\/\\/ MODERN COMMUTE\",\"offer\":\"NEW SEASON DROP\",\"title\":\"Waxed Canvas & Sculpted Totes\",\"subtitle\":\"Featherlight silhouettes with padded laptop vaults and brass hardware.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-commuter-rucksack.jpg\",\"cta_text\":\"Explore Daily Carry\",\"cta_url\":\"\\/shop\"},{\"tag\":\"EDITION 04 \\/\\/ PRIVATE ATELIER\",\"offer\":\"FREE BLIND EMBOSSING\",\"title\":\"Bespoke Monogram & Corporate Suites\",\"subtitle\":\"Tailored executive gifting for leadership summits, weddings & VIP milestones.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-corporate-bespoke.jpg\",\"cta_text\":\"Enquire With Concierge\",\"cta_url\":\"\\/contact\"}]}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"cinema_rail\",\"content\":{\"eyebrow\":\"Seasonal Lookbook Posters\",\"title\":\"Campaign Editions\",\"subtitle\":\"Slide through our seasonal studio posters, limited colourways, and private privileges.\",\"slides\":[{\"tag\":\"EDITION 01 \\/\\/ HERITAGE LEATHER\",\"offer\":\"CODE ATELIER10\",\"title\":\"The Boardroom & Weekender Edit\",\"subtitle\":\"Full-grain cognac attach\\u00e9s & espresso cabin holdalls.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-heritage-atelier.jpg\",\"cta_text\":\"Shop Leather Edit\",\"cta_url\":\"\\/shop\"},{\"tag\":\"EDITION 02 \\/\\/ FIRST-CLASS TRANSIT\",\"offer\":\"SILENT HINOMOTO\\u00ae 360\\u00b0\",\"title\":\"Obsidian Hard-Shell Travel Suite\",\"subtitle\":\"Cabin 55cm & Continental 75cm trunks built for 50,000+ air miles.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-grand-tour-luggage.jpg\",\"cta_text\":\"Shop Travel Trunks\",\"cta_url\":\"\\/collection\\/bestsellers\"},{\"tag\":\"EDITION 03 \\/\\/ MODERN COMMUTE\",\"offer\":\"NEW SEASON DROP\",\"title\":\"Waxed Canvas & Sculpted Totes\",\"subtitle\":\"Featherlight silhouettes with padded laptop vaults and brass hardware.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-commuter-rucksack.jpg\",\"cta_text\":\"Explore Daily Carry\",\"cta_url\":\"\\/shop\"},{\"tag\":\"EDITION 04 \\/\\/ PRIVATE ATELIER\",\"offer\":\"FREE BLIND EMBOSSING\",\"title\":\"Bespoke Monogram & Corporate Suites\",\"subtitle\":\"Tailored executive gifting for leadership summits, weddings & VIP milestones.\",\"image_url\":\"\\/demo-assets\\/posters\\/poster-corporate-bespoke.jpg\",\"cta_text\":\"Enquire With Concierge\",\"cta_url\":\"\\/contact\"}]},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'home', 'category_showcase', 'Category Showcase', 'portrait_4', 3, 1, 'published', '{\"eyebrow\":\"Shop By Department\",\"title\":\"Tailored For Every Destination\",\"limit\":4}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"portrait_4\",\"content\":{\"eyebrow\":\"Shop By Department\",\"title\":\"Tailored For Every Destination\",\"limit\":4},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 'home', 'featured_products', 'Featured Products', 'grid_4', 4, 1, 'published', '{\"eyebrow\":\"Curated Selection\",\"title\":\"Atelier Icons\",\"subtitle\":\"Signature silhouettes selected by our master leatherworkers.\",\"limit\":4,\"cta_text\":\"View All\",\"cta_url\":\"\\/shop\"}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"grid_4\",\"content\":{\"eyebrow\":\"Curated Selection\",\"title\":\"Atelier Icons\",\"subtitle\":\"Signature silhouettes selected by our master leatherworkers.\",\"limit\":4,\"cta_text\":\"View All\",\"cta_url\":\"\\/shop\"},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 'home', 'awards_recognition', 'Awards & Heritage Laurels', 'laurel_grid', 5, 1, 'published', '{\"eyebrow\":\"40 Years of Acclaim \\/\\/ Est. 1986\",\"title\":\"Awards & Craft Laurels\",\"subtitle\":\"Recognized across India for uncompromising full-grain leatherwork, travel engineering, and bespoke corporate craftsmanship.\",\"stats\":[{\"value\":\"1986\",\"label\":\"Founded in Ahmedabad\"},{\"value\":\"14+\",\"label\":\"Design & Craft Honours\"},{\"value\":\"1.8L+\",\"label\":\"Pieces Crafted & Carried\"},{\"value\":\"4.9 \\u2605\",\"label\":\"Verified Client Rating\"}],\"items\":[{\"year\":\"2026\",\"badge\":\"GOLD LAUREL\",\"title\":\"Indian Luxury Leather & Carry Excellence\",\"issuer\":\"National Design & Craft Guild\",\"desc\":\"Honoured for hand-burnished vegetable-tanned boardroom attach\\u00e9s and architectural silhouette durability.\"},{\"year\":\"2025\",\"badge\":\"FLAGSHIP HONOUR\",\"title\":\"Most Trusted Heritage Luggage House \\u2014 West India\",\"issuer\":\"Gujarat Retail & Hospitality Leadership Forum\",\"desc\":\"Awarded for four decades of multi-generational client trust, 5-year structural warranty care, and cabin innovation.\"},{\"year\":\"2024\",\"badge\":\"SUSTAINABILITY SEAL\",\"title\":\"Responsible Tannery & Zero-Chrome Craftsmanship\",\"issuer\":\"Artisan Material Standards Council\",\"desc\":\"Certified small-batch vegetable tanning, solid recyclable brass hardware, and lifetime repairability.\"},{\"year\":\"2023\",\"badge\":\"ENTERPRISE CHOICE\",\"title\":\"Bespoke Corporate & Diplomatic Gifting Partner\",\"issuer\":\"India Executive Summit Awards\",\"desc\":\"Recognized for custom monogrammed leadership kits delivered to Fortune-listed boards and private family offices.\"}]}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"laurel_grid\",\"content\":{\"eyebrow\":\"40 Years of Acclaim \\/\\/ Est. 1986\",\"title\":\"Awards & Craft Laurels\",\"subtitle\":\"Recognized across India for uncompromising full-grain leatherwork, travel engineering, and bespoke corporate craftsmanship.\",\"stats\":[{\"value\":\"1986\",\"label\":\"Founded in Ahmedabad\"},{\"value\":\"14+\",\"label\":\"Design & Craft Honours\"},{\"value\":\"1.8L+\",\"label\":\"Pieces Crafted & Carried\"},{\"value\":\"4.9 \\u2605\",\"label\":\"Verified Client Rating\"}],\"items\":[{\"year\":\"2026\",\"badge\":\"GOLD LAUREL\",\"title\":\"Indian Luxury Leather & Carry Excellence\",\"issuer\":\"National Design & Craft Guild\",\"desc\":\"Honoured for hand-burnished vegetable-tanned boardroom attach\\u00e9s and architectural silhouette durability.\"},{\"year\":\"2025\",\"badge\":\"FLAGSHIP HONOUR\",\"title\":\"Most Trusted Heritage Luggage House \\u2014 West India\",\"issuer\":\"Gujarat Retail & Hospitality Leadership Forum\",\"desc\":\"Awarded for four decades of multi-generational client trust, 5-year structural warranty care, and cabin innovation.\"},{\"year\":\"2024\",\"badge\":\"SUSTAINABILITY SEAL\",\"title\":\"Responsible Tannery & Zero-Chrome Craftsmanship\",\"issuer\":\"Artisan Material Standards Council\",\"desc\":\"Certified small-batch vegetable tanning, solid recyclable brass hardware, and lifetime repairability.\"},{\"year\":\"2023\",\"badge\":\"ENTERPRISE CHOICE\",\"title\":\"Bespoke Corporate & Diplomatic Gifting Partner\",\"issuer\":\"India Executive Summit Awards\",\"desc\":\"Recognized for custom monogrammed leadership kits delivered to Fortune-listed boards and private family offices.\"}]},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, 'home', 'new_arrivals', 'New Arrivals', 'grid_4', 6, 1, 'published', '{\"eyebrow\":\"Just Landed\",\"title\":\"New Season Releases\",\"subtitle\":\"Fresh colorways and next-generation travel architecture.\",\"limit\":4}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"grid_4\",\"content\":{\"eyebrow\":\"Just Landed\",\"title\":\"New Season Releases\",\"subtitle\":\"Fresh colorways and next-generation travel architecture.\",\"limit\":4},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(8, 'home', 'countdown_offer', 'Countdown Flash Offer', 'dark_luxury', 7, 1, 'published', '{\"eyebrow\":\"Limited Time Vault\",\"title\":\"Private Seasonal Privilege Event\",\"subtitle\":\"Exclusive savings on select travel systems before the timer expires.\",\"ends_at\":\"2026-12-08T11:15:02+00:00\",\"discount_badge\":\"UP TO 25% OFF\",\"cta_text\":\"Access Event\",\"cta_url\":\"\\/shop\"}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"dark_luxury\",\"content\":{\"eyebrow\":\"Limited Time Vault\",\"title\":\"Private Seasonal Privilege Event\",\"subtitle\":\"Exclusive savings on select travel systems before the timer expires.\",\"ends_at\":\"2026-12-08T11:15:02+00:00\",\"discount_badge\":\"UP TO 25% OFF\",\"cta_text\":\"Access Event\",\"cta_url\":\"\\/shop\"},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(9, 'home', 'our_clients', 'Our Clients & Corporate Partners', 'marquee_and_stories', 8, 1, 'published', '{\"eyebrow\":\"Trusted By Leaders & Institutions\",\"title\":\"Our Clients & Partners\",\"subtitle\":\"From private aviation lounges and luxury palace hotels to leading architects, founders, and corporate boards across India.\",\"cta_text\":\"Corporate & Bulk Gifting Concierge\",\"cta_url\":\"\\/contact\",\"clients\":[{\"initials\":\"SEA\",\"name\":\"Sabarmati Executive Aviation\",\"sector\":\"Private Charter & Crew Luggage\",\"location\":\"Ahmedabad \\u00b7 Mumbai\",\"commissioned\":\"420+ Cabin Suites\"},{\"initials\":\"HPH\",\"name\":\"Heritage Palace Hotels\",\"sector\":\"Luxury Hospitality Concierge\",\"location\":\"Udaipur \\u00b7 Jaipur\",\"commissioned\":\"Bespoke VIP Welcome Kits\"},{\"initials\":\"AFP\",\"name\":\"Apex FinCorp Private Wealth\",\"sector\":\"Boardroom & Partner Attach\\u00e9s\",\"location\":\"BKC Mumbai\",\"commissioned\":\"850+ Monogrammed Folios\"},{\"initials\":\"IAS\",\"name\":\"Indus Architecture Studio\",\"sector\":\"Design & Urbanism Practice\",\"location\":\"Ahmedabad \\u00b7 Delhi\",\"commissioned\":\"Custom Plan & Tech Carry\"},{\"initials\":\"SCL\",\"name\":\"Sterling Chambers LLP\",\"sector\":\"Senior Counsel Briefcases\",\"location\":\"New Delhi \\u00b7 High Court\",\"commissioned\":\"310+ Tuscan Leather Cases\"},{\"initials\":\"VGV\",\"name\":\"Vanguard Global Ventures\",\"sector\":\"Founder Summit Gifting\",\"location\":\"Bengaluru \\u00b7 Singapore\",\"commissioned\":\"600+ 48H Weekenders\"},{\"initials\":\"ZMC\",\"name\":\"WestCoast MedTech Conclave\",\"sector\":\"International Delegate Carry\",\"location\":\"Gandhinagar GIFT City\",\"commissioned\":\"1,200+ Commuter Packs\"},{\"initials\":\"RKP\",\"name\":\"Royal Kathiawar Polo Club\",\"sector\":\"Tournament & Patron Editions\",\"location\":\"Rajkot \\u00b7 Jodhpur\",\"commissioned\":\"Numbered Saddle Holdalls\"}],\"stories\":[{\"quote\":\"We commissioned 180 blind-debossed cognac folios and cabin spinners for our annual partners retreat. Every single piece arrived in museum-grade packaging.\",\"author\":\" Siddharth Parekh\",\"role\":\"Senior Managing Director \\u00b7 Mumbai\",\"piece\":\"Sabarmati Attach\\u00e9 Briefcase\",\"rating\":5},{\"quote\":\"42 domestic and international flights in twelve months \\u2014 the Hinomoto wheels and leather trim on my Voyager Spinner still feel effortlessly silent.\",\"author\":\"Ananya Deshmukh\",\"role\":\"Principal Architect \\u00b7 Ahmedabad\",\"piece\":\"Voyager 55cm Cabin Spinner Pro\",\"rating\":5},{\"quote\":\"Rarely do you find an Indian heritage house whose brass hardware, edge paint, and hide selection stand shoulder-to-shoulder with Milanese ateliers.\",\"author\":\"Kabir Malhotra\",\"role\":\"Venture Partner \\u00b7 Bengaluru\",\"piece\":\"Heritage 48-Hour Weekender\",\"rating\":5}]}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"marquee_and_stories\",\"content\":{\"eyebrow\":\"Trusted By Leaders & Institutions\",\"title\":\"Our Clients & Partners\",\"subtitle\":\"From private aviation lounges and luxury palace hotels to leading architects, founders, and corporate boards across India.\",\"cta_text\":\"Corporate & Bulk Gifting Concierge\",\"cta_url\":\"\\/contact\",\"clients\":[{\"initials\":\"SEA\",\"name\":\"Sabarmati Executive Aviation\",\"sector\":\"Private Charter & Crew Luggage\",\"location\":\"Ahmedabad \\u00b7 Mumbai\",\"commissioned\":\"420+ Cabin Suites\"},{\"initials\":\"HPH\",\"name\":\"Heritage Palace Hotels\",\"sector\":\"Luxury Hospitality Concierge\",\"location\":\"Udaipur \\u00b7 Jaipur\",\"commissioned\":\"Bespoke VIP Welcome Kits\"},{\"initials\":\"AFP\",\"name\":\"Apex FinCorp Private Wealth\",\"sector\":\"Boardroom & Partner Attach\\u00e9s\",\"location\":\"BKC Mumbai\",\"commissioned\":\"850+ Monogrammed Folios\"},{\"initials\":\"IAS\",\"name\":\"Indus Architecture Studio\",\"sector\":\"Design & Urbanism Practice\",\"location\":\"Ahmedabad \\u00b7 Delhi\",\"commissioned\":\"Custom Plan & Tech Carry\"},{\"initials\":\"SCL\",\"name\":\"Sterling Chambers LLP\",\"sector\":\"Senior Counsel Briefcases\",\"location\":\"New Delhi \\u00b7 High Court\",\"commissioned\":\"310+ Tuscan Leather Cases\"},{\"initials\":\"VGV\",\"name\":\"Vanguard Global Ventures\",\"sector\":\"Founder Summit Gifting\",\"location\":\"Bengaluru \\u00b7 Singapore\",\"commissioned\":\"600+ 48H Weekenders\"},{\"initials\":\"ZMC\",\"name\":\"WestCoast MedTech Conclave\",\"sector\":\"International Delegate Carry\",\"location\":\"Gandhinagar GIFT City\",\"commissioned\":\"1,200+ Commuter Packs\"},{\"initials\":\"RKP\",\"name\":\"Royal Kathiawar Polo Club\",\"sector\":\"Tournament & Patron Editions\",\"location\":\"Rajkot \\u00b7 Jodhpur\",\"commissioned\":\"Numbered Saddle Holdalls\"}],\"stories\":[{\"quote\":\"We commissioned 180 blind-debossed cognac folios and cabin spinners for our annual partners retreat. Every single piece arrived in museum-grade packaging.\",\"author\":\" Siddharth Parekh\",\"role\":\"Senior Managing Director \\u00b7 Mumbai\",\"piece\":\"Sabarmati Attach\\u00e9 Briefcase\",\"rating\":5},{\"quote\":\"42 domestic and international flights in twelve months \\u2014 the Hinomoto wheels and leather trim on my Voyager Spinner still feel effortlessly silent.\",\"author\":\"Ananya Deshmukh\",\"role\":\"Principal Architect \\u00b7 Ahmedabad\",\"piece\":\"Voyager 55cm Cabin Spinner Pro\",\"rating\":5},{\"quote\":\"Rarely do you find an Indian heritage house whose brass hardware, edge paint, and hide selection stand shoulder-to-shoulder with Milanese ateliers.\",\"author\":\"Kabir Malhotra\",\"role\":\"Venture Partner \\u00b7 Bengaluru\",\"piece\":\"Heritage 48-Hour Weekender\",\"rating\":5}]},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(10, 'home', 'faq_accordion', 'FAQ Accordion', 'two_column', 9, 1, 'published', '{\"eyebrow\":\"Client Concierge\",\"title\":\"Frequently Asked Questions\",\"subtitle\":\"Everything you need to know about shipping, care, and warranty.\"}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"two_column\",\"content\":{\"eyebrow\":\"Client Concierge\",\"title\":\"Frequently Asked Questions\",\"subtitle\":\"Everything you need to know about shipping, care, and warranty.\"},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(11, 'home', 'newsletter_signup', 'Newsletter Signup', 'luxury_box', 10, 1, 'published', '{\"eyebrow\":\"Private List\",\"title\":\"Receive Early Access to Limited Drops\",\"subtitle\":\"Join our private client list for archival releases, care guides, and members-only invitations.\",\"button_text\":\"Join The List\"}', '{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}', '{\"layout_variant\":\"luxury_box\",\"content\":{\"eyebrow\":\"Private List\",\"title\":\"Receive Early Access to Limited Drops\",\"subtitle\":\"Join our private client list for archival releases, care guides, and members-only invitations.\",\"button_text\":\"Join The List\"},\"design\":{\"bg_color\":\"\",\"text_color\":\"\",\"padding_y\":\"py-16 lg:py-24\",\"container_width\":\"store-container\",\"text_align\":\"left\",\"animation\":\"fade-up\",\"visible_desktop\":true,\"visible_tablet\":true,\"visible_mobile\":true}}', 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `media_folders` (4 rows)
-- --------------------------------------------------------
INSERT INTO `media_folders` (`id`, `name`, `slug`, `parent_id`, `created_at`, `updated_at`) VALUES
(1, 'Products', 'products', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Categories', 'categories', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Editorial & Heroes', 'editorial-heroes', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'Brand Assets', 'brand-assets', NULL, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `brands` (1 rows)
-- --------------------------------------------------------
INSERT INTO `brands` (`id`, `name`, `slug`, `logo_path`, `description`, `website_url`, `is_featured`, `is_active`, `is_visible`, `sort_order`, `meta_title`, `meta_description`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'Sanjay Bag House Atelier', 'sanjay-bag-house', NULL, 'Handcrafted full-grain leather goods & engineered cabin travel carry from Ahmedabad.', NULL, 1, 1, 1, 0, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `categories` (7 rows)
-- --------------------------------------------------------
INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `image_path`, `banner_path`, `layout_style`, `sort_order`, `is_featured`, `is_visible`, `meta_title`, `meta_description`, `canonical_url`, `og_image`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Executive Briefcases', 'executive-briefcases', 'Full-grain vegetable-tanned portfolios and structured boardroom briefcases.', '/demo-assets/briefcase-cognac.jpg', NULL, 'editorial', 1, 1, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, NULL, 'Cabin & Check-In Luggage', 'cabin-luggage', 'Aerospace polycarbonate and leather-trimmed silent spinner rollers.', '/demo-assets/cabin-roller-obsidian.jpg', NULL, 'editorial', 2, 1, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, NULL, 'Weekender Duffels', 'weekender-duffels', 'Cabin-compliant 48-hour holdalls with dedicated shoe compartments.', '/demo-assets/duffel-espresso.jpg', NULL, 'editorial', 3, 1, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, NULL, 'Architectural Totes', 'architectural-totes', 'Sculpted everyday carry totes fitting 16-inch laptops effortlessly.', '/demo-assets/tote-sand.jpg', NULL, 'editorial', 4, 1, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, NULL, 'Urban Backpacks', 'urban-backpacks', 'Ergonomic full-grain leather and weatherproof commuter rucksacks.', '/demo-assets/backpack-olive.jpg', NULL, 'editorial', 5, 1, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, NULL, 'Crossbody & Slings', 'crossbody-slings', 'Compact hands-free city messengers and transit slings.', '/demo-assets/sling-obsidian.jpg', NULL, 'editorial', 6, 0, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, NULL, 'Small Leather Goods', 'small-leather-goods', 'RFID passport folios, luggage tags, and executive tech organizers.', '/demo-assets/folio-cognac.jpg', NULL, 'editorial', 7, 0, 1, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `collections` (3 rows)
-- --------------------------------------------------------
INSERT INTO `collections` (`id`, `name`, `slug`, `description`, `image_path`, `banner_path`, `type`, `rules`, `sort_order`, `is_featured`, `is_visible`, `meta_title`, `meta_description`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'Atelier Bestsellers', 'bestsellers', 'Our most sought-after heritage silhouettes.', '/demo-assets/briefcase-cognac.jpg', NULL, 'automatic', '{\"match\":\"all\",\"conditions\":[{\"field\":\"is_featured\",\"operator\":\"=\",\"value\":\"1\"}]}', 0, 1, 1, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'New Season Arrivals', 'new-arrivals', 'Fresh from our Ahmedabad leather studio.', '/demo-assets/cabin-roller-obsidian.jpg', NULL, 'automatic', '{\"match\":\"all\",\"conditions\":[{\"field\":\"is_new\",\"operator\":\"=\",\"value\":\"1\"}]}', 0, 1, 1, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Executive Travel Edit', 'executive-travel', 'Coordinated cabin luggage, weekender duffels, and transit folios.', '/demo-assets/duffel-espresso.jpg', NULL, 'automatic', '{\"match\":\"all\",\"conditions\":[{\"field\":\"price\",\"operator\":\">=\",\"value\":\"9000\"}]}', 0, 1, 1, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `product_attributes` (3 rows)
-- --------------------------------------------------------
INSERT INTO `product_attributes` (`id`, `name`, `slug`, `display_type`, `values`, `created_at`, `updated_at`) VALUES
(1, 'Color', 'color', 'swatch', '[{\"label\":\"Obsidian Black\",\"value\":\"Obsidian Black\",\"color_hex\":\"#141413\"},{\"label\":\"Saddle Cognac\",\"value\":\"Saddle Cognac\",\"color_hex\":\"#8B5A2B\"},{\"label\":\"Espresso Brown\",\"value\":\"Espresso Brown\",\"color_hex\":\"#3B2314\"},{\"label\":\"Alabaster Sand\",\"value\":\"Alabaster Sand\",\"color_hex\":\"#DDD3C2\"},{\"label\":\"Deep Olive\",\"value\":\"Deep Olive\",\"color_hex\":\"#3A4436\"}]', '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Size', 'size', 'button', '[{\"label\":\"Compact\",\"value\":\"Compact\"},{\"label\":\"Standard\",\"value\":\"Standard\"},{\"label\":\"Cabin 55cm\",\"value\":\"Cabin 55cm\"},{\"label\":\"Check-In 72cm\",\"value\":\"Check-In 72cm\"}]', '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Hardware', 'hardware', 'button', '[{\"label\":\"Brushed Brass\",\"value\":\"Brushed Brass\"},{\"label\":\"Palladium Silver\",\"value\":\"Palladium Silver\"},{\"label\":\"Matte Gunmetal\",\"value\":\"Matte Gunmetal\"}]', '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `products` (8 rows)
-- --------------------------------------------------------
INSERT INTO `products` (`id`, `brand_id`, `primary_category_id`, `name`, `slug`, `sku`, `barcode`, `product_type`, `status`, `visibility`, `published_at`, `short_description`, `description`, `regular_price`, `sale_price`, `sale_starts_at`, `sale_ends_at`, `cost_price`, `tax_class`, `tax_rate_override`, `hsn_code`, `manage_stock`, `stock_quantity`, `reserved_quantity`, `low_stock_threshold`, `allow_backorders`, `stock_status`, `weight_grams`, `length_cm`, `width_cm`, `height_cm`, `material`, `dimensions`, `featured_image`, `video_url`, `attributes_config`, `specifications`, `tags`, `sort_order`, `is_featured`, `is_new`, `is_trending`, `sales_count`, `views_count`, `rating_avg`, `rating_count`, `meta_title`, `meta_description`, `canonical_url`, `og_image`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'The Sabarmati Attaché Briefcase', 'sabarmati-attache-briefcase', 'SBH-BRF-101', NULL, 'variable', 'published', 'visible', '2026-11-18 11:15:02', 'Hand-burnished full-grain leather boardroom briefcase with solid brushed brass hardware and trolley pass-through.', '<p>Hand-burnished full-grain leather boardroom briefcase with solid brushed brass hardware and trolley pass-through.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '18500', '16490', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 24, 0, 4, 0, 'in_stock', 1450, NULL, NULL, NULL, NULL, NULL, '/demo-assets/briefcase-cognac.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Full-Grain Vegetable-Tanned Tuscan Bullhide\"},{\"label\":\"Dimensions\",\"value\":\"41 \\u00d7 30 \\u00d7 10 cm (Fits 16\\\" MacBook Pro)\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 0, 1, 35, 240, '4.9', 12, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 1, 2, 'Voyager 55cm Cabin Spinner Pro', 'voyager-55cm-cabin-spinner-pro', 'SBH-LUG-201', NULL, 'variable', 'published', 'visible', '2026-11-19 11:15:02', 'Whisper-quiet 360° Japanese Hinomoto spinner wheels, dual TSA combination locks, and quick-access front laptop pocket.', '<p>Whisper-quiet 360° Japanese Hinomoto spinner wheels, dual TSA combination locks, and quick-access front laptop pocket.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '22900', '19900', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 18, 0, 4, 0, 'in_stock', 3100, NULL, NULL, NULL, NULL, NULL, '/demo-assets/cabin-roller-obsidian.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"German Makrolon Polycarbonate + Bridle Leather Trim\"},{\"label\":\"Dimensions\",\"value\":\"55 \\u00d7 38 \\u00d7 23 cm (IATA Cabin Approved)\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 1, 1, 43, 275, '4.9', 15, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 1, 3, 'Heritage 48-Hour Weekender Holdall', 'heritage-48-hour-weekender-holdall', 'SBH-DUF-301', NULL, 'simple', 'published', 'visible', '2026-11-20 11:15:02', 'Generous cabin holdall featuring an isolated ventilated shoe tunnel, padded shoulder strap, and YKK Excella zippers.', '<p>Generous cabin holdall featuring an isolated ventilated shoe tunnel, padded shoulder strap, and YKK Excella zippers.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '21500', NULL, NULL, NULL, NULL, 'standard', NULL, '4202', 1, 12, 0, 4, 0, 'in_stock', 1850, NULL, NULL, NULL, NULL, NULL, '/demo-assets/duffel-espresso.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Oil-Pull Full-Grain Buffalo Leather + Cotton Twill Lining\"},{\"label\":\"Dimensions\",\"value\":\"52 \\u00d7 28 \\u00d7 26 cm\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 0, 1, 51, 310, '4.9', 18, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 1, 4, 'Aarya Sculpted Everyday Tote', 'aarya-sculpted-everyday-tote', 'SBH-TOT-401', NULL, 'variable', 'published', 'visible', '2026-11-21 11:15:02', 'Architectural trapezium silhouette with suspended 15\" laptop sleeve, key leash, and hand-painted Italian edge coat.', '<p>Architectural trapezium silhouette with suspended 15\" laptop sleeve, key leash, and hand-painted Italian edge coat.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '14900', '12990', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 20, 0, 4, 0, 'in_stock', 980, NULL, NULL, NULL, NULL, NULL, '/demo-assets/tote-sand.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Pebbled Nappa Calfskin with Suede Interior\"},{\"label\":\"Dimensions\",\"value\":\"38 \\u00d7 31 \\u00d7 14 cm\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 1, 0, 59, 345, '4.9', 21, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 1, 5, 'Meridian Commuter Leather Backpack', 'meridian-commuter-leather-backpack', 'SBH-BPK-501', NULL, 'simple', 'published', 'visible', '2026-11-22 11:15:02', 'Clamshell 180° tech access, hidden RFID passport pocket, and luggage sleeve built for seamless airport-to-studio transit.', '<p>Clamshell 180° tech access, hidden RFID passport pocket, and luggage sleeve built for seamless airport-to-studio transit.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '16800', '14950', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 15, 0, 4, 0, 'in_stock', 1320, NULL, NULL, NULL, NULL, NULL, '/demo-assets/backpack-olive.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Weatherproof Waxed Leather + Breathable Air-Mesh Back\"},{\"label\":\"Dimensions\",\"value\":\"44 \\u00d7 31 \\u00d7 16 cm\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 1, 1, 67, 380, '4.9', 24, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 1, 6, 'Navrang Transit Crossbody Sling', 'navrang-transit-crossbody-sling', 'SBH-SLG-601', NULL, 'simple', 'published', 'visible', '2026-11-23 11:15:02', 'Minimalist architectural sling with quick-release magnetic hardware and plush microfiber eyewear pocket.', '<p>Minimalist architectural sling with quick-release magnetic hardware and plush microfiber eyewear pocket.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '7900', '6990', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 30, 0, 4, 0, 'in_stock', 460, NULL, NULL, NULL, NULL, NULL, '/demo-assets/sling-obsidian.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Milled Full-Grain Nappa Leather + Magnetic Fidlock Buckle\"},{\"label\":\"Dimensions\",\"value\":\"26 \\u00d7 16 \\u00d7 8 cm (Fits iPad Mini)\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 0, 1, 1, 75, 415, '4.9', 27, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, 1, 7, 'Diplomat RFID Travel & Passport Folio', 'diplomat-rfid-travel-passport-folio', 'SBH-SLG-701', NULL, 'simple', 'published', 'visible', '2026-11-24 11:15:02', 'Holds two passports, boarding passes, dual SIM cards, currency notes, and a brass travel pen.', '<p>Holds two passports, boarding passes, dual SIM cards, currency notes, and a brass travel pen.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '4800', NULL, NULL, NULL, NULL, 'standard', NULL, '4202', 1, 45, 0, 4, 0, 'in_stock', 210, NULL, NULL, NULL, NULL, NULL, '/demo-assets/folio-cognac.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Vegetable-Tanned Bridle Leather + RFID Shielding\"},{\"label\":\"Dimensions\",\"value\":\"22 \\u00d7 12 \\u00d7 2.2 cm\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 0, 0, 0, 83, 450, '4.9', 30, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(8, 1, 2, 'Grand Continental 75cm Check-In Trunk', 'grand-continental-75cm-trunk', 'SBH-LUG-205', NULL, 'simple', 'published', 'visible', '2026-11-25 11:15:02', 'Long-haul expedition trunk engineered with deep 70/30 packing split, compression dividers, and reinforced corner armour.', '<p>Long-haul expedition trunk engineered with deep 70/30 packing split, compression dividers, and reinforced corner armour.</p><p>Hand-assembled in small numbered batches at our Ahmedabad workshop using full-grain hides, heavy-duty bonded nylon stitching, and solid brass hardware engineered to develop a rich personal patina over decades of travel.</p>', '31500', '27900', NULL, NULL, NULL, 'standard', NULL, '4202', 1, 9, 0, 4, 0, 'in_stock', 4700, NULL, NULL, NULL, NULL, NULL, '/demo-assets/trunk-continental.jpg', NULL, NULL, '[{\"label\":\"Primary Material\",\"value\":\"Anodized Corner Guards + Makrolon Shell + Leather Handles\"},{\"label\":\"Dimensions\",\"value\":\"75 \\u00d7 48 \\u00d7 31 cm\"},{\"label\":\"Hardware\",\"value\":\"Solid Brushed Brass & YKK Excella Zippers\"},{\"label\":\"Warranty\",\"value\":\"5-Year Craftsmanship & Hardware Warranty\"},{\"label\":\"Origin\",\"value\":\"Handcrafted in Ahmedabad, India\"}]', '[\"full-grain-leather\",\"handcrafted\",\"travel-atelier\"]', 0, 1, 1, 0, 91, 485, '4.9', 33, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `category_product` (8 rows)
-- --------------------------------------------------------
INSERT INTO `category_product` (`category_id`, `product_id`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(2, 8);

-- --------------------------------------------------------
-- Data for table `product_images` (8 rows)
-- --------------------------------------------------------
INSERT INTO `product_images` (`id`, `product_id`, `media_file_id`, `path`, `webp_path`, `alt_text`, `sort_order`, `is_primary`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, '/demo-assets/briefcase-cognac.jpg', NULL, 'The Sabarmati Attaché Briefcase', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 2, NULL, '/demo-assets/cabin-roller-obsidian.jpg', NULL, 'Voyager 55cm Cabin Spinner Pro', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 3, NULL, '/demo-assets/duffel-espresso.jpg', NULL, 'Heritage 48-Hour Weekender Holdall', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 4, NULL, '/demo-assets/tote-sand.jpg', NULL, 'Aarya Sculpted Everyday Tote', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 5, NULL, '/demo-assets/backpack-olive.jpg', NULL, 'Meridian Commuter Leather Backpack', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 6, NULL, '/demo-assets/sling-obsidian.jpg', NULL, 'Navrang Transit Crossbody Sling', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, 7, NULL, '/demo-assets/folio-cognac.jpg', NULL, 'Diplomat RFID Travel & Passport Folio', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(8, 8, NULL, '/demo-assets/trunk-continental.jpg', NULL, 'Grand Continental 75cm Check-In Trunk', 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `product_variants` (6 rows)
-- --------------------------------------------------------
INSERT INTO `product_variants` (`id`, `product_id`, `name`, `sku`, `barcode`, `option_values`, `regular_price`, `sale_price`, `cost_price`, `stock_quantity`, `reserved_quantity`, `low_stock_threshold`, `weight_grams`, `image_path`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Saddle Cognac', 'SBH-BRF-101-COG', NULL, '{\"Color\":\"Saddle Cognac\"}', '18500', '16490', NULL, 14, 0, 3, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 1, 'Obsidian Black', 'SBH-BRF-101-BLK', NULL, '{\"Color\":\"Obsidian Black\"}', '18500', '16490', NULL, 10, 0, 3, NULL, NULL, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 2, 'Obsidian Black / Brass', 'SBH-LUG-201-BLK', NULL, '{\"Color\":\"Obsidian Black\"}', '22900', '19900', NULL, 11, 0, 3, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 2, 'Deep Olive / Tan', 'SBH-LUG-201-OLV', NULL, '{\"Color\":\"Deep Olive\"}', '22900', '19900', NULL, 7, 0, 3, NULL, NULL, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 4, 'Alabaster Sand', 'SBH-TOT-401-SND', NULL, '{\"Color\":\"Alabaster Sand\"}', '14900', '12990', NULL, 10, 0, 3, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 4, 'Saddle Cognac', 'SBH-TOT-401-COG', NULL, '{\"Color\":\"Saddle Cognac\"}', '14900', '12990', NULL, 10, 0, 3, NULL, NULL, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `product_relations` (2 rows)
-- --------------------------------------------------------
INSERT INTO `product_relations` (`id`, `product_id`, `related_product_id`, `relation_type`, `sort_order`) VALUES
(1, 1, 7, 'cross_sell', 1),
(2, 1, 2, 'related', 1);

-- --------------------------------------------------------
-- Data for table `product_reviews` (8 rows)
-- --------------------------------------------------------
INSERT INTO `product_reviews` (`id`, `product_id`, `user_id`, `order_id`, `reviewer_name`, `reviewer_email`, `rating`, `title`, `comment`, `is_verified_purchase`, `status`, `admin_reply`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, NULL, 'Vikramaditya Mehta', 'collector0@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 2, NULL, NULL, 'Ananya Rao', 'collector1@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 3, NULL, NULL, 'Kabir Malhotra', 'collector2@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 4, NULL, NULL, 'Nandini Shah', 'collector3@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 5, NULL, NULL, 'Vikramaditya Mehta', 'collector4@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 6, NULL, NULL, 'Ananya Rao', 'collector5@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, 7, NULL, NULL, 'Kabir Malhotra', 'collector6@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(8, 8, NULL, NULL, 'Nandini Shah', 'collector7@example.com', 5, 'Extraordinary leather & finish', 'The stitch density, brass hardware weight, and leather aroma rival European houses costing four times as much.', 1, 'approved', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `coupons` (2 rows)
-- --------------------------------------------------------
INSERT INTO `coupons` (`id`, `code`, `name`, `description`, `type`, `value`, `max_discount_amount`, `min_order_amount`, `applies_to`, `applicable_ids`, `usage_limit_total`, `usage_limit_per_customer`, `used_count`, `starts_at`, `expires_at`, `is_active`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'ATELIER10', 'First Order 10% Privilege', '10% off across all full-grain leather & luggage pieces.', 'percentage', '10', NULL, '3000', 'all', NULL, NULL, NULL, 0, NULL, NULL, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'TRAVEL1500', '₹1,500 Executive Travel Grant', 'Flat ₹1,500 off on orders above ₹15,000.', 'fixed_amount', '1500', NULL, '15000', 'all', NULL, NULL, NULL, 0, NULL, NULL, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `flash_sales` (1 rows)
-- --------------------------------------------------------
INSERT INTO `flash_sales` (`id`, `name`, `slug`, `subtitle`, `banner_path`, `discount_type`, `discount_value`, `product_ids`, `starts_at`, `ends_at`, `is_active`, `show_countdown`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'The Grand Travel Week Edit', 'atelier-travel-week', 'Limited-edition cabin spinners & boardroom briefcases at special atelier pricing.', NULL, 'percentage', '15', '[1,2,3,4]', '2026-12-02 11:15:02', '2026-12-17 11:15:02', 1, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `promotional_banners` (1 rows)
-- --------------------------------------------------------
INSERT INTO `promotional_banners` (`id`, `name`, `placement`, `title`, `subtitle`, `cta_text`, `cta_url`, `bg_color`, `text_color`, `image_path`, `starts_at`, `expires_at`, `is_active`, `sort_order`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'Shop Header Privilege', 'shop_top', 'Complimentary Bespoke Blind-Debossed Monogramming on All Briefcases & Folios', NULL, 'Contact Concierge', '/contact', NULL, NULL, NULL, NULL, NULL, 1, 0, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `shipping_zones` (2 rows)
-- --------------------------------------------------------
INSERT INTO `shipping_zones` (`id`, `name`, `countries`, `states`, `pin_codes`, `restricted_pin_codes`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Gujarat & Metro Express Zone', '[\"IN\"]', '[\"Gujarat\",\"Maharashtra\",\"Delhi\",\"Karnataka\"]', '380001-396999, 400001-400104, 110001-110097, 560001-560103', '999999', 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'All-India Insured Delivery', '[\"*\"]', '[]', '*', '999999', 1, 2, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `shipping_methods` (4 rows)
-- --------------------------------------------------------
INSERT INTO `shipping_methods` (`id`, `shipping_zone_id`, `name`, `code`, `calculation_type`, `cost`, `min_order_amount`, `max_order_amount`, `free_above_amount`, `rate_per_kg`, `estimated_days_min`, `estimated_days_max`, `is_taxable`, `is_active`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 1, 'Complimentary Insured Express', 'metro_free_above', 'order_value', '199', NULL, NULL, '4999', NULL, 1, 3, 0, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 1, 'Boutique Pickup — CG Road, Ahmedabad', 'boutique_pickup', 'local_pickup', '0', NULL, NULL, NULL, NULL, 1, 1, 0, 1, 2, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 2, 'Standard Insured Courier', 'india_standard', 'order_value', '249', NULL, NULL, '4999', NULL, 3, 6, 0, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 2, 'Priority Air Cargo (Weight Based)', 'priority_air_weight', 'weight_based', '150', NULL, NULL, NULL, '180', 1, 2, 0, 1, 2, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `payment_methods` (4 rows)
-- --------------------------------------------------------
INSERT INTO `payment_methods` (`id`, `code`, `name`, `display_name`, `description`, `instructions`, `driver`, `is_enabled`, `is_sandbox`, `min_order_amount`, `max_order_amount`, `extra_fee`, `config`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'cod', 'Cash on Delivery', 'Cash on Delivery (Pay upon courier arrival)', 'Settle your order in cash or UPI upon insured doorstep delivery.', 'Please keep exact amount or UPI ready at the time of courier delivery.', 'cod', 1, 0, NULL, '75000', '0', NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'manual_bank', 'Direct Bank / NEFT / RTGS / UPI Transfer', 'Direct Bank / Corporate UPI Transfer', 'Transfer directly to our corporate bank account and share reference ID for priority verification.', 'Beneficiary: Sanjay Bag House Pvt Ltd | HDFC Bank Navrangpura | A/C: 50200084912010 | IFSC: HDFC0000006 | UPI: atelier@hdfcbank', 'manual', 1, 0, NULL, NULL, '0', NULL, 2, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'razorpay', 'Razorpay Online Gateway', 'Cards, UPI, NetBanking & EMI (Razorpay)', 'Instant encrypted checkout via UPI, Visa, Mastercard, RuPay, and NetBanking.', 'Verified via server-side Razorpay HMAC-SHA256 signature validation.', 'razorpay', 0, 1, NULL, NULL, '0', NULL, 3, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'stripe', 'Stripe Global Cards', 'International Credit & Debit Cards (Stripe)', 'Global card checkout with 3D Secure and server-side Stripe webhook verification.', 'Verified via Stripe Checkout Session & signed webhook validation.', 'stripe', 0, 1, NULL, NULL, '0', NULL, 4, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `orders` (3 rows)
-- --------------------------------------------------------
INSERT INTO `orders` (`id`, `order_number`, `invoice_number`, `user_id`, `status`, `payment_status`, `shipping_status`, `customer_name`, `customer_email`, `customer_phone`, `customer_gstin`, `billing_address`, `shipping_address`, `currency`, `subtotal`, `discount_total`, `coupon_code`, `shipping_method_id`, `shipping_method_name`, `shipping_total`, `payment_fee`, `tax_total`, `tax_breakdown`, `grand_total`, `refunded_total`, `payment_method_code`, `payment_method_title`, `courier_name`, `tracking_number`, `tracking_url`, `estimated_delivery_date`, `customer_notes`, `internal_notes`, `stock_deducted`, `stock_restored`, `placed_at`, `confirmed_at`, `shipped_at`, `delivered_at`, `cancelled_at`, `cancellation_reason`, `ip_address`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'SBH-20261128-DEMO1', 'INV-2026-00001', 2, 'delivered', 'paid', 'delivered', 'Aarav Patel', 'aarav.patel@example.com', '+91 98251 44100', NULL, '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', 'INR', '16490', '0', NULL, NULL, 'Gujarat Express Insured', '0', '0', '2968.2', '{\"mode\":\"CGST_SGST\",\"rate\":18,\"cgst\":1484.1,\"sgst\":1484.1,\"igst\":0}', '19458.2', '0', 'manual_bank', 'Corporate Bank / UPI', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2026-11-30 11:15:02', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'SBH-20261130-DEMO2', 'INV-2026-00002', 2, 'shipped', 'paid', 'in_transit', 'Aarav Patel', 'aarav.patel@example.com', '+91 98251 44100', NULL, '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', 'INR', '19900', '0', NULL, NULL, 'Gujarat Express Insured', '0', '0', '3582', '{\"mode\":\"CGST_SGST\",\"rate\":18,\"cgst\":1791,\"sgst\":1791,\"igst\":0}', '23482', '0', 'manual_bank', 'Corporate Bank / UPI', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2026-12-02 11:15:02', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'SBH-20261201-DEMO3', 'INV-2026-00003', 2, 'confirmed', 'pending', 'unfulfilled', 'Aarav Patel', 'aarav.patel@example.com', '+91 98251 44100', NULL, '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', '{\"recipient_name\":\"Aarav Patel\",\"line1\":\"14 Judges Bungalow Road, Bodakdev\",\"city\":\"Ahmedabad\",\"state\":\"Gujarat\",\"postal_code\":\"380054\",\"country_code\":\"IN\"}', 'INR', '21500', '0', NULL, NULL, 'Gujarat Express Insured', '0', '0', '3870', '{\"mode\":\"CGST_SGST\",\"rate\":18,\"cgst\":1935,\"sgst\":1935,\"igst\":0}', '25370', '0', 'cod', 'Cash on Delivery', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `order_items` (3 rows)
-- --------------------------------------------------------
INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_variant_id`, `product_name`, `variant_name`, `sku`, `hsn_code`, `options`, `image_path`, `quantity`, `returned_quantity`, `unit_price`, `cost_price`, `discount_amount`, `tax_rate`, `tax_amount`, `line_total`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, 'The Sabarmati Attaché Briefcase', NULL, 'SBH-BRF-101', '4202', NULL, NULL, 1, 0, '16490', NULL, '0', '18', '2968.2', '19458.2', '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 2, 2, NULL, 'Voyager 55cm Cabin Spinner Pro', NULL, 'SBH-LUG-201', '4202', NULL, NULL, 1, 0, '19900', NULL, '0', '18', '3582', '23482', '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 3, 3, NULL, 'Heritage 48-Hour Weekender Holdall', NULL, 'SBH-DUF-301', '4202', NULL, NULL, 1, 0, '21500', NULL, '0', '18', '3870', '25370', '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `order_timelines` (3 rows)
-- --------------------------------------------------------
INSERT INTO `order_timelines` (`id`, `order_id`, `created_by`, `status_from`, `status_to`, `title`, `note`, `is_customer_visible`, `created_at`) VALUES
(1, 1, NULL, NULL, 'delivered', 'Order Delivered', 'Seeded luxury showcase order.', 1, '2026-11-30 11:15:02'),
(2, 2, NULL, NULL, 'shipped', 'Order Shipped', 'Seeded luxury showcase order.', 1, '2026-12-02 11:15:02'),
(3, 3, NULL, NULL, 'confirmed', 'Order Confirmed', 'Seeded luxury showcase order.', 1, '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `cms_pages` (5 rows)
-- --------------------------------------------------------
INSERT INTO `cms_pages` (`id`, `title`, `slug`, `page_type`, `excerpt`, `content`, `featured_image`, `template`, `status`, `published_at`, `meta_title`, `meta_description`, `canonical_url`, `og_image`, `is_system`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, 'Our Maison & Craftsmanship', 'about-us', 'standard', 'Three decades of architectural leathercraft, precision saddle stitching, and enduring travel design from Ahmedabad to the world.', '<h2>Born of Material Honesty</h2><p>Founded with an uncompromising devotion to full-grain hides, solid cast brass hardware, and architectural silhouette, our maison builds bags and travel companions engineered to age with dignity across decades of journeys.</p><h3>Small-Batch Atelier Standards</h3><ul><li>100% Drum-dyed full-grain vegetable and chrome-free tanned leathers.</li><li>Reinforced stress points with waxed linen thread and hand-burnished edges.</li><li>Aerospace-grade German polycarbonate shells paired with whisper-quiet 360° Japanese spinner wheels.</li><li>5-Year Comprehensive Craftsmanship Warranty across every piece.</li></ul>', NULL, 'editorial', 'published', '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Privacy Policy', 'privacy-policy', 'legal', 'How we safeguard your personal data, order records, and payment privacy.', '<h2>1. Information We Collect</h2><p>We collect only the contact, shipping, billing, and transaction metadata necessary to fulfill your orders, issue GST-compliant invoices, and honor craftsmanship warranties.</p><h2>2. Payment Security</h2><p>We never store raw card numbers or CVV credentials on our servers. All online transactions are processed over TLS encryption and verified server-side.</p><h2>3. Your Data Rights</h2><p>You may inspect, export, or request erasure of your personal account records at any time by contacting our client concierge.</p>', NULL, 'default', 'published', '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Terms and Conditions', 'terms-and-conditions', 'legal', 'Terms governing online purchases, intellectual property, pricing, and warranty coverage.', '<h2>1. General Terms</h2><p>By placing an order through our digital storefront, you agree to accurate billing disclosures and compliance with applicable commercial laws.</p><h2>2. Pricing & Availability</h2><p>All prices are displayed in the configured store currency and validated server-side prior to order confirmation. Stock is reserved atomically at checkout.</p>', NULL, 'default', 'published', '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'Shipping & Delivery Policy', 'shipping-policy', 'legal', 'Insured express dispatch timelines, packaging standards, and PIN-code coverage.', '<h2>Insured Atelier Dispatch</h2><p>Every piece is inspected, wrapped in breathable cotton dust bags, and dispatched in crush-tested archival boxes within 24–48 business hours.</p><p>Orders above our complimentary shipping threshold enjoy free insured courier delivery across serviceable PIN codes.</p>', NULL, 'default', 'published', '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 'Return, Exchange & Warranty Policy', 'return-and-refund-policy', 'legal', '14-day unused return window and 5-year structural craftsmanship warranty.', '<h2>14-Day Effortless Returns</h2><p>Unused pieces in original dust-bag packaging with intact tags may be requested for return or exchange within 14 days of delivery directly from your Customer Account Dashboard.</p><h2>5-Year Craftsmanship Warranty</h2><p>All stitching, zippers, telescopic handles, and solid brass hardware are covered against manufacturing defects for 5 years.</p>', NULL, 'default', 'published', '2026-12-03 11:15:02', NULL, NULL, NULL, NULL, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `blog_posts` (2 rows)
-- --------------------------------------------------------
INSERT INTO `blog_posts` (`id`, `author_id`, `title`, `slug`, `category_name`, `excerpt`, `content`, `featured_image`, `tags`, `reading_time_minutes`, `status`, `is_featured`, `published_at`, `views_count`, `meta_title`, `meta_description`, `og_image`, `is_demo`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Why Full-Grain Vegetable-Tanned Leather Ages Like Architecture', 'why-full-grain-vegetable-tanned-leather-ages-like-architecture', 'Craftsmanship', 'Unlike corrected-grain hides coated in synthetic polyurethane, genuine full-grain vegetable-tanned leather retains every natural fibre.', '<p>At Sanjay Bag House in Ahmedabad, every hide is selected from the uppermost uncut layer of the dermis — where fibre density and tensile strength peak.</p><p>Over months of airport lounges, monsoon commutes, and boardroom tables, natural oils migrate through the hide to form an unmistakable burnished patina unique to its owner.</p>', '/demo-assets/atelier-hero.jpg', NULL, 5, 'published', 1, '2026-11-28 11:15:02', 0, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, NULL, 'The Art of Packing a 48-Hour Cabin Holdall Without Creasing a Suit', 'art-of-packing-48-hour-cabin-holdall', 'Travel Rituals', 'How structured base gussets and isolated shoe tunnels transform short-haul business travel.', '<p>Place footwear inside the side-zipped tunnel first to anchor the centre of gravity, lay knitwear flat across the base, and fold tailored jackets inside-out along the shoulder seam on top.</p>', '/demo-assets/duffel-espresso.jpg', NULL, 4, 'published', 0, '2026-11-28 11:15:02', 0, NULL, NULL, NULL, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `faqs` (4 rows)
-- --------------------------------------------------------
INSERT INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `is_active`, `is_featured`, `created_at`, `updated_at`) VALUES
(1, 'Orders & Shipping', 'How quickly are orders dispatched?', 'In-stock pieces are quality-inspected and handed over to our insured courier partners within 24 hours on business days. Metro deliveries arrive in 1–3 days.', 1, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Craftsmanship & Care', 'What grade of leather is used in your bags?', 'We exclusively use top-selection full-grain hides that retain natural grain character and develop a rich patina over years of travel.', 2, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Returns & Warranty', 'How do I initiate a return or warranty service?', 'Sign into your Client Account, open the delivered order, and submit a Return Request. Once inspected at our atelier, refunds or replacements are processed promptly.', 3, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'Payments & GST', 'Can I claim B2B GST input credit on corporate orders?', 'Yes. Enter your company GSTIN at checkout to receive a compliant Tax Invoice detailing HSN codes and CGST/SGST or IGST breakup.', 4, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `navigation_menus` (3 rows)
-- --------------------------------------------------------
INSERT INTO `navigation_menus` (`id`, `name`, `location`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Main Storefront Navigation', 'header_primary', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'Shop & Curations', 'footer_col_1', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'Client Concierge', 'footer_col_2', 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `navigation_items` (11 rows)
-- --------------------------------------------------------
INSERT INTO `navigation_items` (`id`, `navigation_menu_id`, `parent_id`, `label`, `item_type`, `url`, `reference_id`, `badge_text`, `badge_color`, `is_mega_menu`, `mega_menu_columns`, `open_in_new_tab`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Shop All', 'route', '/shop', NULL, NULL, NULL, 0, NULL, 0, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 1, NULL, 'Categories', 'custom', '/shop', NULL, NULL, NULL, 1, NULL, 0, 2, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 1, NULL, 'Collections', 'custom', '/collections', NULL, 'Curated', NULL, 0, NULL, 0, 3, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 1, NULL, 'Maison', 'page', '/page/about-us', NULL, NULL, NULL, 0, NULL, 0, 4, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 1, NULL, 'Journal', 'route', '/blog', NULL, NULL, NULL, 0, NULL, 0, 5, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(6, 2, NULL, 'All Pieces', 'custom', '/shop', NULL, NULL, NULL, 0, NULL, 0, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(7, 2, NULL, 'Curated Collections', 'custom', '/collections', NULL, NULL, NULL, 0, NULL, 0, 2, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(8, 2, NULL, 'Editorial Journal', 'custom', '/blog', NULL, NULL, NULL, 0, NULL, 0, 3, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(9, 3, NULL, 'Track Your Order', 'custom', '/track-order', NULL, NULL, NULL, 0, NULL, 0, 1, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(10, 3, NULL, 'Frequently Asked Questions', 'custom', '/faq', NULL, NULL, NULL, 0, NULL, 0, 2, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(11, 3, NULL, 'Contact Our Boutique', 'custom', '/contact', NULL, NULL, NULL, 0, NULL, 0, 3, 1, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

-- --------------------------------------------------------
-- Data for table `email_templates` (5 rows)
-- --------------------------------------------------------
INSERT INTO `email_templates` (`id`, `event_key`, `name`, `subject`, `heading`, `body_html`, `is_enabled`, `send_in_app`, `send_email`, `created_at`, `updated_at`) VALUES
(1, 'order_placed', 'Order Confirmation', 'Order Confirmed — {{order_number}} | {{store_name}}', 'Thank you for your order, {{customer_name}}', '<p>We have received your order <strong>{{order_number}}</strong> totaling <strong>{{order_total}}</strong>. Our artisans are preparing your piece for insured dispatch.</p>', 1, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(2, 'order_status_changed', 'Order Status Update', 'Update on Order {{order_number}} — {{order_status}}', 'Your order status is now {{order_status}}', '<p>Hello {{customer_name}}, your order <strong>{{order_number}}</strong> has progressed to <strong>{{order_status}}</strong>.</p>', 1, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(3, 'order_cancelled', 'Order Cancellation Notice', 'Order {{order_number}} Cancelled', 'Order Cancellation Confirmation', '<p>Your order <strong>{{order_number}}</strong> has been cancelled as requested.</p>', 1, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(4, 'low_stock_alert', 'Low Inventory Alert', 'Low Stock Alert — {{product_name}}', 'Replenishment Recommended', '<p>Product <strong>{{product_name}}</strong> ({{sku}}) has {{stock_quantity}} unit(s) remaining.</p>', 1, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02'),
(5, 'return_update', 'Return Request Update', 'Return {{return_number}} Update', 'Update on Return {{return_number}}', '<p>Your return request <strong>{{return_number}}</strong> status is now <strong>{{return_status}}</strong>.</p>', 1, 1, 0, '2026-12-03 11:15:02', '2026-12-03 11:15:02');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
