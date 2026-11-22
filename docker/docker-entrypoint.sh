#!/bin/bash
set -e

# Sesuaikan port Apache dengan environment variable PORT dari Render (default: 80 atau 10000)
PORT_TO_USE="${PORT:-80}"
echo "Configuring Apache to listen on port: $PORT_TO_USE"
sed -i "s/Listen 80/Listen $PORT_TO_USE/g" /etc/apache2/ports.conf 2>/dev/null || true
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:$PORT_TO_USE>/g" /etc/apache2/sites-available/000-default.conf 2>/dev/null || true

# Pastikan permission folder storage dan cache dapat ditulis oleh www-data
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Jalankan migrasi database saat startup jika database telah terhubung
echo "Checking database connection & running migrations..."
php artisan migrate --force --isolated || echo "Warning: Migration failed or skipped. Continuing startup..."

# Jalankan seeder idempotent agar data meja, kategori, dan produk awal tersedia
php artisan db:seed --force || echo "Warning: Seeder skipped."

# Optimasi cache untuk environment produksi
if [ "$APP_ENV" = "production" ]; then
    echo "Caching configuration and routes for production..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

echo "Starting Apache Web Server..."
exec apache2-foreground
