# 🛰️ Observatorio PUCE

## 🛠️ Organización del proyecto
Este repositorio está organizado de la siguiente forma:

- `app/Models/` – Modelos que representan las tablas ya creadas en PostgreSQL.

- `routes/web.php` – Rutas para la web.

- `resources/views/` – Vistas (plantillas Blade).

- `.env.example` – Archivo base para configuración de entorno.

## ✅ Requisitos del sistema

Antes de clonar este proyecto, asegúrate de tener instaladas las siguientes herramientas:

- PHP >= 8.2
- Composer
- PostgreSQL
- Git
---

## 🧰 Instalación de PHP y Composer

### 🔧 Paso 1: Instalar PHP

#### En Windows:

1. Descarga e instala [XAMPP](https://www.apachefriends.org/index.html) (incluye PHP listo para usar).
2. Luego, agrega PHP al PATH:
   - Ve a `C:\xampp\php`
   - Copia esa ruta y agrégala a las **variables de entorno del sistema** en `PATH`.

### 🔧 Paso 2: Instalar Composer

#### En Windows:

1. Descarga e instala [Composer](https://getcomposer.org/Composer-Setup.exe)

Para verificar en (CMD O BASH o PoweShell)
```
php -v
composer -version
```

## ⚙️ Configuración del entorno local

### 1. Clona el repositorio

```
git clone https://github.com/tu-usuario/OBSERVATORIO-PUCE.git
cd OBSERVATORIO-PUCE
```
cambia a la rama develop
```
git checkout develop
```
***IMPORTANTE***: todas las ramas de funcionalidades deberan crearse a partir de la rama "develop"
### 2. Instala dependencias
```
composer install
```
### 3. Crea tu archivo .env
```
cp .env.example .env
```
Actualiza tus datos de BD
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=OBSERVATORIO_PUCE   //nombre que debes ponerle a la base de datos//
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```
### 4. Genera tu clave de aplicacion
```
php artisan key:generate
```
La clave generada la tendras que pegar dentro de ".env"
```
APP_NAME=Laravel
APP_ENV=local
APP_KEY=AQUI VA TU CLAVE GENERADA
APP_DEBUG=true
APP_TIMEZONE=UTC
APP_URL=http://localhost
```
### 5. Migraciones de la base de datos
Para hacer cambios y crear nuevamente las migraciones, usa:
```
php artisan migrate:fresh
```
Para realizar las migraciones
```
php artisan migrate
```
### 6. Ejecuta el servidor
```
php artisan serve
```
ingresa al  link que te muestra ==> http://127.0.0.1:8000

# 🛰️ Observatorio PUCE

## 🛠️ Organización del proyecto
Este repositorio está organizado de la siguiente forma:

- `app/Models/` – Modelos que representan las tablas ya creadas en PostgreSQL.

- `routes/web.php` – Rutas para la web.

- `resources/views/` – Vistas (plantillas Blade).

- `.env.example` – Archivo base para configuración de entorno.

## ✅ Requisitos del sistema

Antes de clonar este proyecto, asegúrate de tener instaladas las siguientes herramientas:

- PHP >= 8.2
- Composer
- PostgreSQL
- Git
---

## 🧰 Instalación de PHP y Composer

### 🔧 Paso 1: Instalar PHP

#### En Windows:

1. Descarga e instala [XAMPP](https://www.apachefriends.org/index.html) (incluye PHP listo para usar).
2. Luego, agrega PHP al PATH:
   - Ve a `C:\xampp\php`
   - Copia esa ruta y agrégala a las **variables de entorno del sistema** en `PATH`.

### 🔧 Paso 2: Instalar Composer

#### En Windows:

1. Descarga e instala [Composer](https://getcomposer.org/Composer-Setup.exe)

Para verificar en (CMD O BASH o PoweShell)
```
php -v
composer -version
```

## ⚙️ Configuración del entorno local

### 1. Clona el repositorio

```
git clone https://github.com/tu-usuario/OBSERVATORIO-PUCE.git
cd OBSERVATORIO-PUCE
```
cambia a la rama develop
```
git checkout develop
```
***IMPORTANTE***: todas las ramas de funcionalidades deberan crearse a partir de la rama "develop"
### 2. Instala dependencias
```
composer install
```
### 3. Crea tu archivo .env
```
cp .env.example .env
```
Actualiza tus datos de BD
```
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=OBSERVATORIO_PUCE   //nombre que debes ponerle a la base de datos//
DB_USERNAME=postgres
DB_PASSWORD=tu_contraseña
```
### 4. Genera tu clave de aplicacion
```
php artisan key:generate
```
### 5. Migraciones de la base de datos
Para hacer cambios y crear nuevamente las migraciones, usa:
```
php artisan migrate:fresh
```
Para realizar las migraciones
```
php artisan migrate
```
### 6. Ejecuta el servidor
```
php artisan serve
```
ingresa al  link que te muestra ==> http://127.0.0.1:8000
