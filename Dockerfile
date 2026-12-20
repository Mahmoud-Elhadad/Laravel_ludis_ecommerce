# Production image for the Ludis Laravel app (php:8.2 + Apache).
# Built by Render's Docker builder; runs migrations and the demo seeder on boot.
FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
        libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype6-dev libonig-dev \
        libicu-dev libxml2-dev libpq-dev unzip \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j"$(nproc)" pdo pdo_mysql pdo_pgsql mbstring zip gd bcmath exif intl opcache \
    && (a2dismod mpm_event || true) \
    && (a2dismod mpm_worker || true) \
    && a2enmod mpm_prefork \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-interaction --prefer-dist \
        --optimize-autoloader --no-progress

COPY . .

RUN mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache \
        storage/logs storage/app/public/images/products bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

RUN rm -f /etc/apache2/sites-enabled/000-default.conf \
    && cp docker/apache.conf /etc/apache2/sites-available/000-default.conf \
    && ln -sf /etc/apache2/sites-available/000-default.conf /etc/apache2/sites-enabled/000-default.conf

COPY docker/entrypoint.sh /usr/local/bin/entrypoint
RUN chmod +x /usr/local/bin/entrypoint

ENV APP_NAME=Ludis \
    APP_ENV=production \
    APP_DEBUG=false \
    LOG_CHANNEL=stderr \
    LOG_LEVEL=warning \
    DB_CONNECTION=pgsql \
    SESSION_DRIVER=database \
    SESSION_LIFETIME=120 \
    CACHE_STORE=database \
    QUEUE_CONNECTION=sync \
    BROADCAST_CONNECTION=log \
    FILESYSTEM_DISK=local \
    MAIL_MAILER=log

EXPOSE 8080
ENTRYPOINT ["/usr/local/bin/entrypoint"]
