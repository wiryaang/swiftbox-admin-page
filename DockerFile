
FROM php:8.4-apache

# Install the PHP extensions required by SwiftBox
RUN docker-php-ext-install mysqli pdo_mysql

# Enable Apache URL rewriting
RUN a2enmod rewrite

# Copy the application into Apache's web directory
COPY . /var/www/html/

# Set application directory permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
