# Use the official PHP image with Apache
FROM php:8.2-apache

# (Optional) Enable Apache modules
RUN mkdir -p /usr/src/php/ext/redis
RUN curl -fsSL https://pecl.php.net/get/redis --ipv4 | tar xvz -C "/usr/src/php/ext/redis" --strip 1
RUN docker-php-ext-install redis && docker-php-ext-enable redis
RUN a2enmod rewrite && service apache2 restart

# Copy your PHP files into the Apache document root
COPY . /var/www/html/
# Mounted here inside compose file

# Expose port 80
EXPOSE 80
