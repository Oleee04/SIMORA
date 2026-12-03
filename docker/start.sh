#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's assigned PORT
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure required storage directories exist
mkdir -p /var/www/html/storage/app/public/img-produk \
         /var/www/html/storage/app/public/img-user \
         /var/www/html/storage/app/public/img-customer \
         /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/logs

# If a fresh Railway Volume is mounted on storage/app/public, seed initial product images
if [ -d /var/www/html/storage_seed ] && [ -z "$(ls -A /var/www/html/storage/app/public/img-produk 2>/dev/null)" ]; then
    cp -rn /var/www/html/storage_seed/. /var/www/html/storage/app/public/ || true
fi

# Fix permissions
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Preserve files if a previous startup left public/storage as a real directory.
if [ -L /var/www/html/public/storage ]; then
    rm /var/www/html/public/storage
elif [ -e /var/www/html/public/storage ]; then
    mkdir -p /var/www/html/storage/app/public
    cp -an /var/www/html/public/storage/. /var/www/html/storage/app/public/
    rm -rf /var/www/html/public/storage
fi

# Fail startup rather than silently serving broken image URLs.
php artisan storage:link

# Clear stale caches so Railway environment variables take effect immediately
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

# Run pending database migrations safely
php artisan migrate --force

# One-time idempotent showroom rebalance (Menteng: 5, Dadap: 5)
php artisan simora:rebalance-showrooms || true

# Normalize Apache's MPM again at startup before serving requests.
rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf
a2enmod mpm_prefork

mpm_modules="$(apache2ctl -M | awk '/ mpm_.*_module/ {print $1}')"
if [ "$mpm_modules" != "mpm_prefork_module" ]; then
    echo "Expected only mpm_prefork_module, found: ${mpm_modules:-none}" >&2
    exit 1
fi

exec supervisord -n -c /etc/supervisor/conf.d/simora.conf
