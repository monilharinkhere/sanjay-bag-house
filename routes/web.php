<?php

use App\Http\Controllers\Admin\BuilderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MaintenanceController;
use App\Http\Controllers\Admin\MarketingController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\ShippingController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\CustomerAuthController;
use App\Http\Controllers\InstallerController;
use App\Http\Controllers\PublicStorageController;
use App\Http\Controllers\Storefront\CartController;
use App\Http\Controllers\Storefront\CheckoutController;
use App\Http\Controllers\Storefront\ContentController;
use App\Http\Controllers\Storefront\CustomerAccountController;
use App\Http\Controllers\Storefront\StorefrontController;
use Illuminate\Support\Facades\Route;

// Symlink-free asset delivery routes for uploaded images, PDFs, branding & media in storage/app/public
Route::get('/uploads/{path}', [PublicStorageController::class, 'show'])
    ->where('path', '.*')
    ->name('uploads.public');
Route::get('/storage/{path}', [PublicStorageController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.public');

// Direct 1-click download endpoints when local release packages are present in workspace
Route::get('/download-client-installer', function () {
    $package = base_path('releases/new-client-domain-setup.zip');
    abort_unless(is_file($package), 404);

    return response()->download($package, 'new-client-domain-setup.zip', [
        'Content-Type' => 'application/zip',
    ]);
})->name('download.client-installer');

Route::get('/download-zero-config', function () {
    $package = base_path('releases/sanjay-bag-house-zero-config.zip');
    abort_unless(is_file($package), 404);

    return response()->download($package, 'sanjay-bag-house-zero-config.zip', [
        'Content-Type' => 'application/zip',
    ]);
})->name('download.zero-config');

Route::get('/download-brand-kit', function () {
    $package = base_path('releases/nsb6-brand-kit.zip');
    abort_unless(is_file($package), 404);

    return response()->download($package, 'nsb6-brand-kit.zip', [
        'Content-Type' => 'application/zip',
    ]);
})->name('download.brand-kit');

// Guided Production Installer (Strictly locked with HTTP 403 once installed)
Route::prefix('install')->name('install.')->middleware('throttle:15,1')->group(function () {
    Route::get('/', [InstallerController::class, 'index'])->name('index');
    Route::post('/test-db', [InstallerController::class, 'testDatabase'])->name('test-db');
    Route::post('/', [InstallerController::class, 'install'])->name('run');
});

// Storefront Public Catalog, Instant Search, Quick View & Wishlist
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/shop', [StorefrontController::class, 'shop'])->name('shop');
Route::get('/shop/all', [StorefrontController::class, 'shop'])->name('shop.index');
Route::get('/search', [StorefrontController::class, 'shop'])->name('search');
Route::get('/category/{slug}', [StorefrontController::class, 'category'])->name('category.show');
Route::get('/collections', [StorefrontController::class, 'collectionsIndex'])->name('collections.index');
Route::get('/collection/{slug}', [StorefrontController::class, 'collection'])->name('collection.show');
Route::get('/product/{slug}', [StorefrontController::class, 'product'])->name('product.show');
Route::post('/product/{product}/reviews', [StorefrontController::class, 'storeReview'])->middleware('throttle:10,1')->name('product.reviews.store');
Route::get('/wishlist', [StorefrontController::class, 'wishlist'])->name('wishlist.index');
Route::post('/wishlist/toggle', [StorefrontController::class, 'toggleWishlist'])->name('wishlist.toggle');
Route::get('/track-order', [CustomerAccountController::class, 'trackOrder'])->name('order.track');
Route::get('/api/search-suggest', [StorefrontController::class, 'searchSuggest'])->name('api.search-suggest');
Route::get('/api/quick-view/{slug}', [StorefrontController::class, 'quickView'])->name('api.quick-view');

// AJAX Shopping Cart, Coupons, Shipping Estimator & Secure Checkout
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::get('/cart/json', [CartController::class, 'json'])->name('cart.json');
Route::post('/cart/items', [CartController::class, 'addItem'])->name('cart.items.store');
Route::patch('/cart/items/{item}', [CartController::class, 'updateItem'])->name('cart.items.update');
Route::delete('/cart/items/{item}', [CartController::class, 'removeItem'])->name('cart.items.destroy');
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('throttle:20,1')->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::get('/cart/shipping-estimate', [CartController::class, 'shippingEstimate'])->name('cart.shipping-estimate');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'placeOrder'])->middleware('throttle:15,1')->name('checkout.place');
Route::get('/checkout/confirmation/{orderNumber}', [CheckoutController::class, 'confirmation'])->name('checkout.confirmation');
Route::get('/checkout/invoice/{orderNumber}', [CheckoutController::class, 'invoice'])->name('checkout.invoice');
Route::post('/checkout/razorpay/{orderNumber}/verify', [CheckoutController::class, 'verifyRazorpay'])->name('checkout.razorpay.verify');
Route::get('/checkout/stripe/{orderNumber}/return', [CheckoutController::class, 'stripeReturn'])->name('checkout.stripe.return');
Route::post('/webhooks/razorpay', [CheckoutController::class, 'razorpayWebhook'])->name('webhooks.razorpay');
Route::post('/webhooks/stripe', [CheckoutController::class, 'stripeWebhook'])->name('webhooks.stripe');

// CMS Pages, Editorial Journal, FAQs, Contact, Newsletter, Sitemap & Robots
Route::get('/page/{slug}', [ContentController::class, 'page'])->name('page.show');
Route::get('/blog', [ContentController::class, 'blogIndex'])->name('blog.index');
Route::get('/blog/{slug}', [ContentController::class, 'blogShow'])->name('blog.show');
Route::get('/faq', [ContentController::class, 'faq'])->name('faq');
Route::get('/contact', [ContentController::class, 'contact'])->name('contact');
Route::post('/contact', [ContentController::class, 'submitContact'])->middleware('throttle:10,1')->name('contact.submit');
Route::post('/newsletter/subscribe', [ContentController::class, 'subscribeNewsletter'])->middleware('throttle:15,1')->name('newsletter.subscribe');
Route::get('/sitemap.xml', [ContentController::class, 'sitemap'])->name('sitemap.xml');
Route::get('/robots.txt', [ContentController::class, 'robots'])->name('robots.txt');

// Authenticated Customer Account Portal
Route::middleware('auth')->prefix('account')->name('account.')->group(function () {
    Route::get('/', [CustomerAccountController::class, 'dashboard'])->name('dashboard');
    Route::get('/orders/{orderNumber}', [CustomerAccountController::class, 'orderDetail'])->name('orders.show');
    Route::post('/orders/{order}/return', [CustomerAccountController::class, 'requestReturn'])->name('orders.return');
    Route::post('/profile', [CustomerAccountController::class, 'updateProfile'])->name('profile.update');
    Route::post('/addresses', [CustomerAccountController::class, 'storeAddress'])->name('addresses.store');
    Route::delete('/addresses/{address}', [CustomerAccountController::class, 'destroyAddress'])->name('addresses.destroy');
});

// Customer Authentication & Password Recovery
Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [CustomerAuthController::class, 'login'])->middleware('throttle:15,1')->name('login.submit');
Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [CustomerAuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [CustomerAuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [CustomerAuthController::class, 'sendResetLink'])->middleware('throttle:8,1')->name('password.email');
Route::get('/reset-password/{token}', [CustomerAuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [CustomerAuthController::class, 'resetPassword'])->middleware('throttle:8,1')->name('password.update');

// Administrator Authentication & Two-Factor Challenge
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:15,1')->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/2fa/challenge', [AdminAuthController::class, 'showTwoFactorChallenge'])->name('2fa.challenge');
        Route::post('/2fa/challenge', [AdminAuthController::class, 'verifyTwoFactor'])->middleware('throttle:10,1')->name('2fa.verify');

        // Dashboard & Global Command Search
        Route::get('/', [DashboardController::class, 'index'])->middleware('admin:dashboard.view')->name('dashboard');
        Route::post('/dashboard/preferences', [DashboardController::class, 'updatePreferences'])->middleware('admin:dashboard.view')->name('dashboard.preferences');
        Route::get('/dashboard/export', [DashboardController::class, 'exportReport'])->middleware('admin:dashboard.export')->name('dashboard.export');
        Route::get('/command-search', [DashboardController::class, 'commandSearch'])->name('command-search');

        // Website & Business Settings
        Route::get('/settings', [SettingsController::class, 'index'])->middleware('admin:settings.view')->name('settings.index');
        Route::post('/settings', [SettingsController::class, 'update'])->middleware('admin:settings.edit')->name('settings.update');
        Route::post('/settings/developer-credit/reset', [SettingsController::class, 'resetDeveloperCredit'])->middleware('admin:settings.edit')->name('settings.developer-credit.reset');

        // Products, Variants, CSV Import/Export & Reviews
        Route::get('/products', [ProductController::class, 'index'])->middleware('admin:products.view')->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->middleware('admin:products.create')->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->middleware('admin:products.create')->name('products.store');
        Route::get('/products/export/csv', [ProductController::class, 'exportCsv'])->middleware('admin:products.export')->name('products.export');
        Route::post('/products/import/csv', [ProductController::class, 'importCsv'])->middleware('admin:products.create')->name('products.import');
        Route::post('/products/bulk', [ProductController::class, 'bulkAction'])->middleware('admin:products.edit')->name('products.bulk');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->middleware('admin:products.view')->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->middleware('admin:products.edit')->name('products.update');
        Route::post('/products/{product}/duplicate', [ProductController::class, 'duplicate'])->middleware('admin:products.create')->name('products.duplicate');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->middleware('admin:products.delete')->name('products.destroy');
        Route::post('/reviews/{review}/moderate', [ProductController::class, 'moderateReview'])->middleware('admin:products.edit')->name('reviews.moderate');

        // Categories, Collections & Brands
        Route::get('/categories', [CategoryController::class, 'index'])->middleware('admin:categories.view')->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'storeCategory'])->middleware('admin:categories.create')->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'updateCategory'])->middleware('admin:categories.edit')->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroyCategory'])->middleware('admin:categories.delete')->name('categories.destroy');
        Route::post('/collections', [CategoryController::class, 'storeCollection'])->middleware('admin:categories.create')->name('collections.store');
        Route::put('/collections/{collection}', [CategoryController::class, 'updateCollection'])->middleware('admin:categories.edit')->name('collections.update');
        Route::delete('/collections/{collection}', [CategoryController::class, 'destroyCollection'])->middleware('admin:categories.delete')->name('collections.destroy');
        Route::post('/brands', [CategoryController::class, 'storeBrand'])->middleware('admin:categories.create')->name('brands.store');
        Route::put('/brands/{brand}', [CategoryController::class, 'updateBrand'])->middleware('admin:categories.edit')->name('brands.update');
        Route::delete('/brands/{brand}', [CategoryController::class, 'destroyBrand'])->middleware('admin:categories.delete')->name('brands.destroy');

        // Inventory Management
        Route::get('/inventory', [InventoryController::class, 'index'])->middleware('admin:inventory.view')->name('inventory.index');
        Route::post('/inventory/adjust', [InventoryController::class, 'adjust'])->middleware('admin:inventory.edit')->name('inventory.adjust');
        Route::post('/inventory/bulk', [InventoryController::class, 'bulkUpdate'])->middleware('admin:inventory.edit')->name('inventory.bulk');
        Route::get('/inventory/export', [InventoryController::class, 'export'])->middleware('admin:inventory.export')->name('inventory.export');

        // Customer Directory & CRM
        Route::get('/customers', [CustomerController::class, 'index'])->middleware('admin:customers.view')->name('customers.index');
        Route::post('/customers', [CustomerController::class, 'store'])->middleware('admin:customers.create')->name('customers.store');
        Route::get('/customers/export/csv', [CustomerController::class, 'exportCsv'])->middleware('admin:customers.export')->name('customers.export');
        Route::get('/customers/{customer}', [CustomerController::class, 'show'])->middleware('admin:customers.view')->name('customers.show');
        Route::put('/customers/{customer}', [CustomerController::class, 'update'])->middleware('admin:customers.edit')->name('customers.update');

        // Orders, Manual Orders, Packing Slips & Returns
        Route::get('/orders', [OrderController::class, 'index'])->middleware('admin:orders.view')->name('orders.index');
        Route::get('/orders/create', [OrderController::class, 'create'])->middleware('admin:orders.create')->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->middleware('admin:orders.create')->name('orders.store');
        Route::get('/orders/export/csv', [OrderController::class, 'exportCsv'])->middleware('admin:orders.export')->name('orders.export');
        Route::post('/orders/bulk', [OrderController::class, 'bulkAction'])->middleware('admin:orders.edit')->name('orders.bulk');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->middleware('admin:orders.view')->name('orders.show');
        Route::post('/orders/{order}/status', [OrderController::class, 'updateStatus'])->middleware('admin:orders.edit')->name('orders.status');
        Route::post('/orders/{order}/tracking', [OrderController::class, 'updateTracking'])->middleware('admin:orders.edit')->name('orders.tracking');
        Route::post('/orders/{order}/payment', [OrderController::class, 'recordPayment'])->middleware('admin:orders.edit')->name('orders.payment');
        Route::post('/orders/{order}/notes', [OrderController::class, 'addNote'])->middleware('admin:orders.edit')->name('orders.notes');
        Route::get('/orders/{order}/packing-slip', [OrderController::class, 'packingSlip'])->middleware('admin:orders.view')->name('orders.packing-slip');
        Route::get('/returns', [OrderController::class, 'index'])->middleware('admin:orders.view')->name('returns.index');
        Route::post('/returns/{returnRequest}/process', [OrderController::class, 'processReturn'])->middleware('admin:orders.edit')->name('returns.process');

        // Modular Payment Gateways
        Route::get('/payments', [PaymentController::class, 'index'])->middleware('admin:payments.view')->name('payments.index');
        Route::put('/payments/{paymentMethod}', [PaymentController::class, 'update'])->middleware('admin:payments.edit')->name('payments.update');

        // Shipping Zones & Delivery Rates
        Route::get('/shipping', [ShippingController::class, 'index'])->middleware('admin:shipping.view')->name('shipping.index');
        Route::post('/shipping/zones', [ShippingController::class, 'storeZone'])->middleware('admin:shipping.create')->name('shipping.zones.store');
        Route::delete('/shipping/zones/{zone}', [ShippingController::class, 'destroyZone'])->middleware('admin:shipping.delete')->name('shipping.zones.destroy');
        Route::post('/shipping/zones/{zone}/methods', [ShippingController::class, 'storeMethod'])->middleware('admin:shipping.create')->name('shipping.methods.store');
        Route::delete('/shipping/methods/{method}', [ShippingController::class, 'destroyMethod'])->middleware('admin:shipping.delete')->name('shipping.methods.destroy');

        // Marketing: Coupons, Flash Sales, Banners, Newsletter & Abandoned Carts
        Route::get('/marketing', [MarketingController::class, 'index'])->middleware('admin:marketing.view')->name('marketing.index');
        Route::post('/marketing/coupons', [MarketingController::class, 'storeCoupon'])->middleware('admin:marketing.create')->name('marketing.coupons.store');
        Route::post('/marketing/coupons/{coupon}/toggle', [MarketingController::class, 'toggleCoupon'])->middleware('admin:marketing.edit')->name('marketing.coupons.toggle');
        Route::delete('/marketing/coupons/{coupon}', [MarketingController::class, 'destroyCoupon'])->middleware('admin:marketing.delete')->name('marketing.coupons.destroy');
        Route::post('/marketing/flash-sales', [MarketingController::class, 'storeFlashSale'])->middleware('admin:marketing.create')->name('marketing.flash-sales.store');
        Route::delete('/marketing/flash-sales/{flashSale}', [MarketingController::class, 'destroyFlashSale'])->middleware('admin:marketing.delete')->name('marketing.flash-sales.destroy');
        Route::post('/marketing/banners', [MarketingController::class, 'storeBanner'])->middleware('admin:marketing.create')->name('marketing.banners.store');
        Route::delete('/marketing/banners/{banner}', [MarketingController::class, 'destroyBanner'])->middleware('admin:marketing.delete')->name('marketing.banners.destroy');
        Route::get('/marketing/subscribers/export', [MarketingController::class, 'exportSubscribersCsv'])->middleware('admin:marketing.export')->name('marketing.subscribers.export');

        // CMS Pages, Legal Policies, Blog, FAQs & Contact Inbox
        Route::get('/cms', [CmsController::class, 'index'])->middleware('admin:cms.view')->name('cms.index');
        Route::post('/cms/pages', [CmsController::class, 'savePage'])->middleware('admin:cms.edit')->name('cms.pages.save');
        Route::delete('/cms/pages/{page}', [CmsController::class, 'destroyPage'])->middleware('admin:cms.delete')->name('cms.pages.destroy');
        Route::post('/cms/posts', [CmsController::class, 'savePost'])->middleware('admin:cms.edit')->name('cms.posts.save');
        Route::delete('/cms/posts/{post}', [CmsController::class, 'destroyPost'])->middleware('admin:cms.delete')->name('cms.posts.destroy');
        Route::post('/cms/faqs', [CmsController::class, 'storeFaq'])->middleware('admin:cms.create')->name('cms.faqs.store');
        Route::delete('/cms/faqs/{faq}', [CmsController::class, 'destroyFaq'])->middleware('admin:cms.delete')->name('cms.faqs.destroy');
        Route::post('/cms/submissions/{submission}', [CmsController::class, 'updateSubmission'])->middleware('admin:cms.edit')->name('cms.submissions.update');

        // Navigation Menus & Mega Menu Builder
        Route::get('/navigation', [NavigationController::class, 'index'])->middleware('admin:navigation.view')->name('navigation.index');
        Route::post('/navigation/{menu}/items', [NavigationController::class, 'storeItem'])->middleware('admin:navigation.create')->name('navigation.items.store');
        Route::delete('/navigation/items/{item}', [NavigationController::class, 'destroyItem'])->middleware('admin:navigation.delete')->name('navigation.items.destroy');

        // SEO Defaults, Sitemap, Robots.txt & 301/302 Redirects
        Route::get('/seo', [SeoController::class, 'index'])->middleware('admin:seo.view')->name('seo.index');
        Route::post('/seo/defaults', [SeoController::class, 'updateDefaults'])->middleware('admin:seo.edit')->name('seo.defaults');
        Route::post('/seo/redirects', [SeoController::class, 'storeRedirect'])->middleware('admin:seo.create')->name('seo.redirects.store');
        Route::delete('/seo/redirects/{redirect}', [SeoController::class, 'destroyRedirect'])->middleware('admin:seo.delete')->name('seo.redirects.destroy');

        // Notifications & Email Templates
        Route::get('/notifications', [NotificationController::class, 'index'])->middleware('admin:notifications.view')->name('notifications.index');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->middleware('admin:notifications.edit')->name('notifications.mark-all-read');
        Route::put('/notifications/templates/{template}', [NotificationController::class, 'updateTemplate'])->middleware('admin:notifications.edit')->name('notifications.templates.update');

        // Media Library
        Route::get('/media', [MediaController::class, 'index'])->middleware('admin:media.view')->name('media.index');
        Route::post('/media', [MediaController::class, 'store'])->middleware('admin:media.create')->name('media.store');
        Route::post('/media/folders', [MediaController::class, 'storeFolder'])->middleware('admin:media.create')->name('media.folders.store');
        Route::put('/media/{mediaFile}', [MediaController::class, 'update'])->middleware('admin:media.edit')->name('media.update');
        Route::delete('/media/{mediaFile}', [MediaController::class, 'destroy'])->middleware('admin:media.delete')->name('media.destroy');

        // Theme Customization Studio
        Route::get('/themes', [ThemeController::class, 'index'])->middleware('admin:themes.view')->name('themes.index');
        Route::get('/theme', [ThemeController::class, 'index'])->middleware('admin:themes.view')->name('theme.index');
        Route::post('/theme/{themePreset}/activate', [ThemeController::class, 'activate'])->middleware('admin:themes.edit')->name('theme.activate');
        Route::put('/theme/{themePreset}/tokens', [ThemeController::class, 'updateTokens'])->middleware('admin:themes.edit')->name('theme.tokens');
        Route::post('/theme/{themePreset}/duplicate', [ThemeController::class, 'duplicatePreset'])->middleware('admin:themes.edit')->name('theme.duplicate');

        // Visual Website Builder (27 Section Types + Draft/Publish + Rollback)
        Route::get('/builder', [BuilderController::class, 'index'])->middleware('admin:builder.view')->name('builder.index');
        Route::post('/builder/sections', [BuilderController::class, 'addSection'])->middleware('admin:builder.edit')->name('builder.add');
        Route::put('/builder/sections/{section}', [BuilderController::class, 'updateSection'])->middleware('admin:builder.edit')->name('builder.update');
        Route::post('/builder/reorder', [BuilderController::class, 'reorder'])->middleware('admin:builder.edit')->name('builder.reorder');
        Route::post('/builder/sections/{section}/duplicate', [BuilderController::class, 'duplicateSection'])->middleware('admin:builder.edit')->name('builder.duplicate');
        Route::post('/builder/sections/{section}/toggle', [BuilderController::class, 'toggleVisibility'])->middleware('admin:builder.edit')->name('builder.toggle');
        Route::delete('/builder/sections/{section}', [BuilderController::class, 'destroySection'])->middleware('admin:builder.edit')->name('builder.destroy');
        Route::post('/builder/publish', [BuilderController::class, 'publish'])->middleware('admin:builder.publish')->name('builder.publish');
        Route::post('/builder/revisions/{revision}/rollback', [BuilderController::class, 'rollback'])->middleware('admin:builder.publish')->name('builder.rollback');
        Route::post('/builder/templates', [BuilderController::class, 'saveTemplate'])->middleware('admin:builder.edit')->name('builder.templates.save');
        Route::post('/builder/templates/{template}/apply', [BuilderController::class, 'applyTemplate'])->middleware('admin:builder.edit')->name('builder.templates.apply');

        // Roles, Permissions, Staff, 2FA & Audit Logs
        Route::get('/roles', [RoleController::class, 'index'])->middleware('admin:roles.view')->name('roles.index');
        Route::post('/roles', [RoleController::class, 'store'])->middleware('admin:roles.create')->name('roles.store');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->middleware('admin:roles.edit')->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->middleware('admin:roles.delete')->name('roles.destroy');
        Route::post('/roles/staff', [RoleController::class, 'storeStaff'])->middleware('admin:roles.create')->name('roles.staff.store');
        Route::put('/roles/staff/{user}', [RoleController::class, 'updateStaff'])->middleware('admin:roles.edit')->name('roles.staff.update');
        Route::get('/activity-logs', [RoleController::class, 'activityLogs'])->middleware('admin:roles.view')->name('activity-logs');
        Route::get('/security/2fa', [RoleController::class, 'securitySettings'])->name('security.2fa');
        Route::post('/security/2fa/enable', [RoleController::class, 'enableTwoFactor'])->name('security.2fa.enable');
        Route::post('/security/2fa/disable', [RoleController::class, 'disableTwoFactor'])->name('security.2fa.disable');

        // System Maintenance, Portable Backups & Safe Demo Data Manager
        Route::get('/maintenance', [MaintenanceController::class, 'index'])->middleware('admin:backups.view')->name('maintenance.index');
        Route::post('/maintenance/backups', [MaintenanceController::class, 'createBackup'])->middleware('admin:backups.create')->name('maintenance.backups.store');
        Route::get('/maintenance/backups/{backup}/download', [MaintenanceController::class, 'downloadBackup'])->middleware('admin:backups.view')->name('maintenance.backups.download');
        Route::delete('/maintenance/backups/{backup}', [MaintenanceController::class, 'destroyBackup'])->middleware('admin:backups.delete')->name('maintenance.backups.destroy');
        Route::post('/maintenance/clear-caches', [MaintenanceController::class, 'clearCaches'])->middleware('admin:settings.edit')->name('maintenance.clear-caches');
        Route::post('/maintenance/demo/install', [MaintenanceController::class, 'installDemo'])->middleware('admin:backups.create')->name('maintenance.demo.install');
        Route::post('/maintenance/demo/purge', [MaintenanceController::class, 'purgeDemo'])->middleware('admin:backups.delete')->name('maintenance.demo.purge');
    });
});

// Hostinger Zero-Symlink Fallback for Uploaded Public Media (serves storage/app/public/* when public/storage symlink is absent)
Route::get('/storage/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(404);
    }
    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (! $disk->exists($path)) {
        abort(404);
    }

    return $disk->response($path, null, [
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->where('path', '.*')->name('storage.fallback');

Route::fallback(fn () => response()->view('errors.404', [], 404));

