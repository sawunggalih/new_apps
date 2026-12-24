FROM php:8.5-fpm-alpine

ARG WWW_DATA_UID=1000

RUN apk add --no-cache icu-libs libzip libwebp freetype libpng libjpeg-turbo su-exec \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev libzip-dev libwebp-dev freetype-dev libpng-dev libjpeg-turbo-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j2 bcmath gd intl pdo_mysql zip \
    && apk del .build-deps \
    && deluser www-data \
    && addgroup -S www-data \
    && adduser -D -S -u "${WWW_DATA_UID}" -G www-data www-data

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .

RUN composer install --no-dev --no-interaction --no-progress --optimize-autoloader \
    && chown -R www-data:www-data storage bootstrap/cache vendor

COPY docker/entrypoint.sh /usr/local/bin/laravel-entrypoint
RUN chmod +x /usr/local/bin/laravel-entrypoint

ENTRYPOINT ["laravel-entrypoint"]
CMD ["php-fpm", "-F"]
