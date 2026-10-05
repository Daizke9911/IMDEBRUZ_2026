# IMDEBRUZ 2026 — Olympus (SIRD)

> **Sistema Integral de Rendimiento Deportivo (SIRD)** — Plataforma de gestión deportiva y administrativa para el Instituto Municipal de Deporte del Municipio Bruzual (IMDEBRUZ).

---

## 📖 Descripción

**IMDEBRUZ 2026 (Olympus)** es una aplicación web integral construida sobre **Laravel 12** y **Livewire 3**, diseñada para centralizar la gestión administrativa, deportiva, nutricional y motivacional del Instituto Municipal de Deporte del Municipio Bruzual (Venezuela).

El sistema resuelve la necesidad de:

- Digitalizar procesos manuales (planillas, expedientes, asistencias, verificaciones).
- Dar trazabilidad y auditoría a cada acción administrativa.
- Conectar la gestión web con una **aplicación móvil** para atletas y entrenadores, consumida mediante una **API REST protegida con Laravel Sanctum**.
- Ofrecer herramientas innovadoras (nutrición asistida por IA, estadísticas en tiempo real, planes físicos y nutricionales).

---

## ✨ Módulos principales

### 🧑 Gestión de Personas

- **Trabajadores:** Personal administrativo con cargos y acceso al panel web.
- **Entrenadores:** Perfil profesional (disciplina, experiencia, certificaciones, sedes asignadas).
- **Atletas:** Expediente integral (datos personales, morfología, academia, representantes legales, disciplinas, clubes y entrenadores).

### 🏟️ Actividades y Registros

- **Escuelas y Clubes:** Registro de organizaciones deportivas (tipo, naturaleza jurídica, personalidad jurídica, sede, encargado).
- **Disciplinas Deportivas:** Catálogo de deportes gestionados por el instituto.
- **Instalaciones:** Canchas, estadios y centros deportivos vinculados a comunidades.
- **Verificaciones de Clubes:** Actas de supervisión con generación de PDF oficial.
- **Ubicación Territorial:** Parroquias y comunidades del municipio.

### 📅 Agenda Deportiva

- **Agenda Anual:** Planificación anual con estados (Borrador, Publicada, Reformulación), actividades jerárquicas (fases/subactividades), control de asistencia y reportes por disciplina/entrenador.
- **Anuncios:** Comunicados institucionales con vigencia, tipo (info/advertencia/éxito) e imagen.
- **Calendario Anual:** Visualización interactiva por meses y línea de tiempo de eventos.

### 🏆 Motivación y Logros

- **Núcleo Motivacional:** Seguimiento del estado de ánimo de los atletas (reportes desde la app móvil y web).
- **Frases Motivacionales:** Catálogo categorizado de citas inspiracionales.
- **Logros Deportivos:** Registro individual/grupal/institucional con niveles (municipal, estadal, nacional, internacional), posiciones (oro, plata, bronce) y pesos estadísticos.
- **Rankings:** Clasificación automática de atletas, entrenadores y clubes por rendimiento.

### 🥗 Núcleo Nutricional

- **Planes Nutricionales:** Cálculo automático de macronutrientes (Proteína 25%, Carbohidratos 50%, Grasas 25%), periodización con cola de planes y clonación.
- **Diccionario de Alimentos:** Catálogo de grupos alimenticios y alimentos con macros reales (fuente: TCA).
- **Evaluaciones Antropométricas:** Cálculo del % de grasa corporal mediante fórmula de Yuhasz (4 pliegues cutáneos).
- **Registro de Consumos:** Seguimiento diario de la adherencia al plan.
- **ChatBot Nutricional (IA):** Asistente inteligente alimentado con **Google Gemini** que responde al atleta móvil basándose en su plan, preferencias y consumos del día.

### 💪 Planes Físicos

- Creación de programas con pruebas dinámicas, seguimiento de resultados por atleta y reportes PDF individuales.

### 📊 Estadísticas

- **Administrativas:** Trabajadores, Entrenadores, Atletas y Escuelas/Clubes.
- **Gestión Deportiva:** Agenda Anual, Logros, Núcleo Nutricional, Núcleo Motivacional y Planes Físicos.
- Gráficas interactivas con **Chart.js** (líneas, donuts, radar, polar, barras).

### 🔒 Auditoría y Seguridad

- **Registros de Acciones:** Trazabilidad completa (Laravel Auditing) de cada creación, modificación, eliminación y restauración, con IP, usuario y user agent.
- **Exportar/Importar Base de Datos:** Backups en formato **SQL** y **JSON** (con restauración mediante ordenamiento topológico de FKs).
- **Roles y Permisos:** Spatie Laravel Permission (super_administrador, administrador, entrenador, atleta).
- **Preguntas de Seguridad:** Recuperación de contraseña alternativa al correo.
- **Cambio Forzado de Contraseña:** En el primer inicio de sesión.
- **Idempotencia API:** Middleware que exige cabecera `Idempotency-Key` en peticiones POST.

### 🌐 API REST (v1) para App Móvil

Endpoints para consumo de la app móvil (atletas y entrenadores):

- **Auth:** login móvil, recuperación con preguntas de seguridad, cambio forzado de clave, seguridad (password + preguntas).
- **Personas:** perfil completo, atletas (CRUD + nómina PDF + expediente PDF + catálogos + verificación de cédula).
- **Agenda Deportiva:** agenda anual, calendario, actividades, asistencia (formulario y guardado), estadísticas del entrenador.
- **Escuelas/Clubes:** mi club, atletas vinculados, atletas disponibles para vincular, estudiantes.
- **Nutrición:** plan del atleta, registro de consumos, dashboard, reporte PDF, evaluaciones, planes pasados.
- **Plan Físico:** listado, detalle, registro de resultados, finalización, historial.
- **Motivación:** logros personales, de atletas, de clubes; rankings de compañeros y club; envío de estado de ánimo.
- **ChatBot:** mensajes al asistente nutricional con IA.
- **Anuncios:** listado de anuncios vigentes.

---

## 🛠️ Stack tecnológico

### Backend

- **PHP:** `^8.2` (configurado para `8.2.12`)
- **Framework:** Laravel `^12.0`
- **API:** Laravel Sanctum `^4.0`
- **Permisos:** Spatie Laravel Permission `^6.0`
- **Auditoría:** OwenIt Laravel Auditing `^14.0`
- **PDF:** Barryvdh Laravel DomPDF `^3.1`
- **Traducciones:** Laravel Lang Common `^6.8`

### Frontend

- **Livewire `^3.6` + Livewire Volt `^1.7`**
- **Alpine.js `^3.15`**
- **Tailwind CSS `^3.1`** + `@tailwindcss/forms`
- **Vite `^7.0`**
- **Boxicons `^2.1`**
- **Chart.js `^4.5`**
- **Quill `^2.0`** (editor de texto enriquecido)
- **Driver.js `^1.6`** (tours guiados)

### Base de Datos

- **PostgreSQL** (con extensión `unaccent` habilitada para búsquedas sin acentos).

### Infraestructura

- **Docker** (PHP-FPM 8.2 + Nginx + Alpine Linux).
- **Vite HMR** para desarrollo local.

---

## 📁 Estructura del proyecto

```
app/
├── Console/Commands/         # Comandos Artisan (notificaciones programadas)
├── Http/
│   ├── Controllers/
│   │   ├── Api/V1/          # Controladores de la API REST (app móvil)
│   │   └── Auth/            # Controladores de autenticación web
│   ├── Middleware/          # Idempotencia, cambio forzado de clave
│   ├── Requests/            # Form Requests (escuelas/clubes)
│   └── Resources/           # API Resources
├── Livewire/                # Componentes Livewire organizados por módulo
│   ├── Actividades/         # Escuelas, Disciplinas, Instalaciones, Verificaciones
│   ├── AgendaDeportiva/     # Agenda Anual y Anuncios
│   ├── Ajustes/             # Perfil, Seguridad, Configuración
│   ├── Auditoria/           # Export/Import y Registros
│   ├── Estadisticas/        # Paneles de estadísticas
│   ├── Motivacion/          # Frases, Logros, Núcleo Motivacional
│   ├── NucleoNutricional/   # Planes, Diccionario, Evaluaciones
│   ├── Personas/            # Trabajadores, Entrenadores, Atletas
│   ├── PlanFisico/          # Planes Físicos
│   └── Components/Modals/   # Modales globales reutilizables
├── Models/                  # Modelos Eloquent (con Auditoría habilitada)
├── Notifications/           # Notificaciones del sistema (SystemAlert)
├── Policies/                # Políticas de autorización
├── Providers/               # Service Providers
├── Services/                # Lógica de negocio (Services Layer)
│   ├── AgendaDeportiva/
│   ├── Auth/
│   ├── ChatBot/             # Integración con Google Gemini
│   ├── Motivacion/
│   ├── NucleoNutricional/
│   ├── Personas/
│   └── Registros/
└── View/                    # Componentes Blade de layout

database/
├── data/alimentos.csv       # Catálogo TCA de alimentos
├── factories/
├── migrations/              # Migraciones (con PostgreSQL unaccent)
└── seeders/                 # Seeders de catálogos y datos demo

resources/
├── css/app.css              # Tailwind + Quill
├── js/app.js                # Alpine, Chart.js, Quill, Driver.js
├── lang/                    # Traducciones (ES)
└── views/
    ├── components/          # Componentes Blade reutilizables
    ├── layouts/             # Layouts (app, guest)
    ├── livewire/            # Vistas de componentes Livewire
    ├── pdf/                 # Plantillas PDF institucionales
    └── vendor/mail/         # Plantillas de correo

routes/
├── api.php                  # Endpoints REST v1
├── auth.php                 # Autenticación web (Volt)
├── console.php              # Tareas programadas
└── web.php                  # Rutas protegidas por roles

docker/
├── nginx.conf
└── start.sh                 # Script de arranque (migrate + cache + php-fpm + nginx)

tests/
├── Feature/                 # Pruebas de funcionalidad (Auth, Profile)
└── Unit/                    # Pruebas unitarias
```

---

## 🚀 Preparación del entorno local

### 1. Requisitos previos

- PHP **8.2+** con extensiones: `pdo_pgsql`, `pgsql`, `gd`, `zip`, `bcmath`, `mbstring`, `xml`, `curl`.
- Composer **2.x**
- Node.js **20+** y npm
- PostgreSQL **14+**
- Git

### 2. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd imdebruz-2026
```

### 3. Instalar dependencias

```bash
composer install
npm install
```

### 4. Configurar el archivo `.env`

```bash
cp .env.example .env
php artisan key:generate
```

Edita las siguientes variables en `.env`:

```env
APP_NAME="IMDEBRUZ 2026"
APP_ENV=local
APP_URL=http://localhost:8000
APP_LOCALE=es
APP_FALLBACK_LOCALE=en

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=imdebruz
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña

# IA del ChatBot Nutricional (Google Gemini)
GEMINI_API_KEY=tu_api_key
GEMINI_MODEL=gemini-3.6-flash
```

### 5. Crear la base de datos y la extensión `unaccent`

En PostgreSQL, como superusuario:

```sql
CREATE DATABASE imdebruz;
\c imdebruz
CREATE EXTENSION IF NOT EXISTS unaccent;
```

> La migración `2026_07_08_032300_habilitar_extension_unaccent.php` intentará habilitar la extensión automáticamente.

### 6. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed
```

> Para empezar desde cero: `php artisan migrate:fresh --seed`.

### 7. Compilar assets de frontend

```bash
npm run build
```

### 8. Iniciar el servidor

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Abrir en el navegador: **http://localhost:8000**

---

## 🧪 Comandos útiles

| Comando                                          | Descripción                                       |
| ------------------------------------------------ | ------------------------------------------------- |
| `composer install`                               | Instala dependencias PHP                          |
| `npm install`                                    | Instala dependencias Node                         |
| `npm run build`                                  | Compila assets de producción                      |
| `npm run dev`                                    | Inicia Vite en modo desarrollo                    |
| `composer run dev`                               | Arranca Laravel + Queue + Pail + Vite en paralelo |
| `php artisan serve --host=0.0.0.0 --port=8000`   | Expone el servidor a la red local                 |
| `php artisan migrate --seed`                     | Migra y siembra la base de datos                  |
| `php artisan migrate:fresh --seed`               | Reinicia la BD y siembra                          |
| `php artisan test`                               | Ejecuta la suite de pruebas                       |
| `php artisan storage:link`                       | Crea el enlace simbólico de storage               |
| `php artisan app:notificar-actividades-proximas` | Notifica actividades (30d, 7d, 1d, hoy)           |
| `php artisan optimize:clear`                     | Limpia cachés                                     |

---

## 🔧 Desarrollo local

Para un flujo de desarrollo completo con recarga en caliente y colas:

```bash
composer run dev
```

Este comando arranca en paralelo:

- `php artisan serve --host=0.0.0.0 --port=8000`
- `php artisan queue:listen --tries=1 --timeout=0`
- `php artisan pail --timeout=0` (logs en vivo)
- `npm run dev` (Vite)

### 🌐 Configuración de Vite y HMR

El archivo `vite.config.js` contiene configurada la IP del host para HMR:

```js
server: {
    host: true,
    cors: true,
    hmr: {
        host: '192.168.2.5', // ← Reemplaza por tu IP local
    },
}
```

Si trabajas desde otro dispositivo en la red local, actualiza esa IP para que funcione el recargo en caliente.

---

## 🧑‍💼 Usuarios por defecto (Seeder)

Tras ejecutar `php artisan migrate --seed`, se crean los siguientes roles y usuarios de prueba (contraseña = cédula):

| Rol                 | Cédula     | Contraseña    |
| ------------------- | ---------- | ------------- |
| Super Administrador | `1234567`  | `1234567`     |
| Administrador       | `87654321` | `1234567`     |
| Entrenador          | `2345678`  | `password123` |
| Atleta              | `12345678` | `1234567`     |

> Verifica con `database/seeders/UsuarioSeeder.php` para más detalles.

---

## 🔐 Seguridad

- **Contraseñas robustas:** mínimo 8 caracteres, mayúscula + minúscula, número y símbolo. No se permite la cédula como clave.
- **Cambio forzado de contraseña** en el primer login (middleware `ForzarCambioClave`).
- **Preguntas de seguridad** para recuperación alterna.
- **Roles y permisos** con Spatie (middleware `role`, `permission`).
- **Idempotencia en API:** cabecera `Idempotency-Key` obligatoria para POST.
- **Trazabilidad:** cada acción CRUD queda registrada en `audits`.
- **Borrado lógico (SoftDeletes)** en la mayoría de modelos.

---

## 🐳 Despliegue con Docker

El proyecto incluye un `Dockerfile` multi-etapa:

```bash
docker build -t imdebruz-2026 .
docker run -p 80:80 --env-file .env imdebruz-2026
```

El script `docker/start.sh`:

1. Crea el enlace simbólico de `storage`.
2. Ejecuta migraciones en producción (`migrate --force`).
3. Genera cachés (`config:cache`, `route:cache`, `view:cache`).
4. Arranca `php-fpm` y `nginx`.

---

## 🔒 Recomendaciones para producción

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_URL=https://tu-dominio.com`
- `QUEUE_CONNECTION=database` (o `redis`)
- `CACHE_STORE=database` o `redis`
- `SESSION_DRIVER=database`
- Configurar `SANCTUM_STATEFUL_DOMAINS`
- Ejecutar `php artisan optimize` tras cada despliegue.
- Ejecutar `npm run build` antes de empaquetar.
- Programar el cron de Laravel:
    ```
    * * * * * cd /ruta && php artisan schedule:run >> /dev/null 2>&1
    ```
- Proteger endpoints sensibles con `throttle` y verificación de roles.
- Definir `GEMINI_API_KEY` segura para el ChatBot.

---

## 🧪 Pruebas

```bash
php artisan test
```

La suite incluye pruebas de Feature para:

- Autenticación (login, logout, rate limiting)
- Verificación de correo
- Restablecimiento de contraseña
- Confirmación de contraseña
- Actualización de perfil

---

## 📌 Notas finales

El proyecto **IMDEBRUZ 2026 (Olympus)** está pensado para ofrecer una solución de gestión deportiva con foco en:

- **Seguridad y trazabilidad:** auditoría completa, roles granulares y buenas prácticas de autenticación.
- **Experiencia de usuario:** interfaz responsiva con Livewire + Alpine + Tailwind, modales dinámicos, temas de color personalizables, tours guiados.
- **Escalabilidad:** arquitectura por capas (Controllers / Services / Livewire Components / Models), API REST para clientes móviles.
- **Innovación:** integración de IA (Gemini) para el asesor nutricional, cálculo automático de macronutrientes y composición corporal.

La combinación de **Laravel + Livewire + Vite + PostgreSQL** permite un desarrollo ágil, con interfaces reactivas sin necesidad de una SPA separada, manteniendo el mantenimiento y la integración a futuro con la app móvil a través de la API v1.
