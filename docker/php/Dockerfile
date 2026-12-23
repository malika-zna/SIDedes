FROM php:8.4-fpm-alpine

RUN apk add --no-cache icu-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo_mysql intl zip mbstring opcache

WORKDIR /var/www/html