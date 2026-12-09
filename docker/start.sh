
#!/bin/sh
set -e

cd /var/www/html

# Tao cac thu muc can thiet
mkdir -p database
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

# Tao SQLite neu chua ton tai
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
fi

# Cap quyen cho Laravel
chown -R www-data:www-data storage bootstrap/cache database

# Xoa cache cau hinh cu
php artisan config:clear

# Chay migration
php artisan migrate --force

# Khoi dong PHP-FPM
php-fpm -D

# Khoi dong Nginx
exec nginx -g "daemon off;"
