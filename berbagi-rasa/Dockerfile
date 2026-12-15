# syntax=docker/dockerfile:1

# ---- Frontend build (Vite assets into public/build) ----
FROM node:22-alpine AS frontend
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

# ---- Laravel app on Apache + PHP 8.3 ----
FROM php:8.5-apache AS app

RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        libpq-dev \
        libzip-dev \
        libpng-dev \
        libjpeg62-turbo-dev \
        libfreetype6-dev \
        libonig-dev \
        libxml2-dev \
        libicu-dev \
        pkgconf \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        gd \
        intl \
        mbstring \
        pcntl \
        pdo_mysql \
        pdo_pgsql \
        zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

# Container filesystem is not writable for the runtime user outside /tmp,
# so compiled Blade views must go there instead of storage/framework/views.
ENV VIEW_COMPILED_PATH=/tmp/blade-cache

# Laravel manifests (packages.php/services.php) are written to
# bootstrap/cache on first boot; that directory is read-only at runtime,
# so redirect the manifest cache paths to writable /tmp as well.
ENV APP_PACKAGES_CACHE=/tmp/bootstrap-cache/packages.php \
    APP_SERVICES_CACHE=/tmp/bootstrap-cache/services.php

RUN mkdir -p /tmp/bootstrap-cache /tmp/blade-cache

WORKDIR /var/www/html
COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY docker/apache-vhost.conf /etc/apache2/sites-available/000-default.conf
COPY docker/php-production.ini /usr/local/etc/php/conf.d/zz-app.ini

RUN composer install --no-dev --prefer-dist --optimize-autoloader \
    && php artisan view:cache \
    && php artisan storage:link \
    && mkdir -p \
        storage/framework/cache/data \
        storage/framework/sessions \
        storage/framework/views \
        storage/logs \
        bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rw storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/vercel-entrypoint.sh

RUN chmod +x /usr/local/bin/vercel-entrypoint.sh \
    && rm -rf storage/app/public \
    && ln -s /tmp/app-public storage/app/public

ENTRYPOINT ["/usr/local/bin/vercel-entrypoint.sh"]

EXPOSE 80
