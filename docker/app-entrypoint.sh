#!/bin/sh
set -e

APP_DIR="/var/www/html"

ensure_dir() {
    if [ ! -d "$1" ]; then
        mkdir -p "$1"
    fi
}

cd "$APP_DIR"

ensure_dir storage/logs
ensure_dir storage/framework/cache
ensure_dir storage/framework/sessions
ensure_dir storage/framework/views
ensure_dir bootstrap/cache

# Ensure the web server user can read configs and write logs/cache
chmod 644 config/*.php 2>/dev/null || true
chown -R www-data:www-data storage bootstrap/cache
# Allow writes even when chown cannot change ownership (e.g. on bind mounts)
chmod -R a+rwX storage bootstrap/cache

exec php-fpm
