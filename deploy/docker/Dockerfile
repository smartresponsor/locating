FROM php:8.4-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends git libcurl4-openssl-dev libonig-dev libxml2-dev libzip-dev unzip \
    && for extension in curl mbstring dom xml xmlwriter zip; do \
         php -r "exit(extension_loaded('$extension') ? 0 : 1);" || docker-php-ext-install "$extension" || exit 1; \
       done \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY php.ini /usr/local/etc/php/conf.d/locating.ini
WORKDIR /workspace/Locating
EXPOSE 8000
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public", "public/index.php"]
