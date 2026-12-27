# Lección 16: Pasar un sitio de local a producción

*Tutorial de WordPress · Bloque 4: Administración · Versión de referencia: WordPress 7.2, All-in-One WP Migration 7 y Better Search Replace 1.4*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-16.json) · [«producción» de práctica](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-16-produccion.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Hasta ahora has construido la *Biblioteca del barrio* en un entorno de pruebas. En esta lección la publicas: la llevas de tu ordenador a un hosting con dominio propio. Al acabar sabrás:

- Diferenciar el sitio **local** del sitio **en producción** y saber **qué viaja** en una migración: archivos y base de datos.
- Preparar el sitio antes de moverlo con una **lista de comprobación**.
- Elegir un **método**: plugin de migración, herramienta del hosting o migración manual.
- **Exportar e importar** un sitio completo con **All-in-One WP Migration**.
- **Cambiar la dirección** del sitio en la base de datos con **Better Search Replace**, sin romper los datos serializados.
- Repasar lo que hay que hacer **después de publicar**: visibilidad, HTTPS, correo, caché, copias y seguridad.

Duración: 90 minutos. Necesitas: los dos enlaces de Playground de la práctica guiada (la Biblioteca al terminar la lección 15, todavía con enlaces de su dirección local, y un WordPress vacío que hace de hosting).

## 1. Local y producción

Un sitio **en local** funciona solo en tu ordenador (Studio, LocalWP o Playground, lección 2). Un sitio **en producción** está en un hosting, con un dominio y HTTPS, y lo ve todo el mundo.

![Qué viaja del sitio local al de producción y qué cambia](img/01-local-a-produccion.png)

Un sitio de WordPress son **dos cosas**, y las dos tienen que viajar:

| Parte | Qué contiene | Dónde está |
|---|---|---|
| **Archivos** | WordPress, `wp-config.php`, y la carpeta `wp-content`: temas, plugins y medios (`uploads`) | En el disco del servidor |
| **Base de datos** | Entradas, páginas, ajustes, usuarios, menús, comentarios y los ajustes de los plugins | En MySQL o MariaDB |

Y **una cosa cambia**: la **dirección**. En local la Biblioteca es `http://biblioteca.local`; en producción será, por ejemplo, `https://bibliotecadelbarrio.es`. WordPress guarda esa dirección en la base de datos, en los ajustes y **dentro del contenido** (enlaces e imágenes). Si no se cambia en todos los sitios, aparecen imágenes rotas y enlaces que llevan a tu ordenador.

> **Idea clave:** migrar = copiar **archivos + base de datos** y cambiar la **dirección antigua por la nueva** en toda la base de datos.

### Qué necesita el hosting

Antes de contratar, comprueba que el hosting cumple los [requisitos recomendados de WordPress](https://wordpress.org/about/requirements/): **PHP 8.3 o superior**, **MySQL 8.4 o MariaDB 10.11** o superior y **HTTPS**. Casi todos ofrecen además un **certificado gratuito** (Let's Encrypt), **copias diarias** y un **entorno de pruebas** (*staging*) para ensayar cambios.

## 2. Antes de mover nada: la lista de comprobación

Cuanto más limpio esté el sitio, más pequeño y fiable será el paquete.

1. **Salud del sitio** (**Herramientas › Salud del sitio**): corrige los errores críticos.
2. **Actualiza** WordPress, temas y plugins (lección 14).
3. **Limpia**: borra plugins y temas que no uses, borradores viejos, comentarios de spam y medios sin usar.
4. **Haz una copia de seguridad** completa (lección 14). Es tu salida de emergencia.
5. **Anota** la dirección local exacta (`http://` o `https://`, con o sin `www`): la necesitarás para el buscar y reemplazar.
6. Si el sitio ya está en marcha, avisa a quien lo use y **no edites** contenido mientras dura la migración.

![Salud del sitio antes de migrar](img/02-salud-del-sitio.png)

1. El estado general: **Necesita mejoras**.
2. Los **errores críticos**: arréglalos antes de mover el sitio.
3. Las **mejoras recomendadas**: muchas, como borrar temas inactivos, hacen el paquete más pequeño. Otras (caché, Opcode) dependen del servidor y cambiarán en el hosting.

## 3. Tres maneras de mover un sitio

| Método | Cómo funciona | Cuándo usarlo |
|---|---|---|
| **Plugin de migración** | Empaqueta archivos y base de datos en un archivo, lo instalas en un WordPress vacío del hosting y lo importas. Cambia la dirección del sitio solo. | Sitios pequeños y medianos. Lo más sencillo para empezar. |
| **Herramienta del hosting o del entorno local** | **WordPress Studio** tiene **Sync**: sube y baja el sitio a WordPress.com o Pressable, y puedes elegir qué partes sincronizar. **LocalWP** tiene **Connect**, solo para WP Engine y Flywheel. Muchos hostings tienen su propio migrador. | Si tu hosting lo ofrece: es lo más rápido. |
| **Manual** | Subes los archivos por **SFTP**, exportas la base de datos a un `.sql` y la importas con **phpMyAdmin**, editas `wp-config.php` y haces el buscar y reemplazar. | Sitios grandes, o cuando nada de lo anterior funciona. Con WP-CLI es más cómodo (lección 21). |

Los plugins más usados son **All-in-One WP Migration** (más de 5 millones de instalaciones activas) y **Duplicator** (más de 1 millón). Los dos tienen versión gratuita.

> **Ojo:** **Herramientas › Exportar** de WordPress (el archivo XML) **no es una migración**: solo lleva entradas, páginas, comentarios y menús. No lleva ajustes, temas, plugins, widgets ni los ajustes del editor del sitio.

## 4. Exportar con All-in-One WP Migration

En el sitio local: **Plugins › Añadir plugin**, busca **All-in-One WP Migration**, instálalo y actívalo. Aparece en el menú lateral.

![Exportar el sitio a un archivo](img/03-exportar-a.png)

1. **Buscar por… Reemplazar con…**: puede cambiar textos mientras exporta. No hace falta para cambiar la dirección: el plugin la cambia solo al importar.
2. **Exportar sitio a**: abre la lista de destinos. Casi todos (Google Drive, FTP, Dropbox…) son de pago.
3. **Archivo**: el gratuito. Genera un único archivo `.wpress` con todo el sitio.

En **Opciones avanzadas** puedes dejar fuera, por ejemplo, la biblioteca de medios o los comentarios de spam.

![El archivo .wpress listo para descargar](img/04-descargar-wpress.png)

1. Pulsa **Descargar** y guarda el archivo. Su tamaño depende sobre todo de los medios y los plugins.

El plugin guarda también una copia en **All-in-One WP Migration › Copias de seguridad**.

## 5. Importar en el hosting

En el hosting instala un **WordPress vacío** (casi todos tienen un instalador de un clic), con el **mismo idioma**. Después:

1. Instala y activa **All-in-One WP Migration**.
2. **All-in-One WP Migration › Importar**.
3. Arrastra el `.wpress` o pulsa **Importar de › Archivo**.
4. El plugin avisa de que **sobrescribirá** todo el sitio: pulsa **Continuar**.
5. Al terminar, **vuelve a iniciar sesión con el usuario y la contraseña del sitio local** (los usuarios también se han copiado) y guarda **Ajustes › Enlaces permanentes** dos veces, como pide el plugin.

![La pantalla de importación del sitio vacío](img/05-importar-sitio.png)

1. La zona donde **arrastrar** el archivo `.wpress`.
2. **Importar de**: el origen. El gratuito es **Archivo**.
3. El **límite de subida**: lo fija el hosting. Si tu archivo es más grande, súbelo de otra manera (el plugin explica cómo) o usa otro método.

## 6. La dirección antigua: buscar y reemplazar

All-in-One WP Migration cambia la dirección del sitio, pero a veces quedan **restos** de la antigua: enlaces escritos a mano, imágenes insertadas con la dirección completa, ajustes de plugins… Por ejemplo, en la página *Quiénes somos*:

![Restos de la dirección local en la página Quiénes somos](img/06-enlaces-rotos.png)

1. Debajo de este párrafo tendría que haber una **foto de la fachada**, pero no se ve: su dirección empieza por `http://biblioteca.local`.
2. El enlace a **Servicios** lleva a `http://biblioteca.local/servicios/`, que solo existía en el ordenador de quien hizo la web.

Para encontrarlos todos, usa **Better Search Replace** (más de 1 millón de instalaciones). Busca un texto en las tablas de la base de datos que elijas y lo reemplaza.

> **¿Por qué no con una consulta SQL?** Muchos plugins guardan sus ajustes como **datos serializados**: un texto que incluye la **longitud** de cada valor, como `s:23:"http://biblioteca.local"`. Si cambias el texto sin cambiar el número, el ajuste se rompe y se pierde. Better Search Replace (y WP-CLI) recalculan esas longitudes.

![Better Search Replace con la dirección antigua y la nueva](img/07-bsr-formulario.png)

1. **Buscar**: la dirección antigua, exacta y **sin barra final**.
2. **Sustituir con**: la dirección nueva, también sin barra final.
3. **Seleccionar tablas**: `wp_options`, `wp_posts` y `wp_postmeta` cubren lo habitual. Con `Ctrl + clic` eliges varias; para no dejarte nada, elígelas todas.

Más abajo deja marcado **Ejecutar como un simulacro** y pulsa **Ejecutar búsqueda/sustitución**. El simulacro **no cambia nada**: solo cuenta lo que cambiaría.

![El resultado del simulacro](img/08-bsr-simulacro.png)

1. El resumen: tablas revisadas, **celdas que se cambiarán** y cambios hechos (0, porque es un simulacro). Pulsa **Click here** para ver el detalle.

![El detalle por tabla](img/09-bsr-detalles.png)

1. `wp_options`: **1** celda. Es un ajuste **serializado** (`biblioteca_ajustes`).
2. `wp_posts`: **4** celdas. Son la foto y los enlaces escritos en el contenido.

Si las cifras tienen sentido, **haz una copia de seguridad**, desmarca **Ejecutar como un simulacro** y vuelve a ejecutar. No marques **Reemplaza los GUID**: el GUID es un identificador interno de cada entrada y no debe cambiar.

> **Importante:** no hay botón de deshacer. La copia de seguridad del paso anterior es la única marcha atrás.

### Las dos direcciones del sitio

La dirección principal está en **Ajustes › Generales**:

![Las dos direcciones en Ajustes generales](img/10-ajustes-generales.png)

1. **Dirección de WordPress (URL)** (dónde están los archivos de WordPress) y **Dirección del sitio (URL)** (la que escriben los visitantes). Casi siempre son iguales. Aparecen en gris cuando están fijadas en `wp-config.php` (`WP_HOME` y `WP_SITEURL`), como en Playground.

> **Cuidado:** si las cambias aquí y te equivocas, no podrás entrar en el escritorio. La solución es poner la dirección correcta en `wp-config.php` con `define( 'WP_HOME', 'https://…' );` y `define( 'WP_SITEURL', 'https://…' );`.

## 7. Después de publicar

Con el sitio ya en el hosting, repasa esta lista:

| Qué | Dónde | Por qué |
|---|---|---|
| **Visibilidad en buscadores** | **Ajustes › Lectura** | En local se suele marcar «Pedir a los motores de búsqueda que no indexen este sitio». En producción, **desmárcalo**. |
| **Enlaces permanentes** | **Ajustes › Enlaces permanentes › Guardar cambios** | Regenera las reglas del servidor. Arregla muchos errores 404 tras la migración. |
| **HTTPS** | Panel del hosting | Activa el certificado y comprueba que la dirección empieza por `https://` y que no hay avisos de «contenido mixto». |
| **Correo** | Plugin SMTP (lección 12) | Muchos hostings no entregan bien el correo de PHP: los formularios de contacto no llegan. Prueba el formulario. |
| **Caché** | Hosting o plugin (lección 15) | En local no había caché; en producción, sí. |
| **Search Console** | [search.google.com/search-console](https://search.google.com/search-console/about) | Da de alta el dominio y envía el mapa del sitio (lección 15). |
| **Copias automáticas** | UpdraftPlus o el hosting (lección 14) | Programa copias diarias fuera del servidor. |
| **Seguridad** | `wp-config.php` | `define( 'DISALLOW_FILE_EDIT', true );` (sin editor de archivos) y `WP_DEBUG` en `false`. |

![La visibilidad en buscadores, en Ajustes de lectura](img/11-lectura-visibilidad.png)

1. **Visibilidad en los motores de búsqueda**: en producción, sin marcar.
2. **Guardar cambios**.

Por último, **navega por todo el sitio** como un visitante: menú, páginas, entradas, imágenes, formularios y versión móvil.

## 8. Práctica guiada

Vas a usar **dos** sitios de Playground. Ábrelos en dos pestañas:

- **Local**: [la Biblioteca](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-16.json). Es la web de la lección 15, hecha en un ordenador con la dirección `http://biblioteca.local`. Se abre en **Salud del sitio**.
- **Producción**: [un WordPress vacío](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-16-produccion.json) llamado «Mi sitio en producción», con All-in-One WP Migration instalado. Hace de hosting. Se abre en **Importar**.

**A. Preparar.** En el sitio local, revisa **Salud del sitio**: apunta el error crítico y las mejoras. En **Escritorio › Actualizaciones**, mira qué hay pendiente. En **Apariencia › Temas**, borra los temas que no uses (deja Twenty Twenty-Five, el activo).

**B. Exportar.** En el sitio local, instala y activa **All-in-One WP Migration**. Ve a **All-in-One WP Migration › Exportar**, pulsa **Exportar sitio a › Archivo** y, cuando termine, **Descargar**. El archivo puede tardar un poco: lleva Elementor y varios plugins.

**C. Importar.** En la pestaña de producción, arrastra el `.wpress` a la zona de importación (o **Importar de › Archivo**) y pulsa **Continuar**. Al acabar, inicia sesión con **admin** / **password** (el usuario del sitio local) y guarda **Ajustes › Enlaces permanentes** dos veces. Abre la portada: ya es la Biblioteca. Si tu navegador no puede con un archivo tan grande, salta este paso: el D funciona igual en el sitio local.

**D. Buscar y reemplazar.** En el sitio importado (o en el local):

1. Abre **Quiénes somos** y comprueba que la foto no se ve y que el enlace a Servicios no funciona.
2. En **Ajustes › Generales**, copia la **Dirección del sitio (URL)**. Es la dirección «de producción» de tu Playground.
3. Instala y activa **Better Search Replace**. Ve a **Herramientas › Better Search Replace**.
4. **Buscar**: `http://biblioteca.local`. **Sustituir con**: la dirección que has copiado, sin barra final. Elige las tablas `wp_options`, `wp_posts` y `wp_postmeta`.
5. Ejecuta el **simulacro**: deben salir **5 celdas**. Mira el detalle.
6. Desmarca **Ejecutar como un simulacro** y ejecuta de nuevo.
7. Vuelve a **Quiénes somos**: la foto se ve y el enlace a Servicios funciona. Comprueba también los enlaces del final de la entrada «Abrimos el rincón de lectura del parque».

**E. Después de publicar.** En **Ajustes › Lectura**, comprueba que **no** está marcada la casilla de los buscadores. Guarda **Ajustes › Enlaces permanentes**. Repasa la tabla del apartado 7 y anota qué harías en un hosting de verdad (HTTPS, correo, caché, Search Console, copias y `wp-config.php`).

## 9. Ejercicio

1. Escribe tu propia **lista de comprobación** de migración (antes, durante y después) en una página privada de la Biblioteca.
2. Compara tres hostings: precio, versión de PHP y de base de datos, certificado gratuito, copias, *staging* y si migran el sitio por ti.
3. En el sitio de práctica, vuelve a abrir Better Search Replace y busca `biblioteca.local` (sin `http://`) con un simulacro. ¿Queda algo? ¿Qué es? (Pista: el correo de `biblioteca_ajustes`.) Decide si hay que cambiarlo y con qué.
4. Explica con tus palabras por qué no hay que cambiar la dirección con una consulta SQL `REPLACE`.

## 10. Resumen

- Un sitio son **archivos + base de datos**. Migrar es copiar las dos cosas y **cambiar la dirección**.
- **Antes**: Salud del sitio, actualizar, limpiar, **copia de seguridad**, anotar la dirección local.
- **Métodos**: plugin (All-in-One WP Migration, Duplicator), herramienta del hosting o del entorno (Studio Sync, Local Connect) o manual (SFTP + phpMyAdmin + `wp-config.php`).
- La exportación XML de WordPress **no** es una migración completa.
- **Better Search Replace**: simulacro primero, copia de seguridad, y respeta los **datos serializados**. No toques los GUID.
- **Después**: visibilidad en buscadores, enlaces permanentes, HTTPS, correo SMTP, caché, Search Console, copias y `DISALLOW_FILE_EDIT`.

## 11. Autoevaluación

1. ¿Qué dos partes de un sitio de WordPress hay que mover?
2. ¿Por qué no basta con **Herramientas › Exportar**?
3. Tras migrar, las imágenes de una página no se ven y apuntan a `http://biblioteca.local`. ¿Qué ha pasado y cómo lo arreglas?
4. ¿Qué es un dato serializado y por qué se rompe con un `REPLACE` de SQL?
5. ¿Para qué sirve la opción **Ejecutar como un simulacro**?
6. Has publicado el sitio y Google no lo muestra después de semanas. ¿Qué ajuste miras primero?

<details>
<summary>Ver las respuestas</summary>

1. Los **archivos** (WordPress, `wp-config.php` y `wp-content`: temas, plugins y medios) y la **base de datos**.
2. Porque el XML solo lleva el contenido (entradas, páginas, comentarios y menús). No lleva ajustes, temas, plugins, widgets ni medios.
3. La dirección antigua sigue escrita en el contenido. Se arregla con un **buscar y reemplazar** (Better Search Replace o WP-CLI) de la dirección local por la de producción, tras una copia de seguridad.
4. Un texto que guarda un valor junto con su **longitud** (`s:23:"…"`). Si cambias el texto sin cambiar el número, PHP no puede leerlo y el ajuste se pierde.
5. Para ver **cuántos** cambios se harían, y dónde, **sin cambiar nada**.
6. **Ajustes › Lectura**: que no esté marcada «Pedir a los motores de búsqueda que no indexen este sitio». Después, Search Console.

</details>

---

Fuentes: [Requisitos de WordPress](https://wordpress.org/about/requirements/) · [Mover WordPress (documentación)](https://developer.wordpress.org/advanced-administration/upgrade/migrating/) · [Cambiar la URL del sitio](https://developer.wordpress.org/advanced-administration/upgrade/migrating/#changing-your-domain-name-and-urls) · [All-in-One WP Migration](https://wordpress.org/plugins/all-in-one-wp-migration/) · [Duplicator](https://wordpress.org/plugins/duplicator/) · [Better Search Replace](https://wordpress.org/plugins/better-search-replace/) · [WordPress Studio Sync](https://developer.wordpress.com/docs/developer-tools/studio/sync/)
