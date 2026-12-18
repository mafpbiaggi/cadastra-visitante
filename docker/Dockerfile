FROM php:8.5.14-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf \
    && docker-php-ext-install pdo pdo_mysql

COPY --from=composer:2.9 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html/
USER www-data

COPY --chown=www-data --chmod=755 ./public ./public
COPY --chown=www-data --chmod=755 ./src ./src
COPY --chown=www-data --chmod=755 ./resources ./resources
COPY --chown=www-data --chmod=755 ./composer.json .
COPY --chown=www-data --chmod=755 ./composer.lock .

RUN find -type f -exec chmod 664 '{}' \; \
    && composer install

EXPOSE 80
