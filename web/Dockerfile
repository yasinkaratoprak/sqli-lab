FROM php:8.2-apache
RUN docker-php-ext-install mysqli \
 && printf "display_errors=Off\nlog_errors=On\n" > /usr/local/etc/php/conf.d/lab.ini
COPY web/html/ /var/www/html/
COPY web/inc/  /var/www/inc/
COPY db/10-seed.sql /var/www/seed.sql
