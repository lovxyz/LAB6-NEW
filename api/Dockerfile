ARG PHP_VERSION=8.3

FROM php:${PHP_VERSION}-apache

RUN docker-php-ext-install pdo pdo_mysql \
    && a2enmod rewrite

RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

COPY api/ /var/www/html/

RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot ${APACHE_DOCUMENT_ROOT}|g' /etc/apache2/sites-available/000-default.conf \
    && sed -i 's|<Directory /var/www/html>|<Directory ${APACHE_DOCUMENT_ROOT}>|g' /etc/apache2/apache2.conf

COPY api/start.sh /usr/local/bin/lab6-start
RUN chmod +x /usr/local/bin/lab6-start

EXPOSE 80

CMD ["lab6-start"]