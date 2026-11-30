# ============================================================
# SIKASLIA - Dockerfile
# PHP 8.2 + Apache + PostgreSQL Extension
# ============================================================

FROM php:8.2-apache

# Install system dependencies
RUN apt-get update && apt-get install -y \
    libpq-dev \
    libicu-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    curl \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    pgsql \
    intl \
    zip \
    mbstring

# Enable Apache mod_rewrite
RUN a2enmod rewrite

# Set working directory
WORKDIR /var/www/html

# Copy semua file proyek
COPY . .

# Install Composer dependencies
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer install --no-dev --optimize-autoloader --no-interaction

# Set permissions untuk folder writable CodeIgniter
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 777 /var/www/html/writable

# Apache config: set DocumentRoot ke root proyek (index.php CI4) & port dinamis (default 7860 untuk HF Spaces)
RUN echo '<VirtualHost *:7860>\n\
    DocumentRoot /var/www/html\n\
    <Directory /var/www/html>\n\
        Options Indexes FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
    ErrorLog ${APACHE_LOG_DIR}/error.log\n\
    CustomLog ${APACHE_LOG_DIR}/access.log combined\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf \
    && sed -i 's/Listen 80/Listen 7860/g' /etc/apache2/ports.conf

EXPOSE 7860

CMD ["sh", "-c", "TARGET_PORT=${PORT:-7860}; sed -i \"s/Listen [0-9]*/Listen ${TARGET_PORT}/g\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost \\*:[0-9]*>/<VirtualHost *:${TARGET_PORT}>/g\" /etc/apache2/sites-available/000-default.conf; apache2-foreground"]
