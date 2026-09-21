#!/bin/sh
set -e

# Enlace simbólico de storage (fotos de perfil y logos)
php artisan storage:link --force || true

# Ejecución automática de migraciones en Supabase
php artisan migrate --force

# Caché de producción
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Iniciar PHP-FPM en segundo plano y Nginx en primer plano
php-fpm -D
nginx -g "daemon off;"