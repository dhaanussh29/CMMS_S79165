FROM php:8.5-apache

# Enable Apache mods
RUN a2enmod rewrite headers

# Set Apache DocumentRoot to Laravel public directory
RUN sed -i 's![[:space:]]*DocumentRoot /var/www/html!DocumentRoot /var/www/html/public!g' /etc/apache2/sites-available/000-default.conf 2>/dev/null; \
    { echo "<Directory /var/www/html/public>"; echo "    AllowOverride All"; echo "    Require all granted"; echo "</Directory>"; } >> /etc/apache2/apache2.conf

# Set global ServerName to suppress warning
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf

# Set working directory
WORKDIR /var/www/html

# Install dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    nodejs \
    npm \
    libpq-dev \
    && docker-php-ext-configure pgsql \
    && docker-php-ext-install pdo_pgsql zip exif pcntl bcmath

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy existing application directory contents
COPY . /var/www/html

# Install PHP dependencies
RUN composer install --no-interaction --optimize-autoloader --no-dev

# Set permissions
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Expose port 80
EXPOSE 80

# Start Apache
CMD ["apache2-foreground"]