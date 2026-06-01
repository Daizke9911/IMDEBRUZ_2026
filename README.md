# IMDEBRUZ 2026

> Sistema de Gestión Deportiva y Administrativa

## 📖 Descripción

IMDEBRUZ 2026 es una plataforma integral para gestionar recursos deportivos, personal y entidades atléticas. Está diseñada con una arquitectura robusta y escalable que centraliza la administración de:

- Trabajadores
- Entrenadores
- Atletas
- Escuelas y clubes
- Instalaciones deportivas
- Disciplinas deportivas

Además, el proyecto expone una API segura para el consumo desde la aplicación móvil nativa.

## ✨ Características principales

- **Gestión completa de personal y entidades**
  - Módulos Master-Detail para registros interactivos.
- **Control geográfico y de instalaciones**
  - Modelo relacional normalizado para parroquias, comunidades e instalaciones.
- **Seguridad y acceso**
  - Preguntas de seguridad personalizadas.
  - Validación de contraseñas en tiempo real con mayúsculas, números, símbolos y mínimo 8 caracteres.
  - Límites de petición (`throttle`) y rutas firmadas para proteger formularios.
- **UX dinámica**
  - Interfaz reactiva sin recargas usando Livewire v3 y Alpine.js.
  - Temas de colores personalizables guardados por usuario.
- **Prevención de errores**
  - Soft deletes en PostgreSQL con notificaciones tipo Toast y posibilidad de deshacer eliminaciones.
- **API móvil segura**
  - Endpoints protegidos por Laravel Sanctum para la app de Expo (React Native).

## 🛠️ Stack tecnológico

- **Backend:** Laravel v11+
- **PHP:** 8.2.12
- **Frontend:** Livewire 3, Alpine.js, Tailwind CSS
- **Base de datos:** PostgreSQL
- **Roles y permisos:** Spatie Laravel Permission
- **App móvil:** React Native (Expo)

## 🚀 Guía de instalación (entorno local)

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/imdebruz_web_2026.git
cd imdebruz_web_2026
```

### 2. Instalar dependencias del backend

```bash
composer install
```

### 3. Instalar dependencias del frontend

```bash
npm install
npm run build
```

### 4. Configurar el entorno

- Copia `.env.example` a `.env`
- Ajusta tus credenciales de PostgreSQL
- Genera la clave de la app:

```bash
php artisan key:generate
```

### 5. Migraciones y seeders

```bash
php artisan migrate:fresh --seed
```

### 6. Levantar el servidor local

```bash
php artisan serve
```

Si necesitas exponer el servidor en la red local para la app móvil:

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

## 🔒 Seguridad en producción

- Establece `APP_DEBUG=false` en `.env`
- Asegura `APP_ENV=production` para forzar HTTPS en los recursos
- Las rutas sensibles y acciones críticas usan autenticación de un solo uso y limitadores de frecuencia

## 📌 Notas

Este proyecto está pensado para ser una solución completa de gestión deportiva y administrativa, con especial énfasis en experiencia de usuario y seguridad.
