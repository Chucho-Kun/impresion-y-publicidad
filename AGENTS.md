# AGENTS.md

Sitio web estático en PHP de Impresión y Publicidad (México), junto con dos aplicaciones REST independientes en CodeIgniter 3. No hay paso de build, manifiesto de paquetes ni suite de pruebas en la raíz del sitio.

## Ejecución y verificación

- Sirve la **raíz del repositorio** por HTTP (``php -S localhost:8000``); las páginas consumen URLs relativas, así que `file://` o servir un subdirectorio rompe los menús.
- No hay pruebas automatizadas. Verifica los cambios con `php -l <archivo>` y cargando la(s) página(s) afectada(s) con el backend REST y los datos de MySQL de la tabla `servicios` disponibles.
- No existe configuración de linter/formatter; mantén el estilo actual de PHP/HTML/JS en línea.

## Estructura del sitio

- `index.php` es la página de inicio; `header.php` y `footer.php` son los includes compartidos. `header.php` contiene todo el CSS/JS (incluido jQuery minificado en líneas largas) y renderiza dinámicamente el menú de escritorio y móvil.
- Páginas de categoría: `btl.php`, `impresos.php`, `medios.php`, `promocionales.php`. Todas leen `?eleccion=` (los guiones se convierten en espacios) y filtran el arreglo JS compartido `servicios` con un `servicios[i].categoria` fijo (`BTL`, `IMPRESOS`, `MEDIOS`, `PROMOCIONALES`).
- **Acoplamiento:** los enlaces del menú se construyen como ``${categoria.toLowerCase()}.php?eleccion=...`` en `header.php`. Un valor de categoría en la base de datos debe coincidir con el nombre de archivo de la página (en minúsculas) y con el filtro de esa página; agregar una categoría implica agregar ambos.
- `impresos.php` hace POST de `{carpeta: servicios[i].galeriaFotos}` a `galeria/armadora.php`, que escanea recursivamente `galeria/<carpeta>/` relativo a la raíz del sitio y devuelve tablas HTML de galería. Las carpetas/archivos nuevos bajo `galeria/` se detectan automáticamente; no hay manifiesto que actualizar.
- `slider/ip.php` se incrusta mediante un iframe con URL absoluta de producción en `index.php`. `demo.php`, `demo2.php`, `demo*.html`, `galeria*.html`, `galeria/ipNovo.php` son experimentos antiguos/duplicados, no puntos de entrada actuales.

## Backend REST (`restServer/`)

- `restServer/index.php` es un selector de backend (`$restServerBackend = 'auto'`): con PHP >= 8.2 usa **CodeIgniter 4** (`index_ci4.php`, `app/`) y con PHP < 8.2 usa el runtime legacy **CodeIgniter 3** restaurado (`index_ci3.php`, `system/`, `application/`). Se puede forzar `'ci3'` o `'ci4'` en esa variable. El host productivo tenía PHP 7.3, por lo que CI3 sigue siendo necesario hasta que lo actualice.
- El home consume `restServer/Consultas/categorias` y `restServer/Consultas/todos`, con fallback a `restServer/index.php/Consultas/...`; ambos backends aceptan las dos formas de URL. En CI4 las rutas están en `restServer/app/Config/Routes.php`; existe además `restServer/public/index.php`.
- Controlador CI4: `restServer/app/Controllers/Consultas.php` (extiende `app/Controllers/RestController.php`, base propia que replica los helpers del antiguo RestServer). Controlador CI3: `restServer/application/controllers/Consultas.php`.
  - `GET Consultas/categorias` devuelve texto plano separado por comas (no JSON); el frontend lo divide.
  - `GET Consultas/todos` devuelve filas JSON de la tabla `servicios` (`categoria`, `titulo`, `galeriaFotos`, ...).
  - Otros métodos (`registro_post`, `buscador_post`, etc.) pertenecen a una función separada de empleados/IMC y no están relacionados con el sitio público.
- Las credenciales y el nombre de la base de datos están en `restServer/app/Config/Database.php` y `restServer/application/config/database.php` (versionados en este repositorio; mantén ambos sincronizados). No dupliques las credenciales en otros lugares ni las imprimas en logs.
- A diferencia de `webServices/`, en `restServer/` la autenticación, claves, logging y límites REST están deshabilitados (no usa filtro de API key).

## Directorios no relacionados / de terceros

- `webServices/` es una API REST independiente en **CodeIgniter 4** (migrada desde CI3; tablas de clientes, facturación, juegos/usuarios; su configuración de BD difiere de `restServer`). Nada del sitio raíz la invoca.
  - Entradas: `webServices/index.php` (compatibilidad con URLs antiguas `/webServices/index.php/Controlador/metodo/...`) y `webServices/public/index.php`.
  - Rutas explícitas en `webServices/app/Config/Routes.php`; controladores en `app/Controllers`, modelos en `app/Models`, helpers en `app/Helpers`.
  - API key y logging REST se replican con el filtro `app/Filters/ApiAuth.php` y `app/Config/RestApi.php` (`X-API-KEY`, tablas `keys`/`logs`, activados por defecto).
  - Dependencias en `webServices/vendor` (Composer `codeigniter4/framework ^4.7`). Verifica con `php -l`, `php spark routes` desde `webServices/`, o sirviendo la raíz del repo y llamando `/webServices/index.php/...`.
- `src/` y `shuffleMaster/` son copias de código fuente y recursos de demostración de la librería Shuffle.js (solo `shuffleMaster/` tiene su propia configuración de npm/Gulp/Jest); `test/` son scripts de sondeo del servidor (verificación de entorno PHP/Python/Perl/CGI), no pruebas del proyecto. No los ejecutes ni modifiques para cambios del sitio.
