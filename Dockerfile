# Node нужен для сборки Vue/Vite
FROM node:24 AS node

# PHP + Apache
FROM php:8.4-apache
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev libsqlite3-dev \
    pkg-config libonig-dev \
    && docker-php-ext-install pdo_sqlite sqlite3 mbstring bcmath intl zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Добавляем Node и npm в PHP-образ
COPY --from=node /usr/local/bin/node /usr/local/bin/node
COPY --from=node /usr/local/lib/node_modules /usr/local/lib/node_modules
RUN ln -sf /usr/local/lib/node_modules/npm/bin/npm-cli.js /usr/local/bin/npm \
    && ln -sf /usr/local/lib/node_modules/npm/bin/npx-cli.js /usr/local/bin/npx

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Код и PHP-зависимости — нужны Wayfinder для php artisan
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Теперь Wayfinder во время Vite-сборки сможет вызвать PHP
RUN npm ci && npm run build

# Apache раздаёт Laravel через public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80