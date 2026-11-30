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
# Render generates an opaque random secret; Laravel needs a 32-byte key.
if [[ -n "${RENDER_EXTERNAL_URL:-}" ]]; then
    export APP_URL="${APP_URL:-$RENDER_EXTERNAL_URL}"
    if [[ "$APP_KEY" != base64:* ]]; then
        export APP_KEY="$(php -r 'echo "base64:".base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
    fi
fi
php artisan migrate --force

# Jalankan seeder idempotent agar data meja, kategori, dan produk awal tersedia
php artisan db:seed --force
php artisan storage:link

# Optimasi cache untuk environment produksi
if [ "$APP_ENV" = "production" ]; then
    echo "Caching configuration and routes for production..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

echo "Starting Apache Web Server..."
exec apache2-foreground
