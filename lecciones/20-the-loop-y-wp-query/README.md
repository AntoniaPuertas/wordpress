# Lección 20: The Loop y WP_Query

*Tutorial de WordPress · Bloque 5: Fundamentos para desarrollar · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 10 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-20.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-20-solucion.json) · [código de la solución](../../playground/codigo/leccion-20/biblioteca-practicas-solucion.php) · [índice del curso](../../README.md)

## Objetivos

En la lección 18 viste que, en cada visita, WordPress **consulta la base de datos** y después **elige una plantilla**. En la lección 19 aprendiste a engancharte a ese recorrido con hooks. Ahora vas a ver de cerca la consulta: qué entradas pide WordPress y cómo las recorre. Al acabar sabrás:

- Explicar qué es la **consulta principal** y qué es **The Loop**.
- Leer un Loop: `have_posts()`, `the_post()` y las **etiquetas de plantilla** (`the_title()`, `get_permalink()`…).
- Reconocer el Loop en un tema de bloques: el bloque **Bucle de consulta**.
- Crear tu propia consulta con **`new WP_Query()`** y terminarla con **`wp_reset_postdata()`**.
- Cambiar la consulta principal con el hook **`pre_get_posts`**, y saber por qué **no** se usa `query_posts()`.
- Ver en **Query Monitor** las variables de la consulta y el SQL que genera WP_Query.

Duración: 120 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 19, con tres noticias más y la página Novedades).

## 1. La consulta principal y The Loop

Cuando alguien visita `/noticias/`, WordPress hace cuatro cosas:

1. **Traduce la dirección** a variables de consulta: «la página de entradas, página 1».
2. **Hace la consulta principal**: un objeto `WP_Query` (guardado en la variable global `$wp_query`) pide a la base de datos las entradas que tocan. Por defecto: entradas publicadas, de la más nueva a la más antigua, tantas como diga **Ajustes › Lectura** (10).
3. **Elige la plantilla** con la jerarquía de la lección 18 (aquí, `home.html`).
4. **The Loop** («el bucle») recorre esas entradas una a una y repite el mismo HTML para cada una.

![De la dirección a la página](img/01-consulta-y-loop.png)

> **Idea clave:** la plantilla no decide **qué** entradas se muestran; solo **cómo** se pinta cada una. Lo que se muestra lo decide la consulta.

## 2. Anatomía del Loop

En un tema clásico (lección 22), el Loop se escribe en PHP dentro de la plantilla:

```php
<?php if ( have_posts() ) : ?>
	<?php while ( have_posts() ) : the_post(); ?>
		<article>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; ?>
<?php else : ?>
	<p>No hay entradas.</p>
<?php endif; ?>
```

- **`have_posts()`** pregunta: «¿quedan entradas por mostrar?». Devuelve `true` o `false`.
- **`the_post()`** pasa a la siguiente entrada y la prepara como **entrada actual** (la variable global `$post`). Sin esta línea, el bucle no avanza y nunca termina.
- Dentro del bucle, las **etiquetas de plantilla** muestran datos de la entrada actual.

| Imprime (echo) | Devuelve (return) | Qué da |
|---|---|---|
| `the_title()` | `get_the_title()` | El título |
| `the_permalink()` | `get_permalink()` | La dirección de la entrada |
| `the_excerpt()` | `get_the_excerpt()` | El extracto |
| `the_content()` | `get_the_content()` | El contenido |
| `the_date()` / `the_time()` | `get_the_date()` | La fecha |
| `the_post_thumbnail()` | `get_the_post_thumbnail()` | La imagen destacada |
| `the_category()` | `get_the_category()` | Las categorías |
| `the_ID()` | `get_the_ID()` | El ID |

> **Regla:** las que empiezan por `the_` **imprimen**; las que empiezan por `get_` **devuelven**. En un shortcode o en un filtro (que deben devolver, lección 19) usa siempre las `get_`.

## 3. El Loop en un tema de bloques

En un tema de bloques no hay PHP en las plantillas: el Loop es el bloque **Bucle de consulta** (*Query Loop*). Dentro lleva una **Plantilla de entrada** con bloques como Título, Imagen destacada o Fecha, que se repite para cada entrada, igual que el `while`.

Abre **Apariencia › Editor › Plantillas › Inicio del blog**. En Twenty Twenty-Five, el Bucle de consulta está dentro del patrón «Lista de entradas, 1 columna»: para ver sus ajustes, selecciónalo y pulsa **Editar el patrón**.

![El Bucle de consulta con la consulta por defecto](img/04-bucle-por-defecto.png)

1. El patrón «Lista de entradas, 1 columna» en la **Vista de lista**.
2. Dentro hay un bloque **Bucle de consulta**.
3. **Tipo de consulta: Por defecto.** El bloque no hace consulta propia: muestra lo que pidió la dirección (la **consulta principal**). Es el Loop de la plantilla.

Si eliges **Personalizado**, el bloque hace su **propia consulta**, como un `new WP_Query()` sin código:

![El Bucle de consulta con una consulta personalizada](img/05-bucle-personalizado.png)

1. **Personalizado**: una consulta propia.
2. **Tipo de contenido** = el argumento `post_type`.
3. **Ordenar por** = los argumentos `orderby` y `order`. Debajo hay **Entradas fijas** (`ignore_sticky_posts`), **Elementos por página** (`posts_per_page`) y **Filtros** (categorías, etiquetas, autor…).

No guardes este cambio: es solo para ver la equivalencia. Sal sin guardar o pulsa **Deshacer**.

## 4. Ver la consulta principal con Query Monitor

Query Monitor › **Solicitud** muestra cómo traduce WordPress la dirección y con qué variables hace la consulta principal:

![Query Monitor › Solicitud en /noticias/](img/06-qm-solicitud.png)

1. **Cadena de consulta**: `pagename=noticias`. WordPress ve que esa página es la página de entradas y muestra el blog.
2. **order**: `DESC`, de la más nueva a la más antigua.
3. **posts_per_page**: `10`, el valor de Ajustes › Lectura.

## 5. Tu propia consulta: WP_Query

Para mostrar **otra lista además** de la de la página (las últimas noticias, entradas relacionadas…) se crea una consulta nueva:

```php
$noticias = new WP_Query( array(
	'post_type'      => 'post',
	'category_name'  => 'noticias', // slug de la categoría
	'posts_per_page' => 3,
) );

while ( $noticias->have_posts() ) {
	$noticias->the_post();
	echo get_the_title();
}

wp_reset_postdata(); // ¡obligatorio al terminar!
```

![El mismo Loop, dos consultas](img/02-anatomia-loop.png)

Es el mismo Loop, pero las funciones van **delante de tu objeto**: `$noticias->have_posts()` y `$noticias->the_post()`. Las etiquetas de plantilla (`get_the_title()`…) no cambian.

**`wp_reset_postdata()`**: `the_post()` cambia la «entrada actual» de toda la página. Al terminar tu bucle, esta función la devuelve a la entrada de la página. Si la olvidas, lo que venga después (un título, un comentario, otro bloque) puede mostrar datos de tu última noticia.

Argumentos más usados:

| Argumento | Ejemplo | Para qué |
|---|---|---|
| `post_type` | `'post'`, `'page'`, `'any'` | Tipo de contenido (por defecto, entradas) |
| `posts_per_page` | `3`, `-1` (todas) | Cuántas |
| `category_name` | `'noticias'` | Por slug de categoría |
| `tag` | `'novela'` | Por slug de etiqueta |
| `orderby` / `order` | `'date'`, `'title'` / `'ASC'`, `'DESC'` | Orden (por defecto, fecha descendente) |
| `post_status` | `'publish'`, `'future'` | Estado (por defecto, publicadas) |
| `ignore_sticky_posts` | `true` | No poner las entradas fijas primero |
| `post__not_in` | `array( 38 )` | Excluir IDs |
| `s` | `'club'` | Buscar texto |

Para consultas por campos personalizados (`meta_query`) o por fechas (`date_query`), consulta la [referencia de WP_Query](https://developer.wordpress.org/reference/classes/wp_query/): las verás con los tipos de contenido propios (lección 30).

> **¿Y `get_posts()`?** Hace lo mismo pero devuelve un **array** de entradas, sin Loop: `foreach ( get_posts( $args ) as $entrada ) { echo get_the_title( $entrada ); }`. Útil cuando solo necesitas datos sueltos.

## 6. Cambiar la consulta principal: pre_get_posts

Si quieres cambiar **la lista de la página** (no añadir otra), no hagas una consulta nueva: modifica la principal **antes** de que se ejecute con la acción `pre_get_posts`. Recibe el objeto de la consulta, y lo cambias con `$query->set()`:

```php
function biblioteca_ajustar_noticias( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}
	$query->set( 'posts_per_page', 4 );
}
add_action( 'pre_get_posts', 'biblioteca_ajustar_noticias' );
```

Las tres comprobaciones del `if` son imprescindibles: `pre_get_posts` se ejecuta para **todas** las consultas (también las del escritorio, los menús o los bloques). Sin ellas cambiarías lo que no querías.

![¿Qué uso?](img/03-cual-uso.png)

> **No uses `query_posts()`.** Sustituye la consulta principal **después** de hacerla: WordPress repite el trabajo, la paginación se rompe y las etiquetas condicionales dejan de ser fiables. La propia documentación recomienda `pre_get_posts` en su lugar.

## 7. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-20.json). Se abre en la página **Novedades**, que tiene un bloque Shortcode con `[ultimas_noticias]`. Ese shortcode todavía no existe, así que WordPress lo muestra tal cual:

![La página Novedades antes de la práctica](img/08-novedades-antes.png)

1. El shortcode sin programar aparece como texto.

El sitio trae tres noticias nuevas («Cerramos el 8 de diciembre por festivo», «Llegan 200 libros nuevos a la sala infantil» y «La sala de estudio abre hasta las 22:00 en enero»), con imagen destacada.

**Cómo se edita el archivo** (como en la lección 19): **Developer Tools › Files** › `wp-content › plugins › biblioteca-practicas › biblioteca-practicas.php`. Escribe al final, debajo del comentario de la lección 20. Después de cada paso: **Save**, **Esc** y el botón de recargar de la barra de Playground.

![El archivo del plugin con el comentario de la lección 20](img/07-archivo-del-plugin.png)

1. La ruta del archivo.
2. El comentario de la lección 20: escribe debajo.
3. **Save**.

**A. Una consulta propia en un shortcode.** Escribe:

```php
function biblioteca_ultimas_noticias() {
	$noticias = new WP_Query( array(
		'post_type'           => 'post',
		'category_name'       => 'noticias',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
	) );

	if ( ! $noticias->have_posts() ) {
		return '<p>Todavía no hay noticias.</p>';
	}

	$html = '<ul class="ultimas-noticias">';
	while ( $noticias->have_posts() ) {
		$noticias->the_post();
		$html .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a>';
		$html .= ' <span class="fecha">(' . esc_html( get_the_date() ) . ')</span></li>';
	}
	$html .= '</ul>';

	wp_reset_postdata();
	return $html;
}
add_shortcode( 'ultimas_noticias', 'biblioteca_ultimas_noticias' );
```

Guarda y recarga Novedades:

![Las tres últimas noticias](img/09-novedades.png)

1. Las tres entradas más recientes de la categoría Noticias, con enlace.
2. La fecha, con `get_the_date()` (formato de Ajustes › Generales).

Fíjate: el shortcode **devuelve** el HTML con `return` y usa las funciones **`get_`** (lección 19). `esc_url()` y `esc_html()` *escapan* los datos antes de imprimirlos (lo verás a fondo en la lección 32).

**B. Juega con los argumentos.** Cambia uno cada vez, guarda y recarga:

- `'posts_per_page' => 5`: ahora salen las cinco noticias.
- `'orderby' => 'title', 'order' => 'ASC'`: orden alfabético.
- `'category_name' => 'actividades'`: ¿aparece el «Taller de cuentacuentos para peques»? No: está **programado** (estado `future`) y WP_Query, por defecto, solo trae lo **publicado**.

Vuelve a dejar los argumentos del paso A.

**C. Mira el SQL en Query Monitor.** En Novedades, pulsa las cifras de Query Monitor en la barra de herramientas › **Consultas de base de datos**. Filtra **Componente: Plugin: biblioteca-practicas** y **Solicitante: WP_Query->get_posts()**:

![El SQL que genera tu WP_Query](img/10-qm-sql.png)

1. **Solicitante**: la consulta la hizo `WP_Query->get_posts()`.
2. **Componente**: tu plugin.
3. `category_name => 'noticias'` se ha convertido en un filtro por categoría (el número es el ID interno del término).
4. `post_type = 'post'` y el estado: `publish`, más `private` porque has iniciado sesión.
5. `LIMIT 0, 3`: tu `posts_per_page`.
6. **Filas**: 3 entradas devueltas.

No has escrito ni una línea de SQL: WP_Query lo ha generado por ti.

**D. Cambia la consulta principal con pre_get_posts.** En la página **Noticias**, el blog muestra todas las entradas, incluida «¡Hola, mundo!» (categoría General). Escribe:

```php
function biblioteca_ajustar_noticias( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_home() ) {
		return;
	}
	$query->set( 'posts_per_page', 4 );
	$general = get_category_by_slug( 'general' );
	if ( $general ) {
		$query->set( 'category__not_in', array( $general->term_id ) );
	}
}
add_action( 'pre_get_posts', 'biblioteca_ajustar_noticias' );
```

Abre `/noticias/`: salen cuatro entradas, sin «¡Hola, mundo!», y al final aparece la paginación:

![La paginación de Noticias](img/12-paginacion.png)

1. Ahora hay **dos páginas** de entradas.
2. **Página siguiente** lleva a `/noticias/page/2/`. La paginación funciona porque has cambiado la consulta principal, no has hecho otra.

Compruébalo en Query Monitor › **Solicitud**:

![Las variables de la consulta después de pre_get_posts](img/11-qm-solicitud-despues.png)

1. `category__not_in`: el ID de la categoría General.
2. `posts_per_page`: ahora `4`.

Abre también **Novedades**: tu shortcode sigue mostrando tres noticias. `pre_get_posts` no lo ha tocado gracias a `is_main_query()`.

**E. El Loop sin código.** Ve a **Apariencia › Editor › Plantillas › Inicio del blog**, selecciona el patrón «Lista de entradas, 1 columna», pulsa **Editar el patrón** y mira **Tipo de consulta** (apartado 3). Cambia a **Personalizado** y relaciona cada opción con un argumento de WP_Query. **No guardes.**

Puedes comparar con la [solución en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-20-solucion.json) o leer el [código de la solución](../../playground/codigo/leccion-20/biblioteca-practicas-solucion.php).

## 8. Ejercicio

En el mismo sitio de práctica:

1. Crea el shortcode `[proximas_actividades]` con las entradas **programadas** de la categoría Actividades, de la más próxima a la más lejana. Pista: `'post_status' => 'future'` y `'order' => 'ASC'`. Pon el shortcode en una página nueva. ¿Por qué no conviene enlazar el título? (Pista: ábrelo en una ventana privada; una entrada programada todavía no es pública.)
2. Añade a `[ultimas_noticias]` la miniatura de cada noticia: `get_the_post_thumbnail( null, 'thumbnail' )`, solo si `has_post_thumbnail()`. Sube `posts_per_page` a 5: ¿qué noticias salen sin imagen?
3. Con `pre_get_posts`, haz que la **búsqueda** de la web (`/?s=club`) muestre solo entradas, no páginas. Pista: `$query->is_search()` y `$query->set( 'post_type', 'post' );`.
4. Reescribe `[ultimas_noticias]` con `get_posts()` y un `foreach`. ¿Necesitas `wp_reset_postdata()`? (Pista: solo si llamas a `setup_postdata()`; si pasas la entrada a `get_the_title( $entrada )`, no.)

## 9. Resumen

- Cada visita hace **una consulta principal** (`$wp_query`) según la dirección. **The Loop** la recorre con `have_posts()` y `the_post()`.
- Las **etiquetas de plantilla** muestran la entrada actual: `the_…` imprime, `get_…` devuelve.
- En un tema de bloques, el Loop es el bloque **Bucle de consulta**: **Por defecto** = consulta principal; **Personalizado** = consulta propia.
- **`new WP_Query( $args )`** crea **otra** lista. Termina siempre con **`wp_reset_postdata()`**.
- **`pre_get_posts`** cambia **la** lista de la página antes de consultarla. Comprueba siempre `is_admin()` y `is_main_query()`.
- **No uses `query_posts()`.**
- Query Monitor: **Solicitud** (variables de la consulta) y **Consultas de base de datos** (el SQL).

## 10. Autoevaluación

1. ¿Quién decide qué entradas aparecen en `/noticias/`: la plantilla o la consulta? ¿Y cómo se pintan?
2. ¿Qué hace `the_post()` y qué pasa si lo olvidas dentro del `while`?
3. ¿Qué diferencia hay entre `the_title()` y `get_the_title()`? ¿Cuál usarías en un shortcode?
4. Quieres mostrar en la portada las 3 últimas noticias **además** del contenido de la página. ¿`pre_get_posts` o `new WP_Query`?
5. ¿Para qué sirve `wp_reset_postdata()`?
6. Escribes una función para `pre_get_posts` sin comprobar `is_main_query()`. ¿Qué puede pasar?

<details>
<summary>Ver las respuestas</summary>

1. La **consulta** decide qué entradas (según la dirección y sus variables). La **plantilla** decide cómo se pinta cada una.
2. Pasa a la siguiente entrada y la prepara como entrada actual. Sin ella, `have_posts()` nunca llega al final: el bucle no termina (y la página se cuelga o da error por tiempo).
3. `the_title()` imprime el título; `get_the_title()` lo devuelve. En un shortcode, `get_the_title()`, porque el shortcode tiene que devolver el HTML.
4. `new WP_Query`: es una lista **más**. `pre_get_posts` cambiaría la lista principal de la página.
5. Devuelve la «entrada actual» (la global `$post`) a la de la página después de un Loop propio, para que lo que venga después muestre los datos correctos.
6. Que cambia **todas** las consultas: las de los bloques Bucle de consulta personalizados, los menús, los widgets… e incluso tus `WP_Query` propios.

</details>

---

Fuentes: [The Loop (Theme Handbook)](https://developer.wordpress.org/themes/classic-themes/basics/the-loop/) · [WP_Query](https://developer.wordpress.org/reference/classes/wp_query/) · [pre_get_posts](https://developer.wordpress.org/reference/hooks/pre_get_posts/) · [query_posts()](https://developer.wordpress.org/reference/functions/query_posts/) · [wp_reset_postdata()](https://developer.wordpress.org/reference/functions/wp_reset_postdata/) · [get_posts()](https://developer.wordpress.org/reference/functions/get_posts/) · [Bloque Bucle de consulta](https://wordpress.org/documentation/article/query-loop-block/) · [Query Monitor](https://wordpress.org/plugins/query-monitor/)
