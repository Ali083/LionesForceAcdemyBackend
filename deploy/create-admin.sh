#!/usr/bin/env bash
# Create first admin user on production (run once after migrate)
# Usage: ./deploy/create-admin.sh
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

read -p "Admin name [Super Admin]: " NAME
NAME=${NAME:-Super Admin}
read -p "Admin email: " EMAIL
read -s -p "Admin password (min 6): " PASS
echo ""

php artisan tinker --execute="
\App\Models\Admin::updateOrCreate(
    ['email' => '$EMAIL'],
    ['name' => '$NAME', 'password' => \Illuminate\Support\Facades\Hash::make('$PASS')]
);
echo 'Admin created: $EMAIL';
"
