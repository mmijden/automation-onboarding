# syntax=docker/dockerfile:1.6

ARG PHP_IMAGE=ghcr.io/serversideup/php:8.4-fpm-nginx

FROM composer:2.8 AS vendor
WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --no-progress --no-interaction

COPY . .
RUN composer install --no-dev --prefer-dist --optimize-autoloader --no-progress --no-interaction \
    && php artisan package:discover --ansi || true

FROM node:22-alpine AS frontend
WORKDIR /var/www/html

COPY package*.json vite.config.js ./
RUN if [ -f package-lock.json ]; then npm ci --legacy-peer-deps; else npm install --legacy-peer-deps; fi

COPY resources ./resources
COPY public ./public
RUN npm run build

FROM ${PHP_IMAGE} AS app

ENV WEB_DOCUMENT_ROOT=/var/www/html/public \
    WEB_DOCUMENT_INDEX=index.php \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr

WORKDIR /var/www/html

COPY --chown=www-data:www-data --from=vendor /var/www/html /var/www/html
COPY --chown=www-data:www-data --from=frontend /var/www/html/public/build /var/www/html/public/build

USER www-data

RUN mkdir -p storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache

RUN apk add --no-cache libxslt libxml2   

EXPOSE 80

CMD ["supervisord"]
