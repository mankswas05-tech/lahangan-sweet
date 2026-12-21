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

chown -R www-data:www-data "$LARAVEL_STORAGE_PATH"

exec "$@"
