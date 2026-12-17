#!/bin/sh
# Start script for Render: fresh SQLite database with demo data, then Apache on $PORT.
set -e
cd /var/www/html
PORT="${PORT:-10000}"
sed -ri "s/Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

[ -f .env ] || cp .env.example .env
[ -n "$APP_KEY" ] || php artisan key:generate --force

php artisan package:discover --ansi
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan storage:link || true
php artisan filament:assets || true
php artisan config:cache
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
