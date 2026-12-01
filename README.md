# SoporteTI

Práctica de solicitudes de soporte técnico con Laravel 13, PHP 8.3 y MySQL de Laragon.

## Acceso local

Inicia Apache y MySQL en Laragon y abre http://soporteTI.test.
La raíz del sitio debe ser `C:\laragon\www\SoporteTI\public`.
La interfaz utiliza Bootstrap 5, Bootstrap Icons, jQuery, DataTables y SweetAlert2 por CDN; necesita acceso a Internet y no requiere compilar recursos.

## Funcionamiento

- Registro e ingreso mediante autenticación nativa de Laravel.
- Cada usuario consulta y administra únicamente sus solicitudes.
- Las solicitudes nuevas quedan pendientes. Solo el administrador cambia el estado.
- CRUD con modales, validaciones del servidor y protección CSRF.
- Administración con filtros, contadores globales y actualización AJAX cada cinco segundos.
- DataTables realiza la búsqueda, ordenamiento y paginación; no se combina con paginación Laravel.

## Datos locales

La única base utilizada es `soporte_tecnico`. Las cuentas existentes se conservan.
Hay un administrador, seis usuarios normales y 30 solicitudes ficticias de demostración.
Las cinco cuentas ficticias adicionales utilizan la misma contraseña que tenía la cuenta normal de demostración al crearlas. No se guardan contraseñas en este archivo.

La carga controlada está en `DatosDemostracionSeeder`. Solo crea lo que falta y conserva las referencias en un manifiesto privado. Antes de ejecutarla hay que respaldar la base. No utilizar seeders ni comandos de instalación para iniciar diariamente la aplicación.
En una instalación nueva, las cuentas iniciales requieren `DEMO_PASSWORD` en el entorno local; nunca se publica su valor.

## Pruebas y conservación

Las pruebas propias se adaptan a transacciones sobre la base existente. No utilizar `RefreshDatabase`, comandos de reconstrucción ni pruebas paralelas.
La auditoría de navegador mediante PowerShell y Playwright queda para la siguiente intervención; no existe todavía una carpeta `qa`.
Los resultados de cada comprobación se deben registrar con la versión evaluada. Los resultados históricos no garantizan el estado actual.

## Código

Rutas en `routes/web.php`, controladores en `app/Http/Controllers`, modelos `User` y `SupportTicket`, vistas Blade en `resources/views` y recursos locales en `public`.
Se mantienen MVC, Eloquent, migraciones y middleware, sin módulos adicionales.

## Demostración
El administrador accede exclusivamente a Administración. Los estudiantes y docentes utilizan Inicio y Mis solicitudes. Prueba la búsqueda, la paginación y los modales con la cuenta normal; desde otra sesión administrativa comprueba el refresco automático y los estados.

Para una instalación nueva: instala las dependencias con Composer, copia .env.example a .env, configura MySQL, crea soporte_tecnico y genera la clave de aplicación. Ejecuta las migraciones únicamente sobre una instalación nueva; nunca reconstruyas las tablas existentes. Las cuentas iniciales requieren DEMO_PASSWORD local antes de la carga controlada.

Las pruebas nativas usan transacciones y conservan los datos existentes. La herramienta temporal de Chrome se elimina después del cierre; sus evidencias se guardan fuera del repositorio.

