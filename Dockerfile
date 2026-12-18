# EthioDeploy builds this file because the Laravel app lives in public_html/,
# which is both the application root and the web root (cPanel-style hosting).
FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY public_html/ ./

RUN composer install --no-dev --optimize-autoloader --no-interaction --no-progress \
    && mkdir -p uploads/site \
    && chown -R www-data:www-data storage bootstrap/cache uploads

# Listen on the port EthioDeploy provides.
ENV PORT=3000
RUN sed -ri 's/^Listen 80$/Listen ${PORT}/' /etc/apache2/ports.conf \
    && sed -ri 's/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/' /etc/apache2/sites-available/000-default.conf
EXPOSE 3000

CMD ["sh", "-c", "php artisan migrate --force && php artisan config:cache && php artisan route:cache && php artisan view:cache && chown -R www-data:www-data storage bootstrap/cache && exec apache2-foreground"]
