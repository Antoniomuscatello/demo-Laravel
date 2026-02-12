# syntax=docker/dockerfile:1

FROM composer:2 AS vendor
WORKDIR /app
COPY . ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --optimize-autoloader

FROM node:20-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY resources/ ./resources/
COPY vite.config.js tailwind.config.js postcss.config.js ./
RUN npm run build

FROM php:8.2-cli AS runtime
WORKDIR /app

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        libzip-dev \
        libonig-dev \
        libpq-dev \
        unzip \
    && docker-php-ext-install pdo pdo_mysql pdo_pgsql zip mbstring \
    && rm -rf /var/lib/apt/lists/*

COPY . ./
COPY --from=vendor /app/vendor /app/vendor
COPY --from=assets /app/public/build /app/public/build
COPY scripts/render-start.sh /usr/local/bin/render-start.sh

RUN chmod +x /usr/local/bin/render-start.sh

RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

ENV APP_ENV=production \
    APP_DEBUG=false \
    PORT=10000

EXPOSE 10000

CMD ["/usr/local/bin/render-start.sh"]
