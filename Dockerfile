FROM php:8.6-apache

RUN a2enmod rewrite
RUN apt-get update && apt-get install -y cron libonig-dev
RUN docker-php-ext-install pdo pdo_mysql mbstring && docker-php-ext-enable pdo pdo_mysql
RUN apt-get update && apt-get upgrade -y

CMD (cron -f -l 8 &) && apache2-foreground
