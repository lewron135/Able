#!/bin/bash
# Dipakai Railway (Railpack) saat aplikasi dinyalakan. Menggantikan skrip bawaannya,
# ditambah satu langkah: mengisi data awal saat database masih kosong.
# Semua langkah ada di sini (bukan di pre-deploy) karena volume baru terpasang saat start.
set -e

php artisan migrate --force
php artisan able:siapkan
php artisan storage:link
php artisan optimize:clear
php artisan optimize

echo "Starting Laravel server ..."
exec docker-php-entrypoint --config /Caddyfile --adapter caddyfile 2>&1
