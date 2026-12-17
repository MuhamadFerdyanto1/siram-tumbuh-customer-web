#!/usr/bin/env sh
set -e

PORT="${PORT:-8080}"

sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache/data \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

php /var/www/html/artisan package:discover --ansi || true
php /var/www/html/artisan config:cache --ansi
php /var/www/html/artisan route:cache --ansi
php /var/www/html/artisan view:cache --ansi

exec apache2-foreground
