FROM php:8.4-fpm-alpine

RUN apk add --no-cache \
    bash git curl unzip libpng-dev libjpeg-turbo-dev freetype-dev \
    libzip-dev postgresql-dev oniguruma-dev

RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring zip exif pcntl gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

RUN chown -R www-data:www-data /var/www
