# Lección 18: Arquitectura: carpetas, base de datos y jerarquía de plantillas

*Tutorial de WordPress · Bloque 5: Fundamentos para desarrollar · Versión de referencia: WordPress 7.2 «Vince» (publicada el 8 de diciembre de 2026; capturas tomadas ese día en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-18.json) · [solución](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-18-solucion.json) · [índice del curso](../../README.md)

## Objetivos

En la lección 17 viste los lenguajes. Ahora vas a abrir el capó: dónde guarda WordPress cada cosa y cómo decide qué mostrar. Al acabar sabrás:

- Distinguir las **tres piezas** de un sitio: los **archivos**, el archivo **`wp-config.php`** y la **base de datos**.
- Recorrer las **carpetas** de WordPress y saber cuáles se tocan (`wp-content`) y cuáles no (el núcleo).
- Reconocer las **12 tablas** del núcleo y qué guarda cada una, empezando por **`wp_posts`** y **`wp_options`**.
- Explicar qué pasa, paso a paso, cuando alguien **visita una página**.
- Entender la **jerarquía de plantillas**: cómo elige WordPress la plantilla de cada página.
- Usar **Query Monitor** y **phpMyAdmin** para comprobarlo todo por ti mismo.

Duración: 120 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 17, con Query Monitor activo).

## 1. Las tres piezas de un sitio WordPress

![Archivos, wp-config.php y base de datos](img/01-tres-piezas.png)

| Pieza | Dónde está | Qué guarda |
|---|---|---|
| **Archivos** | En el disco del servidor | El código de WordPress, los temas, los plugins y los medios que subes. |
| **`wp-config.php`** | En la carpeta principal | Cómo conectar con la base de datos y algunos ajustes avanzados. |
| **Base de datos** | En el servidor de bases de datos (MySQL o MariaDB) | Todo el contenido: entradas, páginas, usuarios, comentarios, ajustes, menús… |

> **Idea clave:** los **archivos** dicen **cómo** funciona y cómo se ve la web; la **base de datos** guarda **qué** contiene. Por eso una copia de seguridad completa necesita las dos cosas (lección 14), y al pasar a producción hay que mover las dos (lección 16).

## 2. Carpetas y archivos

### La carpeta principal

En Playground puedes ver los archivos en **Developer Tools › Files** (la barra de Playground está en inglés):

![La carpeta principal y wp-config.php en el explorador de Playground](img/02-archivos-raiz.png)

1. **Files**: el explorador de archivos de Playground (dentro de **Developer Tools**).
2. Las tres carpetas: **`wp-admin`** (el escritorio), **`wp-includes`** (las funciones de WordPress) y **`wp-content`** (lo tuyo).
3. **`wp-config.php`**: la configuración del sitio.
4. Los **datos de conexión** con la base de datos: nombre, usuario, contraseña y servidor.

| Archivo o carpeta | Para qué sirve | ¿Se toca? |
|---|---|---|
| `wp-admin/` | Las pantallas del escritorio | **No** |
| `wp-includes/` | Las funciones y clases de WordPress | **No** |
| `wp-content/` | Temas, plugins, medios e idiomas | **Sí**, pero con cuidado |
| `index.php` | La puerta de entrada de cada visita | No |
| `wp-config.php` | Conexión con la base de datos y ajustes avanzados | Solo para ajustes concretos |
| `wp-login.php` | La pantalla de acceso | No |
| `.htaccess` | Reglas del servidor Apache (enlaces permanentes) | Lo escribe WordPress |

> **Regla de oro:** **nunca modifiques el núcleo** (`wp-admin`, `wp-includes` ni los archivos de la raíz). Cada actualización de WordPress los sustituye y perderías los cambios. Todo lo tuyo va en `wp-content`, en un tema o un plugin.

### wp-config.php

Además de la conexión, `wp-config.php` contiene:

- `$table_prefix = 'wp_';`: el **prefijo** de las tablas. Por eso todas se llaman `wp_algo`.
- Las **claves secretas** (`AUTH_KEY`, `SECURE_AUTH_KEY`…), que protegen las sesiones.
- `define( 'WP_DEBUG', false );`: el **modo depuración** (lección 17). En local, `true`; en producción, `false`.
- Otras constantes que ya conoces, como `DISALLOW_FILE_EDIT` (lección 14).

> **Ojo:** en un sitio real, `wp-config.php` tiene la contraseña de la base de datos. **No lo compartas** ni lo subas a un repositorio público. En Playground verás datos de ejemplo (`database_name_here`), porque Playground no usa MySQL de verdad (apartado 3).

### wp-content: lo tuyo

![La carpeta wp-content](img/03-wp-content.png)

1. **`themes/`**: una carpeta por tema. Aquí verás `ipsum` (el tema por defecto de WordPress 7.2), `twentytwentyfive` (el activo) y `twentytwentyone`.
2. **`plugins/`**: una carpeta por plugin. Ahí está `biblioteca-practicas`, el plugin de la lección 17.
3. **`uploads/`**: los medios, ordenados por **año y mes** (`uploads/2026/12/`). Cada imagen aparece varias veces: el original y los tamaños que crea WordPress (lección 7).
4. **`languages/`**: las traducciones al español de WordPress, temas y plugins.

Otras carpetas que puedes encontrarte: `mu-plugins/` (plugins «obligatorios», que se cargan siempre y no se pueden desactivar desde el escritorio), `upgrade/` (temporal, durante las actualizaciones) y `cache/` (de los plugins de caché, lección 15). La carpeta `database/` es propia de Playground.

### Dentro de un tema de bloques

![La plantilla page.html de Twenty Twenty-Five](img/04-plantilla-page-html.png)

1. La ruta: `wp-content/themes/twentytwentyfive/templates/page.html`.
2. La carpeta **`templates/`**: una plantilla por tipo de página (`404.html`, `archive.html`, `home.html`, `index.html`, `page.html`, `search.html`, `single.html`…). Junto a ella, **`parts/`** (cabecera y pie), **`patterns/`** y **`styles/`**, y los archivos `style.css`, `theme.json` y `functions.php`.
3. Las **partes de plantilla**: `header` y `footer`.
4. Los bloques que muestran el **título** y el **contenido** de la página. Una plantilla es HTML de bloques, como el contenido que viste en la lección 17, pero con bloques «de tema».

Las plantillas se estudian a fondo en el bloque 6 (lecciones 23 y 24). De momento, basta con saber leerlas.

## 3. La base de datos

### Doce tablas

WordPress guarda el contenido en una base de datos **MySQL** o **MariaDB**, organizada en **tablas** (como hojas de cálculo: filas y columnas). Una instalación normal tiene **12 tablas**:

| Tabla | Qué guarda |
|---|---|
| **`wp_posts`** | Entradas, páginas, medios, revisiones, menús, plantillas editadas… (casi todo) |
| `wp_postmeta` | Datos extra de cada fila de `wp_posts` (el texto alternativo de una imagen, la plantilla de una página, los datos de Elementor) |
| **`wp_options`** | Los ajustes del sitio y de los plugins |
| `wp_users` / `wp_usermeta` | Usuarios y sus datos (rol, preferencias) |
| `wp_terms` / `wp_term_taxonomy` / `wp_term_relationships` / `wp_termmeta` | Categorías, etiquetas y qué entradas tienen cada una |
| `wp_comments` / `wp_commentmeta` | Comentarios |
| `wp_links` | Enlaces del antiguo «gestor de enlaces» (casi nunca se usa) |

Las tablas `…meta` siguen siempre el mismo esquema: un **id**, una **clave** (`meta_key`) y un **valor** (`meta_value`). Así cualquier plugin puede guardar datos sin crear tablas nuevas.

### Verla con phpMyAdmin

**phpMyAdmin** es la herramienta clásica para ver y editar una base de datos MySQL. Casi todos los hostings la ofrecen en su panel. Playground también la trae:

![El panel Database de Playground](img/05-panel-database.png)

1. **Developer Tools › Database**.
2. Playground **emula MySQL con SQLite**, una base de datos que cabe en un solo archivo. Para WordPress, y para ti, funciona igual que MySQL.
3. **Open phpMyAdmin** lo abre en una pestaña nueva (también puedes usar **Adminer**, otra herramienta parecida).

![Las tablas de la Biblioteca en phpMyAdmin](img/06-phpmyadmin-tablas.png)

1. **`wp_options`**: 171 filas en la Biblioteca.
2. **`wp_posts`** y **`wp_postmeta`**.
3. Tablas que **no son del núcleo**: las ha creado un plugin (`wp_e_events` es de Elementor; las `wp_yoast_…`, de Yoast SEO). Al borrar un plugin, sus tablas a menudo se quedan.
4. La pestaña **SQL**, para escribir consultas.

> **Solo mirar.** phpMyAdmin permite cambiarlo todo y **no tiene deshacer**. En esta lección solo usarás consultas `SELECT`, que leen sin modificar nada. Los cambios se hacen desde el escritorio de WordPress o con código (lección 20).

### Todo es una entrada

Una **consulta SQL** es una pregunta a la base de datos. Esta cuenta cuántas filas hay de cada tipo en `wp_posts`:

```sql
SELECT post_type, COUNT(*) AS total
FROM wp_posts
GROUP BY post_type
ORDER BY total DESC;
```

![Tipos de contenido guardados en wp_posts](img/07-tipos-de-contenido.png)

1. La consulta.
2. El resultado: no solo hay entradas (`post`) y páginas (`page`). En la misma tabla están las **revisiones**, los **medios** (`attachment`), los elementos de menú (`nav_menu_item`), el menú de bloques (`wp_navigation`), los **estilos globales** (`wp_global_styles`, donde está el CSS adicional de la lección 17), el patrón sincronizado (`wp_block`), la plantilla de Elementor y el formulario de Contact Form 7.

Cada fila tiene un **tipo de contenido** (`post_type`). En la lección 30 crearás los tuyos.

### wp_options: los ajustes

```sql
SELECT option_name, option_value
FROM wp_options
WHERE option_name IN ('siteurl', 'home', 'blogname', 'blogdescription',
  'template', 'stylesheet', 'permalink_structure', 'show_on_front', 'page_on_front');
```

![Algunos ajustes guardados en wp_options](img/08-wp-options.png)

1. **`blogname`** y **`blogdescription`**: el título y la descripción corta de **Ajustes › Generales**.
2. **`siteurl`** y **`home`**: la dirección del sitio. Son las que hay que cambiar al moverlo de sitio (lección 16). En Playground es una dirección interna (`http://127.0.0.1:…`).
3. **`template`** y **`stylesheet`**: el **tema activo**. Si hay un tema hijo (lección 22), `stylesheet` es el hijo y `template`, el padre.

También aparecen `permalink_structure` (`/%postname%/`, lección 4) y `show_on_front` / `page_on_front` (la portada es la página con ID 30, «Inicio», lección 11).

### ¿Dónde se guarda cada cosa?

| Lo que ves en el escritorio | Dónde se guarda |
|---|---|
| Una entrada o una página | Una fila en `wp_posts` (y sus revisiones, más filas) |
| Una imagen | El archivo en `wp-content/uploads/` **y** una fila `attachment` en `wp_posts` |
| El texto alternativo de la imagen | `wp_postmeta` (clave `_wp_attachment_image_alt`) |
| Las categorías y etiquetas | `wp_terms`, `wp_term_taxonomy` y `wp_term_relationships` |
| Ajustes › Generales, Lectura… | `wp_options` |
| El tema activo | `wp_options` (`template` y `stylesheet`) |
| El código del tema o de un plugin | Archivos en `wp-content/themes/` o `wp-content/plugins/` |
| Los estilos globales y el CSS adicional | Una fila `wp_global_styles` en `wp_posts` |
| Una plantilla editada en el editor del sitio | Una fila `wp_template` en `wp_posts` (apartado 5) |

## 4. Qué pasa cuando alguien visita una página

![Los seis pasos de una petición](img/09-recorrido-peticion.png)

1. **Petición.** El navegador pide `/horario/`. El servidor ejecuta `index.php`.
2. **Configuración.** `wp-config.php` conecta con la base de datos y carga `wp-settings.php`, que arranca WordPress.
3. **Plugins y tema.** Se cargan los plugins activos y el `functions.php` del tema. Aquí es donde tu código puede «engancharse» a WordPress (lección 19).
4. **Consulta.** WordPress traduce la dirección en una consulta: «la página con el nombre `horario`». La busca en `wp_posts`.
5. **Plantilla.** Con la **jerarquía de plantillas** elige la plantilla (apartado 5).
6. **HTML.** Convierte los bloques de la plantilla y del contenido en HTML y lo envía al navegador.

### Query Monitor

**Query Monitor** es un plugin para desarrolladores que enseña lo que pasa por dentro en cada página: las consultas a la base de datos, la plantilla, los scripts, los hooks… El sitio de práctica ya lo trae activo (versión 4.1.2, más de 200 000 instalaciones activas).

![Query Monitor en la barra de herramientas](img/11-query-monitor.png)

1. En la barra de herramientas aparecen cuatro cifras: tiempo de generación, memoria, tiempo de base de datos y **número de consultas** (aquí, 91). Al pasar el ratón se abre el menú; al pulsar, el panel.
2. **Consultas de base de datos**: todas las consultas de esta página.
3. **Plantilla**: la plantilla que se ha usado (`templates/page.html`).

![Las consultas a la base de datos](img/13-qm-consultas.png)

1. La consulta SQL. La primera carga de golpe todos los ajustes de `wp_options` que se usan siempre (los de carga automática).
2. **Solicitante**: la función de WordPress que la ha pedido (`wp_load_alloptions()`, `get_option()`…).
3. **Componente**: quién la ha provocado: el núcleo o un plugin concreto. Muy útil para encontrar el plugin que ralentiza la web (lección 15).

> **Solo para desarrollar.** Query Monitor solo se ve con la sesión iniciada como administrador, pero añade trabajo a cada página. Úsalo en local o en pruebas y desactívalo en producción.

## 5. La jerarquía de plantillas

Para mostrar una página, WordPress no usa siempre la misma plantilla: **busca de la más concreta a la más general** y usa **la primera que existe** en el tema.

![La jerarquía de plantillas con cuatro ejemplos](img/10-jerarquia.png)

Por ejemplo, para la página **Horario** (nombre `horario`, ID 1700) busca, en este orden:

1. `page-horario.html`: una plantilla solo para la página con ese **nombre**.
2. `page-1700.html`: solo para la página con ese **ID**.
3. `page.html`: para **todas las páginas**.
4. `singular.html`: para cualquier contenido individual (páginas y entradas).
5. `index.html`: la **red de seguridad**. Todo tema la tiene.

Twenty Twenty-Five no tiene las dos primeras, así que usa `page.html`. Lo puedes comprobar con Query Monitor:

![La pestaña Plantilla de Query Monitor](img/12-qm-plantilla.png)

1. **Plantilla**, en el menú de Query Monitor.
2. **Plantilla de bloque**: la que se ha usado, `templates/page.html`.
3. **Jerarquía de plantilla**: la lista completa, en orden. Para cada nombre busca primero la versión de bloques (`templates/…html`) y después la clásica (`….php`).
4. **Partes de plantilla**: la cabecera y el pie.

Algunas jerarquías frecuentes (en un tema clásico, cambia `.html` por `.php`):

| Qué se visita | Orden de búsqueda |
|---|---|
| Portada | `front-page` → (si es una página estática, la jerarquía de páginas; si son las últimas entradas, `home`) → `index` |
| Página de entradas del blog | `home` → `index` |
| Una entrada | `single-post-{nombre}` → `single-post` → `single` → `singular` → `index` |
| Una página | plantilla elegida en el editor → `page-{nombre}` → `page-{id}` → `page` → `singular` → `index` |
| Una categoría | `category-{nombre}` → `category-{id}` → `category` → `archive` → `index` |
| Una etiqueta | `tag-{nombre}` → `tag-{id}` → `tag` → `archive` → `index` |
| Un autor | `author-{nombre}` → `author-{id}` → `author` → `archive` → `index` |
| Resultados de búsqueda | `search` → `index` |
| Página no encontrada | `404` → `index` |

### Plantillas del tema y plantillas editadas

En un tema de bloques, una plantilla puede venir de dos sitios:

- Del **archivo** del tema (`templates/page.html`).
- De la **base de datos**: cuando creas o editas una plantilla en **Apariencia › Editor › Plantillas** (lección 10), WordPress la guarda en `wp_posts` con el tipo `wp_template` y **no toca el archivo del tema**.

Si existen las dos, **gana la de la base de datos**. «Restablecer» una plantilla en el editor borra esa fila y vuelve el archivo del tema. Por eso tus cambios en el editor del sitio sobreviven a las actualizaciones del tema… y por eso, al cambiar de tema, desaparecen: van ligados a él.

## 6. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-18.json). Se abre en la página **Horario**, con Query Monitor activo. Esta vez el enlace **no oculta** la barra de Playground, porque vas a usar sus herramientas.

**A. Recorre las carpetas.**

1. Pulsa **Developer Tools › Files**.
2. Abre `wp-config.php` y localiza los datos de conexión, `$table_prefix` y `WP_DEBUG`. **No cambies nada.**
3. Despliega `wp-content` y entra en `themes/twentytwentyfive/templates/`. Abre `page.html` y localiza la cabecera, el título, el contenido y el pie.
4. Entra en `plugins/biblioteca-practicas/`: es el archivo que editaste en la lección 17.
5. Entra en `uploads/` y abre la carpeta del año y el mes en que abriste Playground (por ejemplo, `2026/12/`): busca los tamaños que WordPress creó de `fachada-biblioteca.jpg`.
6. Cierra el explorador con **Esc**.

**B. Asómate a la base de datos.**

1. **Developer Tools › Database › Open phpMyAdmin**. Se abre en otra pestaña.
2. Cuenta las tablas: ¿cuáles son del núcleo y cuáles de plugins?
3. Pulsa **SQL**, escribe la consulta de los tipos de contenido (apartado 3) y pulsa **Go**.
4. Vacía el cuadro con **Clear** y ejecuta la consulta de `wp_options`. Comprueba que `blogname` es el título del sitio.
5. Pulsa **wp_posts** en la lista de tablas y después **Browse**: busca la fila de la página **Horario** (ID 1700) y mira su `post_content`: es el HTML de bloques de la lección 17.

**C. Observa una visita con Query Monitor.**

1. Vuelve a la pestaña de Playground, a la página **Horario**.
2. Pulsa las cifras de Query Monitor en la barra de herramientas y abre **Plantilla**. Anota la plantilla usada y la jerarquía.
3. Abre **Consultas de base de datos** y, en **Componente**, filtra por **Núcleo de WordPress** y luego por un plugin. ¿Cuál hace más consultas?

**D. Crea una plantilla solo para Horario.**

1. Ve a **Apariencia › Editor › Plantillas** y pulsa **Añadir plantilla**.

   ![El diálogo Añadir plantilla](img/14-anadir-plantilla.png)

   1. **Páginas**: una plantilla para una página concreta (o para todas).
   2. **Plantilla personalizada**: una plantilla que luego eliges a mano en cada página.

2. Pulsa **Páginas**, escribe `Horario` en el buscador y elige la página.

   ![Elegir la página de la nueva plantilla](img/15-plantilla-una-pagina.png)

   1. El buscador de páginas.
   2. La lista: la plantilla se usará **solo** para la página que elijas.

3. Si el editor te ofrece empezar con un patrón, elige el contenido de respaldo (la plantilla de páginas del tema) o pulsa **Saltar**.
4. Encima del título de la página, añade un párrafo: *Esta página usa su propia plantilla: page-horario.* Dale la clase `aviso-destacado` en **Bloque › Avanzado** (la creaste en la lección 17).
5. **Guardar**. Abre la página **Horario** y mira Query Monitor › **Plantilla**.

![La página Horario con su propia plantilla](img/16-resultado.png)

1. El párrafo, que solo aparece en esta página.
2. **Plantilla de bloque**: ahora es `twentytwentyfive//page-horario`, un enlace al editor del sitio: viene de la **base de datos**, no de un archivo.
3. Es la **primera** de la jerarquía: tiene prioridad sobre `page.html`.

**E. Encuéntrala en la base de datos.** En phpMyAdmin (recarga la pestaña), ejecuta:

```sql
SELECT ID, post_name, post_title, post_type
FROM wp_posts
WHERE post_type IN ('wp_template', 'wp_template_part', 'wp_global_styles', 'wp_navigation');
```

Verás la fila `page-horario` de tipo `wp_template`. Vuelve a **Files**: en `themes/twentytwentyfive/templates/` **no** hay ningún archivo `page-horario.html`.

Puedes comparar con la [solución en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-18-solucion.json), que se abre en la página Horario con la plantilla ya creada.

## 7. Ejercicio

En el mismo sitio de práctica:

1. Con Query Monitor, averigua qué plantilla usa WordPress en cada caso y escribe su jerarquía: la **portada**, una **entrada**, la categoría **Noticias** (`/category/noticias/`), una **búsqueda** (`/?s=libro`) y una dirección que **no existe** (`/no-existe/`).
2. En phpMyAdmin, busca en `wp_postmeta` el texto alternativo de la foto del rincón de lectura (clave `_wp_attachment_image_alt`). Pista: `SELECT post_id, meta_value FROM wp_postmeta WHERE meta_key = '_wp_attachment_image_alt';`
3. Crea en el editor del sitio una plantilla **Archivos de categorías › Noticias** con un encabezado propio, y comprueba con Query Monitor que se usa en `/category/noticias/` pero no en las demás categorías.
4. Para cada uno de estos elementos, di si está en un **archivo**, en la **base de datos** o en los dos, y dónde exactamente: la foto de la fachada, el horario del shortcode `[horario]`, el CSS adicional, el menú principal y la plantilla `page.html`.

## 8. Resumen

- Un sitio WordPress = **archivos** + **`wp-config.php`** + **base de datos**.
- **Nunca** se toca el núcleo (`wp-admin`, `wp-includes`). Lo tuyo va en **`wp-content`**: `themes`, `plugins`, `uploads`, `languages`.
- La base de datos tiene **12 tablas** con el prefijo `wp_`. **`wp_posts`** guarda casi todo (cada fila con su `post_type`); **`wp_options`**, los ajustes; las tablas **`…meta`**, los datos extra.
- Una visita: `index.php` → `wp-config.php` → plugins y tema → **consulta** → **plantilla** → HTML.
- La **jerarquía de plantillas** va de lo concreto a lo general y termina en **`index`**. Las plantillas editadas en el editor del sitio (`wp_template`) ganan a los archivos del tema.
- Herramientas: **Query Monitor** (plantilla y consultas) y **phpMyAdmin** (la base de datos). Solo `SELECT` mientras aprendes.

## 9. Autoevaluación

1. Actualizas WordPress y desaparece un cambio que hiciste en `wp-includes`. ¿Por qué, y dónde tendrías que haberlo hecho?
2. ¿En qué tabla está el título de una página? ¿Y el título del sitio?
3. ¿Qué datos de `wp_options` hay que cambiar al mover un sitio a otra dirección?
4. Twenty Twenty-Five tiene `page.html` e `index.html`. ¿Qué plantilla usa para la página con nombre `contacto`? ¿Y si creas `page-contacto.html`?
5. Editas la plantilla «Entradas individuales» en el editor del sitio. ¿Se modifica el archivo `single.html` del tema? ¿Dónde se guarda el cambio?
6. ¿Para qué sirve Query Monitor y por qué no conviene dejarlo activo en producción?

<details>
<summary>Ver las respuestas</summary>

1. Porque `wp-includes` es parte del núcleo y cada actualización lo sustituye. Los cambios van en `wp-content`: en un tema (mejor, un tema hijo) o en un plugin.
2. El título de una página, en `wp_posts` (columna `post_title`). El del sitio, en `wp_options` (`blogname`).
3. `siteurl` y `home` (y, además, las direcciones que haya dentro del contenido, como hiciste en la lección 16).
4. `page.html`, porque no existe `page-contacto.html` ni `page-{id}.html`. Si creas `page-contacto.html`, gana esa, porque es más concreta.
5. No. Se guarda en la base de datos, en `wp_posts`, con el tipo `wp_template`, y tiene prioridad sobre el archivo. «Restablecer» la borra y vuelve el archivo del tema.
6. Para ver la plantilla, las consultas, los scripts y otros datos internos de cada página. Añade trabajo a cada visita y muestra información interna: es una herramienta para local o pruebas.

</details>

---

Fuentes: [WordPress 7.2 «Vince»](https://wordpress.org/news/2026/12/vince/) · [Jerarquía de plantillas (Theme Handbook)](https://developer.wordpress.org/themes/basics/template-hierarchy/) · [La base de datos de WordPress (Learn WordPress)](https://learn.wordpress.org/tutorial/the-wordpress-database/) · [wp-config.php](https://developer.wordpress.org/advanced-administration/wordpress/wp-config/) · [Query Monitor](https://wordpress.org/plugins/query-monitor/) · [Playground: nuevo controlador SQLite](https://make.wordpress.org/playground/2025/06/13/introducing-a-new-sqlite-driver-for-wordpress/)
