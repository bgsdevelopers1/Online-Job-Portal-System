FROM php:8.2-apache

RUN php -r "exit(extension_loaded('curl') ? 0 : 1);" \
    && a2enmod rewrite headers

RUN sed -i 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /var/www/html/applicant/photos /var/www/html/admin/user/photos \
    && chown -R www-data:www-data /var/www/html/applicant/photos /var/www/html/admin/user/photos \
    && chmod -R 775 /var/www/html/applicant/photos /var/www/html/admin/user/photos

EXPOSE 10000

CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
