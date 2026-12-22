#!/bin/sh
set -eu

port="${PORT:-10000}"
: "${DB_URL:?DB_URL must be set to the Neon pooled connection string}"
: "${DB_DIRECT_URL:?DB_DIRECT_URL must be set to the Neon direct connection string}"
sed -ri "s/^Listen [0-9]+/Listen ${port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

php artisan migrate --database=pgsql_direct --force

exec apache2-foreground
