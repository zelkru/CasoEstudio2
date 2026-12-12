FROM php:8.2-apache

RUN docker-php-ext-install mysqli \
    && printf '%s\n' '<Directory /var/www/html/CasoEstudio2>' '    AllowOverride All' '</Directory>' \
        > /etc/apache2/conf-enabled/casoestudio2.conf
