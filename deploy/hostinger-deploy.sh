#!/usr/bin/env bash
# =============================================================================
# Lion Forces Academy — Hostinger post-deploy (run after each CI/CD rsync)
# Usage (automatic via GitHub Actions, or manual):
#   cd ~/domains/issbacademy.com/public_html/backend && ./deploy/hostinger-deploy.sh
# =============================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

echo "==> Post-deploy: $APP_DIR"

if [ ! -f .env ]; then
  echo "ERROR: .env missing. Create it once from deploy/env.production.template"
  exit 1
fi

if ! command -v composer >/dev/null 2>&1; then
  COMPOSER="php composer.phar"
  if [ ! -f composer.phar ]; then
    curl -sS https://getcomposer.org/installer | php
  fi
else
  COMPOSER="composer"
fi

UPLOAD_DIRS=(
  "public/storage/banner"
  "public/storage/courses"
  "public/storage/syllabus"
  "public/storage/thumbnails"
  "public/storage/proof"
)

echo "==> Ensuring upload directories exist..."
for dir in "${UPLOAD_DIRS[@]}"; do
  mkdir -p "$dir"
done

echo "==> Installing dependencies..."
$COMPOSER install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=ext-sodium

echo "==> Running migrations..."
php artisan migrate --force

echo "==> Linking storage..."
php artisan storage:link 2>/dev/null || true

echo "==> Rebuilding caches..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan view:cache

echo "==> Permissions..."
chmod -R ug+rwx storage bootstrap/cache public/storage 2>/dev/null || true

echo "==> Deploy complete at $(date -u +'%Y-%m-%d %H:%M:%S UTC')"
