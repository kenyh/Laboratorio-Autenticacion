# 🛡️ Task Auth App — Autenticación y Autorización con Laravel

Aplicación web de gestión de tareas que implementa **autenticación** (registro/login) con Laravel-ui y **autorización** (roles y permisos) con Spatie Laravel Permission.

> ⚠️ Proyecto educativo — Práctica A2-P02 Autenticación/Autorización.

## 📋 Requisitos previos

Antes de empezar, asegúrate de tener instalado:

- **PHP** 8.2 o superior → [Descargar](https://windows.php.net/download/)
- **Composer** → [Descargar](https://getcomposer.org/download/)
- **Node.js** (incluye npm) → [Descargar](https://nodejs.org/)
- **Laravel Installer** → `composer global require laravel/installer`

### Verificar instalación

```bash
php -v
composer -v
node -v
npm -v
laravel --version
```

### Extensiones PHP necesarias

Asegúrate de que estas extensiones estén habilitadas en tu `php.ini` (sin el `;` delante):

```
extension=pdo_sqlite
extension=sqlite3
extension=mbstring
extension=openssl
extension=fileinfo
extension=curl
extension=zip
```

## 🚀 Instalación y puesta en marcha

```bash
# 1. Clonar el repositorio
git clone repo.....
cd task-auth-app

# 2. Instalar dependencias de PHP
composer install

# 3. Configurar el entorno
cp .env.example .env
php artisan key:generate

# 4. Crear la base de datos SQLite
touch database/database.sqlite

# 5. Ejecutar migraciones y seeders (crea tablas + usuarios de prueba)
php artisan migrate --seed

# 6. Instalar dependencias de frontend
npm install
```

## ▶️ Levantar el proyecto

Se necesitan **dos terminales** abiertas en la carpeta del proyecto:

**Terminal 1 — Compilar frontend (Bootstrap/CSS/JS):**
```bash
npm run dev
```

**Terminal 2 — Levantar el servidor PHP:**
```bash
php artisan serve
```

Abrir en el navegador: **http://localhost:8000**

## 👥 Usuarios de prueba

| Email | Contraseña | Rol | Permisos |
|-------|-----------|-----|----------|
| admin@test.com | password | Administrador | CRUD tareas + ver usuarios |
| editor@test.com | password | Editor | CRUD tareas |
| user@test.com | password | Usuario | Solo ver tareas |

## 📂 Estructura del proyecto

```
task-auth-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── TaskController.php      # CRUD de tareas
│   │   ├── UserController.php      # Listado de usuarios (solo admin)
│   │   └── HomeController.php      # Panel de control post-login
│   └── Models/
│       ├── User.php                # Modelo usuario con trait HasRoles
│       └── Task.php                # Modelo de tareas
├── database/
│   ├── migrations/                 # Migraciones (users, tasks, permissions)
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── RoleSeeder.php          # Crea roles, permisos y usuarios de prueba
│   └── database.sqlite             # Base de datos SQLite
├── resources/views/
│   ├── layouts/app.blade.php       # Layout principal con navbar
│   ├── home.blade.php              # Panel de control
│   ├── tasks/
│   │   ├── index.blade.php         # Listado de tareas
│   │   ├── create.blade.php        # Formulario crear tarea
│   │   └── edit.blade.php          # Formulario editar tarea
│   ├── users/
│   │   └── index.blade.php         # Listado de usuarios (admin)
│   ├── errors/
│   │   └── 403.blade.php           # Página de acceso denegado
│   └── auth/                       # Vistas de login/registro (Laravel-ui)
├── routes/
│   └── web.php                     # Rutas con middleware de auth y permisos
└── README.md
```

## 🔍 Rutas disponibles

| Ruta | Método | Acceso | Descripción |
|------|--------|--------|-------------|
| `/` | GET | Público | Redirige al login |
| `/login` | GET | Público | Formulario de login |
| `/register` | GET | Público | Formulario de registro |
| `/home` | GET | Autenticado | Panel de control |
| `/tasks` | GET | Autenticado | Listado de tareas |
| `/tasks/create` | GET | Admin, Editor | Formulario crear tarea |
| `/tasks/{id}/edit` | GET | Admin, Editor | Formulario editar tarea |
| `/users` | GET | Solo Admin | Listado de usuarios |

## 🛡️ Sistema de roles y permisos

La autorización se gestiona con **Spatie Laravel Permission**:

- **Roles:** administrador, editor, usuario
- **Permisos:** ver tareas, crear tareas, editar tareas, eliminar tareas, ver usuarios
- Los permisos se verifican en las **rutas** (`middleware('can:...')`) y en las **vistas** (`@can`, `@canany`)
- Si un usuario intenta acceder a una ruta sin permiso, recibe un **error 403**

## 📚 Tecnologías utilizadas

- **Backend:** Laravel 12 (PHP 8.4)
- **Autenticación:** Laravel-ui con Bootstrap
- **Autorización:** Spatie Laravel Permission
- **Frontend:** Blade + Bootstrap 5 (compilado con Vite)
- **Base de datos:** SQLite

## 📄 Licencia

Proyecto educativo — uso libre para aprendizaje.