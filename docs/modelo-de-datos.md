# Modelo de datos

## Fuente analizada

La estructura descrita aqui surge principalmente de:

- `app/Database/Migrations/2022-06-25-043533_Tables.php`
- `app/Models/PolizaModel.php`
- `app/Models/UserModel.php`

## Tabla `polizas`

Es la entidad principal del sistema.

### Campos definidos en la migracion

| Campo | Tipo | Uso aparente |
| --- | --- | --- |
| `poliza` | `INT(5)` | Numero de poliza. |
| `aplicacion` | `VARCHAR(100)` | Identificador operativo expuesto en rutas. |
| `a_favor` | `VARCHAR(100)` | Beneficiario o titular. |
| `desde` | `VARCHAR(100)` | Origen o punto inicial. |
| `hasta` | `VARCHAR(100)` | Destino o punto final. |
| `sobre` | `VARCHAR(20)` | Referencia corta o categoria. |
| `anunciado` | `TEXT` | Detalle narrativo adicional. |
| `lugar` | `VARCHAR(100)` | Ubicacion de emision u operacion. |
| `marca` | `VARCHAR(80)` | Marca o referencia de carga. |
| `nos` | `INT` | Cantidad asociada. |
| `peso` | `DECIMAL(12,2)` | Peso declarado. |
| `bultos` | `INT` | Numero de bultos. |
| `contenido` | `TEXT` | Descripcion del contenido. |
| `asegurado` | `DECIMAL(12,2)` | Monto asegurado. |
| `porcentaje` | `DECIMAL(8,2)` | Tasa o porcentaje aplicado. |
| `cscvs` | `DECIMAL(8,3)` | Componente de calculo. |
| `ssc` | `DECIMAL(8,3)` | Componente de calculo. |
| `iva` | `DECIMAL(8,2)` | Impuesto IVA. |
| `dde` | `DECIMAL(8,2)` | Otro componente monetario. |
| `observaciones` | `TEXT` | Comentarios libres. |
| `embarcado_por` | `VARCHAR(100)` | Responsable del embarque. |
| `create_at` | `TIMESTAMP` | Fecha de creacion. |
| `update_at` | `TIMESTAMP` | Fecha de actualizacion. |

### Claves

- La migracion define `poliza` como clave primaria.
- El modelo `PolizaModel` declara `aplicacion` como clave primaria.

Esta diferencia es importante porque puede afectar busquedas por `find()`, actualizaciones y relaciones futuras. Conviene decidir cual debe ser la clave canonica y alinear migracion y modelo.

## Tabla `users`

No aparece en la migracion revisada, pero el modelo `UserModel` asume su existencia.

### Campos permitidos por el modelo

| Campo | Uso |
| --- | --- |
| `name` | Nombre visible del usuario. |
| `user` | Login o nombre de usuario. |
| `password` | Hash de password usado con `password_verify()`. |
| `created_at` | Fecha de alta. |

## Seeder disponible

Existe `app/Database/Seeds/UserSeeder.php`, pero su payload usa los campos `username` y `email`, que no coinciden con los campos permitidos por `UserModel`.

Eso sugiere una de estas situaciones:

- el seeder quedo desactualizado respecto del modelo actual, o
- existe una tabla `users` distinta a la asumida por el modelo.

## Relacion con la aplicacion

- `LoginController` depende de `users` para autenticar por `user` y verificar `password`.
- `Home` depende de `polizas` para historial, busqueda, carga de detalle y construccion de PDFs.
- La busqueda de historial se apoya en `poliza`, `aplicacion`, `a_favor` y `create_at`.

## Recomendaciones de mantenimiento

- Alinear clave primaria entre migracion y `PolizaModel`.
- Incorporar una migracion explicita para `users` si forma parte del dominio actual.
- Ajustar el seeder para que refleje el esquema vigente.
