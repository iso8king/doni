# Stage 1: build aset frontend (Vite) — tanpa perlu Node di host
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts
COPY vite.config.js ./
COPY resources ./resources
RUN npm run build

FROM php:8.4-cli-alpine

# Ekstensi PHP yang dibutuhkan Laravel (MySQL + SQLite)
RUN apk add --no-cache libpng-dev libjpeg-turbo-dev freetype-dev libzip-dev icu-dev oniguruma-dev sqlite-dev mysql-dev \
    && docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install -j$(nproc) gd zip bcmath mbstring pdo_sqlite pdo_mysql intl \
    && apk del libpng-dev libjpeg-turbo-dev freetype-dev libzip-dev icu-dev oniguruma-dev \
    && apk add --no-cache libpng libjpeg-turbo freetype libzip icu-libs oniguruma sqlite-libs mariadb-connector-c

# Composer dari image resmi
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install dependency PHP terlebih dahulu (layer ter-cache)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress

# Salin source code
COPY . .

# Ambil hasil build aset frontend dari stage Node
COPY --from=assets /app/public/build ./public/build

RUN composer dump-autoload --optimize \
    && php artisan package:discover --ansi || true \
    && chown -R www-data:www-data storage bootstrap/cache database

# Entry point: migrate + serve
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]

EXPOSE 7794
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=7794"]
