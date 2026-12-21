FROM php:8.3-apache

RUN docker-php-ext-install bcmath opcache pdo_mysql \
    && a2enmod headers rewrite

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public \
    APP_ENV=production \
    APP_DEBUG=false \
    DB_CONNECTION=mysql \
    LOG_CHANNEL=stderr \
    SESSION_DRIVER=database \
    CACHE_STORE=database \
    QUEUE_CONNECTION=database \
    LARAVEL_STORAGE_PATH=/tmp/laravel-storage \
    PORT=80

RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf /etc/apache2/apache2.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && sed -ri \
        -e 's#export APACHE_RUN_DIR=.*#export APACHE_RUN_DIR=/tmp/apache2#' \
        -e 's#export APACHE_PID_FILE=.*#export APACHE_PID_FILE=/tmp/apache2/apache2.pid#' \
        -e 's#export APACHE_LOCK_DIR=.*#export APACHE_LOCK_DIR=/tmp/apache2/lock#' \
        -e 's#export APACHE_LOG_DIR=.*#export APACHE_LOG_DIR=/tmp/apache2/logs#' \
        /etc/apache2/envvars

WORKDIR /var/www/html

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --optimize-autoloader

COPY . .
COPY docker/entrypoint.sh /usr/local/bin/laravel-entrypoint

RUN composer dump-autoload --no-dev --optimize \
    && mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs \
    && chown -R www-data:www-data bootstrap/cache storage \
    && chmod +x /usr/local/bin/laravel-entrypoint

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/laravel-entrypoint"]
CMD ["apache2-foreground"]
