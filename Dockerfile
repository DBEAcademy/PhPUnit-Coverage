FROM php:8.3-cli

# System-Tools + zip-Extension (Composer braucht unzip/git/zip zum Entpacken)
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

# Xdebug installieren
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

# Composer installieren
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Xdebug konfigurieren
RUN echo "xdebug.mode=coverage" > /usr/local/etc/php/conf.d/xdebug.ini