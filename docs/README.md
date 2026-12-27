# Documentacion del proyecto

Este directorio resume la estructura y los componentes principales de `sweadenseguros`, una aplicacion PHP construida sobre CodeIgniter 4.

## Contenido

- [Estructura del proyecto](./estructura-del-proyecto.md): arbol principal del repositorio y funcion de cada directorio.
- [Arquitectura de la aplicacion](./arquitectura-de-la-aplicacion.md): rutas, controladores, modelos, vistas y flujo funcional.
- [Modelo de datos](./modelo-de-datos.md): tablas, campos principales y relacion con la logica de negocio.
- [Facturacion electronica real SRI](./facturacion-electronica-real-sri.md): requisitos tecnicos, operativos y legales para pasar de pruebas a emision real.

## Resumen rapido

- Framework base: CodeIgniter 4.
- Lenguaje: PHP 7.4+.
- Base de datos de desarrollo: MySQL via `docker-compose.yml`.
- Funcionalidad principal: autenticacion, gestion de polizas, generacion de PDFs y verificacion documental mediante QR.
- Dependencias de negocio destacadas: `setasign/fpdf`, `setasign/fpdi`, `chillerlan/php-qrcode`.

## Alcance de esta documentacion

La documentacion describe la estructura actual encontrada en el repositorio. No reemplaza la guia oficial de CodeIgniter ni la configuracion operacional del entorno.
