# Собираем frontend
FROM node:24 AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build

# PHP + Apache для Laravel
FROM php:8.4-apache
WORKDIR /var/www/html

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libicu-dev \
    libsqlite3-dev pkg-config libonig-dev \
    && docker-php-ext-install pdo_sqlite sqlite3 mbstring bcmath intl zip \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Код приложения и зависимости
COPY . .
RUN composer install --no-dev --optimize-autoloader

# Готовая frontend-сборка
COPY --from=frontend /app/public/build ./public/build

# Apache должен раздавать Laravel из public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" \
    /etc/apache2/sites-available/000-default.conf \
    /etc/apache2/apache2.conf

RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache
    COPY docker-entrypoint.sh /usr/local/bin/
    RUN chmod +x /usr/local/bin/docker-entrypoint.sh
    
    CMD ["docker-entrypoint.sh"]
EXPOSE 80