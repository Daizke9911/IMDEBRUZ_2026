# IMDEBRUZ 2026

> Plataforma de gestión deportiva y administrativa para organizaciones, clubes y programas atléticos.

## 📖 Descripción

IMDEBRUZ 2026 es una aplicación web de administración construida sobre Laravel 12 y Livewire 3. Su objetivo es gestionar de forma centralizada:

- Trabajadores, entrenadores y atletas
- Escuelas y clubes deportivos
- Instalaciones e inspecciones
- Disciplinas deportivas y actividades
- Planes físicos y núcleo nutricional
- Agenda deportiva, anuncios y calendarios
- Motivación, logros y estadísticas
- Auditoría de acciones y exportación/importación de datos

La aplicación también ofrece un backend preparado para integrarse con apps móviles mediante API protegidas con Laravel Sanctum.

## ✨ Módulos principales

- Gestión de personas: trabajadores, entrenadores, atletas
- Actividades: escuelas/clubes, disciplinas, instalaciones, verificaciones
- Agenda deportiva: anuncios, agenda anual y calendario
- Motivación: frases, logros, rankings y estadísticas
- Nutrición: núcleo nutricional y diccionario de alimentos
- Planes físicos y seguimiento
- Auditoría: registros de acciones, exportar/importar base de datos
- Seguridad: roles, permisos y rutas protegidas para administradores

## 🛠️ Stack tecnológico

- **PHP:** 8.2.12
- **Backend:** Laravel 12
- **Frontend:** Livewire 3, Alpine.js, Tailwind CSS 3, Vite 7
- **Base de datos:** PostgreSQL
- **API y autenticación:** Laravel Sanctum
- **Roles y permisos:** Spatie Laravel Permission
- **Componentes adicionales:** DomPDF, Laravel Auditing, Livewire Volt
- **Frontend libraries:** Boxicons, Chart.js, Quill, Driver.js

## 📁 Estructura relevante

- `app/` – lógica de aplicación, Livewire y servicios
- `routes/web.php` – rutas protegidas por `auth` y roles
- `resources/js/app.js` – Alpine.js, Chart.js, Quill y Driver.js
- `resources/css/app.css` – Tailwind + estilos de editor Quill
- `vite.config.js` – configuración de Vite y HMR
- `.env.example` – parámetros iniciales de entorno

## 🚀 Preparación del entorno local

1. Instala dependencias de PHP:

```bash
composer install
```

2. Instala dependencias de Node:

```bash
npm install
```

3. Copia el archivo de entorno:

```bash
cp .env.example .env
```

4. Actualiza la configuración en `.env`:

- `DB_CONNECTION=pgsql`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

5. Genera la clave de aplicación:

```bash
php artisan key:generate
```

6. Ejecuta migraciones y seeders:

```bash
php artisan migrate --seed
```

> Si quieres comenzar con una base limpia puedes usar `php artisan migrate:fresh --seed`.

## 🧪 Comandos útiles

- `composer install` – instala las dependencias PHP
- `npm install` – instala dependencias Node
- `npm run build` – genera los assets de producción
- `npm run dev` – ejecuta Vite en modo desarrollo
- `composer run dev` – inicia servidor Laravel, cola, logs y Vite en paralelo
- `php artisan serve --host=0.0.0.0 --port=8000` – expone el servidor para red local
- `php artisan test` – ejecuta pruebas

## 🔧 Desarrollo local

Para un flujo de desarrollo completo, usa:

```bash
composer run dev
```

Este comando arranca:

- `php artisan serve --host=0.0.0.0 --port=8000`
- `php artisan queue:listen --tries=1 --timeout=0`
- `php artisan pail --timeout=0`
- `npm run dev`

## 🌐 Configuración de Vite y HMR

El archivo `vite.config.js` contiene una host HMR configurada en:

```js
host: "192.168.2.5";
```

Si trabajas desde otra máquina o dispositivo en la red local, reemplaza esa IP por tu IP local para que el recargo en caliente funcione correctamente.

## 🔒 Recomendaciones para producción

- `APP_DEBUG=false`
- `APP_ENV=production`
- Usa `QUEUE_CONNECTION=database` y cache/session basados en base de datos según `.env.example`
- Protege los endpoints sensibles con roles y `throttle`
- Publica assets y compila en producción con `npm run build`

## 📌 Notas finales

Este proyecto está pensado para ofrecer una solución de gestión deportiva con foco en seguridad, experiencia de usuario y trazabilidad administrativa. La arquitectura combina Laravel, Livewire y Vite para interfaces reactivas y mantenimiento escalable.
