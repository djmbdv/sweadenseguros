# Despliegue en DigitalOcean

Este proyecto puede desplegarse como dos instalaciones separadas del mismo codigo, cada una con su propia base de datos, `.env`, logo y plantilla PDF:

- `sweadenserguros.online` o `sweadenseguros.online`
- `sweadenseguros.vicloudservices.co` como alias alternativo de Sweaden
- `zurichseguros.online`
- `zuritchseguros.vicloudservices.co` como alias alternativo de Zurich

## Estructura recomendada

- `/var/www/sweadenseguros.online/current`
- `/var/www/zurichserguros.online/current`

Cada instalacion debe tener:

- su propio `.env`
- su propia base de datos MySQL/MariaDB
- permisos de escritura en `writable/`
- `public/` como document root del virtual host

## Variables importantes de entorno

### Aplicacion

```dotenv
CI_ENVIRONMENT = production
app.baseURL = 'http://sweadenseguros.online/'
app.allowedHostnames = 'sweadenserguros.online,sweadenseguros.vicloudservices.co'
app.adminName = Administrador
app.adminEmail = admin@sweaden.local
app.adminPassword = CAMBIAR_PASSWORD
```

### Base de datos

```dotenv
database.default.hostname = 127.0.0.1
database.default.database = sweaden_prod
database.default.username = sweaden_app
database.default.password = CAMBIAR_PASSWORD
database.default.DBDriver = MySQLi
database.default.port = 3306
database.default.charset = utf8mb4
database.default.DBCollat = utf8mb4_general_ci
```

### Branding

```dotenv
branding.companyName = Sweaden Seguros
branding.legalName = SWEADEN COMPANIA DE SEGUROS S.A.
branding.tagline = Emision y gestion documental
branding.logoPath = icon.jpg
branding.logoAlt = Sweaden logo
branding.policyTemplate = formato_sweaden.pdf
branding.policySealText = SELLO SWEADEN
branding.signedQrText = FIRMADO POR SWEADEN
branding.addressLine = Sanchez de Avila N37-35 y Av. Naciones Unidas
branding.contactLine = PBX: (04) 516 1115 · Telf: (04) 516 1115 · Quito - Ecuador
branding.supportEmail = serviciocliente@sweadenseguros.online
```

### Correo

```dotenv
email.fromEmail = no-reply@sweadenseguros.online
email.fromName = Sweaden Seguros
email.replicaEmail = servicioalcliente@sweadenseguros.online
```

## Zurich

Para la instalacion de Zurich se reutiliza el mismo codigo, cambiando como minimo:

- `app.baseURL`
- `app.allowedHostnames`
- credenciales de base de datos
- `app.adminEmail`
- `app.adminPassword`
- bloque completo `branding.*`
- bloque `email.*`

Si Zurich usa logo o plantilla PDF distinta, basta con copiar esos archivos al `public/` de esa instalacion y apuntar `branding.logoPath` y `branding.policyTemplate` a sus rutas.

## DNS y TLS

Mientras los dominios no apunten al droplet:

- Nginx puede quedar configurado
- la aplicacion puede validarse por IP usando el header `Host`
- no debe ejecutarse `certbot` todavia

Una vez que el dominio resuelva a la IP del droplet, se puede emitir TLS con:

```bash
certbot --nginx -d sweadenserguros.online -d sweadenseguros.online -d sweadenseguros.vicloudservices.co
certbot --nginx -d zurichseguros.online -d zurichserguros.online -d zuritchseguros.vicloudservices.co
```