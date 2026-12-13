# syntax=docker/dockerfile:1

# Production web server: Caddy terminates TLS (Let's Encrypt), serves public/ and passes PHP to php-fpm.
#
# Needs the production app image as the named build context "app", e.g.
#   docker build --build-context app=docker-image://registry/…/app:TAG -f docker/caddy/Dockerfile .
# (compose.prod.yaml passes it with `additional_contexts: app: service:app`).

FROM caddy:2.10-alpine

# Built assets, Filament assets and images from the app image (same path as in the app container,
# php_fastcgi sends SCRIPT_FILENAME as /var/www/html/public/index.php).
COPY --from=app /var/www/html/public /var/www/html/public

# Uploads (public disk) are mounted at runtime from the server's storage directory.
RUN ln -sfn /var/www/html/storage/app/public /var/www/html/public/storage

COPY docker/caddy/Caddyfile /etc/caddy/Caddyfile
