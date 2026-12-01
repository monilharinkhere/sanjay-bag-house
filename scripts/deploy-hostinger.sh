#!/usr/bin/env bash
set -euo pipefail

echo "==> Sanjay Bag House — Manual Hostinger Production Deployment"

if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    cp .env.example .env
    echo "Created .env from .env.example — edit .env with your Hostinger MySQL credentials, then re-run."
    exit 0
fi

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

chmod -R 775 storage bootstrap/cache

if ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

php artisan migrate --seed --force
php artisan storage:link --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deployment complete! Storefront & Admin (/admin/login) are live."
