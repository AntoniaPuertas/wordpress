# Lección 24: Plantillas y partes de plantilla

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince», `theme.json` versión 3 (capturas tomadas el 13 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-24.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-24-solucion.json) · [código del tema](../../playground/codigo/leccion-24/barrio/) · [índice del curso](../../README.md)

## Objetivos

Al acabar la lección 23, Barrio tenía una sola plantilla, `index.html`, y todo el sitio se veía igual: las páginas mostraban fecha y su título era un enlace. En esta lección le das a cada tipo de contenido su plantilla. Al acabar sabrás:

- Qué plantilla elige WordPress para cada dirección y cómo comprobarlo con Query Monitor.
- Sacar la cabecera y el pie a **partes de plantilla** (`parts/`) y registrarlas en `theme.json`.
- Escribir las plantillas `page.html`, `single.html`, `archive.html`, `search.html` y `404.html`.
- Crear una **plantilla personalizada** que se elige página a página en el editor, y una plantilla `front-page.html` para la portada.
- Saber qué gana cuando una plantilla está a la vez en el tema y en el editor.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica (Barrio tal como quedó en la lección 23).

## 1. Qué plantilla usa cada dirección

![Qué plantilla usa cada dirección](img/01-jerarquia.png)

Ya viste la **jerarquía de plantillas** en la lección 18. Cuando alguien abre una dirección, WordPress hace una lista de plantillas de la más concreta a la más general y usa **la primera que exista en el tema**. En un tema de bloques las plantillas son archivos `.html` de la carpeta `templates/`:

| Dirección | WordPress busca, en este orden |
|---|---|
| Una página (`/quienes-somos/`) | `page-quienes-somos` → `page-12` → `page` → `singular` → `index` |
| Una entrada (`/el-club-de-lectura-vuelve-en-enero/`) | `single-post-el-club…` → `single-post` → `single` → `singular` → `index` |
| Una categoría (`/category/noticias/`) | `category-noticias` → `category-2` → `category` → `archive` → `index` |
| Una búsqueda (`/?s=libros`) | `search` → `index` |
| Una dirección que no existe | `404` → `index` |
| Una página con plantilla elegida (`/hazte-socio/`) | (plantilla elegida en el editor) → `page-hazte-socio` → `page-1712` → `page` → … → `index` |
| La página de inicio estática (`/`) | `front-page` → (plantilla elegida) → `page-inicio` → `page-30` → `page` → … → `index` |

Por eso, en cuanto añades `page.html`, todas las páginas la usan; y `index.html` queda como **plantilla de reserva** para lo que no tenga otra.

> **Truco:** no hace falta adivinar. Con **Query Monitor** activo, abre la página y mira **Plantilla**: te dice qué archivo se ha usado, la lista completa que ha probado WordPress y qué partes de plantilla ha cargado.

## 2. Partes de plantilla: lo que se repite

![Una plantilla es partes más contenido](img/02-partes.png)

La cabecera y el pie son iguales en todas las plantillas. Si los copias en cada archivo, un cambio en el menú te obliga a tocar siete archivos. La solución son las **partes de plantilla**: trozos de bloques guardados en la carpeta `parts/` que las plantillas incluyen con el bloque **Parte de plantilla**:

```html
<!-- wp:template-part {"slug":"header"} /-->
```

El `slug` es el nombre del archivo sin `.html`: `header` carga `parts/header.html`. Las partes **no llevan** otras partes ni la estructura de la página: solo los bloques de ese trozo. Esta es `parts/header.html` de Barrio:

```html
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"blanco","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-blanco-background-color has-background" style="…">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:site-title {"level":0} /-->
		<!-- wp:navigation /-->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
```

- `"level":0` hace que el título del sitio sea un párrafo y no un `<h1>`: el `<h1>` queda para el título de cada página.
- `parts/footer.html` es parecida: un grupo con fondo Tinta, texto Papel, la dirección de la biblioteca y una línea pequeña.

### Registrar las partes en theme.json

WordPress encuentra las partes aunque no las declares, pero conviene registrarlas en `theme.json` con un título legible y un **área**:

```json
"templateParts": [
	{ "name": "header", "title": "Cabecera", "area": "header" },
	{ "name": "footer", "title": "Pie de página", "area": "footer" }
]
```

| Clave | Para qué |
|---|---|
| `name` | El nombre del archivo en `parts/`, sin `.html`. |
| `title` | El nombre que ves en el editor. |
| `area` | `header`, `footer` o `uncategorized`. Agrupa las partes en el editor y decide la etiqueta HTML: una parte del área `header` se envuelve en `<header>` y una del área `footer` en `<footer>`. |

Las etiquetas `<header>` y `<footer>` no son un detalle: los lectores de pantalla las anuncian como «banner» e «información de contenido» y permiten saltar directamente a ellas.

## 3. Las plantillas de Barrio

Todas siguen el mismo esquema: parte `header`, un grupo con la etiqueta `<main>` y parte `footer`. Lo que cambia es lo que hay dentro de `<main>`.

| Plantilla | Para qué | Bloques clave dentro de `<main>` |
|---|---|---|
| `index.html` | Reserva y lista de entradas | Consulta con título enlazado, fecha y contenido |
| `page.html` | Páginas | Título (sin enlace ni fecha), imagen destacada y contenido |
| `single.html` | Entradas | Título, fecha, categoría, contenido, enlaces anterior/siguiente y comentarios |
| `archive.html` | Categorías, etiquetas, autores, fechas | Título del archivo, descripción y consulta con extractos |
| `search.html` | Resultados de búsqueda | Título de la búsqueda, buscador y consulta con extractos |
| `404.html` | Direcciones que no existen | Un mensaje y un buscador |

### page.html y single.html: el ancho completo

Esta es `page.html`:

```html
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}}} -->
<main class="wp-block-group" style="…">
	<!-- wp:group {"layout":{"type":"constrained"}} -->
	<div class="wp-block-group">
		<!-- wp:post-title {"level":1} /-->
		<!-- wp:post-featured-image /-->
	</div>
	<!-- /wp:group -->

	<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
```

Fíjate en que `<main>` **no** tiene `"layout":{"type":"constrained"}`. Si lo tuviera, todo lo de dentro quedaría limitado a 680 px y un grupo de **ancho completo** dentro del contenido de la página no podría salir de esa columna. Por eso el diseño restringido se pone en dos sitios: en el grupo del título y en el propio bloque **Contenido** (`post-content`). Así el texto queda a 680 px y los bloques con «Ancho completo» ocupan toda la pantalla.

`single.html` añade, en el grupo del título, una fila con la fecha y la categoría:

```html
<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group">
	<!-- wp:post-date /-->
	<!-- wp:post-terms {"term":"category"} /-->
</div>
<!-- /wp:group -->
```

Y, después del contenido, los enlaces a la entrada anterior y siguiente (`post-navigation-link` con `"showTitle":true`) y el bloque **Comentarios** con sus piezas: título, lista (`comment-template`), paginación y formulario.

### archive.html y search.html: listas con extracto

En las listas no interesa el contenido completo, sino un **extracto** con un enlace para seguir leyendo:

```html
<!-- wp:query-title {"type":"archive"} /-->
<!-- wp:term-description /-->

<!-- wp:query {"queryId":2,"query":{"inherit":true}} -->
…
	<!-- wp:post-excerpt {"moreText":"Seguir leyendo"} /-->
…
<!-- /wp:query -->
```

- `query-title` escribe «Categoría: Noticias», «Etiqueta: …» o «Resultados de búsqueda para: “libros”» (con `"type":"search"`).
- `"inherit":true` hace que la consulta use la de la dirección: la categoría, la búsqueda… No tienes que configurar nada.
- `search.html` repite el buscador arriba para afinar la búsqueda y cambia el texto de «sin resultados».

### 404.html

Una página 404 útil explica qué ha pasado y ofrece una salida: en Barrio, un buscador (`wp:search`). Mejor eso que una página vacía o un chiste.

## 4. Plantillas personalizadas y la portada

La Biblioteca tiene páginas que empiezan con una franja azul de ancho completo, como «Hazte socio». Con `page.html`, encima de la franja aparecería el título de la página, que sobra porque la franja ya lleva el suyo. Para estos casos existen las **plantillas personalizadas**: plantillas que no elige la jerarquía, sino quien edita, página a página.

Se declaran en `theme.json`:

```json
"customTemplates": [
	{ "name": "pagina-sin-titulo", "title": "Página sin título", "postTypes": [ "page" ] }
]
```

Y el archivo `templates/pagina-sin-titulo.html` solo tiene las partes y el contenido:

```html
<!-- wp:template-part {"slug":"header"} /-->

<!-- wp:group {"tagName":"main","style":{"spacing":{"margin":{"top":"0"}}}} -->
<main class="wp-block-group" style="margin-top:0">
	<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer"} /-->
```

- `postTypes` dice dónde se puede elegir: aquí, solo en páginas. Para entradas, `"post"`.
- `margin-top:0` pega la franja a la cabecera.
- Se asigna en el editor de la página: panel **Página › Plantilla**. WordPress guarda la elección en el campo `_wp_page_template` de esa página.

> **Ojo con los nombres:** no llames a una plantilla personalizada `page-algo.html` o `single-algo.html`. Esos nombres son de la jerarquía y WordPress los usaría solo, sin que nadie los elija.

### La portada: front-page.html

La página «Inicio» también empieza con una franja. Pero si la abres en el editor, verás que el selector de **Plantilla** está desactivado: en WordPress 7.2 no se puede elegir plantilla para la página que hace de portada. La forma correcta es la jerarquía: **`front-page.html`** va la primera de la lista para la portada y gana a todo lo demás. En Barrio es una copia de `pagina-sin-titulo.html`, pero podría tener un diseño propio.

En el editor la verás como **Página de inicio**, y su descripción lo dice claro: tiene prioridad sobre todas las plantillas.

## 5. El editor gana a los archivos

En **Apariencia › Editor › Plantillas** y **Patrones › Partes de plantilla** verás todo lo que hay en `templates/` y `parts/`, con el autor «Barrio». Puedes editarlo ahí, pero recuerda lo que pasó con los estilos en la lección 23: **lo que guardas en el editor va a la base de datos y gana al archivo del tema**. A partir de ese momento, cambiar el `.html` no tiene efecto.

Si has tocado una plantilla en el editor y quieres volver al archivo, usa **Restablecer** en el menú de acciones (⋮) de esa plantilla. Y si lo que quieres es llevar al tema lo que has hecho en el editor, el plugin Create Block Theme (lección 22) lo guarda en los archivos.

## 6. Práctica guiada: las plantillas de Barrio

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-24.json). Tiene Barrio activo tal como quedó en la lección 23, contenido nuevo en la página de inicio y una página «Hazte socio», y se abre en `/quienes-somos/`. Todos los archivos que vas a crear están en la [carpeta de la solución](../../playground/codigo/leccion-24/barrio/): ábrelos en otra pestaña para copiarlos. Los creas, como en la lección 23, con **Developer Tools › Files** dentro de `wp-content/themes/barrio`.

**Paso 1. Mira qué plantilla se usa ahora.** En `/quienes-somos/`, abre Query Monitor (los tiempos de la barra de administración) y entra en **Plantilla**:

![Quiénes somos con index.html](img/03-qm-antes.png)

1. La página se ve como una entrada: el título es un enlace y tiene fecha.
2. **Plantilla de bloque:** `templates/index.html`. Debajo, la jerarquía: WordPress ha buscado `page-quienes-somos`, `page-12`, `page` y `singular` antes de llegar a `index`.
3. **Partes de plantilla:** ninguna. La cabecera y el pie están escritos dentro de `index.html`.

Cierra el panel con la ✕.

**Paso 2. Crea las partes.** Crea la carpeta `parts` dentro de `barrio` y, dentro, `header.html` y `footer.html` con el contenido de [parts/](../../playground/codigo/leccion-24/barrio/parts/). Abre `theme.json` y añade `templateParts` (apartado 2) después de `styles`, sin olvidar la coma que separa las claves. Por último, sustituye `templates/index.html` por el [index.html de la solución](../../playground/codigo/leccion-24/barrio/templates/index.html), que ya llama a las partes. Recarga: la web se ve igual, pero en Query Monitor aparecen `parts/header.html` y `parts/footer.html`. En el editor (**Apariencia › Editor › Patrones › Todas las partes de plantilla**):

![Las partes de plantilla en el editor](img/04-partes-editor.png)

1. Las dos áreas, **Cabecera** y **Pie de página**, con una parte cada una.
2. Las partes, con sus títulos de `theme.json` y el autor **Barrio**.

**Paso 3. page.html.** Crea `templates/page.html` con el [page.html de la solución](../../playground/codigo/leccion-24/barrio/templates/page.html) y vuelve a `/quienes-somos/`:

![Quiénes somos con page.html](img/05-page.png)

1. La parte `header`, envuelta en `<header>`.
2. El título ya no es un enlace y no hay fecha.
3. La parte `footer`, envuelta en `<footer>`. La línea de abajo, «Préstamo gratuito…», la añade el plugin de prácticas con el gancho `wp_footer` de la lección 19.

**Paso 4. single.html.** Crea `templates/single.html` con el [single.html de la solución](../../playground/codigo/leccion-24/barrio/templates/single.html) y abre la entrada «El club de lectura vuelve en enero»:

![Una entrada con single.html](img/06-single.png)

1. La fecha y la categoría, en una fila.
2. Los enlaces a la entrada anterior y a la siguiente, con su título.
3. Los comentarios: título, lista y, más abajo, el formulario.

**Paso 5. archive.html.** Crea `templates/archive.html` ([solución](../../playground/codigo/leccion-24/barrio/templates/archive.html)) y abre `/category/noticias/`:

![La categoría Noticias con archive.html](img/07-archive.png)

1. El título del archivo, que escribe solo «Categoría: Noticias».
2. El extracto y «Seguir leyendo», en lugar del contenido completo.

**Paso 6. search.html y 404.html.** Crea `templates/search.html` ([solución](../../playground/codigo/leccion-24/barrio/templates/search.html)) y abre `/?s=libros`:

![Resultados de búsqueda con search.html](img/08-search.png)

1. El título con lo que se ha buscado.
2. El buscador, con la búsqueda escrita, para afinarla.

Crea `templates/404.html` ([solución](../../playground/codigo/leccion-24/barrio/templates/404.html)) y escribe en la barra de Playground una dirección que no exista, como `/esta-pagina-no-existe/`:

![La página 404](img/09-404.png)

1. El mensaje en un `<h1>`.
2. El buscador como salida.

**Paso 7. La plantilla personalizada.** Abre `/hazte-socio/`: el título «Hazte socio» sale encima de la franja azul y queda repetido. Añade `customTemplates` a `theme.json` (apartado 4) y crea `templates/pagina-sin-titulo.html` ([solución](../../playground/codigo/leccion-24/barrio/templates/pagina-sin-titulo.html)). Edita la página (**Páginas › Hazte socio**), pulsa en **Plantilla** en el panel **Página**, abre la lista y elige **Página sin título**. Guarda:

![El selector de plantilla en el editor de la página](img/11-selector.png)

1. La lista de plantillas para páginas: **Páginas** (`page.html`) y la tuya, **Página sin título**.
2. En el editor el título sigue ahí, para poder editarlo; en la web no saldrá.

Vuelve a `/hazte-socio/` con Query Monitor:

![Hazte socio con la plantilla personalizada](img/12-socio.png)

1. La franja azul, pegada a la cabecera y de lado a lado, sin el título repetido.
2. **Plantilla de bloque:** `templates/pagina-sin-titulo.html`.
3. En la jerarquía, la plantilla elegida va la primera, antes que `page-hazte-socio`.

**Paso 8. La portada.** Crea `templates/front-page.html` con el mismo contenido que `pagina-sin-titulo.html` ([solución](../../playground/codigo/leccion-24/barrio/templates/front-page.html)) y abre la portada (`/`) con Query Monitor:

![La portada con front-page.html](img/13-portada.png)

1. **Plantilla de bloque:** `templates/front-page.html`. La franja azul de «Inicio» ya no tiene el título encima.
2. `front-page` encabeza la jerarquía de la portada.
3. Las dos partes de plantilla cargadas.

Por último, en **Apariencia › Editor › Plantillas**, en la vista de tabla:

![Las plantillas de Barrio en el editor](img/10-plantillas.png)

1. **Página de inicio** es tu `front-page.html`. Fíjate en la descripción: tiene prioridad sobre todas las plantillas.
2. **Página sin título**, la plantilla personalizada, junto a las de la jerarquía.
3. Todas tienen como autor el tema **Barrio**: vienen de archivos, no de la base de datos.

**Paso 9 (opcional). Comprueba las etiquetas.** Con el botón derecho sobre la cabecera, elige **Inspeccionar**: verás `<header class="wp-block-template-part">`. El pie es un `<footer>`. Ninguna plantilla lo dice: lo decide el área que pusiste en `templateParts`.

### La solución, hecha con un blueprint

El [blueprint de la solución](../../playground/leccion-24-solucion.json) parte del de la práctica, crea `parts`, escribe cada archivo con `writeFile` y asigna la plantilla personalizada a «Hazte socio» con PHP:

```json
{ "step": "mkdir", "path": "/wordpress/wp-content/themes/barrio/parts" },
{ "step": "writeFile",
  "path": "/wordpress/wp-content/themes/barrio/parts/header.html",
  "data": { "resource": "url", "url": "https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/codigo/leccion-24/barrio/parts/header.html" } },
{ "step": "runPHP",
  "code": "<?php require '/wordpress/wp-load.php'; update_post_meta( get_page_by_path( 'hazte-socio' )->ID, '_wp_page_template', 'pagina-sin-titulo' );" }
```

## 7. Ejercicio

1. **La lista de noticias.** `/noticias/` es la página de entradas y usa `index.html`. Crea `templates/home.html` a partir de `archive.html`, con el título «Noticias de la biblioteca» en lugar de `query-title`. Compruébalo con Query Monitor. ¿Cambia algo en `/category/noticias/`?
2. **Una categoría con su plantilla.** Crea `templates/category-club-de-lectura.html` a partir de `archive.html` y añade, antes de la consulta, un párrafo «Nos vemos los jueves a las 18:30». Compruébalo en `/category/club-de-lectura/` y en `/category/noticias/`.
3. **Una tercera parte.** Crea `parts/aviso.html` con un párrafo destacado («Cerrado el 24 y el 31 de diciembre») y regístrala en `templateParts` con `"area": "uncategorized"`. Inclúyela solo en `page.html`, encima del título. ¿Con qué etiqueta HTML se envuelve?
4. **Una plantilla para entradas.** Añade a `customTemplates` una plantilla «Entrada sin comentarios» para el tipo `post` que sea `single.html` sin el bloque Comentarios. Asígnala a «Mercadillo solidario de libros».
5. **Adelanto de la lección 25.** En `parts/footer.html`, la fila del pie es un grupo con bloques sueltos. Si quisieras ofrecer ese mismo diseño para insertarlo en cualquier página (no solo en el pie), ¿lo harías con una parte de plantilla o con otra cosa?

## 8. Resumen

- WordPress elige la plantilla con la **jerarquía**: usa la primera de la lista que exista en `templates/`. `index.html` es la reserva. Query Monitor › Plantilla te dice cuál y por qué.
- Las **partes de plantilla** (`parts/*.html`) guardan lo que se repite. Se incluyen con `<!-- wp:template-part {"slug":"header"} /-->` y se registran en `theme.json` › `templateParts` con nombre, título y **área**.
- El área `header` envuelve la parte en `<header>` y el área `footer` en `<footer>`.
- Para que el ancho completo funcione, `<main>` va sin diseño restringido y el restringido se pone en el grupo del título y en el bloque **Contenido**.
- `archive.html` y `search.html` usan `query-title`, la consulta con `"inherit":true` y extractos; `404.html` ofrece un buscador.
- Las **plantillas personalizadas** (`customTemplates`) se eligen página a página en **Plantilla**. No uses nombres de la jerarquía para ellas.
- La portada se diseña con **`front-page.html`**, que gana a todo; el editor no deja elegir plantilla para ella.
- Lo que guardas en el editor gana a los archivos; **Restablecer** vuelve al archivo.

## 9. Autoevaluación

1. Una página con *slug* `contacto` e ID 18. El tema tiene `page.html`, `singular.html` e `index.html`. ¿Cuál usa? ¿Y si añades `page-contacto.html`?
2. ¿Qué ventaja tiene sacar la cabecera a `parts/header.html` si la web se ve exactamente igual?
3. ¿Qué escribes en una plantilla para incluir `parts/footer.html`?
4. ¿Para qué sirve el `area` de `templateParts`? Di dos efectos.
5. Pones un grupo de ancho completo en una página y se queda a 680 px. La plantilla tiene `<main>` con `"layout":{"type":"constrained"}`. ¿Qué cambias?
6. ¿Qué diferencia hay entre `page-sin-titulo.html` y una plantilla personalizada `pagina-sin-titulo` declarada en `customTemplates`? ¿Y por qué la portada usa `front-page.html` en lugar de una plantilla personalizada?
7. ¿Qué hace `"inherit":true` en el bloque Consulta de `archive.html`?
8. Editas `single.html` en el tema, recargas y no cambia nada. Hace unos días habías tocado la plantilla «Entradas individuales» en el editor. ¿Qué pasa y cómo lo arreglas?

<details>
<summary>Ver las respuestas</summary>

1. `page.html`: `page-contacto` y `page-18` no existen, y `page` va antes que `singular`. Si añades `page-contacto.html`, la usa esa página (es la más concreta); las demás páginas siguen con `page.html`.
2. Que el código de la cabecera está en un solo sitio: un cambio en `parts/header.html` se ve en todas las plantillas. Además, el editor la muestra como una pieza propia, y su área la envuelve en `<header>`.
3. `<!-- wp:template-part {"slug":"footer"} /-->`.
4. Agrupa las partes en el editor (Cabecera, Pie de página…) y decide la etiqueta HTML que las envuelve: `<header>` para `header`, `<footer>` para `footer`.
5. Quitar el diseño restringido de `<main>` y ponerlo en el grupo del título y en el bloque Contenido (`post-content {"layout":{"type":"constrained"}}`). Así el contenido sigue a 680 px pero los bloques de ancho completo pueden salir.
6. `page-sin-titulo.html` es un nombre de la jerarquía: WordPress lo usaría solo para una página con *slug* `sin-titulo`. La plantilla personalizada no la elige la jerarquía: se elige en el editor, en cualquier página, y tiene un título legible. La portada usa `front-page.html` porque va la primera en su jerarquía y porque el editor no deja elegir plantilla para la página de inicio.
7. Que la consulta use la de la dirección que se está viendo: los posts de esa categoría, etiqueta, autor, fecha o búsqueda, con su paginación.
8. La versión guardada en el editor está en la base de datos y gana al archivo. Hay que **Restablecer** esa plantilla en el editor (o llevar los cambios al archivo con Create Block Theme).

</details>

---

Fuentes: [Templates (Theme Handbook)](https://developer.wordpress.org/themes/templates/) · [Template hierarchy](https://developer.wordpress.org/themes/templates/template-hierarchy/) · [Template parts](https://developer.wordpress.org/themes/templates/template-parts/) · [Custom templates](https://developer.wordpress.org/themes/templates/custom-templates/) · [theme.json reference, versión 3](https://developer.wordpress.org/block-editor/reference-guides/theme-json-reference/theme-json-living/) · [Core blocks reference](https://developer.wordpress.org/block-editor/reference-guides/core-blocks/) · [Query Monitor](https://wordpress.org/plugins/query-monitor/)
