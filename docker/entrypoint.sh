#!/bin/sh
set -e

# Создаём файл БД если его нет
if [ ! -f /var/www/html/database/database.sqlite ]; then
    touch /var/www/html/database/database.sqlite
fi

chown www-data:www-data /var/www/html/database/database.sqlite

# Применяем миграции
php artisan migrate --force

# Кешируем конфиг для продакшна
php artisan config:cache
php artisan route:cache

exec php-fpm