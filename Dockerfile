FROM php:8.2-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql && a2enmod rewrite

COPY . /var/www/html/
RUN chown -R www-data:www-data /var/www/html

# Support Render's dynamic PORT (defaults to 8080)
ENV APACHE_DOCUMENT_ROOT=/var/www/html
CMD sh -c "sed -i \"s/80/\${PORT:-8080}/g\" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"