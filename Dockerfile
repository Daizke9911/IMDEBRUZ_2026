# ETAPA 1: Compilar assets de frontend con Node.js
FROM node:20-alpine AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY . .
RUN npm run build

# ETAPA 2: Servidor PHP + Nginx
FROM php:8.2-fpm-alpine

# Dependencias del sistema y extensiones PHP para PostgreSQL
RUN apk add --no-cache \
    nginx \
    libpq-dev \
    libpng-dev \
    libzip-dev \
    zip \
    unzip \
    curl \
    git \
    && docker-php-ext-install pdo pdo_pgsql pgsql gd zip bcmath

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar el código del proyecto
COPY . .

# Copiar los assets compilados por Vite desde la etapa 1
COPY --from=frontend /app/public/build ./public/build

# Instalar dependencias de producción de PHP
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Configuraciones de Nginx y script de arranque
COPY docker/nginx.conf /etc/nginx/http.d/default.conf
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

# Permisos
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

EXPOSE 80

CMD ["/usr/local/bin/start.sh"]