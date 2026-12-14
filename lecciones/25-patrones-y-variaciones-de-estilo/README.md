# Lección 25: Patrones propios y variaciones de estilo

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince», `theme.json` versión 3 (capturas tomadas el 14 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-25.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-25-solucion.json) · [código del tema](../../playground/codigo/leccion-25/barrio/) · [índice del curso](../../README.md)

## Objetivos

Barrio ya tiene plantillas y partes (lección 24). Ahora le darás dos cosas que tienen los temas que se publican: **diseños listos para insertar** y **varios aspectos para elegir**. Al acabar sabrás:

- Crear **patrones de tema** como archivos PHP en la carpeta `patterns/`, con su cabecera y textos traducibles.
- Decidir dónde aparece cada patrón: en el insertador, como **contenido inicial** de una página nueva, oculto o dentro de una plantilla con `wp:pattern`.
- Crear **variaciones de estilo** en `styles/`: un aspecto completo, una variación solo de color y un **estilo de sección** para grupos y columnas.
- Saber qué pasa cuando alguien elige una variación en el editor.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica (Barrio tal como quedó en la lección 24).

## 1. Qué es un patrón de tema

En la lección 6 creaste patrones desde el editor: se guardan en la base de datos, y los sincronizados cambian a la vez en todas partes. Un **patrón de tema** es lo mismo, un trozo de bloques listo para insertar, pero vive **en un archivo del tema**. Eso tiene tres ventajas:

- Viaja con el tema: quien lo instala recibe los patrones.
- Puede llevar PHP: textos traducibles, la fecha actual, la dirección de una imagen del tema.
- Nadie lo rompe por accidente: el editor lo muestra con un candado.

Al insertarlo, los bloques se copian en la página y se editan como cualquier otro: **no está sincronizado**. Si cambias el archivo, lo ya insertado no cambia.

## 2. Un patrón = un archivo en `patterns/`

![Un patrón es un archivo en patterns/](img/01-patrones.png)

WordPress registra solo cada archivo `.php` de la carpeta `patterns/` del tema. No hace falta código en `functions.php`. El archivo tiene dos partes: una **cabecera** en un comentario PHP y, debajo, el **marcado de bloques** (lo mismo que ves en el editor de código):

```php
<?php
/**
 * Title: Franja azul con botón
 * Slug: barrio/franja-azul
 * Categories: banner, call-to-action
 * Keywords: franja, destacado, portada
 * Description: Franja azul a todo el ancho con un titular, un párrafo y un botón.
 * Viewport Width: 1280
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"azul","textColor":"blanco","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-blanco-color has-azul-background-color has-text-color has-background">
	<!-- wp:heading -->
	<h2 class="wp-block-heading"><?php esc_html_e( 'Escribe aquí el titular', 'barrio' ); ?></h2>
	<!-- /wp:heading -->
	…
</div>
<!-- /wp:group -->
```

Las claves de la cabecera:

| Clave | Para qué sirve | ¿Obligatoria? |
|---|---|---|
| `Title` | Nombre que se ve en el insertador | Sí |
| `Slug` | Identificador único: `tema/nombre` | Sí |
| `Categories` | Categorías del insertador, separadas por comas (`banner`, `call-to-action`, `text`, `featured`, `footer`, `header`…) | No |
| `Keywords` | Palabras para el buscador del insertador | No |
| `Description` | Texto de ayuda (lo leen también los lectores de pantalla) | No |
| `Viewport Width` | Ancho en píxeles de la miniatura | No |
| `Inserter` | `no` lo oculta del insertador | No |
| `Block Types` | Bloques a los que se ofrece; `core/post-content` lo convierte en contenido inicial | No |
| `Post Types` | Tipos de contenido donde se ofrece (`page`, `post`…) | No |
| `Template Types` | Plantillas donde se ofrece (`404`, `single`…) | No |

> **Traducible desde el principio.** Cada texto va dentro de `esc_html_e( 'texto', 'barrio' )`: lo escribe en pantalla, lo escapa y permite traducirlo con el dominio `barrio`. Lo verás a fondo en la lección 27.

## 3. Dónde aparece cada patrón

La misma carpeta sirve para cuatro usos. Los decide la cabecera:

**En el insertador.** Con `Categories`, el patrón sale en **Insertador › Patrones**, en la categoría que digas. «Franja azul con botón» va en Banners y en Llamada a la acción:

![La franja en Insertador › Patrones › Banners](img/04-banners.png)

1. El patrón del tema, el primero de la categoría Banners, con su miniatura. Debajo están los del directorio de WordPress.org.

Al hacer clic se insertan sus bloques en la página:

![El patrón insertado](img/05-insertado.png)

1. Los bloques del patrón, ya con los colores de Barrio: se editan como cualquier otro.
2. La barra del grupo ofrece **Editar el patrón** y **Estilos aleatorios**, pero lo insertado ya no depende del archivo.

**Como contenido inicial de una página.** Con `Block Types: core/post-content` (y `Post Types: page`), el patrón se ofrece para empezar una página nueva. En WordPress 7.2 aparece en la categoría **Contenido inicial** del insertador:

![El patrón en Contenido inicial](img/06-contenido-inicial.png)

1. La categoría **Contenido inicial**, que solo sale cuando hay patrones de este tipo.
2. «Página de una actividad», el patrón de Barrio.

El editor también tiene una ventana «Elige un patrón» que se abre al crear una página. Depende de **Opciones › Preferencias › Generales › Mostrar patrones de inicio**:

![La preferencia Mostrar patrones de inicio](img/07-preferencias.png)

1. La preferencia. Si está apagada, no sale la ventana, pero el patrón sigue en Contenido inicial.

> **Ojo:** en nuestras pruebas con WordPress 7.2 la ventana no siempre aparece, aunque la preferencia esté activa. No dependas de ella: la categoría Contenido inicial funciona siempre.

**Oculto.** Con `Inserter: no`, el patrón no sale en el insertador ni en la lista de patrones. Sirve para piezas que solo usa el tema.

**Dentro de una plantilla o una parte.** Cualquier patrón se incluye con el bloque **Patrón**:

```html
<!-- wp:pattern {"slug":"barrio/pie"} /-->
```

Así el pie de Barrio sale de `patterns/pie.php` y puede usar PHP, cosa que un archivo `.html` no puede: el año se calcula con `wp_date( 'Y' )` y nunca se queda viejo.

En **Apariencia › Editor › Patrones** ves los patrones de tema junto a los tuyos:

![Los patrones en el editor del sitio](img/03-patrones-editor.png)

1. **Todos los patrones** y, debajo, las categorías con su número.
2. Los patrones de Barrio: candado («Los patrones del tema no se pueden editar») y **No sincronizado**. El pie no está: es `Inserter: no`.
3. «Aviso para socios», un patrón creado en el editor: este sí está **Sincronizado**.

## 4. Variaciones de estilo

![Tres tipos de variación](img/02-variaciones.png)

`theme.json` define el aspecto por defecto. En la carpeta `styles/` puedes añadir **variaciones**: archivos JSON con la misma estructura que **sustituyen solo lo que traen**. WordPress los lee solos. Hay tres tipos:

**Una variación de estilo completa.** Cambia colores, tipografía, elementos… Aparece en **Estilos › Ver estilos** como un aspecto entero. `styles/noche.json` invierte la paleta:

```json
{
	"$schema": "https://schemas.wp.org/wp/6.7/theme.json",
	"version": 3,
	"title": "Noche",
	"settings": {
		"color": {
			"palette": [
				{ "slug": "papel",  "name": "Papel",  "color": "#14181B" },
				{ "slug": "tinta",  "name": "Tinta",  "color": "#F0F0F1" },
				{ "slug": "azul",   "name": "Azul",   "color": "#8FA0FF" },
				{ "slug": "rojo",   "name": "Rojo",   "color": "#F86368" },
				{ "slug": "gris",   "name": "Gris",   "color": "#A7AAAD" },
				{ "slug": "blanco", "name": "Blanco", "color": "#1D2327" }
			]
		}
	},
	"styles": {
		"typography": { "lineHeight": "1.7" },
		"elements": { "link": { "typography": { "textDecoration": "none" } } }
	}
}
```

> **Por qué funciona:** en la lección 23 nombraste los colores por su **función** (`papel` es el fondo, `tinta` el texto), no por su aspecto. Por eso, para un modo oscuro basta con cambiar el valor: `papel` pasa a ser casi negro y todos los bloques que lo usan cambian a la vez. Si el color se llamara `blanco-roto`, la variación sería un lío. (El color `blanco` se usa para texto sobre azul: en Noche pasa a oscuro porque el azul se aclara.)

**Una variación de color.** Si el archivo solo trae `settings.color.palette`, WordPress lo trata como **variación de color** y la muestra aparte, en **Ver estilos › Variaciones de color**. `styles/bosque.json` cambia el azul por un verde. Lo mismo pasa con un archivo que solo trae tipografía: sale como variación de tipografía.

![Ver estilos con Noche y Bosque](img/09-ver-estilos.png)

1. «Noche», la variación completa, junto a «Por defecto».
2. «Bosque», en **Variaciones de color**.

Al pasar o hacer clic sobre Noche, la vista previa cambia al momento:

![Vista previa de Noche](img/10-noche.png)

1. La variación elegida.
2. El sitio con la paleta invertida: fondo oscuro, texto claro, la franja en azul claro con texto oscuro.

**Un estilo de sección.** Desde WordPress 6.6, un archivo con `blockTypes` no cambia el sitio entero: crea un **estilo de bloque** que se elige en el panel **Estilos** del bloque. Puede ir en una subcarpeta. `styles/secciones/oscura.json`:

```json
{
	"$schema": "https://schemas.wp.org/wp/6.7/theme.json",
	"version": 3,
	"title": "Sección oscura",
	"slug": "seccion-oscura",
	"blockTypes": [ "core/group", "core/columns" ],
	"styles": {
		"color": { "background": "var:preset|color|tinta", "text": "var:preset|color|papel" },
		"spacing": { "padding": { "top": "var:preset|spacing|40", "right": "var:preset|spacing|40", "bottom": "var:preset|spacing|40", "left": "var:preset|spacing|40" } },
		"elements": {
			"heading": { "color": { "text": "var:preset|color|papel" } },
			"link":    { "color": { "text": "var:preset|color|papel" } },
			"button":  { "color": { "background": "var:preset|color|papel", "text": "var:preset|color|tinta" } }
		}
	}
}
```

A diferencia de un color de fondo puesto a mano, el estilo de sección también cambia los **elementos de dentro** (títulos, enlaces, botones), y si mañana cambias la paleta, todas las secciones oscuras cambian con ella.

![El estilo Sección oscura en un grupo](img/11-seccion-oscura.png)

1. **Sección oscura** en el panel Estilos del bloque Grupo.
2. El grupo, ya oscuro y con relleno.

En el marcado, el bloque solo lleva una clase: `"className":"is-style-seccion-oscura"`. Así lo usa el patrón «Horario de la biblioteca».

## 5. El editor gana y guarda en la base de datos

Las variaciones del tema son **propuestas**. Cuando alguien elige «Noche» en **Estilos** y guarda, WordPress copia esos valores a los **estilos globales del usuario** en la base de datos. Desde ese momento:

- El sitio usa los valores guardados, no el archivo.
- Si cambias `styles/noche.json`, el sitio no cambia hasta que se vuelva a elegir la variación (o se use **Restablecer** en el menú ⋮ de Estilos).

Es la misma regla de la lección 24 con las plantillas: lo que se guarda en el editor gana a los archivos del tema.

## 6. Práctica guiada: patrones y variaciones para Barrio

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-25.json). Se abre en **Apariencia › Editor › Patrones**. Trabaja con el [código de la lección 24](../../playground/codigo/leccion-24/barrio/) en tu editor de código y súbelo como en las lecciones anteriores, o escribe los archivos en Playground con el administrador de archivos.

**Paso 1. Mira qué hay.** En **Todos los patrones** solo está «Aviso para socios», el patrón sincronizado de la lección 6. Barrio aún no trae ninguno.

**Paso 2. La franja azul.** Crea la carpeta `patterns/` y dentro `franja-azul.php` con el código de la sección 2 ([archivo completo](../../playground/codigo/leccion-25/barrio/patterns/franja-azul.php)). Recarga el editor, crea una página y abre **Insertador › Patrones › Banners**: la franja está la primera. Insértala y cambia el titular.

**Paso 3. El horario.** Crea `patterns/horario.php` ([archivo](../../playground/codigo/leccion-25/barrio/patterns/horario.php)), en la categoría `text`. Es un grupo con un título y una lista. De momento ignora la clase `is-style-seccion-oscura`: aún no existe ese estilo y el grupo se verá sin fondo.

**Paso 4. La página de una actividad.** Crea `patterns/pagina-actividad.php` ([archivo](../../playground/codigo/leccion-25/barrio/patterns/pagina-actividad.php)) con esta cabecera:

```php
/**
 * Title: Página de una actividad
 * Slug: barrio/pagina-actividad
 * Categories: featured
 * Keywords: actividad, taller, página
 * Block Types: core/post-content
 * Post Types: page
 * Description: Estructura para una página nueva de actividad: qué es, cuándo y dónde, y cómo apuntarse.
 */
```

Crea una página «Taller de escritura», abre **Insertador › Patrones › Contenido inicial** e inserta el patrón. Rellena día, hora y sala y publica.

**Paso 5. El pie como patrón.** Crea `patterns/pie.php` ([archivo](../../playground/codigo/leccion-25/barrio/patterns/pie.php)) con `Inserter: no` y la fila del pie. El año:

```php
<p class="has-pequena-font-size">© <?php echo esc_html( wp_date( 'Y' ) ); ?> · <?php esc_html_e( 'Tema Barrio, hecho desde cero', 'barrio' ); ?></p>
```

Después cambia `parts/footer.html` para que el grupo oscuro solo contenga el patrón:

```html
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"backgroundColor":"tinta","textColor":"papel","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-papel-color has-tinta-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
	<!-- wp:pattern {"slug":"barrio/pie"} /-->
</div>
<!-- /wp:group -->
```

Abre la web: el pie se ve igual, pero ahora el año sale solo. Comprueba que «Pie con los datos de la biblioteca» **no** aparece en el insertador.

**Paso 6. El estilo de sección.** Crea `styles/secciones/oscura.json` con el código de la sección 4. Inserta el patrón «Horario de la biblioteca» al final de la página **Inicio** (o mira la portada de la solución): ahora es una caja oscura.

![La portada con el horario y el pie nuevo](img/08-portada.png)

1. El horario, con el estilo **Sección oscura**: fondo `tinta`, texto `papel` y relleno.
2. El pie, que ahora sale de `patterns/pie.php`, con el año calculado.

Prueba también a añadir un grupo cualquiera y elegir **Sección oscura** en su panel Estilos.

**Paso 7. Las variaciones.** Crea `styles/noche.json` y `styles/bosque.json` ([noche](../../playground/codigo/leccion-25/barrio/styles/noche.json) · [bosque](../../playground/codigo/leccion-25/barrio/styles/bosque.json)). Sube la versión en `style.css` a `0.3.0`.

**Paso 8. Pruébalas sin guardar.** Ve a **Apariencia › Editor › Estilos › Ver estilos**. Haz clic en «Noche» y recorre la vista previa; después en «Bosque», en Variaciones de color. Vuelve a **Por defecto** y sal **sin guardar** (si el editor te pregunta, descarta los cambios). Si guardas una variación, recuerda la sección 5.

### La solución, hecha con un blueprint

El [blueprint de la solución](../../playground/leccion-25-solucion.json) crea las carpetas `patterns`, `styles` y `styles/secciones`, escribe cada archivo con `writeFile` y, con PHP, añade el horario a la portada y crea la página del taller con el patrón de contenido inicial:

```json
{ "step": "mkdir", "path": "/wordpress/wp-content/themes/barrio/styles/secciones" },
{ "step": "writeFile",
  "path": "/wordpress/wp-content/themes/barrio/patterns/horario.php",
  "data": { "resource": "url", "url": "https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/codigo/leccion-25/barrio/patterns/horario.php" } }
```

Fíjate en que la página del taller guarda `<!-- wp:pattern {"slug":"barrio/pagina-actividad"} /-->`: al abrirla en el editor, el bloque Patrón se sustituye por sus bloques.

## 7. Ejercicio

1. **Una categoría propia.** Te gustaría que los patrones de Barrio salieran juntos en una categoría «Biblioteca». En la cabecera puedes escribir `Categories: biblioteca`, pero la categoría no existe hasta que se registra con `register_block_pattern_category()` en `functions.php`. Apúntalo: lo harás en la lección 26.
2. **Un patrón con imagen.** Copia una imagen a `assets/images/` del tema y crea `patterns/club-lectura.php` con un bloque Medios y texto. Para la dirección de la imagen usa `<?php echo esc_url( get_theme_file_uri( 'assets/images/club.jpg' ) ); ?>`. ¿Por qué no puedes escribir la dirección a mano?
3. **Una variación de tipografía.** Crea `styles/clasica.json` que solo cambie `settings.typography.fontFamilies` (por ejemplo, una serif del sistema para todo). ¿Dónde aparece en **Estilos**?
4. **Otra sección.** Crea `styles/secciones/suave.json` («Sección suave») para `core/group` y `core/columns` con fondo `blanco`, borde de 1 px `gris` y radio de 8 px. Aplícala a unas columnas.
5. **Un patrón para el 404.** Crea un patrón con `Template Types: 404` y `Inserter: no`, con un texto amable y un botón «Volver al inicio», y úsalo en `templates/404.html` con `wp:pattern`.

## 8. Resumen

- Un **patrón de tema** es un archivo `.php` en `patterns/`: cabecera con `Title` y `Slug` (obligatorios) y, debajo, marcado de bloques. Se registra solo.
- Los textos van con `esc_html_e( '…', 'barrio' )`: escapados y traducibles.
- La cabecera decide dónde sale: `Categories` (insertador), `Block Types: core/post-content` (**Contenido inicial** de una página nueva), `Inserter: no` (oculto), `Post Types` y `Template Types` (dónde se ofrece).
- `<!-- wp:pattern {"slug":"barrio/pie"} /-->` incluye un patrón en una plantilla o parte, con PHP dentro.
- Los patrones de tema no están sincronizados y no se editan desde el editor (candado).
- En `styles/`: un JSON completo es una **variación de estilo** (Ver estilos); solo paleta, una **variación de color**; con `blockTypes`, un **estilo de sección** (panel Estilos del bloque, clase `is-style-…`).
- Nombrar los colores por su función (`papel`, `tinta`) hace que las variaciones funcionen solas.
- Elegir una variación y guardar la copia en la base de datos: a partir de ahí gana el editor.

## 9. Autoevaluación

1. ¿Qué dos claves de la cabecera de un patrón son obligatorias? ¿Qué pasa si dos patrones tienen el mismo `Slug`?
2. ¿Por qué los textos de un patrón de tema van dentro de `esc_html_e()` y no escritos tal cual?
3. Insertas «Franja azul con botón» en tres páginas y luego cambias el titular en `franja-azul.php`. ¿Qué pasa en esas tres páginas? ¿Qué tendrías que hacer para que cambiaran a la vez?
4. Quieres que un patrón se ofrezca al crear una página nueva, pero no al escribir una entrada. ¿Qué claves pones?
5. ¿Para qué sirve `Inserter: no` si el patrón entonces no se puede insertar?
6. ¿Qué diferencia hay entre `styles/noche.json` y `styles/bosque.json` en dónde aparecen en el editor? ¿Por qué?
7. ¿Qué hace que `styles/secciones/oscura.json` sea un estilo de sección y no una variación del sitio? ¿Cómo queda en el marcado del bloque?
8. Eliges «Noche» en Estilos y guardas. Luego cambias el azul en `noche.json` y no ves el cambio. ¿Por qué y cómo lo arreglas?

<details>
<summary>Ver las respuestas</summary>

1. `Title` y `Slug`. El `Slug` identifica el patrón: si se repite, solo queda registrado uno. Por eso se empieza por el nombre del tema (`barrio/…`).
2. Para que se puedan traducir (WordPress busca los textos marcados con el dominio `barrio`) y para escaparlos al escribirlos en la página, como cualquier salida de PHP.
3. Nada: al insertar un patrón de tema sus bloques se copian en la página y no quedan unidos al archivo. Para que cambien a la vez haría falta un patrón **sincronizado** (creado en el editor, lección 6) o incluirlo con `wp:pattern` en una plantilla.
4. `Block Types: core/post-content` y `Post Types: page`.
5. Para piezas que usa el propio tema con `wp:pattern` dentro de plantillas o partes, como el pie: así puede llevar PHP (el año, textos traducibles) sin llenar el insertador.
6. `noche.json` trae ajustes y estilos: es una variación completa y sale en **Ver estilos** con los aspectos enteros. `bosque.json` solo trae la paleta: WordPress la clasifica como **variación de color** y la muestra en **Variaciones de color**.
7. La clave `blockTypes` (con `title` y `slug`). El bloque solo guarda la clase: `"className":"is-style-seccion-oscura"`.
8. Al guardar, los valores de Noche se copiaron a los estilos globales de la base de datos, que ganan al archivo. Hay que volver a elegir la variación (o **Restablecer** en el menú ⋮ de Estilos y elegirla de nuevo).

</details>

---

Fuentes: [Patterns (Theme Handbook)](https://developer.wordpress.org/themes/patterns/) · [Registering patterns](https://developer.wordpress.org/themes/patterns/registering-patterns/) · [Starter patterns](https://developer.wordpress.org/themes/patterns/starter-patterns/) · [Usage in templates](https://developer.wordpress.org/themes/patterns/usage-in-templates/) · [Style variations](https://developer.wordpress.org/themes/global-settings-and-styles/style-variations/) · [Section Styles (nota de WordPress 6.6)](https://make.wordpress.org/core/2024/06/24/section-styles/) · [Mixing and matching styles, colors, and typography](https://developer.wordpress.org/news/2024/07/mixing-and-matching-styles-colors-and-typography-in-wordpress-6-6/) · [theme.json reference, versión 3](https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/theme-json-living/)
