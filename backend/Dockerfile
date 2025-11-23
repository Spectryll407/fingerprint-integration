FROM php:8.3-cli

# Set working directory
WORKDIR /var/www

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip \
    libzip-dev \
    mariadb-client \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy entrypoint script first
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

# Copy composer files first for better caching
COPY backend/composer.json backend/composer.lock* ./

# Install PHP dependencies (optional at build time, will install at runtime)
RUN composer install --no-scripts --no-autoloader --prefer-dist --no-interaction || true

# Copy application files
COPY backend/ /var/www

# Finish composer installation (optional at build time)
RUN composer dump-autoload --optimize || true

# Set proper permissions
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www/storage \
    && chmod -R 755 /var/www/bootstrap/cache

# Expose port 8000
EXPOSE 8000

# Use entrypoint script
ENTRYPOINT ["docker-entrypoint.sh"]

# Start PHP built-in server (for development)
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]

