#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"

sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

php artisan config:clear
php artisan route:clear
php artisan view:clear

max_attempts=15
attempt=1
until php artisan migrate --force; do
    if [ "$attempt" -ge "$max_attempts" ]; then
        echo "[entrypoint] Database migration failed after ${max_attempts} attempts." >&2
        exit 1
    fi
    echo "[entrypoint] Waiting for database (attempt ${attempt}/${max_attempts})..."
    attempt=$((attempt + 1))
    sleep 2
done

php artisan db:seed --force

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
