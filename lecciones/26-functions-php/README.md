# Lección 26: functions.php: scripts, estilos y soportes del tema

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 16 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-26.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-26-solucion.json) · [código del tema](../../playground/codigo/leccion-26/barrio/) · [índice del curso](../../README.md)

## Objetivos

Barrio tiene ya plantillas, patrones y variaciones, y todavía no ha necesitado ni una línea de PHP propio. Hoy llega a lo que `theme.json` no puede hacer. Al acabar sabrás:

- Decidir qué va en `theme.json`, qué en `functions.php` y qué en un plugin.
- Cargar **hojas de estilo** y **scripts** con `wp_enqueue_style()` y `wp_enqueue_script()`, sin escribir `<link>` ni `<script>` a mano.
- Cargar CSS **solo en las páginas que usan un bloque** con `wp_enqueue_block_style()`.
- Saber qué **soportes** trae ya un tema de bloques y cómo añadir o quitar los demás.
- Registrar un **estilo de bloque** y una **categoría de patrones** propia.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica (Barrio tal como quedó en la lección 25) y lo que aprendiste de hooks en la lección 19.

## 1. Qué es functions.php

Es un archivo PHP en la raíz del tema. WordPress lo ejecuta **en cada petición**, tanto en la web como en el escritorio, mientras el tema esté activo. No lo llamas desde ningún sitio: basta con que exista.

Se parece mucho a un plugin, con una diferencia importante: **si cambias de tema, deja de ejecutarse**. De ahí sale la regla para decidir dónde va cada cosa:

![Dónde va cada cosa: theme.json, functions.php o un plugin](img/01-donde-va.png)

El shortcode `[horario]` de la lección 17 está en un plugin, y por eso sigue funcionando aunque hayamos cambiado de tema varias veces. Su **aspecto**, en cambio, se perdió por el camino:

![La página Horario sin los estilos](img/03-horario-antes.png)

1. La lista del horario tiene la clase `horario-biblioteca`, pero en Barrio nadie le da estilo.
2. El aviso tiene la clase `aviso-destacado` y parece un párrafo normal.

Ese CSS estaba en los estilos de Twenty Twenty-Five (lección 17) y después en el tema hijo (lección 22). Barrio es otro tema, así que necesita el suyo.

> **Cuidado con los errores.** Un fallo de sintaxis en `functions.php` deja la web **y el escritorio** con el mensaje de error crítico. Ten siempre a mano otra forma de editar el archivo: **Developer Tools › Files** en Playground, o FTP y el administrador de archivos en un hosting.

## 2. La forma de trabajar: funciones enganchadas a hooks

En `functions.php` casi nunca se escribe código suelto. Se escriben **funciones** y se enganchan al hook adecuado:

```php
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Nadie abre este archivo directamente.
}

function barrio_soportes() {
	// …
}
add_action( 'after_setup_theme', 'barrio_soportes' );
```

Tres costumbres que conviene seguir siempre:

- **Prefijo.** Todas las funciones empiezan por `barrio_`. Si un plugin tuviera otra función llamada `soportes()`, PHP se pararía con un error.
- **Comprobar `ABSPATH`.** Impide abrir el archivo directamente desde el navegador.
- **Sin `?>` al final.** Un espacio detrás de esa marca puede estropear la página. En un archivo que solo tiene PHP no hace falta.

Hoy usarás tres hooks:

![Cada tarea, en su hook](img/02-hooks.png)

## 3. Cargar una hoja de estilos

`style.css` **no se carga solo**. WordPress lo lee para saber el nombre y la versión del tema, pero no lo añade a la página. Cualquier CSS que quieras usar hay que ponerlo en la cola (*enqueue*):

```php
function barrio_estilos_y_scripts() {
	wp_enqueue_style(
		'barrio-estilos',
		get_parent_theme_file_uri( 'assets/css/barrio.css' ),
		array(),
		barrio_version()
	);
}
add_action( 'wp_enqueue_scripts', 'barrio_estilos_y_scripts' );
```

| Argumento | En el ejemplo | Para qué sirve |
|---|---|---|
| Identificador | `barrio-estilos` | Nombre único. Con él otros pueden quitarlo o depender de él |
| Dirección | `get_parent_theme_file_uri( … )` | Dónde está el archivo |
| Dependencias | `array()` | Identificadores que tienen que cargarse antes |
| Versión | `barrio_version()` | Se añade a la dirección: `barrio.css?ver=0.4.0` |

> **El hook se llama `wp_enqueue_scripts` también para los estilos.** Es un nombre confuso: no existe `wp_enqueue_styles`.

**¿Por qué no un `<link>` en la plantilla?** Porque con la cola WordPress evita cargar dos veces el mismo archivo, respeta el orden de las dependencias y deja que un plugin o un tema hijo lo cambien.

**¿Por qué la versión?** El navegador guarda los archivos para no descargarlos otra vez. Si la dirección cambia de `?ver=0.4.0` a `?ver=0.5.0`, sabe que tiene que pedir el nuevo. Barrio la lee de `style.css`, así solo hay que cambiarla en un sitio:

```php
function barrio_version() {
	return wp_get_theme( get_template() )->get( 'Version' );
}
```

**La dirección del archivo.** No la escribas a mano: cambia en cada sitio. Hay tres funciones parecidas:

| Función | Qué devuelve |
|---|---|
| `get_stylesheet_uri()` | La dirección del `style.css` del tema activo |
| `get_theme_file_uri( 'ruta' )` | El archivo del tema hijo si existe; si no, el del padre |
| `get_parent_theme_file_uri( 'ruta' )` | Siempre el archivo del tema padre |

Las que terminan en `_path` (`get_parent_theme_file_path()`) devuelven la **ruta en el disco**, no la dirección web.

El CSS usa los colores del tema con sus variables, no con códigos:

```css
.horario-biblioteca {
	box-sizing: border-box;
	padding: 1rem 1.5rem;
	list-style: none;
	background: var(--wp--preset--color--blanco);
	border-left: 4px solid var(--wp--preset--color--azul);
}
```

Así, si alguien elige la variación «Noche» o «Bosque» de la lección 25, el horario cambia con el resto.

![La página Horario con barrio.css](img/04-horario-despues.png)

1. La lista, con fondo blanco y la línea azul.
2. El aviso, con su borde rojo.

## 4. Cargar un script y pasarle datos

Barrio estrena un botón **Volver arriba**, que aparece al bajar por la página. El archivo es `assets/js/volver-arriba.js` y se pone en la cola en la misma función que el CSS:

```php
wp_enqueue_script(
	'barrio-volver-arriba',
	get_parent_theme_file_uri( 'assets/js/volver-arriba.js' ),
	array(),
	barrio_version(),
	array(
		'strategy'  => 'defer',
		'in_footer' => true,
	)
);
```

Los cuatro primeros argumentos son los mismos. El quinto dice **cómo** se carga:

- `'strategy' => 'defer'`: el navegador descarga el script sin parar la página y lo ejecuta cuando ha leído todo el HTML. Es lo más adecuado casi siempre.
- `'strategy' => 'async'`: lo ejecuta en cuanto llega, sin respetar el orden. Solo para scripts independientes.
- `'in_footer' => true`: lo coloca al final de la página.

**Datos de PHP a JavaScript.** El texto del botón tiene que poder traducirse, y las traducciones están en PHP. Se pasa con `wp_add_inline_script()`, que escribe una línea justo antes del script:

```php
$datos = array( 'texto' => __( 'Volver arriba', 'barrio' ) );
wp_add_inline_script(
	'barrio-volver-arriba',
	'const barrioVolverArriba = ' . wp_json_encode( $datos ) . ';',
	'before'
);
```

En el JavaScript, el texto es `barrioVolverArriba.texto`. `wp_json_encode()` convierte el array en algo que JavaScript entiende y se ocupa de las comillas y los caracteres especiales.

![La portada con el botón Volver arriba](img/06-volver-arriba.png)

1. Las últimas noticias, con su CSS propio (apartado 5).
2. El botón creado por `volver-arriba.js`. Al pulsarlo, la página sube.

**Query Monitor** (lección 18) te dice si se ha cargado de verdad:

![Los scripts en Query Monitor](img/05-qm-scripts.png)

1. La pestaña **Scripts**. Debajo está **Estilos**.
2. Nuestro script: posición **Pie de página**, el identificador y la dirección del archivo. Más a la derecha están la versión y el tamaño.

> **Módulos de JavaScript.** Si tu script usa `import` y `export`, se carga con `wp_enqueue_script_module()`. En la captura de Scripts de tu propio sitio los verás con la posición **Módulo**: así carga WordPress el menú de navegación.

**Cargar solo donde hace falta.** Dentro de la función puedes usar las etiquetas condicionales de la lección 18:

```php
if ( is_singular( 'post' ) ) {
	wp_enqueue_script( /* … */ );
}
```

## 5. CSS que se carga solo con su bloque

`barrio.css` se carga en todas las páginas. Para dar estilo a un bloque concreto hay algo mejor: `wp_enqueue_block_style()`. WordPress mira qué bloques hay en la página y **solo añade el CSS de los que aparecen**.

```php
function barrio_estilos_de_bloques() {
	foreach ( array( 'latest-posts', 'list' ) as $bloque ) {
		wp_enqueue_block_style(
			"core/$bloque",
			array(
				'handle' => "barrio-bloque-$bloque",
				'src'    => get_parent_theme_file_uri( "assets/css/blocks/$bloque.css" ),
				'path'   => get_parent_theme_file_path( "assets/css/blocks/$bloque.css" ),
				'ver'    => barrio_version(),
			)
		);
	}
}
add_action( 'init', 'barrio_estilos_de_bloques' );
```

- Se engancha a `init`, no a `wp_enqueue_scripts`.
- `src` es la dirección y `path` la ruta en el disco. Con `path`, si el archivo es pequeño, WordPress escribe el CSS dentro de la página y se ahorra una descarga.
- También funciona en el editor, sin hacer nada más.

![Los estilos en Query Monitor](img/07-qm-estilos.png)

1. La pestaña **Estilos** de la portada.
2. `barrio-bloque-latest-posts`, porque la portada tiene el bloque Últimas entradas. No tiene **Origen** porque su CSS va escrito dentro de la página.

En la página Horario no aparece ninguno de los dos: no tiene bloques Últimas entradas ni Lista. La lista del horario la escribe un shortcode, y eso no es un bloque.

## 6. Un estilo de bloque con register_block_style()

En la lección 25 creaste «Sección oscura» con un archivo JSON. Ese camino sirve para colores, espacios y tipografía. Si necesitas CSS que `theme.json` no conoce, como cambiar el punto de una lista por una marca, se registra en PHP:

```php
register_block_style(
	'core/list',
	array(
		'name'  => 'con-marcas',
		'label' => __( 'Con marcas', 'barrio' ),
	)
);
```

WordPress añade el botón en el editor y, al elegirlo, pone en el bloque la clase `is-style-` seguida del nombre. El CSS está en `assets/css/blocks/list.css`, que ya se carga con el bloque Lista:

```css
.wp-block-list.is-style-con-marcas {
	padding-left: 1.5rem;
	list-style: "✓  ";
}
```

![El estilo Con marcas en el editor](img/08-con-marcas.png)

1. **Con marcas**, en el panel Estilos del bloque Lista.
2. La lista de «Hazte socio», con sus marcas azules también dentro del editor.

## 7. Soportes del tema

Un *soporte* es una función de WordPress que el tema activa con `add_theme_support()` o desactiva con `remove_theme_support()`, siempre en `after_setup_theme`. Los temas clásicos necesitan muchos. En un tema de bloques, **WordPress activa solo los más habituales**:

| Soporte | Qué hace | ¿En un tema de bloques? |
|---|---|---|
| `post-thumbnails` | Imagen destacada | Ya activado |
| `responsive-embeds` | Vídeos incrustados que se adaptan | Ya activado |
| `editor-styles` | Permite llevar estilos al editor | Ya activado |
| `html5` | HTML moderno en comentarios, búsqueda y galerías | Ya activado |
| `automatic-feed-links` | Enlaces al RSS | Ya activado |
| `core-block-patterns` | Patrones de WordPress en el insertador | Activado; lo puedes quitar |
| Paleta, tamaños de letra, anchos | Antes se declaraban aquí | Ahora, en `theme.json` |

Si encuentras un tutorial que empieza con diez líneas de `add_theme_support()`, seguramente habla de temas clásicos. Barrio solo necesita dos cosas:

```php
function barrio_soportes() {
	// El editor también usa los estilos de la web.
	add_editor_style( 'assets/css/barrio.css' );

	// Quita los patrones de WordPress: en el insertador solo salen los del sitio.
	remove_theme_support( 'core-block-patterns' );
}
add_action( 'after_setup_theme', 'barrio_soportes' );
```

`add_editor_style()` es la pareja de `wp_enqueue_style()`: la primera lleva el CSS al editor y la segunda a la web. Con las dos, lo que se ve al escribir es lo que se publica.

Quitar los patrones de WordPress es una **decisión de diseño**, no una obligación: aquí tiene sentido porque el equipo de la biblioteca solo va a usar los suyos.

## 8. Una categoría para tus patrones

Era el primer ejercicio de la lección 25. La categoría se registra en `init`:

```php
function barrio_categoria_de_patrones() {
	register_block_pattern_category(
		'biblioteca',
		array(
			'label'       => __( 'Biblioteca', 'barrio' ),
			'description' => __( 'Patrones del tema Barrio.', 'barrio' ),
		)
	);
}
add_action( 'init', 'barrio_categoria_de_patrones' );
```

Y cada patrón la añade a su cabecera:

```php
 * Categories: banner, call-to-action, biblioteca
```

![La categoría Biblioteca en el insertador](img/09-categoria.png)

1. La categoría **Biblioteca**. Al quitar los patrones de WordPress, la lista es mucho más corta.
2. Los tres patrones de Barrio juntos. El pie no sale porque lleva `Inserter: no`.

## 9. Práctica guiada: Barrio 0.4.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-26.json). Se abre en la página **Horario**. Los archivos están en `wp-content/themes/barrio`: edítalos en **Developer Tools › Files** (pulsa **Save** después de cada cambio) o en tu editor de código.

**Paso 1. Mira el problema.** La lista y el aviso no tienen estilo. Abre Query Monitor, entra en **Estilos** y comprueba que no hay ningún identificador que empiece por `barrio-`.

**Paso 2. La primera función.** Crea `assets/css/barrio.css` con este [contenido](../../playground/codigo/leccion-26/barrio/assets/css/barrio.css). Después crea `functions.php` en la raíz del tema con la comprobación de `ABSPATH`, `barrio_version()` y `barrio_estilos_y_scripts()`, de momento solo con `wp_enqueue_style()`. Recarga la página: el horario vuelve a tener su caja.

**Paso 3. Rompe algo a propósito.** Quita un punto y coma de `functions.php`, guarda y recarga. Lee el mensaje, vuelve a Files, corrígelo y recarga otra vez. Es mejor que te pase hoy que en una web real.

**Paso 4. El botón.** Crea `assets/js/volver-arriba.js` ([archivo](../../playground/codigo/leccion-26/barrio/assets/js/volver-arriba.js)) y añade `wp_enqueue_script()` y `wp_add_inline_script()` a la función. Ve a la portada, baja y prueba el botón. Búscalo en **Query Monitor › Scripts**.

**Paso 5. Estilos por bloque.** Crea `assets/css/blocks/latest-posts.css` y `assets/css/blocks/list.css` ([carpeta](../../playground/codigo/leccion-26/barrio/assets/css/blocks/)) y la función `barrio_estilos_de_bloques()`. Compara **Query Monitor › Estilos** en la portada y en Horario.

**Paso 6. Con marcas.** Añade `register_block_style()` a esa función. Edita la página **Hazte socio**, selecciona el bloque **Lista** (no un elemento suelto), abre el panel **Estilos** y elige **Con marcas**. Guarda.

**Paso 7. Los soportes.** Añade `barrio_soportes()`. Edita la página **Horario**: el aviso ya se ve con su borde dentro del editor.

**Paso 8. La categoría.** Registra la categoría `biblioteca` y añádela a la cabecera de `franja-azul.php`, `horario.php` y `pagina-actividad.php`. Compruébalo en **Insertador › Patrones**.

**Paso 9. La versión.** Cambia `Version` a `0.4.0` en `style.css`, recarga y mira en Query Monitor que los archivos de Barrio llevan la nueva.

El archivo terminado es [functions.php](../../playground/codigo/leccion-26/barrio/functions.php). Para comparar el sitio entero, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-26-solucion.json).

## 10. Ejercicio

1. **Solo en las entradas.** Haz que el botón «Volver arriba» se cargue únicamente en las entradas del blog. Compruébalo con Query Monitor en una entrada y en la portada.
2. **Estilo para las citas.** Crea `assets/css/blocks/quote.css` para el bloque Cita (`core/quote`), con una línea azul a la izquierda, y añádelo a la lista de `barrio_estilos_de_bloques()`. ¿Cuántas líneas de PHP has tenido que cambiar?
3. **Otro estilo de lista.** Registra el estilo «Sin puntos» (`sin-puntos`) para `core/list` y escribe su CSS.
4. **Un tamaño de imagen.** Con `add_image_size( 'barrio-tarjeta', 680, 380, true );` en `barrio_soportes()`, WordPress crea una copia recortada de cada imagen **nueva**. Sube una foto y búscala en `wp-content/uploads`. ¿Qué pasa con las imágenes que ya estaban?
5. **¿Tema o plugin?** Decide dónde pondrías cada cosa y por qué: un formulario de reserva de salas, una sombra en las imágenes, el tipo de contenido «Libro», un script que abre el menú en el móvil.

## 11. Resumen

- `functions.php` se ejecuta en cada petición mientras el tema está activo. Solo para **diseño**: lo que deba sobrevivir al cambio de tema va en un **plugin**.
- Se escriben funciones con **prefijo** y se enganchan a un hook: `after_setup_theme` (soportes), `init` (bloques y patrones) y `wp_enqueue_scripts` (CSS y JavaScript de la web).
- `style.css` no se carga solo. El CSS se carga con `wp_enqueue_style()` y el JavaScript con `wp_enqueue_script()`, con `defer` e `in_footer`.
- La **versión** evita que el navegador use un archivo antiguo.
- `wp_add_inline_script()` con `wp_json_encode()` pasa datos de PHP a JavaScript.
- `wp_enqueue_block_style()` carga el CSS solo si el bloque está en la página, en la web y en el editor.
- `add_editor_style()` lleva al editor el CSS general.
- Un tema de bloques ya trae los soportes más habituales.
- `register_block_style()` añade un estilo al panel del bloque y `register_block_pattern_category()`, una categoría al insertador.

## 12. Autoevaluación

1. Pones el shortcode `[horario]` en `functions.php`. ¿Qué pasa cuando alguien activa otro tema?
2. ¿Por qué no basta con escribir el CSS en `style.css`?
3. Cambias `barrio.css` y una compañera sigue viendo el diseño antiguo. ¿Qué has olvidado?
4. ¿Qué diferencia hay entre `get_theme_file_uri()` y `get_theme_file_path()`?
5. El aviso rojo se ve bien en la web, pero en el editor parece un párrafo normal. ¿Qué falta?
6. ¿Por qué `barrio-bloque-list` aparece en la portada y no en la página Horario, que también muestra una lista?
7. ¿Cuándo usarías un JSON en `styles/` y cuándo `register_block_style()`?
8. Copias de un tutorial `add_theme_support( 'post-thumbnails' )`. ¿Hace falta en Barrio?

<details>
<summary>Ver las respuestas</summary>

1. El shortcode deja de existir y en la página se ve el texto `[horario]`. Por eso va en un plugin.
2. Porque WordPress solo lee la cabecera de `style.css` para identificar el tema. Para que llegue a la página hay que ponerlo en la cola con `wp_enqueue_style()`.
3. Subir la versión. La dirección del archivo no ha cambiado y su navegador usa la copia que tenía guardada.
4. `_uri` devuelve la dirección web, para el navegador. `_path` devuelve la ruta en el disco del servidor, para PHP.
5. `add_editor_style( 'assets/css/barrio.css' )`. El hook `wp_enqueue_scripts` solo actúa en la web.
6. La portada tiene un bloque Lista (en el patrón del horario). En la página Horario la lista la escribe un shortcode, que no es un bloque, así que WordPress no carga su CSS.
7. El JSON, para colores, espacios, bordes y tipografía, que se adaptan a las variaciones y se pueden cambiar en el editor. `register_block_style()`, cuando hace falta CSS que `theme.json` no conoce, como `list-style`.
8. No. WordPress lo activa solo en todos los temas de bloques.

</details>

---

Fuentes: [Custom functionality (Theme Handbook)](https://developer.wordpress.org/themes/core-concepts/custom-functionality/) · [Including assets](https://developer.wordpress.org/themes/core-concepts/including-assets/) · [Block stylesheets](https://developer.wordpress.org/themes/features/block-styles/) · [wp_enqueue_script()](https://developer.wordpress.org/reference/functions/wp_enqueue_script/) · [wp_enqueue_block_style()](https://developer.wordpress.org/reference/functions/wp_enqueue_block_style/) · [Código de WordPress 7.2: soportes automáticos en theme.php](https://github.com/WordPress/wordpress-develop/blob/7.2/src/wp-includes/theme.php)
