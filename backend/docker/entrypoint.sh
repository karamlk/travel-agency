#!/bin/sh
set -e

# Render (and similar hosts) tell the container which port to listen on.
if [ -n "$PORT" ]; then
  sed -ri "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
  sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

php artisan config:cache
php artisan route:cache

# Single-instance demo: safe to migrate on boot.
php artisan migrate --force

# Seed demo data only when explicitly asked (first deploy), since the seeders
# create fixed users and would fail on a second run.
if [ "$RUN_SEED" = "true" ]; then
  php artisan db:seed --force || true
fi

exec "$@"
