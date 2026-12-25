#!/bin/sh
set -eu

mkdir -p \
    /tmp/apache2/lock \
    /tmp/apache2/logs \
    "$LARAVEL_STORAGE_PATH/app/public" \
    "$LARAVEL_STORAGE_PATH/framework/cache/data" \
    "$LARAVEL_STORAGE_PATH/framework/sessions" \
    "$LARAVEL_STORAGE_PATH/framework/views" \
    "$LARAVEL_STORAGE_PATH/logs"

ln -sf /dev/stdout /tmp/apache2/logs/access.log
ln -sf /dev/stderr /tmp/apache2/logs/error.log

chown -R www-data:www-data "$LARAVEL_STORAGE_PATH"

php artisan migrate --force

exec "$@"
