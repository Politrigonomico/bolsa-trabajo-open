# SIGEL · Gestión de empleo local

Aplicación web en Laravel para administrar una bolsa de trabajo local. Incluye una gestión autenticada para el equipo y un portal público para personas y empresas. Este repositorio contiene el código y las migraciones, sin bases de datos, documentos de postulantes, credenciales ni archivos de una instalación real.

## Funcionamiento

- **Portal de personas** · En `/empleo/curriculum` se registra un perfil, se solicitan las autorizaciones correspondientes y se genera un CV descargable desde la misma sesión durante un período limitado.
- **Portal de empresas** · En `/empleo/empresa` se presenta una solicitud. El equipo verifica el contacto antes de compartir perfiles.
- **Gestión** · En `/admin/login` el personal autorizado accede a postulantes, empresas, vacantes, tablero de candidaturas, actividades, informes y configuración. Hay roles de administración, operación y consulta, con controles de acceso y registro de acciones.
- **Compartir CV** · La gestión permite preparar envíos a empresas verificadas, comprobando las autorizaciones del perfil. El modo correo requiere un transporte configurado. Los documentos se almacenan en el disco privado de Laravel.

Los dos sitios usan nombres de host distintos y comparten la misma aplicación. El middleware separa rutas y cookies de sesión según el host. La gestión aplica un horario laboral configurado en `CheckWorkingHours` y el portal permanece accesible fuera de ese horario.

## Requisitos

PHP 8.2 o superior con las extensiones habituales de Laravel y las necesarias para la base de datos y PDF, Composer, Node.js compatible con `package.json` y npm. Se requieren también las extensiones GD y PDO SQLite para la configuración de ejemplo. También puede configurarse un motor compatible con Laravel, como MySQL.

## Configuración local

Desde la raíz del proyecto, con las herramientas instaladas:

```sh
composer install
npm ci
npm run build
cp .env.example .env
php -r "file_exists('database/database.sqlite') || touch('database/database.sqlite');"
php artisan key:generate
php artisan migrate
php artisan sigel:admin
php artisan serve --host=127.0.0.1 --port=8000
```

En PowerShell, use `Copy-Item .env.example .env` en lugar de `cp` si corresponde. El comando `sigel:admin` solicita nombre, correo y contraseña de la primera cuenta administrativa. No se incluyen cuentas predefinidas.

Abra el [portal local](http://portal.localhost:8000/empleo) y la [gestión local](http://gestion.localhost:8000/admin/login). Si los nombres no resuelven a la máquina local, configure ambos en el archivo de hosts del sistema con la dirección `127.0.0.1`.

### Variables principales

| Variable | Uso |
| --- | --- |
| `APP_KEY` | Clave generada localmente con Artisan. Manténgala secreta. |
| `APP_URL` | URL base de la gestión, incluido el esquema y el puerto cuando corresponda. |
| `PORTAL_HOST`, `GESTION_HOST` | Nombres de host distintos, sin esquema ni puerto. |
| `INSTITUCION`, `INSTITUCION_COLOR` | Nombre y color iniciales de la identidad visual. |
| `DB_CONNECTION`, `DB_DATABASE` | Motor y base de datos. Para otros motores configure también host, puerto y usuario. |
| `SESSION_DRIVER`, `CACHE_STORE`, `QUEUE_CONNECTION` | El ejemplo utiliza tablas creadas por las migraciones. |
| `MAIL_MAILER` | El ejemplo registra correo localmente. Configure un transporte autorizado antes de habilitar envíos reales. |

Después del primer acceso, configure rubros, localidades y carnets según las necesidades de la instalación. No se proporcionan datos reales ni una carga institucional predeterminada. Para ejecutar trabajos en cola cuando se utilice el controlador de base de datos, inicie `php artisan queue:work`.

Para desarrollo fuera del horario de gestión se puede establecer `BYPASS_WORKING_HOURS=true` en el entorno local. Revise la política horaria antes de desplegar. En producción configure ambos hosts con HTTPS, el directorio público `public/`, permisos de escritura limitados a `storage/` y `bootstrap/cache/`, cookies seguras y copias de seguridad protegidas. Mantenga `APP_DEBUG=false` y no exponga la base de datos ni `storage/app/private`. Revise los textos de consentimiento y las obligaciones de privacidad antes de recibir datos reales.

## Pruebas

```sh
php artisan test
```

Las pruebas funcionales utilizan SQLite en memoria y datos sintéticos. Cubren separación de sitios, permisos, formularios, privacidad de CV, envíos y controles de seguridad. Para el frontend se puede comprobar la compilación con `npm run build`.

## Estructura

- `app/Http/Controllers/` y `app/Http/Middleware/` contienen los flujos y controles de acceso.
- `app/Models/`, `database/migrations/` y `database/factories/` describen los datos.
- `resources/views/` contiene las vistas de gestión, portal y PDF.
- `routes/web.php` define las rutas por host.
- `tests/` contiene pruebas y datos sintéticos.

## Licencia

El código propio se distribuye bajo MIT según `LICENSE`. Las dependencias y los componentes de terceros conservan sus respectivas licencias. Consulte `THIRD_PARTY_NOTICES.md` y `public/LUCIDE-LICENSE`. Las marcas, logotipos y datos institucionales de instalaciones particulares quedan fuera de esta distribución.
