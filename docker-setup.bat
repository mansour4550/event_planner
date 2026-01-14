@echo off
echo Setting up Event Planner with Docker...

REM Copy environment file
copy .env.docker .env

REM Start Docker containers
docker-compose up -d

REM Wait for MySQL
echo Waiting for database to be ready...
timeout /t 10

REM Install Composer dependencies
docker-compose exec app composer install

REM Generate application key
docker-compose exec app php artisan key:generate

REM Create storage link
docker-compose exec app php artisan storage:link

REM Set permissions
docker-compose exec app chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

echo Setup complete!
echo.
echo Access your application:
echo   - Website: http://localhost:8000
echo   - phpMyAdmin: http://localhost:8080
echo.
pause
