FROM php:8.3-apache

#Install eksternal MySQLi
RUN docker-php-ext-install mysqli

#Aktifkan Apache Rewrite Module
RUN a2enmod rewrite

# DIrektori kerja aplikasi
WORKDIR /var/www/html
