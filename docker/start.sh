#!/bin/sh
set -e

# Render tells us which port to use
PORT="${PORT:-10000}"
sed -i "s/Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# Discover packages and cache config/routes for speed
php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache

# Create/update tables in TiDB on every deploy (safe to repeat)
php artisan migrate --force

# Sample data: only when RUN_SEEDER=true (set it once, then remove it)
if [ "$RUN_SEEDER" = "true" ]; then
  php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache
exec apache2-foreground
