#!/bin/bash

# EasyGo POS Production Setup Script
echo "Setting up EasyGo POS for production..."

# Copy production environment
cp .env.production .env

# Install dependencies (production only)
composer install --optimize-autoloader --no-dev

# Generate application key if needed
php artisan key:generate --force

# Run migrations
php artisan migrate --force

# Cache everything for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

echo "Production setup complete!"
echo "Don't forget to:"
echo "1. Update .env with your production database credentials"
echo "2. Update APP_URL with your domain"
echo "3. Configure your web server (Apache/Nginx)"
echo "4. Set up SSL certificate"


cd domains
ls -la
cd campusshoppers.com
ls -la
cd public_html
ls -la
