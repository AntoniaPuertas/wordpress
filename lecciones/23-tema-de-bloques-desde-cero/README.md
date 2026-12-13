# Lección 23: Tema de bloques desde cero

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince», `theme.json` versión 3 (capturas tomadas el 13 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-23.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-23-solucion.json) · [código del tema](../../playground/codigo/leccion-23/barrio/) · [índice del curso](../../README.md)

## Objetivos

En la lección 22 te apoyaste en un tema que ya existía. Ahora empiezas uno tuyo, **Barrio**, que irás completando hasta la lección 27. Al acabar sabrás:

- Qué archivos necesita un tema de bloques y cuáles son opcionales.
- Escribir la cabecera de `style.css` y una plantilla `templates/index.html` con bloques.
- Organizar `theme.json`: `settings` (los preajustes) y `styles` (cómo se ven el sitio, los elementos y los bloques).
- Usar tus propias fuentes, guardadas en el tema, sin pedirlas a Google.
- Relacionar los preajustes con las variables CSS `--wp--preset--…` y con el panel **Estilos** del editor.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica (la Biblioteca al terminar la lección 22).

## 1. Qué necesita un tema de bloques

![Anatomía de un tema de bloques](img/01-anatomia.png)

Un tema es una carpeta dentro de `wp-content/themes/`. Para que WordPress la reconozca como **tema de bloques** bastan dos archivos:

| Archivo | Para qué |
|---|---|
| `style.css` | La **cabecera**: nombre, autor, versión… Sin ella WordPress no ve el tema. |
| `templates/index.html` | La plantilla de reserva. WordPress la usa cuando no encuentra otra más concreta. Que exista esta carpeta y este archivo es lo que convierte el tema en «de bloques». |

Lo demás es opcional, aunque `theme.json` lo usarás siempre:

- `theme.json`: colores, fuentes, tamaños, espacios y estilos de todo el sitio.
- `assets/`: fuentes, imágenes y otros archivos que use el tema. El nombre es una costumbre, no una regla.
- `screenshot.png`: la imagen de Apariencia › Temas (1200 × 900 px).
- `readme.txt`: descripción, licencia y créditos de lo que incluyes (por ejemplo, las fuentes).
- `parts/`, `patterns/` y `styles/`: partes de plantilla (lección 24), patrones y variaciones de estilo (lección 25).
- `functions.php`: PHP del tema (lección 26). Un tema de bloques puede funcionar sin él.

> **Dato:** un tema de bloques no necesita ni una línea de PHP ni de CSS. Todo el diseño sale de `theme.json` y de los bloques de las plantillas.

## 2. style.css: la cabecera

```css
/*
Theme Name:        Barrio
Theme URI:         https://github.com/AntoniaPuertas/wordpress
Author:            Biblioteca del barrio
Description:       Tema de bloques hecho desde cero en el tutorial de WordPress (bloque 6). Sencillo, legible y pensado para la web de una biblioteca de barrio.
Version:           0.1.0
Requires at least: 6.7
Tested up to:      7.2
Requires PHP:      7.4
License:           GNU General Public License v2 or later
License URI:       https://www.gnu.org/licenses/gpl-2.0.html
Text Domain:       barrio
*/
```

- **Theme Name** es el único campo obligatorio. Es el nombre que verás en el escritorio.
- **Requires at least** y **Requires PHP**: WordPress no deja activar el tema en versiones más antiguas. Ponemos `6.7`, la misma versión del esquema que indica el `$schema` de `theme.json`.
- **Text Domain**: igual que la carpeta (`barrio`). Lo necesitarás para traducir el tema.
- **License**: los temas de WordPress.org deben ser GPL. Si incluyes fuentes o imágenes de otros, su licencia va en `readme.txt`.

Fíjate en que **no hay CSS** debajo de la cabecera. En un tema de bloques es lo normal: los estilos van en `theme.json`. Además, WordPress no carga el `style.css` de un tema de bloques por su cuenta (en la lección 26 verás cómo encolarlo si lo necesitas).

## 3. templates/index.html: bloques en HTML

Una plantilla es un archivo HTML lleno de **comentarios de bloque**, los mismos que viste en el editor de código (lección 18). La más pequeña que muestra contenido es esta:

```html
<!-- wp:site-title /-->

<!-- wp:query {"query":{"inherit":true}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:post-title {"isLink":true} /-->
		<!-- wp:post-content /-->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->
```

- `wp:site-title` es el bloque **Título del sitio**.
- `wp:query` con `"inherit": true` es un **Bucle de consulta** que muestra lo que pide la dirección: las entradas en `/noticias/`, una sola entrada en su página, los resultados en una búsqueda…
- Dentro, `wp:post-template` se repite para cada entrada con su título y su contenido.

Sin `theme.json`, el resultado es el HTML casi desnudo: fuentes del navegador, enlaces azules del navegador y el contenido pegado al borde.

![El tema con solo style.css e index.html](img/04-minimo.png)

1. El título del sitio, con la fuente con remates (serif) del navegador.
2. El título de la entrada: un enlace con el azul por defecto.
3. El texto ocupa todo el ancho: nadie ha dicho cuál es el ancho del contenido.

La plantilla final de Barrio añade una **cabecera**, un **pie** y lo que falta en el bucle. Las piezas importantes:

```html
<!-- wp:group {"tagName":"header","backgroundColor":"blanco","layout":{"type":"constrained"}} -->
<header class="wp-block-group has-blanco-background-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title /-->
		<!-- wp:navigation /-->
	</div>
	<!-- /wp:group -->
</header>
<!-- /wp:group -->
```

- `"tagName":"header"` hace que el grupo sea un `<header>`: mejor para la accesibilidad. Igual con `main` y `footer`.
- `"backgroundColor":"blanco"` usa el color **blanco** de la paleta del tema, por su *slug*. WordPress añade la clase `has-blanco-background-color`.
- `"layout":{"type":"constrained"}` limita el ancho de lo que hay dentro al **ancho de contenido** de `theme.json`. Con `"align":"wide"` el grupo interior usa el **ancho amplio**.
- `wp:navigation` sin más atributos muestra el último menú que hayas creado, el **Menú principal** de la lección 11.

En el bucle se añaden la fecha (`wp:post-date`), un separador, la paginación (`wp:query-pagination`) y un mensaje para cuando no hay resultados (`wp:query-no-results`). El archivo completo está en [templates/index.html](../../playground/codigo/leccion-23/barrio/templates/index.html).

> **Ojo:** el HTML de dentro de cada comentario debe coincidir con lo que guardaría el editor. Si no coincide, el editor muestra el aviso «Este bloque contiene contenido inesperado o no válido». Lo más seguro es **montar la plantilla en el editor y copiarla** con **⋮ › Editor de código**, como hiciste en la lección 22.

## 4. theme.json: settings y styles

![De los ajustes a los estilos](img/02-themejson.png)

`theme.json` tiene dos partes principales:

```json
{
	"$schema": "https://schemas.wp.org/wp/6.7/theme.json",
	"version": 3,
	"settings": { … },
	"styles": { … }
}
```

- `$schema` no cambia nada en la web. Sirve para que tu editor de código autocomplete y avise de errores. La dirección con `wp/6.7` corresponde a la versión mínima del tema; también existe `trunk`, la de la última versión en desarrollo.
- `version` es la versión del **formato** del archivo, no la de WordPress. La **3** llegó con WordPress 6.6 y sigue siendo la actual en WordPress 7.2.
- `settings` dice **qué opciones hay**: la paleta, las fuentes, los tamaños, los espacios, los anchos…
- `styles` dice **cómo se ve** el sitio usando esas opciones.

### settings: los preajustes

```json
"settings": {
	"appearanceTools": true,
	"useRootPaddingAwareAlignments": true,
	"layout": { "contentSize": "680px", "wideSize": "1100px" },
	"color": {
		"defaultPalette": false,
		"defaultGradients": false,
		"palette": [
			{ "slug": "papel",  "name": "Papel",  "color": "#F6F7F7" },
			{ "slug": "tinta",  "name": "Tinta",  "color": "#1D2327" },
			{ "slug": "azul",   "name": "Azul",   "color": "#3858E9" },
			{ "slug": "rojo",   "name": "Rojo",   "color": "#D63638" },
			{ "slug": "gris",   "name": "Gris",   "color": "#50575E" },
			{ "slug": "blanco", "name": "Blanco", "color": "#FFFFFF" }
		]
	},
	"typography": {
		"defaultFontSizes": false,
		"fluid": true,
		"fontFamilies": [ … ],
		"fontSizes": [
			{ "slug": "pequena", "name": "Pequeña", "size": "0.875rem", "fluid": false },
			{ "slug": "normal",  "name": "Normal",  "size": "1.125rem", "fluid": false },
			{ "slug": "grande",  "name": "Grande",  "size": "1.5rem",  "fluid": { "min": "1.25rem", "max": "1.5rem" } },
			{ "slug": "enorme",  "name": "Enorme",  "size": "2.75rem", "fluid": { "min": "2rem", "max": "2.75rem" } }
		]
	},
	"spacing": {
		"defaultSpacingSizes": false,
		"spacingSizes": [
			{ "slug": "20", "name": "XS", "size": "0.5rem" },
			{ "slug": "30", "name": "S",  "size": "1rem" },
			{ "slug": "40", "name": "M",  "size": "1.5rem" },
			{ "slug": "50", "name": "L",  "size": "2.5rem" },
			{ "slug": "60", "name": "XL", "size": "4rem" }
		]
	}
}
```

- **`appearanceTools: true`** activa de una vez herramientas que vienen apagadas: bordes, márgenes y rellenos, altura mínima, color de los enlaces… Sin ella, los paneles de diseño de muchos bloques salen casi vacíos.
- **`layout`**: `contentSize` es el ancho normal del contenido; `wideSize`, el de los bloques con **ancho amplio**.
- **`useRootPaddingAwareAlignments`**: el relleno lateral del sitio (`styles.spacing.padding`) se aplica dentro de los grupos y no a toda la página, así los bloques a **ancho completo** llegan hasta el borde de la pantalla.
- **Paleta**: cada color tiene un `slug` (para el código), un `name` (para el editor) y el valor. Con `defaultPalette: false` el editor solo ofrece **tus** colores.
- **Tamaños de fuente**: con `fluid: true`, los tamaños que lo permiten crecen con la pantalla entre un mínimo y un máximo. «Pequeña» y «Normal» llevan `"fluid": false` para que el texto no cambie.
- **Espacios**: los *slugs* numéricos (`20`, `30`…) son la costumbre de WordPress; ordenan los tamaños de menor a mayor.

### Las fuentes, dentro del tema

```json
"fontFamilies": [
	{
		"slug": "inter",
		"name": "Inter",
		"fontFamily": "Inter, sans-serif",
		"fontFace": [
			{ "fontFamily": "Inter", "fontWeight": "400", "fontStyle": "normal", "src": [ "file:./assets/fonts/inter-latin-400-normal.woff2" ] },
			{ "fontFamily": "Inter", "fontWeight": "600", "fontStyle": "normal", "src": [ "file:./assets/fonts/inter-latin-600-normal.woff2" ] },
			{ "fontFamily": "Inter", "fontWeight": "700", "fontStyle": "normal", "src": [ "file:./assets/fonts/inter-latin-700-normal.woff2" ] }
		]
	},
	{
		"slug": "space-grotesk",
		"name": "Space Grotesk",
		"fontFamily": "\"Space Grotesk\", sans-serif",
		"fontFace": [
			{ "fontFamily": "Space Grotesk", "fontWeight": "300 700", "fontStyle": "normal", "src": [ "file:./assets/fonts/space-grotesk-latin-wght-normal.woff2" ] }
		]
	}
]
```

- `fontFace` genera las reglas `@font-face`. **`file:./`** significa «dentro de la carpeta del tema».
- Inter va en tres archivos, uno por grosor (400, 600 y 700). Space Grotesk es una **fuente variable**: un solo archivo con todos los grosores entre 300 y 700.
- Las fuentes se sirven desde tu propio sitio. Así no dependes de otro servidor y no envías datos de quien visita la web a terceros, algo que el RGPD tiene muy en cuenta.
- Los archivos `.woff2` salen del paquete de **Fontsource** (versión 5.3.1). Las dos fuentes tienen licencia SIL Open Font License: se pueden incluir en un tema GPL citando a sus autores en `readme.txt`.

> **Truco:** el plugin **Create Block Theme** (versión 2.10.2) añade fuentes de Google al tema desde el editor y copia los archivos a `assets/fonts` por ti.

### styles: el sitio, los elementos y los bloques

```json
"styles": {
	"color": { "background": "var:preset|color|papel", "text": "var:preset|color|tinta" },
	"typography": { "fontFamily": "var:preset|font-family|inter", "fontSize": "var:preset|font-size|normal", "lineHeight": "1.6" },
	"spacing": {
		"blockGap": "1.5rem",
		"padding": { "left": "var:preset|spacing|40", "right": "var:preset|spacing|40" }
	},
	"elements": {
		"link": {
			"color": { "text": "var:preset|color|azul" },
			":hover": { "color": { "text": "var:preset|color|tinta" } }
		},
		"heading": { "typography": { "fontFamily": "var:preset|font-family|space-grotesk", "fontWeight": "700", "lineHeight": "1.15" } },
		"h1": { "typography": { "fontSize": "var:preset|font-size|enorme" } },
		"h2": { "typography": { "fontSize": "var:preset|font-size|grande" } },
		"button": {
			"color": { "background": "var:preset|color|azul", "text": "var:preset|color|blanco" },
			"border": { "radius": "6px" },
			":hover": { "color": { "background": "var:preset|color|tinta" } }
		}
	},
	"blocks": {
		"core/site-title": {
			"typography": { "fontFamily": "var:preset|font-family|space-grotesk", "fontSize": "var:preset|font-size|grande", "fontWeight": "700" },
			"elements": { "link": { "color": { "text": "var:preset|color|tinta" } } }
		},
		"core/post-date": {
			"color": { "text": "var:preset|color|gris" },
			"typography": { "fontSize": "var:preset|font-size|pequena" }
		}
	}
}
```

Tres niveles, del más general al más concreto. Si chocan, **gana el más concreto**:

1. **El sitio** (`styles.color`, `styles.typography`, `styles.spacing`): fondo, texto y fuente de toda la página. `blockGap` es el espacio entre bloques.
2. **Los elementos** (`styles.elements`): piezas de HTML que aparecen en muchos bloques: `link`, `heading` (todos los títulos), `h1`…`h6`, `button`, `caption`, `cite`… Admiten estados como `:hover` y `:focus`.
3. **Los bloques** (`styles.blocks`): un bloque concreto por su nombre, como `core/site-title`. Como en la lección 22, el título del sitio es un enlace: para cambiar su color hay que entrar en sus `elements.link`.

`var:preset|color|azul` es la manera de `theme.json` de decir «el preajuste azul». WordPress lo convierte en la variable `var(--wp--preset--color--azul)`.

## 5. Cómo se une todo

![Cómo monta WordPress una página](img/03-capas.png)

Cuando alguien visita una página, WordPress elige la plantilla (hoy solo hay `index.html`), convierte sus bloques en HTML y añade el CSS que genera a partir de los **estilos globales**. Esos estilos se forman en tres capas, y cada una sustituye a la anterior:

1. Los valores por defecto de WordPress.
2. El `theme.json` del tema.
3. Lo que guardes en **Apariencia › Editor › Estilos**, que va a la base de datos.

Es el mismo orden de la lección 22: lo que se guarda en el editor gana a los archivos. Si cambias un color en **Estilos** y después lo cambias en `theme.json`, no verás el cambio del archivo hasta que restablezcas los estilos (**Estilos › ⋮ › Restablecer**).

> **Ojo:** las páginas (`/quienes-somos/`) y las entradas sueltas también usan `index.html`, porque no hay otra plantilla. Por eso salen con el título como enlace y con fecha. En la lección 24 crearás `page.html`, `single.html` y las demás.

## 6. Práctica guiada: el tema «Barrio»

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-23.json). Se abre en Apariencia › Temas con el tema hijo «Biblioteca» de la lección 22 activo y la barra de Playground visible. Todos los archivos que vas a crear están en la [carpeta de la solución](../../playground/codigo/leccion-23/barrio/): ábrelos en otra pestaña para copiarlos.

**Paso 1. Crea la carpeta y style.css.** Abre **Developer Tools › Files** y despliega `wp-content › themes`. Con `themes` seleccionada, pulsa **Create new folder** y llámala `barrio`. Selecciona `barrio`, pulsa **Create new file**, escribe `style.css` en lugar de `untitled.php` y pulsa Intro. Abre el archivo, pega la cabecera del apartado 2 y pulsa **Save**.

Si ahora vas a Apariencia › Temas, Barrio aparece en **Temas rotos** con el aviso «Falta la plantilla. Los temas independientes necesitan tener un archivo de plantilla `templates/index.html` o `index.php`». Todavía no es un tema completo.

**Paso 2. Añade la plantilla mínima y activa el tema.** Dentro de `barrio`, crea la carpeta `templates` y, dentro, el archivo `index.html`. Pega la plantilla mínima del apartado 3 ([index-minimo.html](../../playground/codigo/leccion-23/index-minimo.html)) y **Save**. Vuelve a Apariencia › Temas, activa **Barrio** y abre `/noticias/`:

![Barrio solo con style.css e index.html](img/04-minimo.png)

Eso es un tema de bloques: dos archivos. Funciona, pero no tiene ningún diseño (apartado 3).

**Paso 3. Sube las fuentes.** Descarga los cuatro archivos de [assets/fonts](../../playground/codigo/leccion-23/barrio/assets/fonts/) de la solución. En **Files**, crea dentro de `barrio` la carpeta `assets` y, dentro, `fonts`. Selecciona `fonts` y súbelos con **Upload files**.

**Paso 4. Añade theme.json.** Crea `theme.json` dentro de `barrio`, pega el contenido del [theme.json de la solución](../../playground/codigo/leccion-23/barrio/theme.json) y **Save**.

![theme.json del tema Barrio en el panel Files](img/08-files.png)

1. La carpeta `barrio` con sus archivos: `assets`, `templates/index.html`, `style.css` y `theme.json`.
2. La ruta: `wp-content/themes/barrio/theme.json`.
3. La paleta, sin la de WordPress (`defaultPalette: false`).
4. `defaultFontSizes: false` y `fluid: true`.

Recarga `/noticias/`. Con la misma plantilla mínima, el sitio cambia por completo:

![Barrio con theme.json y la plantilla mínima](img/05-con-themejson.png)

1. El título del sitio, en Space Grotesk, tamaño Grande y color Tinta (`styles.blocks.core/site-title`).
2. Los títulos de las entradas, en Space Grotesk (`elements.heading`) y azul (`elements.link`).
3. El texto, en Inter con el fondo Papel (`styles.typography` y `styles.color`).

Todavía falta el ancho: la plantilla mínima no tiene ningún grupo con `layout`, así que nada usa el `contentSize`.

**Paso 5. Usa la plantilla completa.** Abre `templates/index.html` y sustituye su contenido por el del [index.html de la solución](../../playground/codigo/leccion-23/barrio/templates/index.html). **Save** y recarga `/noticias/`:

![Barrio con la plantilla completa](img/06-final.png)

1. La cabecera: grupo `<header>` con fondo Blanco, el título del sitio y el menú en una fila.
2. El contenido, centrado y con 680 px de ancho como mucho (`contentSize`).
3. La fecha, en Gris y tamaño Pequeña (`styles.blocks.core/post-date`).

Baja hasta el final:

![El final de la página](img/07-final-pie.png)

1. El botón del bloque Archivo usa `elements.button`: fondo Azul, esquinas de 6 px.
2. La paginación del bucle.
3. El pie: un grupo `<footer>` con fondo Tinta y texto Papel.

**Paso 6. Mira tu tema en el editor.** Ve a **Apariencia › Editor › Estilos** (el icono del círculo a medias) y entra en **Colores › Editar paleta**:

![La paleta del tema en Estilos](img/09-paleta.png)

1. En **Temas** solo están tus seis colores. No hay paleta de WordPress porque la desactivaste.
2. **Personalizado** permite añadir colores desde el editor. Se guardarían en la base de datos, no en tu `theme.json`.

Vuelve y entra en **Tipografía**:

![Las fuentes del tema en Estilos](img/10-tipografia.png)

1. Las dos familias de `fontFamilies`: Inter con 3 variantes (los tres archivos) y Space Grotesk con 1 (el archivo variable).
2. **Preajustes de tamaño de fuente**: ábrelo.

![Los tamaños de fuente del tema](img/11-tamanos.png)

1. Tus cuatro tamaños, con los nombres que pusiste en `name`.

No guardes nada en el editor: si lo haces, esos cambios ganarán a tu `theme.json` (apartado 5).

**Paso 7. Añade la captura y el readme.** Descarga [screenshot.png](../../playground/codigo/leccion-23/barrio/screenshot.png) y súbelo a `barrio` con **Upload files**. Crea `readme.txt` con el contenido del [readme.txt de la solución](../../playground/codigo/leccion-23/barrio/readme.txt), que lleva la licencia del tema y los créditos de las fuentes. Vuelve a Apariencia › Temas:

![Barrio activo en Apariencia › Temas](img/12-temas.png)

1. **Activo: Barrio**, con su captura.

**Paso 8 (opcional). Mira las variables CSS.** En **Developer Tools › Terminal › PHP** escribe:

```php
preg_match_all( '/--wp--preset--[a-z0-9-]+:[^;]+;/', wp_get_global_stylesheet( array( 'variables' ) ), $m ); echo implode( "\n", array_unique( $m[0] ) );
```

![Las variables CSS del tema](img/13-variables.png)

1. `wp_get_global_stylesheet( array( 'variables' ) )` devuelve el CSS de las variables que genera WordPress.
2. Tus preajustes, convertidos en variables. Los tamaños fluidos son un `clamp()` entre el mínimo y el máximo.

Más abajo verás también variables del núcleo (`--wp--preset--color--black`, `--wp--preset--font-size--medium`…). WordPress las sigue generando por compatibilidad, aunque las hayas quitado del editor. Puedes usar las tuyas en cualquier CSS: `color: var(--wp--preset--color--azul);`.

### La solución, hecha con un blueprint

El [blueprint de la solución](../../playground/leccion-23-solucion.json) parte del de la práctica, crea las carpetas con `mkdir`, descarga cada archivo con `writeFile` (también las fuentes y la captura, que son binarios) y activa el tema:

```json
{ "step": "mkdir", "path": "/wordpress/wp-content/themes/barrio/assets/fonts" },
{ "step": "writeFile",
  "path": "/wordpress/wp-content/themes/barrio/assets/fonts/inter-latin-400-normal.woff2",
  "data": { "resource": "url", "url": "https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/codigo/leccion-23/barrio/assets/fonts/inter-latin-400-normal.woff2" } },
{ "step": "activateTheme", "themeFolderName": "barrio" }
```

Para usar Barrio en tu WordPress, comprime la carpeta `barrio` en un `.zip` y súbelo en **Apariencia › Temas › Añadir tema › Subir tema**. No depende de ningún otro tema.

## 7. Ejercicio

1. **Un color más.** Añade a la paleta un verde (`"slug": "verde"`, `#008A20`) y úsalo como color de fondo de los botones al pasar el ratón. ¿Aparece en **Estilos › Colores**? ¿Qué variable CSS genera?
2. **Más ancho.** Cambia `contentSize` a `760px`. ¿Qué partes de la página cambian y cuáles no? ¿Por qué la cabecera no cambia?
3. **Un tamaño nuevo.** Añade un tamaño «Mini» (`0.75rem`, sin fluidez) y úsalo en el párrafo del pie de `index.html`. Pista: el atributo del bloque es `"fontSize":"mini"`.
4. **Estilo de un bloque.** Da a las citas (`core/quote`) un borde izquierdo de 4 px en Azul y un relleno izquierdo de `var:preset|spacing|40`. Compruébalo en la entrada «Programa de actividades de enero».
5. **Adelanto de la lección 24.** Abre `/quienes-somos/`. ¿Por qué tiene fecha y el título es un enlace? Crea `templates/page.html` con solo el título del sitio, el título de la página (sin enlace) y su contenido. ¿Qué plantilla usa ahora la página? ¿Y `/noticias/`?

## 8. Resumen

- Un tema de bloques necesita **`style.css`** (con `Theme Name`) y **`templates/index.html`**. Todo lo demás es opcional.
- Las plantillas son HTML con **comentarios de bloque**. Lo más seguro es montarlas en el editor y copiarlas con el editor de código.
- `theme.json` versión 3: **`settings`** define los preajustes (paleta, fuentes, tamaños, espacios, anchos) y **`styles`** los aplica al sitio, a los **elementos** y a los **bloques**. Gana el nivel más concreto.
- Cada preajuste genera una variable CSS **`--wp--preset--{tipo}--{slug}`**. En `theme.json` se escribe `var:preset|{tipo}|{slug}`.
- Las fuentes van en el tema (`assets/fonts`) y se declaran con `fontFace` y `file:./`. Sus licencias, en `readme.txt`.
- Los estilos guardados en el editor ganan a `theme.json`.

## 9. Autoevaluación

1. ¿Qué dos archivos necesita como mínimo un tema de bloques? ¿Qué pasa si falta el segundo?
2. ¿Qué diferencia hay entre `settings` y `styles` en `theme.json`?
3. ¿Qué indica `"version": 3`? ¿Es la versión de WordPress?
4. Pones `"defaultPalette": false`. ¿Qué cambia en el editor? ¿Y en el CSS de la página?
5. ¿Qué variable CSS genera el preajuste de tamaño de fuente con *slug* `grande`? ¿Cómo lo escribirías dentro de `theme.json`?
6. Defines el color de los enlaces en `styles.elements.link` y el título del sitio no cambia. ¿Por qué y cómo lo arreglas?
7. ¿Por qué guardar las fuentes en el tema en lugar de cargarlas desde Google Fonts? ¿Qué tienes que hacer con su licencia?
8. Cambias el color de fondo en `theme.json`, recargas y no ves el cambio. Unos días antes habías tocado ese color en **Estilos**. ¿Qué ocurre?

<details>
<summary>Ver las respuestas</summary>

1. `style.css` (con la cabecera y al menos `Theme Name`) y `templates/index.html`. Sin `index.html`, WordPress no lo trata como tema de bloques y lo marca como roto.
2. `settings` define qué opciones existen (los preajustes y herramientas que verá quien edita). `styles` define cómo se ve el sitio usando esas opciones.
3. La versión del formato del archivo `theme.json`. No es la versión de WordPress: la 3 llegó con WordPress 6.6 y es la actual.
4. En el editor desaparecen los colores de WordPress y solo quedan los del tema. En el CSS, WordPress sigue generando las variables de los colores del núcleo por compatibilidad.
5. `--wp--preset--font-size--grande`. En `theme.json`: `var:preset|font-size|grande`.
6. Porque el bloque Título del sitio tiene su propio color de enlace, más concreto. Hay que nombrarlo: `styles.blocks.core/site-title.elements.link`.
7. Para no depender de otro servidor y no enviar datos de quien visita la web a un tercero (RGPD). Hay que comprobar que la licencia permite incluirlas (como la SIL Open Font License) y citarla en `readme.txt`.
8. Lo que guardaste en el editor está en la base de datos y gana a `theme.json`. Hay que restablecer los estilos en el editor (o quitar ese cambio) para ver el del archivo.

</details>

---

Fuentes: [Theme structure (Theme Handbook)](https://developer.wordpress.org/themes/core-concepts/theme-structure/) · [Main Stylesheet (style.css)](https://developer.wordpress.org/themes/core-concepts/main-stylesheet/) · [Global Settings and Styles (theme.json)](https://developer.wordpress.org/themes/global-settings-and-styles/) · [theme.json reference, versión 3](https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/theme-json-living/) · [Templates](https://developer.wordpress.org/themes/templates/) · [Fontsource](https://fontsource.org/) · [Create Block Theme](https://wordpress.org/plugins/create-block-theme/) · [Pasos de blueprint](https://wordpress.github.io/wordpress-playground/blueprints/steps)
