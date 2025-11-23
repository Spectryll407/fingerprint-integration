#!/bin/bash
set -e

# Skip MySQL wait - docker-compose depends_on handles this
# MySQL is ready when backend starts due to depends_on: mysql: condition: service_healthy
echo "Starting Laravel application..."

# Install dependencies if vendor doesn't exist
if [ ! -d "vendor" ]; then
    echo "Installing Composer dependencies..."
    composer install --prefer-dist --no-interaction
fi

# Generate key if not set
if [ -z "$APP_KEY" ]; then
    echo "Generating application key..."
    php artisan key:generate
fi

# Run migrations
echo "Running database migrations..."
php artisan migrate --force

echo "Starting Laravel application..."
exec "$@"

