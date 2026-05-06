#!/usr/bin/env bash
set -e

: "${PORT:=10000}"

echo "Configuring Apache to listen on port ${PORT}..."
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

echo "Preparing Laravel writable directories..."
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

echo "Refreshing Laravel caches..."
php artisan optimize:clear
php artisan config:cache
php artisan view:cache

echo "Creating storage link if needed..."
php artisan storage:link || true

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force
fi

echo "Starting Apache..."
exec apache2-foreground
