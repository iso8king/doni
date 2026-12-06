#!/bin/sh
set -e

cd /var/www/html

# Buat file sqlite jika belum ada
touch database/database.sqlite

# Jalankan migrasi otomatis
php artisan migrate --force --graceful

# Seed data awal (aman dijalankan ulang)
php artisan db:seed --force || true

# Link storage
php artisan storage:link || true

# Cache config/route (abaikan error saat dev)
php artisan config:cache || true
php artisan route:cache || true

exec "$@"
