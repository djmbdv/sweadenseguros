# Arquitectura de la aplicacion

## Objetivo funcional

La aplicacion permite autenticar usuarios, registrar o consultar polizas y generar documentos PDF asociados a cada poliza. Tambien incorpora verificacion documental mediante QR y el envio de documentos por correo.

## Capas principales

### Rutas

Las rutas estan definidas en `app/Config/Routes.php`.

Endpoints principales:

- `GET /`: pantalla principal de polizas, protegida por autenticacion.
- `POST /`: persistencia de datos desde la pantalla principal.
- `GET /login`: formulario de acceso.
- `POST /login`: autenticacion de usuario.
- `GET /logout`: cierre de sesion.
- `GET /poliza/{id}`: carga una poliza puntual dentro de la vista principal.
- `GET /pdf1/{id}`, `GET /pdf2/{id}`, `GET /pdf3/{id}`: generacion de documentos PDF.
- `POST /documentos/email`: envio de documentos por correo.
- `GET /polizas/buscar?q=...`: busqueda rapida en historial de polizas.
- `GET /verify/{token}`: validacion del documento emitido.

### Filtro de acceso

`app/Filters/AuthGuard.php` protege rutas privadas revisando la bandera de sesion `isLoggedIn`. Si no existe, redirige a `/login`.

### Controladores

#### `Home`

Es el controlador central del negocio.

Responsabilidades detectadas:

- Mostrar la vista principal y el historial de polizas.
- Cargar una poliza especifica para su consulta o edicion.
- Buscar polizas por distintos campos.
- Construir tres variantes de PDF por poliza.
- Generar QR de firma y QR de verificacion.
- Preparar adjuntos temporales en `writable/uploads/`.
- Responder PDFs inline al navegador.
- Enviar documentos por correo.
- Resolver la pagina de validacion documental.

La clase concentra bastante logica de negocio y de infraestructura. Si el proyecto creciera, seria razonable separar generacion de PDF, busqueda y envio de correo en servicios dedicados.

#### `LoginController`

Gestiona autenticacion y sesion.

Responsabilidades:

- Renderizar la pantalla de login.
- Validar credenciales contra `UserModel`.
- Crear y destruir sesion.
- Integrarse con Cloudflare Turnstile cuando existen `turnstile.siteKey` y `turnstile.secretKey` en entorno.

### Modelos

#### `PolizaModel`

- Tabla: `polizas`.
- Clave primaria declarada: `aplicacion`.
- Expone campos de poliza, montos, vigencia, observaciones e impuestos.

#### `UserModel`

- Tabla: `users`.
- Campos permitidos: nombre, usuario, password y fecha de creacion.

### Vistas

#### `welcome_message.php`

Se usa como pantalla principal operativa, no solo como vista demo. Recibe listado de paises, historial de polizas, paginacion y, opcionalmente, una poliza seleccionada.

#### `login.php`

Formulario de acceso. Soporta renderizado condicional de Turnstile.

#### `validacion.php`

Vista para verificar la autenticidad de documentos generados.

## Flujo funcional principal

### 1. Autenticacion

1. El usuario accede a `/login`.
2. Si Turnstile esta activo, debe validarse antes de intentar login.
3. `LoginController::loginAuth()` consulta `UserModel`.
4. Si el password coincide con `password_verify()`, se crea la sesion.
5. El usuario es redirigido a `/`.

### 2. Gestion de polizas

1. `GET /` carga el historial ordenado por fecha y aplicacion.
2. `GET /poliza/{id}` carga una poliza especifica sobre la misma vista principal.
3. `GET /polizas/buscar` devuelve JSON para una busqueda rapida del historial.

### 3. Generacion documental

1. La aplicacion obtiene la poliza por `aplicacion`.
2. Se generan codigos QR para firma y verificacion.
3. Se construyen uno o mas PDFs usando FPDI/FPDF.
4. Los archivos pueden devolverse al navegador o persistirse temporalmente para adjuntarlos por correo.

## Dependencias clave

- `codeigniter4/framework`: framework base.
- `setasign/fpdf`: generacion PDF.
- `setasign/fpdi`: importacion y manipulacion de plantillas PDF.
- `chillerlan/php-qrcode`: generacion de codigos QR.

## Observaciones tecnicas

- El proyecto conserva varios directorios vacios del starter (`Helpers`, `Libraries`, `ThirdParty`) preparados para futuras extensiones.
- Las pruebas presentes son las de ejemplo del starter; no se observa una suite especifica para la logica de polizas.
- La raiz publica contiene PDFs base que parecen actuar como plantillas o insumos para la emision documental.
