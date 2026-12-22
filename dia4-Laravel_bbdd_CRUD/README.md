# Gestión de clientes

Aplicación web desarrollada con Laravel 13 para gestionar clientes. Incluye registro e inicio de sesión, y un CRUD de clientes protegido para usuarios autenticados. El listado permite buscar por nombre o empresa.

## Requisitos

- PHP 8.3 o superior y Composer.
- Node.js y npm.

## Instalación

Desde la raíz del repositorio, entra en el proyecto:

```powershell
cd dia4-Laravel_bbdd_CRUD
```

Instala las dependencias PHP y JavaScript:

```powershell
composer install
npm install
```

Crea la configuración local, genera la clave de la aplicación y ejecuta las migraciones:

```powershell
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate
```

La configuración predeterminada utiliza SQLite en `database/database.sqlite`. Si el archivo de entorno `.env` ya existe, conserva ese archivo y ejecuta los comandos de clave y migración sin volver a copiarlo.

Compila los recursos de Bootstrap:

```powershell
npm run build
```

## Ejecución

Inicia el servidor de desarrollo:

```powershell
php artisan serve
```

Abre la URL indicada por Artisan (normalmente `http://127.0.0.1:8000`). También puedes ejecutar `npm run dev` en otra terminal mientras desarrollas para recompilar los recursos al modificarlos.

Regístrate desde **Registrarse** para crear una cuenta. El listado y las operaciones de clientes solo están disponibles después de iniciar sesión.

## Pruebas

```powershell
php artisan test
```
