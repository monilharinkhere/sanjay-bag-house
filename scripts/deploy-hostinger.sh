#!/usr/bin/env bash
set -euo pipefail

echo "==> Sanjay Bag House — Safe Production Deployment (Hostinger + GitHub)"

if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    cp .env.example .env
    echo "Created .env from .env.example — edit .env with your Hostinger MySQL credentials or visit /install, then re-run."
    exit 0
fi

# Install production PHP dependencies only if composer is available and vendor is missing/outdated
if command -v composer >/dev/null 2>&1; then
    composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction
fi

mkdir -p storage/app/public storage/app/private storage/app/backups \
         storage/framework/cache/data storage/framework/sessions storage/framework/views \
         storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

# Strictly NON-DESTRUCTIVE additive schema migration (never migrate:fresh / never demo --seed on live stores!)
php artisan migrate --force

# Initialize essential RBAC & system settings ONLY if permissions table is completely empty
php -r '
require "vendor/autoload.php";
$app = require "bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
if (Illuminate\Support\Facades\Schema::hasTable("permissions") && \App\Models\Permission::count() === 0) {
    (new \Database\Seeders\CoreSystemSeeder())->run();
    echo "Initialized core RBAC permissions and default store settings.\n";
}
\App\Support\SchemaAutoUpgrader::markCurrent();
'

php artisan storage:link --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Production deployment complete! Existing products, customers, orders, and settings preserved."
