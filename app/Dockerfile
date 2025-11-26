FROM php:8.2-cli

RUN apt-get update && apt-get install -y     git     unzip     libzip-dev     libonig-dev     libxml2-dev     && docker-php-ext-install pdo_mysql zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html


RUN composer create-project laravel/laravel .

COPY src/ /var/www/html/

RUN php artisan key:generate || true

CMD php artisan serve --host=0.0.0.0 --port=8000
