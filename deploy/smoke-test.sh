#!/bin/sh
# Smoke test of the production app image (run inside it by CI before a deploy).
# Expects DB/Redis connection and APP_* variables in the environment.
set -eu

cd /var/www/html

php artisan optimize
php artisan filament:optimize
php artisan migrate --force

# Same router as `artisan serve` (it expects public/ as the working directory).
(cd public && exec php -S 127.0.0.1:8000 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php) \
    > /tmp/smoke-server.log 2>&1 &
server=$!
trap 'kill "$server" 2>/dev/null || true' EXIT
sleep 2

failed=0
for path in /up / /de /en /cs /de/services /de/stack /de/experience /de/projects /de/contact /de/impressum /de/datenschutz \
    /admin/login /robots.txt /sitemap.xml /build/manifest.json; do
    if wget -q -O /dev/null "http://127.0.0.1:8000${path}"; then
        echo "ok    ${path}"
    else
        echo "FAIL  ${path}"
        failed=1
    fi
done

if [ "$failed" -ne 0 ]; then
    echo '--- server log ---'
    cat /tmp/smoke-server.log
    exit 1
fi
