#!/bin/bash

echo "🚀 Setting up Event Planner with Docker..."

# Copy environment file
cp .env.docker .env

# Start Docker containers
docker-compose up -d

# Wait for MySQL to be ready
echo "⏳ Waiting for database to be ready..."
sleep 10

# Install Composer dependencies
docker-compose exec app composer install

# Generate application key
docker-compose exec app php artisan key:generate

# Run migrations (if needed)
# docker-compose exec app php artisan migrate

# Create storage link
docker-compose exec app php artisan storage:link

# Set permissions
docker-compose exec app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

echo "✅ Setup complete!"
echo ""
echo "📱 Access your application:"
echo "   - Website: http://localhost:8000"
echo "   - phpMyAdmin: http://localhost:8080"
echo "   - Database Host: localhost:3307"
echo ""
echo "🔐 Database credentials:"
echo "   - Username: laravel"
echo "   - Password: laravel"
echo "   - Root Password: root"
echo ""
echo "🎉 Happy coding!"
