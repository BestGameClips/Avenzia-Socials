FROM composer:2 AS composer
FROM php:8.4-cli-bookworm

RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install -j"$(nproc)" pdo_mysql
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY dev-entrypoint.sh /usr/local/bin/avenzia-dev
RUN chmod +x /usr/local/bin/avenzia-dev

WORKDIR /app
EXPOSE 3000
ENTRYPOINT ["/usr/local/bin/avenzia-dev"]
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=3000", "--no-reload"]
