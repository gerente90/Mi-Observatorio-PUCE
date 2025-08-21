# Base PHP con Apache
FROM php:8.2-apache

# Instalar extensiones para Laravel y PostgreSQL
RUN apt-get update && apt-get install -y \
    libpq-dev \
    unzip \
    git \
    && docker-php-ext-install pdo pdo_pgsql

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar tu proyecto al contenedor
COPY . /var/www/html

# Permisos para Laravel
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Instalar dependencias de Laravel
RUN composer install --no-dev --optimize-autoloader

# Cache de Laravel
RUN php artisan config:cache && php artisan route:cache && php artisan view:cache

# Exponer puerto 80
EXPOSE 80

# Comando para levantar Apache
CMD ["apache2-foreground"]
