
#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Xoa cache cu
php artisan optimize:clear

# Kiem tra ket noi PostgreSQL
php artisan migrate:status

# Chay migration
php artisan migrate --force

# Khoi dong PHP-FPM
php-fpm -D

# Khoi dong Nginx
exec nginx -g "daemon off;"
