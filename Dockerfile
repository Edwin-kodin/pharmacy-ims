# syntax=docker/dockerfile:1.7
# Laravel on Alpine: PHP-FPM + Composer + common extensions
# Final image exposes php-fpm on :9000 (pair with Nginx)

######## Optional: frontend build (Vite) ########
FROM node:20-alpine AS assets
WORKDIR /app
# Install deps only if a lockfile exists
COPY package.json package-lock.json* yarn.lock* pnpm-lock.yaml* ./
RUN if [ -f package-lock.json ]; then npm ci; \
    elif [ -f yarn.lock ]; then corepack enable && yarn install --frozen-lockfile; \
    elif [ -f pnpm-lock.yaml ]; then corepack enable && pnpm i --frozen-lockfile; \
    else echo "No JS lockfile found; skipping install"; fi
# Copy only what Vite needs
COPY resources/ resources/
COPY vite.config.* ./
RUN [ -f package.json ] && npm run build || echo "No frontend build; skipping"

######## Composer vendor build ########
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
# Install PHP dependencies (no dev, no scripts for safety during build)
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --prefer-dist --no-progress --no-interaction --no-scripts --optimize-autoloader

######## Runtime: PHP-FPM on Alpine ########
FROM php:8.3-fpm-alpine AS app

# System & build deps
RUN apk add --no-cache \
    git curl bash tzdata icu-dev oniguruma-dev libzip-dev zlib-dev \
    libpng-dev libjpeg-turbo-dev freetype-dev libxml2-dev ${PHPIZE_DEPS}

# PHP extensions commonly required by Laravel
# - gd (with jpeg, freetype)
# - intl, pdo_mysql, mbstring, exif, pcntl, bcmath, zip, opcache
# - redis via PECL
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql mbstring exif pcntl bcmath zip gd intl opcache \
    && pecl install redis \
    && docker-php-ext-enable redis

# PHP runtime tweaks (feel free to adjust)
RUN printf '%s\n' \
    'opcache.enable=1' \
    'opcache.enable_cli=0' \
    'opcache.jit=1255' \
    'opcache.jit_buffer_size=128M' \
    'memory_limit=512M' \
    'post_max_size=32M' \
    'upload_max_filesize=32M' \
    > /usr/local/etc/php/conf.d/zz-laravel.ini

# Bring in Composer binary
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Leverage layer caching: vendors first
COPY composer.json composer.lock ./
COPY --from=vendor /app/vendor ./vendor

# Then copy the rest of the app
COPY . .

# Frontend build artifacts (if produced)
COPY --from=assets /app/public/build ./public/build

# Permissions for runtime
RUN mkdir -p storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R ug+rwX storage bootstrap/cache || true

# Optional: cache config/routes/views *only if .env exists at build time*
ARG APP_ENV=production
ENV APP_ENV=${APP_ENV} APP_DEBUG=false
RUN if [ -f .env ]; then \
    php artisan config:cache && \
    php artisan route:cache  && \
    php artisan view:cache   || true ; \
    else echo "Skipping artisan caches (no .env during build)"; fi

EXPOSE 9000
CMD ["php-fpm"]
