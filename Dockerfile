FROM php:8.3-fpm 
 
RUN apt-get update && apt-get install -y git curl libpng-dev libonig-dev libxml2-dev zip unzip libzip-dev nginx 
 
RUN apt-get clean && rm -rf /var/lib/apt/lists/* 
 
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath zip 
 
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer 
 
WORKDIR /var/www/html 
 
COPY . . 
 
RUN composer install --no-interaction --optimize-autoloader --no-dev 
 
RUN chown -R www-data:www-data storage bootstrap/cache 
RUN chmod -R 775 storage bootstrap/cache 
 
EXPOSE 8000 
 
CMD ["sh", "-c", "php-fpm -D && nginx -g 'daemon off;'"]