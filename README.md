# Carmen Soler — sitio web

Sitio web sobre la poeta Carmen Soler: vida, obra, archivo de poemas, galería
y sitios de memoria. Incluye un panel de administración para los poemas.

## Stack

| Capa | Tecnología |
|---|---|
| Backend | PHP >= 8.2, [CakePHP](https://cakephp.org) 5.4 |
| Base de datos | MySQL (tablas `poetry_articles` y `gallery`) |
| Frontend | Bootstrap 4.5, jQuery 3.4, Slick 1.8, Fancybox 3.5, Font Awesome 5 |
| Estilos | SCSS (`webroot/css/main.scss`), compilado a `webroot/css/main.css` |

Las librerías del frontend están copiadas en `webroot/vendor/`; no hay
`package.json` ni paso de build con npm.

## Requisitos

- PHP **8.2 o superior** con las extensiones `intl`, `mbstring`, `json`,
  `openssl` y `pdo_mysql`.
- [Composer](https://getcomposer.org) 2.
- MySQL 8 o MariaDB 10.4+.
- Para producción: Apache con `mod_rewrite` y `mod_alias`, y `.htaccess`
  habilitados (`AllowOverride All`).
- Opcional: [Dart Sass](https://sass-lang.com/install) si se modifican los estilos.

Comprobar la versión y las extensiones:

```bash
php -v
php -m | grep -iE "intl|mbstring|json|openssl|pdo_mysql"
```

## Estructura relevante

```
config/
  app.php            Configuración general (sin credenciales)
  bootstrap.php      Arranque; carga el archivo .env
  routes.php         Rutas del sitio y del panel /admin
  .env.default       Plantilla de variables de entorno
src/Controller/
  FrontendController.php           Páginas públicas
  Admin/PoetryArticlesController.php   Panel de administración
templates/           Vistas (Frontend/, Admin/, layout/, element/)
webroot/             Carpeta pública: css, js, imágenes, PDFs de poemas, vendor/
.htaccess            Redirige todo a webroot/ y bloquea rutas internas
```

## Configuración: variables de entorno

Las credenciales y el salt **no** están en el código: se leen de un archivo
`.env`. `config/bootstrap.php` usa el **primero que exista** de:

1. `../carmensoler.env` — una carpeta **por encima** del proyecto. En el
   hosting queda fuera de `public_html`, así que nunca se sirve por web.
   **Usar este en producción.**
2. `config/.env` — para desarrollo local.

Ninguno de los dos se versiona. Se crean a partir de `config/.env.default`.

| Variable | Obligatoria | Descripción |
|---|---|---|
| `APP_NAME` | Sí | Nombre de la app. Si ya existe en el entorno del servidor, no se lee ningún `.env`. |
| `SECURITY_SALT` | Sí | Clave de cifrado (cookies, CSRF). Sin ella la app no arranca. |
| `DATABASE_URL` | Sí | Conexión a MySQL: `mysql://usuario:contraseña@host/base?encoding=utf8&timezone=UTC&cacheMetadata=true` |
| `APP_DEFAULT_LOCALE` | No | Idioma por defecto (`en_US` si no se define). |
| `APP_ENCODING` | No | Codificación (`UTF-8` por defecto). |
| `DATABASE_TEST_URL` | No | Base de datos para los tests. |

Notas:

- Si la contraseña de `DATABASE_URL` tiene caracteres especiales
  (`@ : / # ? &`), deben ir codificados en formato URL (por ejemplo `@` → `%40`).
- Generar un salt nuevo:

  ```bash
  php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
  ```

  Cambiar el salt invalida las sesiones y cookies cifradas existentes.

## Instalación en local

### 1. Clonar e instalar dependencias

```bash
git clone git@github.com:cristtrav/web-carmensoler.git
cd web-carmensoler
composer install
```

### 2. Crear el archivo `.env`

```bash
cp config/.env.default config/.env
```

Editar `config/.env` y definir al menos `APP_NAME`, `SECURITY_SALT` y
`DATABASE_URL`, por ejemplo:

```bash
export APP_NAME="carmensoler"
export SECURITY_SALT="<salt generado>"
export DATABASE_URL="mysql://usuario:contraseña@localhost/carmenso_website?encoding=utf8&timezone=UTC&cacheMetadata=true"
```

### 3. Crear la base de datos

El repositorio **no incluye** migraciones ni un volcado de la base de datos:
hay que importar un volcado (dump) de producción.

```bash
mysql -u root -p -e "CREATE DATABASE carmenso_website CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;"
mysql -u root -p -e "CREATE USER 'usuario'@'localhost' IDENTIFIED BY 'contraseña';
                     GRANT ALL PRIVILEGES ON carmenso_website.* TO 'usuario'@'localhost';"
mysql -u usuario -p carmenso_website < volcado.sql
```

En MariaDB, usar `COLLATE utf8mb4_unicode_ci` (la intercalación
`utf8mb4_0900_ai_ci` solo existe en MySQL 8).

Para obtener el volcado desde el hosting: phpMyAdmin → Exportar, o por SSH
`mysqldump -u usuario -p nombre_base > volcado.sql`.

Las imágenes y PDFs que referencian las tablas (`webroot/poemas/`,
`webroot/img/gallery/`, `webroot/files/`) sí están en el repositorio.

### 4. Levantar el servidor de desarrollo

```bash
bin/cake server -p 8765
```

Abrir <http://localhost:8765>.

| Sección | URL |
|---|---|
| Inicio | `/` |
| Vida | `/vida/` |
| Sobre su obra | `/sobre-su-obra/` |
| Archivo de poemas | `/archivo/` y `/archivo/{slug}` |
| Galería | `/galeria/` |
| Sitios de memoria | `/sitios-de-memoria/` y `/sitios-de-memoria/{sitio}` |
| Panel de administración | `/admin/poetry-articles` |

### 5. Estilos (solo si se modifica el SCSS)

```bash
cd webroot
sass css/main.scss css/main.css --style compressed
```

`FrontendController::beforeRender()` también intenta ejecutar este comando en
cada petición; si `sass` no está instalado, falla sin afectar a la página.
El `main.css` compilado está versionado.

### Modo debug

`debug` está desactivado (no se define en `config/app.php`), así que los
errores se muestran como páginas genéricas y DebugKit no se carga. Los errores
se registran en `logs/error.log`. Para depurar en local se puede añadir
temporalmente `'debug' => true,` al inicio de `config/app.php` (sin
commitearlo).

### Tests y estilo de código

```bash
composer test        # PHPUnit
composer cs-check    # PHP_CodeSniffer (estándar CakePHP)
composer cs-fix      # Corrige automáticamente lo posible
```

## Despliegue en el hosting (cPanel)

El proyecto se clona **dentro de `public_html`**. El `.htaccess` de la raíz
envía las peticiones a `webroot/` y bloquea el acceso a carpetas internas
(`config/`, `src/`, `logs/`, `tmp/`, `.git/`...) y a archivos ocultos
(`.env`, `.git`), incluso si `mod_rewrite` dejara de funcionar.

### 1. Versión de PHP

En cPanel → **MultiPHP Manager**, seleccionar **PHP 8.2 o 8.3** para el
dominio. cPanel añade un bloque `# php -- BEGIN cPanel-generated handler` al
`.htaccess`; es normal y **no debe commitearse**.

Verificar en cPanel → **Select PHP Version / Extensiones** que estén activas
`intl`, `mbstring` y `pdo_mysql`.

### 2. Base de datos

En cPanel → **Bases de datos MySQL**: crear la base, un usuario con una
contraseña segura y asignarle todos los privilegios sobre la base. Importar el
volcado desde phpMyAdmin si la base es nueva.

### 3. Clonar el repositorio

Con cPanel → **Git Version Control** o por SSH:

```bash
cd ~/public_html
git clone git@github.com:cristtrav/web-carmensoler.git .
```

### 4. Instalar dependencias (sin las de desarrollo)

```bash
cd ~/public_html
composer install --no-dev --optimize-autoloader
```

Si el hosting no tiene `composer` global, descargar `composer.phar` y usar
`php composer.phar install --no-dev --optimize-autoloader`.

### 5. Crear el archivo de entorno **fuera** de `public_html`

```bash
cp ~/public_html/config/.env.default ~/carmensoler.env
nano ~/carmensoler.env      # definir APP_NAME, SECURITY_SALT, DATABASE_URL
chmod 600 ~/carmensoler.env
```

Usar las credenciales creadas en el paso 2 y un salt **nuevo** (no reutilizar
el de desarrollo). Si PHP corre con un usuario distinto al de la cuenta y no
puede leer el archivo, usar `chmod 640`.

### 6. Permisos de escritura

CakePHP necesita escribir en `tmp/` y `logs/`:

```bash
cd ~/public_html
mkdir -p tmp/cache/models tmp/cache/persistent tmp/cache/views tmp/sessions tmp/tests logs
chmod -R u+rwX tmp logs
```

### 7. Comprobar

- Abrir el sitio y recorrer las secciones.
- Estas URLs deben responder **404**: `/config/.env`, `/.git/config`,
  `/logs/error.log`, `/composer.json`.
- Revisar `logs/error.log` si algo falla.

### Actualizar el sitio

```bash
cd ~/public_html
git pull
composer install --no-dev --optimize-autoloader
bin/cake cache clear_all
```

Si `git pull` se niega por cambios locales en `.htaccess` (el bloque que añade
cPanel), guardarlos antes y recuperarlos después:

```bash
git stash && git pull && git stash pop
```

## Problemas conocidos

- **El panel `/admin` no tiene autenticación**: cualquiera que conozca la URL
  puede editar o borrar poemas.
- `/archivo/{slug}` con un slug inexistente devuelve 200 con la plantilla vacía
  en lugar de 404.
- `FrontendController::beforeRender()` ejecuta `sass` en cada petición.
- `/vida`, `/galeria` y `/sobre-su-obra` **sin barra final** redirigen a
  `/webroot/...` y dan 404 en Apache (coinciden con carpetas de `webroot/`).
  Los enlaces del sitio usan la barra final y funcionan.
- `robots.txt` y `sitemap.xml` están en la raíz del proyecto, pero las
  peticiones se envían a `webroot/`, donde no existen, por lo que dan 404.
