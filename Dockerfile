FROM php:8.4-apache
RUN docker-php-ext-install pdo_mysql \
    && echo 'session.cookie_secure=1' > /usr/local/etc/php/conf.d/sairan.ini
WORKDIR /var/www/html
COPY *.php portal.css ./
COPY img/ img/
COPY deploy/database.php config.local.php
COPY schema.sql /opt/sairan/schema.sql
EXPOSE 80

