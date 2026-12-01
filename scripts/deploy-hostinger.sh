#!/usr/bin/env bash
set -euo pipefail

echo "==> Sanjay Bag House — Hostinger Production Deployment"

if [ ! -f ".env" ] && [ -f ".env.example" ]; then
    cp .env.example .env
    echo "Created .env from .env.example (configure DB credentials or visit /install)."
fi

composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

chmod -R 775 storage bootstrap/cache

if [ -f "storage/installed.lock" ]; then
    php artisan migrate --force
    php artisan storage:link --force || true
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    echo "==> Production caches warmed and migrations applied."
else
    php artisan storage:link --force || true
    echo "==> Fresh deployment ready. Visit https://yourdomain.com/install to complete guided setup."
fi
