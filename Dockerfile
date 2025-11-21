FROM php:8.1-apache

RUN apt-get update && \
    apt-get install -y libzip-dev unzip ca-certificates && \
    docker-php-ext-install pdo_mysql && \
    a2enmod rewrite

COPY . /var/www/html
WORKDIR /var/www/html

RUN chmod +x docker-entrypoint.sh

ENTRYPOINT ["bash","docker-entrypoint.sh"]
CMD ["apache2-foreground"]
