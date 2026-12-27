# Facturacion electronica real SRI

Este documento resume lo necesario para pasar del flujo actual de pruebas a una facturacion electronica real ante el SRI en Ecuador.

## Objetivo

El proyecto ya genera XML, firma digitalmente y produce un RIDE PDF. Para operar en real faltan piezas regulatorias, tecnicas y operativas para que cada comprobante pueda:

- emitirse con datos tributarios reales;
- enviarse al webservice del SRI;
- pasar por recepcion y autorizacion;
- almacenarse con su estado oficial;
- reenviarse al cliente con XML y RIDE autorizados.

## Estado actual del proyecto

La base actual del modulo esta principalmente en estos archivos:

- [app/Services/SriFacturacionService.php](/home/djmbdv/sweadenseguros/app/Services/SriFacturacionService.php): construccion del XML, clave de acceso y firma digital.
- [app/Controllers/FacturacionController.php](/home/djmbdv/sweadenseguros/app/Controllers/FacturacionController.php): generacion del XML firmado y descarga del RIDE.
- [app/Views/welcome_message.php](/home/djmbdv/sweadenseguros/app/Views/welcome_message.php): UI para disparar la facturacion y visualizar documentos.

Actualmente el modulo firma localmente, pero no completa la integracion oficial de recepcion y autorizacion del SRI.

## Lo que se necesita para facturacion real

## 1. Habilitacion tributaria real

Se necesita contar con lo siguiente fuera del codigo:

- RUC real de la empresa emisora.
- Razon social exacta registrada en SRI.
- Direccion matriz y direccion de establecimiento validas.
- Establecimiento y punto de emision autorizados.
- Obligacion o no de llevar contabilidad correctamente declarada.
- Ambiente correcto: pruebas para homologacion y produccion para emision real.

Sin estos datos, aunque el XML tenga formato valido, el comprobante puede ser rechazado por inconsistencias tributarias.

## 2. Certificado digital valido para produccion

El archivo `.p12` usado hoy para pruebas debe reemplazarse por un certificado real emitido por una entidad certificadora aceptada en Ecuador.

Requisitos minimos:

- Certificado vigente y no revocado.
- Archivo `.p12` o `.pfx` con clave conocida por la empresa.
- Custodia segura del archivo y de la contrasena.
- Control de expiracion del certificado.

Recomendaciones operativas:

- No guardar la contrasena en el repositorio.
- Cargar ruta y contrasena desde `.env` o desde secretos del servidor.
- Registrar fecha de vencimiento y alertar antes de la expiracion.

Variables sugeridas en entorno:

- `sri.certPath`
- `sri.certPass`
- `sri.ruc`
- `sri.razonSocial`
- `sri.environment`
- `sri.estab`
- `sri.ptoEmi`
- `sri.codigoNumerico`
- `sri.dirMatriz`
- `sri.dirEstablecimiento`
- `sri.obligadoContabilidad`

Con la preparacion actual del proyecto, estas variables ya son soportadas por el servicio de facturacion. Eso permite dejar el sistema listo hoy y luego solo cargar el certificado real y los datos tributarios definitivos en el entorno.

Hay un ejemplo listo para copiar en [./.env.sri.example](/home/djmbdv/sweadenseguros/.env.sri.example).

## 3. Integracion real con webservices del SRI

Hoy el codigo deja esta parte marcada como pendiente. Para operacion real se requiere consumir ambos servicios del SRI:

- Recepcion de comprobantes.
- Autorizacion de comprobantes.

Flujo esperado:

1. Generar XML del comprobante.
2. Firmar el XML.
3. Enviar el XML firmado al servicio de recepcion.
4. Interpretar la respuesta del SRI.
5. Si el comprobante fue recibido, consultar autorizacion por clave de acceso.
6. Guardar el resultado oficial: autorizado, no autorizado o pendiente.
7. Solo despues de autorizacion enviar XML y RIDE al cliente.

Casos que deben contemplarse:

- errores de red;
- timeouts del SRI;
- respuesta devuelta como `DEVUELTA`;
- comprobante recibido pero aun no autorizado;
- autorizacion duplicada por reintento;
- reenvio seguro del mismo comprobante sin generar otro secuencial.

## 4. Persistencia de estados y trazabilidad

Para una facturacion real no basta con generar el XML en `writable/uploads/`. Se necesita persistir informacion de negocio y auditoria.

Idealmente la base de datos debe guardar al menos:

- tipo de comprobante;
- secuencial;
- clave de acceso;
- ambiente;
- fecha y hora de emision;
- XML generado;
- XML firmado;
- respuesta de recepcion;
- respuesta de autorizacion;
- numero de autorizacion;
- fecha de autorizacion;
- estado actual del comprobante;
- observaciones o mensajes de rechazo;
- ruta o referencia del RIDE generado.

Estados minimos sugeridos:

- `BORRADOR`
- `GENERADO`
- `FIRMADO`
- `ENVIADO_SRI`
- `RECIBIDO_SRI`
- `AUTORIZADO`
- `NO_AUTORIZADO`
- `ERROR_ENVIO`

## 5. Secuenciales reales y control de concurrencia

En produccion el secuencial no puede depender solo de un identificador funcional como `aplicacion`. Debe existir control estricto por establecimiento y punto de emision.

Se requiere:

- tabla o mecanismo para administrar secuenciales;
- bloqueo o transaccion para evitar duplicados en concurrencia;
- diferenciacion por tipo de comprobante si luego se emiten notas o retenciones;
- politica de no reutilizar secuenciales ya emitidos.

Esto es critico porque un secuencial repetido puede invalidar la emision.

## 6. Calidad tributaria del XML

El XML debe reflejar datos tributarios reales del negocio. Para eso faltan validaciones funcionales previas al firmado:

- identificacion del comprador segun tipo correcto;
- razon social o nombres validos;
- direccion del cliente cuando aplique;
- bases imponibles coherentes;
- impuestos y tarifas correctos;
- moneda;
- redondeos consistentes;
- descripcion del item alineada al servicio facturado.

Para este sistema conviene definir una regla de negocio explicita sobre que exactamente se factura:

- prima de la poliza;
- cargos adicionales;
- impuestos;
- descuentos;
- derecho de emision;
- otros rubros.

Hoy el XML usa una simplificacion funcional util para pruebas, pero para produccion debe reflejar el calculo real del documento contable.

## 7. Validaciones previas antes de emitir

Antes de llamar al SRI, el sistema deberia impedir emitir si falta algo esencial.

Checklist minimo:

- cliente con identificacion valida;
- correo del cliente;
- datos de la poliza completos;
- valor asegurado y prima calculados;
- certificado disponible;
- ambiente configurado;
- establecimiento y punto de emision definidos;
- secuencial reservado correctamente.

## 8. RIDE y entrega al cliente

Para operacion real se recomienda que el cliente reciba:

- XML autorizado;
- RIDE PDF;
- numero y fecha de autorizacion;
- clave de acceso;
- enlace o mecanismo de consulta.

El RIDE actual ya es funcional como presentacion visual, pero en real debe basarse en el comprobante autorizado y no solo en el XML firmado localmente.

## 9. Correos y evidencia de entrega

Para envio real por correo se recomienda:

- adjuntar XML y PDF;
- registrar fecha de envio;
- registrar destinatarios;
- registrar si el SMTP acepto el envio;
- permitir reenvio sin alterar el comprobante;
- mantener una copia del XML autorizado y del PDF emitido.

## 10. Seguridad y cumplimiento

Se deben cubrir al menos estos puntos:

- acceso restringido a la emision de comprobantes;
- proteccion del certificado digital;
- respaldo de XML, PDF y respuestas del SRI;
- logs de auditoria por usuario y fecha;
- control de cambios sobre datos tributarios del emisor;
- backups de base de datos y de documentos autorizados.

## 11. Cambios recomendados en este proyecto

Para completar el paso a real, este repositorio deberia incorporar al menos:

- un servicio dedicado para comunicacion SOAP con SRI;
- una tabla de comprobantes electronicos;
- una tabla o mecanismo de secuenciales;
- manejo de estados de facturacion por comprobante;
- persistencia de respuestas oficiales del SRI;
- reintentos controlados para autorizacion;
- envio de correo solo cuando exista autorizacion real;
- tareas de monitoreo o alertas para errores de emision.

## 12. Checklist de salida a produccion

Antes de emitir en real deberia estar completo todo esto:

- certificado real instalado y probado;
- credenciales y parametros reales en `.env`;
- datos tributarios reales del emisor;
- secuenciales persistidos y probados;
- integracion de recepcion SRI funcionando;
- integracion de autorizacion SRI funcionando;
- almacenamiento de XML y respuestas del SRI;
- RIDE generado desde comprobante autorizado;
- envio de correo con adjuntos reales;
- pruebas de rechazo y reintentos;
- procedimiento operativo para caidas del SRI;
- respaldo documental y de base de datos.

## 13. Riesgos si se usa el modulo actual como si fuera produccion

Si se usa el flujo actual sin completar lo anterior, los principales riesgos son:

- comprobantes no reportados realmente al SRI;
- falta de autorizacion oficial;
- inconsistencias tributarias entre PDF y XML;
- secuenciales no controlados;
- ausencia de trazabilidad legal;
- uso de datos de prueba o calculos simplificados;
- envio al cliente de documentos no autorizados.

## Recomendacion practica

El siguiente paso tecnico correcto no es solo mejorar el PDF. El paso prioritario es implementar la capa de recepcion y autorizacion del SRI, junto con persistencia de secuenciales y estados.

Una vez completado eso, el sistema ya puede comportarse como una facturacion electronica real y no solo como una generacion local de XML firmado.
