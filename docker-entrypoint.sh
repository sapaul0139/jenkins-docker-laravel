#!/bin/sh
set -e
mkdir -p /var/www/html/storage/sqlite
touch /var/www/html/storage/sqlite/database.sqlite
chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
php artisan migrate --force
exec apache2-foreground
