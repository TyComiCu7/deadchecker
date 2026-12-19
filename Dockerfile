FROM php:8.4-apache

COPY . /var/www/html/

RUN a2enmod rewrite
EXPOSE 80
