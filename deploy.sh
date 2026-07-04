#!/usr/bin/env bash
set -e

cd "$(dirname "$0")"

echo "== Shine Shop deploy started =="

if [ ! -f ".env" ]; then
  echo "Missing .env file. Create it on the server before deploying."
  exit 1
fi

composer install --no-dev --optimize-autoloader --no-interaction

if command -v npm >/dev/null 2>&1; then
  npm ci
  npm run build
else
  echo "npm is not available. Build assets locally and upload public/build manually."
fi

php artisan migrate --force
php artisan storage:link || true

php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "== Shine Shop deploy finished =="
