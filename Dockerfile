FROM php:8.2-apache

# Set working directory
WORKDIR /var/www/html

# Copy all files
COPY . .

# Enable rewrite
RUN a2enmod rewrite

# Fix permissions
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80