#!/usr/bin/env bash
# =============================================================================
# Lion Forces Academy — Hostinger server setup (run via SSH after upload)
# Usage:
#   cd ~/laravel
#   chmod +x deploy/hostinger-setup.sh
#   ./deploy/hostinger-setup.sh
# =============================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

echo "==> App directory: $APP_DIR"

if ! command -v php >/dev/null 2>&1; then
  echo "ERROR: PHP not found."
  exit 1
fi

PHP_VERSION=$(php -r 'echo PHP_VERSION;')
echo "==> PHP version: $PHP_VERSION"

if ! command -v composer >/dev/null 2>&1; then
  echo "==> Composer not found. Installing locally..."
  curl -sS https://getcomposer.org/installer | php
  COMPOSER="php composer.phar"
else
  COMPOSER="composer"
fi

if [ ! -f .env ]; then
  echo "==> Creating .env from deploy/env.production.template"
  cp deploy/env.production.template .env
  echo "!!  EDIT .env NOW (DB, MAIL, APP_URL, FIREBASE_CREDENTIALS) then re-run this script."
  exit 1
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

echo "==> Installing PHP dependencies (production)..."
$COMPOSER install --no-dev --optimize-autoloader --no-interaction --ignore-platform-req=ext-sodium

if grep -q '^APP_KEY=$' .env || grep -q '^APP_KEY=\s*$' .env; then
  echo "==> Generating APP_KEY..."
  php artisan key:generate --force
fi

echo "==> Running migrations..."
php artisan migrate --force

echo "==> Linking storage..."
php artisan storage:link || true

echo "==> Caching config/routes/views..."
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan view:cache

echo "==> Setting permissions..."
chmod -R ug+rwx storage bootstrap/cache 2>/dev/null || true

FIREBASE_PATH=$(grep '^FIREBASE_CREDENTIALS=' .env | cut -d= -f2- | tr -d '"' | tr -d "'")
if [ -z "$FIREBASE_PATH" ] || [ ! -f "$FIREBASE_PATH" ]; then
  echo "!!  WARNING: Firebase credentials file missing."
  echo "    Upload JSON to storage/firebase/ and set FIREBASE_CREDENTIALS in .env"
fi

echo ""
echo "=============================================="
echo " Setup complete."
echo "=============================================="
echo "Next steps:"
echo " 1) Copy deploy/public_html/* into your domain public_html"
echo " 2) Ensure Laravel folder is at ~/laravel (or edit public_html/index.php path)"
echo " 3) Upload Firebase JSON to storage/firebase/"
echo " 4) Disable WAF/bot protection for /api/* in Hostinger hPanel"
echo " 5) Start queue worker (optional, for push jobs):"
echo "      php artisan queue:work --sleep=3 --tries=3"
echo " 6) Test: https://YOUR-DOMAIN/api/ (should return API is running via web route)"
echo " 7) Mobile app base URL: https://YOUR-DOMAIN/api/"
echo "=============================================="
