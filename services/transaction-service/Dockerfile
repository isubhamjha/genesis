FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
        git unzip libssl-dev pkg-config zip \
    && pecl install mongodb \
    && docker-php-ext-enable mongodb \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

RUN composer create-project --prefer-dist laravel/laravel:^11.0 . --no-interaction --no-scripts --no-audit \
    && composer require mongodb/laravel-mongodb:^5.0 --no-interaction --no-audit \
    && composer dump-autoload

COPY src/ /app/

COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

EXPOSE 8000
ENTRYPOINT ["/entrypoint.sh"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
