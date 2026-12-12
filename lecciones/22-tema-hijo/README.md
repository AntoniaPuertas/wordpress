# Lección 22: Tema hijo

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince» con Twenty Twenty-Five 1.5 (capturas tomadas el 12 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-22.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-22-solucion.json) · [código del tema hijo](../../playground/codigo/leccion-22/biblioteca/) · [índice del curso](../../README.md)

## Objetivos

Empieza el bloque 6: vas a crear temas. El primer paso es el más seguro: un **tema hijo**, que se apoya en un tema que ya funciona y solo cambia lo que tú quieres. Al acabar sabrás:

- Qué es un tema hijo y cuándo conviene usarlo.
- Qué archivos lleva: `style.css` con la línea `Template`, `functions.php`, `theme.json`, plantillas y partes.
- Cómo decide WordPress qué archivo usar: el del hijo, el del padre o el que guardaste en el editor.
- Crear un tema hijo con WP-CLI y con el panel **Files** de Playground.
- Pasar a archivos del tema las personalizaciones que estaban en la base de datos.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica (la Biblioteca al terminar la lección 21, con Twenty Twenty-Five activo).

## 1. ¿Qué es un tema hijo?

![Padre más hijo](img/01-herencia.png)

Un **tema hijo** es un tema que hereda todo de otro, el **tema padre**, y solo contiene lo que cambia. Si borras todos sus archivos menos uno, la web se ve exactamente igual que con el padre.

¿Por qué no editar directamente Twenty Twenty-Five? Porque **las actualizaciones lo sobrescriben**. Cuando sale Twenty Twenty-Five 1.6, WordPress reemplaza su carpeta entera y tus cambios desaparecen. El hijo vive en otra carpeta y nadie lo toca: el padre se actualiza (con sus correcciones de seguridad y accesibilidad) y tus cambios siguen ahí.

Úsalo cuando:

- Te gusta un tema pero quieres cambiar plantillas, partes, estilos o añadir PHP.
- Quieres que tus cambios estén **en archivos**: se pueden copiar a otro sitio, guardar en Git y revisar.
- Vas a aprender a hacer temas: es la manera más corta de ver cómo funciona uno por dentro.

Si solo cambias colores o tipografía para un sitio, el **editor del sitio** (lección 10) basta. Y si el diseño va a ser completamente tuyo, harás un tema desde cero (lección 23).

> **Dato:** WordPress 7.2 trae como tema por defecto **Ipsum**, que verás instalado en Playground. La Biblioteca sigue con Twenty Twenty-Five, el tema que conoces desde la lección 9.

## 2. Los archivos de un tema hijo

![El tema hijo archivo por archivo](img/03-carpeta.png)

Un tema hijo es una carpeta dentro de `wp-content/themes/`. **Solo `style.css` es obligatorio**; el resto se añade cuando hace falta.

### style.css: la cabecera que lo convierte en hijo

```css
/*
Theme Name:   Biblioteca
Description:  Tema hijo de Twenty Twenty-Five para la Biblioteca del barrio.
Author:       Biblioteca del barrio
Template:     twentytwentyfive
Version:      1.0.0
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.4
License:      GNU General Public License v2 or later
Text Domain:  biblioteca
*/
```

- **Theme Name** es el nombre que verás en Apariencia › Temas.
- **Template** es la línea clave: el **nombre de la carpeta** del padre, letra por letra (`twentytwentyfive`, no «Twenty Twenty-Five»). Si te equivocas, WordPress marca el tema como roto.
- **Text Domain** debe coincidir con el nombre de la carpeta del hijo (`biblioteca`). Lo usarás al traducir.

Debajo de la cabecera va tu CSS, como en cualquier hoja de estilos.

### functions.php: cargar el style.css del hijo

En un tema de bloques, WordPress genera casi todo el CSS a partir de `theme.json`. Pero **el `style.css` del hijo no se carga solo**: alguien tiene que encolarlo. Twenty Twenty-Five carga su propio `style.css` con `get_parent_theme_file_uri()`, así que el hijo solo necesita añadir el suyo:

```php
<?php
function biblioteca_estilos() {
	wp_enqueue_style(
		'biblioteca-style',
		get_stylesheet_uri(),                 // style.css del tema hijo
		array( 'twentytwentyfive-style' ),    // después del CSS del padre
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'biblioteca_estilos' );
```

Dos parejas de funciones que conviene distinguir:

| Para… | Tema hijo (el activo) | Tema padre |
|---|---|---|
| Ruta en el disco | `get_stylesheet_directory()` | `get_template_directory()` |
| Dirección web | `get_stylesheet_directory_uri()` | `get_template_directory_uri()` |
| Un archivo concreto | `get_theme_file_path( 'x' )`: busca primero en el hijo | `get_parent_theme_file_path( 'x' )` |

WordPress carga **los dos** `functions.php`: **primero el del hijo** y después el del padre. Por eso Twenty Twenty-Five envuelve sus funciones en `if ( ! function_exists( '…' ) )`: si el hijo ya definió una función con ese nombre, el padre no la redefine. Así puedes sustituir una función del padre (lo harás en el ejercicio).

### theme.json: solo lo que cambia

El `theme.json` del hijo se **fusiona** con el del padre. No copies el del padre entero: escribe solo lo que cambias. En la Biblioteca, los enlaces y el título del sitio pasan a azul:

```json
{
	"$schema": "https://schemas.wp.org/trunk/theme.json",
	"version": 3,
	"styles": {
		"elements": {
			"link": {
				"color": { "text": "#3858E9" },
				":hover": { "color": { "text": "#1D2327" } }
			}
		},
		"blocks": {
			"core/site-title": {
				"elements": { "link": { "color": { "text": "#3858E9" } } }
			}
		}
	}
}
```

Fíjate en el segundo bloque: Twenty Twenty-Five da un color propio al título del sitio, así que el color general de los enlaces no le llega. Hay que nombrar el bloque `core/site-title`. En la lección 23 verás `theme.json` a fondo.

### templates/ y parts/: sustituir piezas del padre

Si el hijo tiene un archivo con **el mismo nombre** que el padre (por ejemplo `parts/footer.html`), WordPress usa el del hijo. Si tiene uno que el padre no tiene (por ejemplo `templates/page-horario.html`), se suma a la jerarquía de plantillas que viste en la lección 18.

### screenshot.png

La imagen que se ve en Apariencia › Temas. Tamaño recomendado: **1200 × 900 px** (también vale `.jpg` o `.webp`). Sin ella, el tema aparece con un cuadro vacío.

## 3. ¿Qué archivo gana? El hijo, el padre… o la base de datos

![Orden de prioridad](img/02-prioridad.png)

Para cada plantilla o parte, WordPress busca en este orden y usa la primera que encuentra:

1. **Lo guardado en el editor del sitio** (base de datos) para el tema activo.
2. **El tema hijo**: sus carpetas `templates/` y `parts/`.
3. **El tema padre**.

Con los estilos pasa algo parecido: los ajustes de **Estilos** del editor (incluido el **CSS adicional**) se guardan en la base de datos y se aplican por encima de `theme.json`.

**El detalle importante:** todo lo que guardas en el editor queda **atado a un tema concreto**. En la lección 18 creaste la plantilla `page-horario` y en la 17 añadiste CSS adicional, y los dos se guardaron para `twentytwentyfive`. Si activas el tema hijo `biblioteca`, WordPress busca personalizaciones de `biblioteca`… y no hay ninguna. La página Horario pierde su aviso y sus estilos. Lo vas a ver en la práctica, y lo vas a arreglar llevando esas personalizaciones a archivos del hijo.

> **Truco:** en **Apariencia › Editor › Plantillas**, una plantilla personalizada en el editor tiene en su menú **Restablecer**, que borra la versión de la base de datos y vuelve a la del archivo.

## 4. Tres maneras de crear un tema hijo

| Manera | Cómo | Cuándo |
|---|---|---|
| **A mano** | Crea la carpeta `biblioteca` en `wp-content/themes/` con un `style.css`. En tu ordenador, con tu editor; en Playground, con **Files**. | Siempre funciona. Es la que mejor enseña. |
| **WP-CLI** | `wp scaffold child-theme biblioteca --parent_theme=twentytwentyfive --theme_name="Biblioteca"` | Rápida. Crea `style.css` y `functions.php`. |
| **Create Block Theme** | Plugin oficial (versión 2.10.2). En el editor del sitio: **Create Block Theme › Create child theme**. | Si prefieres no tocar archivos. También exporta el tema en `.zip`. |

`wp scaffold child-theme` genera un `functions.php` pensado para temas clásicos: vuelve a cargar el `style.css` del padre y después el del hijo. Funciona con Twenty Twenty-Five, pero carga la versión sin comprimir del CSS del padre. En la práctica lo sustituirás por el `functions.php` del apartado 2, más corto.

> **Ojo:** la ficha de Create Block Theme avisa de que no se ha probado con las tres últimas versiones de WordPress (dice probado hasta la 6.9). Funciona, pero en un sitio real haz una copia antes de usarlo.

## 5. Práctica guiada: el tema hijo «Biblioteca»

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-22.json). Se abre en Apariencia › Temas con Twenty Twenty-Five activo y la barra de Playground visible.

**Paso 1. Mira la página Horario.** Escribe `/horario/` en la barra de direcciones de Playground.

![La página Horario con Twenty Twenty-Five](img/04-horario-padre.png)

1. El aviso rosa sale de la plantilla `page-horario` que creaste en el editor (lección 18).
2. El recuadro gris con la línea azul es el **CSS adicional** de los estilos globales (lección 17).

Las dos cosas están en la base de datos, guardadas para `twentytwentyfive`.

**Paso 2. Crea el tema hijo con WP-CLI.** Abre **Developer Tools › Terminal › WP-CLI** y escribe:

```bash
wp scaffold child-theme biblioteca --parent_theme=twentytwentyfive --theme_name="Biblioteca" --author="Biblioteca del barrio"
```

![wp scaffold child-theme en la terminal de Playground](img/05-scaffold.png)

1. La orden: carpeta `biblioteca`, padre `twentytwentyfive`, nombre y autor.
2. La respuesta: `Success: Created '/wordpress/wp-content/themes/biblioteca'.`

**Paso 3. Búscalo en Apariencia › Temas.** Cierra la terminal y ve a `/wp-admin/themes.php`.

![El tema hijo en Apariencia › Temas](img/06-temas-hijo.png)

1. Ahí está **Biblioteca**, con un cuadro vacío porque aún no tiene `screenshot.png`.

Pulsa sobre él para ver los detalles:

![Detalles del tema hijo](img/07-detalles-hijo.png)

1. WordPress ha leído la línea `Template`: «Este es un tema hijo de **Twenty Twenty-Five**».
2. La versión 0.1.0 la puso `wp scaffold`. La cambiarás en el paso 5.

**Paso 4. Actívalo y vuelve a la página Horario.** Pulsa **Activar** y abre `/horario/`.

![La página Horario con el tema hijo recién creado](img/08-horario-roto.png)

1. El aviso ha desaparecido: la plantilla `page-horario` guardada para Twenty Twenty-Five ya no cuenta, y WordPress usa la plantilla `page.html` del padre.
2. El horario sale como una lista normal: el CSS adicional también era de Twenty Twenty-Five.

Nada se ha borrado: si vuelves a activar Twenty Twenty-Five, todo reaparece. Ahora vas a pasar esas personalizaciones al tema hijo.

**Paso 5. Edita style.css y functions.php.** Abre **Developer Tools › Files** y despliega `wp-content › themes › biblioteca`.

![style.css del tema hijo en el panel Files](img/09-files-style.png)

1. La carpeta del tema hijo con sus archivos.
2. La línea `Template: twentytwentyfive`.
3. El CSS que estaba en la base de datos, ahora en el archivo.

Sustituye el contenido de `style.css` por el del [style.css de la solución](../../playground/codigo/leccion-22/biblioteca/style.css): la cabecera completa (versión 1.0.0) y el CSS. El CSS lo puedes copiar del editor del sitio (**Estilos › ⋮ › CSS adicional**) con Twenty Twenty-Five activo, o del archivo de la solución. Pulsa **Save**.

Abre `functions.php` y sustituye su contenido por el del apartado 2 ([archivo completo](../../playground/codigo/leccion-22/biblioteca/functions.php)). **Save**.

**Paso 6. Añade theme.json.** Selecciona la carpeta `biblioteca` y pulsa el botón **Create new file** (el primero, arriba del árbol). Dentro de la carpeta aparece un archivo `untitled.php` con el nombre seleccionado: escribe `theme.json` y pulsa Intro. Ábrelo, pega el JSON del apartado 2 y pulsa **Save**.

**Paso 7. Lleva la plantilla page-horario al tema.** Con `biblioteca` seleccionada, pulsa **Create new folder** y crea `templates`. Dentro, crea el archivo `page-horario.html` y pega el contenido del [archivo de la solución](../../playground/codigo/leccion-22/biblioteca/templates/page-horario.html). Es la misma plantilla que hiciste en la lección 18 con dos cambios:

- El aviso dice ahora «…guardada en el tema hijo», para que notes la diferencia.
- Las partes se llaman sin el atributo `"theme"`: `<!-- wp:template-part {"slug":"header"} /-->`. En un archivo de tema, WordPress busca la parte en el tema activo (el hijo y, si no la tiene, el padre).

> **Truco:** para copiar una plantilla del editor, ábrela en **Apariencia › Editor**, pulsa **⋮ › Editor de código** y copia todo. Así exportas a mano lo que Create Block Theme hace con un botón.

**Paso 8. Sustituye el pie.** Crea la carpeta `parts` y, dentro, `footer.html` con el contenido del [footer.html de la solución](../../playground/codigo/leccion-22/biblioteca/parts/footer.html): título y lema del sitio, la dirección y el horario, y la línea «Tema hijo «Biblioteca» · basado en Twenty Twenty-Five». El grupo exterior lleva la clase `pie-biblioteca`, que en `style.css` dibuja una línea azul arriba.

**Paso 9. Comprueba el resultado.** Vuelve a `/horario/` y recarga.

![La página Horario con el tema hijo terminado](img/10-horario-hijo.png)

1. El título del sitio, en azul: lo dice `theme.json`.
2. El aviso vuelve, ahora desde `templates/page-horario.html`.
3. El horario recupera sus estilos, ahora desde `style.css`.

Baja hasta el pie:

![El pie del tema hijo](img/11-pie-hijo.png)

1. La línea azul de `.pie-biblioteca`.
2. El pie nuevo de `parts/footer.html`. La cabecera sigue siendo la del padre, porque el hijo no tiene `parts/header.html`.

**Paso 10. Añade la captura del tema.** Descarga el [screenshot.png de la solución](../../playground/codigo/leccion-22/biblioteca/screenshot.png), selecciona la carpeta `biblioteca` en **Files** y súbelo con **Upload files**. Vuelve a Apariencia › Temas:

![El tema hijo activo con su captura](img/12-temas-activo.png)

1. **Activo: Biblioteca**, ya con su imagen.

**Paso 11. Mira las plantillas en el editor.** Ve a **Apariencia › Editor › Plantillas**.

![Las plantillas del tema hijo en el editor del sitio](img/13-plantillas-hijo.png)

1. `page-horario` aparece con autor **Biblioteca**: viene del archivo del tema hijo. Las demás plantillas también dicen «Biblioteca», aunque los archivos sean del padre, porque es el tema activo.

Si ahora cambias algo en el editor y guardas, ese cambio irá a la base de datos (para `biblioteca`) y tendrá prioridad sobre el archivo. Por eso, cuando trabajes con archivos, edita los archivos.

### La solución, hecha con un blueprint

El [blueprint de la solución](../../playground/leccion-22-solucion.json) añade al de la práctica estos pasos: crea las carpetas con `mkdir`, descarga cada archivo del repositorio con `writeFile` y activa el tema con `activateTheme`:

```json
{ "step": "writeFile",
  "path": "/wordpress/wp-content/themes/biblioteca/style.css",
  "data": { "resource": "url", "url": "https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/codigo/leccion-22/biblioteca/style.css" } },
{ "step": "activateTheme", "themeFolderName": "biblioteca" }
```

El código completo del tema está en [playground/codigo/leccion-22/biblioteca/](../../playground/codigo/leccion-22/biblioteca/). Para usarlo en tu WordPress, comprime la carpeta `biblioteca` en un `.zip` y súbelo en **Apariencia › Temas › Añadir tema › Subir tema** (necesitas Twenty Twenty-Five instalado). Con wp-env (lección 21) bastaría con `"themes": [ "./biblioteca" ]` en `.wp-env.json`.

## 6. Ejercicio

1. **Sustituye una función del padre.** Twenty Twenty-Five activa nueve formatos de entrada en `twentytwentyfive_post_format_setup()`. En el `functions.php` del hijo, define una función con **ese mismo nombre** que active solo `aside` y `gallery`. Comprueba en una entrada nueva (panel **Entrada › Formato**) que solo salen esos dos. ¿Por qué funciona? ¿Qué pasaría si el padre no usara `function_exists()`?
2. **Una cabecera propia.** Crea `parts/header.html` en el hijo con el título del sitio, el lema (bloque **Descripción corta del sitio**) y el menú de navegación. Pista: copia la cabecera desde el editor de código.
3. **Más theme.json.** Haz que los títulos `h1` y `h2` usen el azul `#3858E9` con `styles.elements.h1` y `h2`. ¿Hace falta repetir lo que ya pusiste en `theme.json`?
4. **Prioridad.** Abre la plantilla `page-horario` en el editor, cambia el texto del aviso y guarda. Mira la página. Después usa **Restablecer** en el menú de la plantilla. ¿Qué texto se ve ahora y de dónde sale?
5. **Limpia la base de datos.** Con WP-CLI, lista las plantillas guardadas: `wp post list --post_type=wp_template --fields=ID,post_name,post_status`. ¿Sigue ahí la `page-horario` de Twenty Twenty-Five? ¿Te conviene borrarla? Piensa qué pasaría si algún día vuelves a activar Twenty Twenty-Five.

## 7. Resumen

- Un **tema hijo** hereda todo del padre y guarda solo tus cambios. El padre se puede actualizar sin perderlos.
- Lo mínimo es un `style.css` con **`Template:`** = nombre de la carpeta del padre.
- El `style.css` del hijo se carga desde `functions.php` con `wp_enqueue_style()` y `get_stylesheet_uri()`.
- `functions.php`: se cargan los dos, **primero el del hijo**. `theme.json`: se **fusionan**. Plantillas y partes: **gana el hijo** si tiene un archivo con el mismo nombre.
- Prioridad de plantillas: **editor (base de datos) > hijo > padre**. Lo guardado en el editor va **atado al tema activo**: al cambiar de tema, pásalo a archivos.
- Tres maneras de crearlo: a mano, `wp scaffold child-theme` o el plugin Create Block Theme.

## 8. Autoevaluación

1. Has editado `templates/single.html` dentro de la carpeta de Twenty Twenty-Five. ¿Qué pasará con la próxima actualización del tema?
2. ¿Qué valor pondrías en `Template:` para un hijo de Twenty Twenty-Five? ¿Por qué no «Twenty Twenty-Five»?
3. Tu hijo tiene CSS en `style.css`, pero no se aplica. ¿Qué falta?
4. ¿Qué diferencia hay entre `get_stylesheet_directory_uri()` y `get_template_directory_uri()` cuando el tema activo es un hijo?
5. El hijo y el padre tienen `parts/footer.html`. ¿Cuál usa WordPress? ¿Y si además personalizaste el pie en el editor?
6. ¿Por qué hay que copiar el `theme.json` del padre entero en el hijo? (Cuidado: la pregunta tiene trampa.)
7. Activas un tema hijo y la página Horario pierde su plantilla y sus estilos. ¿Por qué, si el hijo hereda todo del padre?
8. ¿En qué orden carga WordPress los `functions.php` del hijo y del padre? ¿Qué permite eso?

<details>
<summary>Ver las respuestas</summary>

1. La actualización reemplaza la carpeta del tema entera y el cambio se pierde. Por eso los cambios van en un tema hijo.
2. `twentytwentyfive`: el nombre de la **carpeta** del padre, no el nombre que se ve en el escritorio.
3. Encolarlo en `functions.php` con `wp_enqueue_style()` y `get_stylesheet_uri()`. En un tema de bloques el `style.css` del hijo no se carga solo.
4. La primera da la dirección de la carpeta del **hijo** (el tema activo); la segunda, la del **padre**.
5. El del hijo. Pero si personalizaste el pie en el editor, gana la versión de la base de datos (hasta que la restablezcas).
6. No hay que hacerlo: los `theme.json` se fusionan y en el hijo solo se escribe lo que cambia.
7. Porque esas personalizaciones estaban en la base de datos, guardadas para `twentytwentyfive`. El hijo hereda los **archivos** del padre, no lo que guardaste en el editor para otro tema.
8. Primero el del hijo y después el del padre. Así el hijo puede definir antes una función que el padre envuelve en `function_exists()` y sustituirla.

</details>

---

Fuentes: [Child Themes (Theme Handbook)](https://developer.wordpress.org/themes/advanced-topics/child-themes/) · [Main Stylesheet (style.css)](https://developer.wordpress.org/themes/core-concepts/main-stylesheet/) · [Create a Basic Child Theme for Block Themes (Learn WordPress)](https://learn.wordpress.org/lesson-plan/create-a-basic-child-theme-for-block-themes/) · [wp scaffold child-theme](https://developer.wordpress.org/cli/commands/scaffold/child-theme/) · [Create Block Theme](https://wordpress.org/plugins/create-block-theme/) · [Twenty Twenty-Five](https://wordpress.org/themes/twentytwentyfive/) · [Pasos de blueprint](https://wordpress.github.io/wordpress-playground/blueprints/steps)
