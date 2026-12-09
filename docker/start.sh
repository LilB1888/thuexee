
#!/bin/sh
set -e

cd /var/www/html

mkdir -p database
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

chown -R www-data:www-data storage bootstrap/cache database

php artisan config:clear
php artisan migrate --force

php-fpm -D

exec nginx -g "daemon off;"
