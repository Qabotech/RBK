#!/bin/sh
# Run on the server (public_html/rbk) after every Hostinger git pull:
#   sh after-pull.sh
# Hostinger's own composer step fails there (proc_open is disabled), so this does it safely.
set -e
cd "$(dirname "$0")"
git checkout -- composer.lock 2>/dev/null || true   # undo Hostinger's lock rewrite
COMPOSER_ROOT_VERSION=1.0.0 composer install --no-dev --optimize-autoloader --no-interaction --no-progress --no-scripts
php artisan package:discover
php artisan migrate --force
php artisan filament:assets
php artisan optimize
echo "after-pull done"
