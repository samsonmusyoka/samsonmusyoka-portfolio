FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql mbstring \
    && a2enmod rewrite headers expires deflate

WORKDIR /var/www/html
COPY . /var/www/html

RUN sed -i 's#DocumentRoot /var/www/html#DocumentRoot /var/www/html/public#' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's#<Directory /var/www/>#<Directory /var/www/html/public>#' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's#AllowOverride None#AllowOverride All#' /etc/apache2/sites-available/000-default.conf \
    && chown -R www-data:www-data storage public/assets/uploads \
    && chmod -R 0775 storage public/assets/uploads

EXPOSE 80
