# Estructura del proyecto

## Vision general

El repositorio parte del starter de CodeIgniter 4 y agrega una capa de negocio orientada a emision y consulta de polizas. La mayor parte de la personalizacion vive en `app/`, mientras que `public/` expone el front controller y archivos estaticos.

## Arbol principal

```text
.
|-- app/
|   |-- Config/
|   |-- Controllers/
|   |-- Database/
|   |-- Filters/
|   |-- Helpers/
|   |-- Language/
|   |-- Libraries/
|   |-- Models/
|   |-- ThirdParty/
|   `-- Views/
|-- docs/
|-- public/
|   |-- css/
|   |-- js/
|   `-- *.pdf, iconos e imagenes
|-- tests/
|   |-- _support/
|   |-- database/
|   |-- session/
|   `-- unit/
|-- writable/
|-- composer.json
|-- docker-compose.yml
|-- phpunit.xml.dist
|-- preload.php
|-- README.md
`-- spark
```

## Directorios principales

### `app/`

Contiene la logica de aplicacion.

- `Config/`: configuracion de CodeIgniter y definicion de rutas.
- `Controllers/`: puntos de entrada HTTP de la aplicacion.
- `Database/Migrations/`: definicion versionada del esquema de base de datos.
- `Database/Seeds/`: carga inicial de datos.
- `Filters/`: middleware de acceso, por ejemplo el guard de autenticacion.
- `Models/`: acceso a tablas `polizas` y `users`.
- `Views/`: plantillas HTML/PHP de login, validacion y pantalla principal.

### `public/`

Es la raiz publica de la aplicacion web.

- `index.php`: front controller de CodeIgniter.
- `css/` y `js/`: recursos de interfaz, con MDB como libreria visual.
- PDFs base e imagenes: insumos estaticos usados por la aplicacion para formularios, iconos y documentos.

### `tests/`

Estructura de pruebas heredada del starter.

- `unit/`: pruebas unitarias generales.
- `database/`: pruebas que requieren base de datos.
- `session/`: pruebas relacionadas con sesion.
- `_support/`: utilidades de soporte para tests.

### `writable/`

Directorio de escritura en runtime.

- `cache/`, `logs/`, `session/`: artefactos internos de CodeIgniter.
- `uploads/`: archivos generados temporalmente, incluyendo adjuntos PDF e imagenes QR.

## Archivos raiz relevantes

- `composer.json`: dependencias PHP y script de tests.
- `docker-compose.yml`: contenedor MySQL de apoyo para desarrollo local.
- `phpunit.xml.dist`: configuracion base de PHPUnit.
- `spark`: CLI de CodeIgniter para tareas de framework.
- `README.md`: documentacion original del starter de CodeIgniter 4.

## Personalizacion frente al starter original

Aunque el repositorio conserva la estructura estandar de CodeIgniter 4, la personalizacion real del sistema se concentra en estas piezas:

- `app/Controllers/Home.php`
- `app/Controllers/LoginController.php`
- `app/Filters/AuthGuard.php`
- `app/Models/PolizaModel.php`
- `app/Models/UserModel.php`
- `app/Database/Migrations/2022-06-25-043533_Tables.php`
- `app/Views/login.php`
- `app/Views/validacion.php`
- `app/Views/welcome_message.php`
