# Anexo C. Chuleta de hooks

Los 22 hooks que se usan en el curso, con un ejemplo corto de cada uno. La explicación está en la [lección 19](../lecciones/19-hooks-acciones-y-filtros/). Hay una [versión en una hoja A4](C-hooks.pdf) para imprimir.

Los ejemplos se han probado en WordPress 7.2 (27 de diciembre de 2026). Cambia `mi_plugin_` por tu prefijo.

## Lo que hay que recordar

```php
add_action( 'hook', 'mi_plugin_funcion', 10, 1 );   // Hacer algo. No se devuelve nada.
add_filter( 'hook', 'mi_plugin_funcion', 10, 1 );   // Cambiar un dato. Siempre con return.
//                                       ↑   ↑ cuántos datos recibe la función
//                                       ↑ prioridad: el número más bajo va antes
```

- Un filtro sin `return` borra el dato.
- Si tu función pide dos datos, escribe el `2` del final. Sin él, PHP da un error fatal.
- Para quitar algo, `remove_action()` o `remove_filter()` con el mismo hook, la misma función y la misma prioridad.
- Las partes entre llaves cambian: `save_post_{tipo}` es `save_post_agenda_actividad`.

## Acciones

| Hook | Cuándo | Lección |
|---|---|---|
| [`init`](#init) | WordPress ya ha cargado. Aquí se registran tipos de contenido, taxonomías, shortcodes, bloques y ajustes | [29](../lecciones/29-shortcodes-y-hooks/), [30](../lecciones/30-tipos-de-contenido-y-taxonomias/), [31](../lecciones/31-pagina-de-ajustes/), [34](../lecciones/34-bloques-create-block/) |
| [`after_setup_theme`](#after_setup_theme) | El tema acaba de cargarse. Aquí se activan sus soportes | [26](../lecciones/26-functions-php/) |
| [`wp_enqueue_scripts`](#wp_enqueue_scripts) | Para cargar CSS y JavaScript en la web pública. Vale también para los estilos | [22](../lecciones/22-tema-hijo/), [26](../lecciones/26-functions-php/) |
| [`wp_head`](#wp_head) | Dentro de `<head>`. Este ejemplo quita algo que pone WordPress | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| [`wp_footer`](#wp_footer) | Justo antes de `</body>` | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| [`pre_get_posts`](#pre_get_posts) | Antes de cada consulta. Sirve para cambiar la principal sin repetirla | [20](../lecciones/20-the-loop-y-wp-query/) |
| [`admin_menu`](#admin_menu) | Para añadir pantallas al menú del escritorio | [31](../lecciones/31-pagina-de-ajustes/) |
| [`admin_init`](#admin_init) | Al empezar cualquier pantalla del escritorio. Aquí van las secciones y los campos de los ajustes | [31](../lecciones/31-pagina-de-ajustes/) |
| [`admin_enqueue_scripts`](#admin_enqueue_scripts) | Para cargar CSS y JavaScript en el escritorio, solo en la pantalla que los necesita | [28](../lecciones/28-anatomia-de-un-plugin/), [33](../lecciones/33-api-rest-y-endpoints/) |
| [`admin_notices`](#admin_notices) | Arriba de las pantallas del escritorio, para los avisos | [19](../lecciones/19-hooks-acciones-y-filtros/), [28](../lecciones/28-anatomia-de-un-plugin/) |
| [`wp_dashboard_setup`](#wp_dashboard_setup) | Para poner una caja en el escritorio | [28](../lecciones/28-anatomia-de-un-plugin/) |
| [`add_meta_boxes`](#add_meta_boxes) | Para añadir una caja al editor. El sello se comprueba después, al guardar | [30](../lecciones/30-tipos-de-contenido-y-taxonomias/), [32](../lecciones/32-seguridad-en-plugins/) |
| [`save_post_{tipo}`](#save_post_tipo) | Al guardar una entrada de ese tipo. Con `save_post`, a secas, cualquiera | [30](../lecciones/30-tipos-de-contenido-y-taxonomias/), [32](../lecciones/32-seguridad-en-plugins/) |
| [`admin_post_{accion}`](#admin_post_accion) | Cuando llega un formulario o un enlace a `admin-post.php?action=…` | [32](../lecciones/32-seguridad-en-plugins/) |
| [`rest_api_init`](#rest_api_init) | Para registrar rutas de la API REST | [33](../lecciones/33-api-rest-y-endpoints/) |

## Filtros

| Hook | Cuándo | Lección |
|---|---|---|
| [`the_content`](#the_content) | El contenido de la entrada, antes de mostrarlo | [19](../lecciones/19-hooks-acciones-y-filtros/), [30](../lecciones/30-tipos-de-contenido-y-taxonomias/) |
| [`the_title`](#the_title) | El título de una entrada. Pasa también el ID: por eso el 2 del final | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| [`body_class`](#body_class) | La lista de clases de `<body>`. Es un array | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| [`admin_footer_text`](#admin_footer_text) | El texto del pie del escritorio | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| [`post_row_actions`](#post_row_actions) | Los enlaces que salen al pasar el ratón por una entrada de la lista | [32](../lecciones/32-seguridad-en-plugins/) |
| [`plugin_action_links_{carpeta/archivo.php}`](#plugin_action_links_carpetaarchivophp) | Los enlaces de tu plugin en la pantalla Plugins | [31](../lecciones/31-pagina-de-ajustes/) |
| [`manage_{tipo}_posts_columns`](#manage_tipo_posts_columns) | Las columnas de la lista de entradas. Va con la acción que rellena cada celda | [30](../lecciones/30-tipos-de-contenido-y-taxonomias/) |

## En qué orden van

- **En la web pública:** `after_setup_theme` → `init` → `pre_get_posts` → `the_content` → `wp_enqueue_scripts` → `wp_head` → `wp_footer`. En un tema clásico, `the_content` va después de `wp_head`.
- **En el escritorio:** `after_setup_theme` → `init` → `admin_menu` → `admin_init` → `admin_enqueue_scripts` → `admin_notices`.

## Ejemplos de acciones

### `init`

WordPress ya ha cargado. Aquí se registran tipos de contenido, taxonomías, shortcodes, bloques y ajustes.

```php
function mi_plugin_shortcode() {
	return '<p>Abierto hoy hasta las 20:00.</p>';
}

function mi_plugin_registrar() {
	add_shortcode( 'mi_horario', 'mi_plugin_shortcode' );
}
add_action( 'init', 'mi_plugin_registrar' );
```

### `after_setup_theme`

El tema acaba de cargarse. Aquí se activan sus soportes.

```php
function mi_tema_soportes() {
	add_editor_style( 'assets/css/mi-tema.css' );
}
add_action( 'after_setup_theme', 'mi_tema_soportes' );
```

### `wp_enqueue_scripts`

Para cargar CSS y JavaScript en la web pública. Vale también para los estilos.

```php
function mi_plugin_estilos() {
	wp_enqueue_style( 'mi-plugin', plugins_url( 'assets/css/web.css', __FILE__ ), array(), '1.0.0' );
}
add_action( 'wp_enqueue_scripts', 'mi_plugin_estilos' );
```

### `wp_head`

Dentro de `<head>`. Este ejemplo quita algo que pone WordPress.

```php
// WordPress deja de decir qué versión usa la web.
remove_action( 'wp_head', 'wp_generator' );
```

### `wp_footer`

Justo antes de `</body>`.

```php
function mi_plugin_pie() {
	echo '<p>Préstamo gratuito con el carné de socio.</p>';
}
add_action( 'wp_footer', 'mi_plugin_pie' );
```

### `pre_get_posts`

Antes de cada consulta. Sirve para cambiar la principal sin repetirla.

```php
function mi_plugin_cuatro_por_pagina( $consulta ) {
	if ( ! is_admin() && $consulta->is_main_query() && $consulta->is_home() ) {
		$consulta->set( 'posts_per_page', 4 );
	}
}
add_action( 'pre_get_posts', 'mi_plugin_cuatro_por_pagina' );
```

### `admin_menu`

Para añadir pantallas al menú del escritorio.

```php
function mi_plugin_menu() {
	add_options_page( 'Mi plugin', 'Mi plugin', 'manage_options', 'mi-plugin', 'mi_plugin_pantalla' );
}
add_action( 'admin_menu', 'mi_plugin_menu' );

function mi_plugin_pantalla() {
	echo '<div class="wrap"><h1>Mi plugin</h1></div>';
}
```

### `admin_init`

Al empezar cualquier pantalla del escritorio. Aquí van las secciones y los campos de los ajustes.

```php
function mi_plugin_secciones() {
	add_settings_section( 'mi_plugin_lista', 'La lista', '__return_empty_string', 'mi-plugin' );
}
add_action( 'admin_init', 'mi_plugin_secciones' );
```

### `admin_enqueue_scripts`

Para cargar CSS y JavaScript en el escritorio, solo en la pantalla que los necesita.

```php
function mi_plugin_estilos_escritorio( $pantalla ) {
	if ( 'index.php' !== $pantalla ) {
		return;
	}
	wp_enqueue_style( 'mi-plugin-escritorio', plugins_url( 'assets/css/escritorio.css', __FILE__ ), array(), '1.0.0' );
}
add_action( 'admin_enqueue_scripts', 'mi_plugin_estilos_escritorio' );
```

### `admin_notices`

Arriba de las pantallas del escritorio, para los avisos.

```php
function mi_plugin_aviso() {
	if ( 'dashboard' === get_current_screen()->id ) {
		echo '<div class="notice notice-info is-dismissible"><p>El lunes cerramos por inventario.</p></div>';
	}
}
add_action( 'admin_notices', 'mi_plugin_aviso' );
```

### `wp_dashboard_setup`

Para poner una caja en el escritorio.

```php
function mi_plugin_caja() {
	wp_add_dashboard_widget( 'mi_plugin_caja', 'Hoy en la biblioteca', 'mi_plugin_pintar_caja' );
}
add_action( 'wp_dashboard_setup', 'mi_plugin_caja' );

function mi_plugin_pintar_caja() {
	echo '<p>Club de lectura, a las 18:00.</p>';
}
```

### `add_meta_boxes`

Para añadir una caja al editor. El sello se comprueba después, al guardar.

```php
function mi_plugin_caja_editor() {
	add_meta_box( 'mi_plugin_autor', 'Autor del libro', 'mi_plugin_pintar_campo', 'post', 'side' );
}
add_action( 'add_meta_boxes', 'mi_plugin_caja_editor' );

function mi_plugin_pintar_campo( $entrada ) {
	wp_nonce_field( 'mi_plugin_guardar', 'mi_plugin_sello' );
	printf(
		'<label>Nombre <input type="text" name="mi_plugin_autor" value="%s"></label>',
		esc_attr( get_post_meta( $entrada->ID, 'mi_plugin_autor', true ) )
	);
}
```

### `save_post_{tipo}`

Al guardar una entrada de ese tipo. Con `save_post`, a secas, cualquiera.

```php
function mi_plugin_guardar( $id ) {
	if ( ! isset( $_POST['mi_plugin_sello'], $_POST['mi_plugin_autor'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_key( $_POST['mi_plugin_sello'] ), 'mi_plugin_guardar' ) || ! current_user_can( 'edit_post', $id ) ) {
		return;
	}
	update_post_meta( $id, 'mi_plugin_autor', sanitize_text_field( wp_unslash( $_POST['mi_plugin_autor'] ) ) );
}
add_action( 'save_post_post', 'mi_plugin_guardar' );
```

### `admin_post_{accion}`

Cuando llega un formulario o un enlace a `admin-post.php?action=…`.

```php
function mi_plugin_vaciar() {
	check_admin_referer( 'mi_plugin_vaciar' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'No tienes permiso.', '', array( 'response' => 403 ) );
	}
	delete_transient( 'mi_plugin_lista' );
	wp_safe_redirect( admin_url() );
	exit;
}
add_action( 'admin_post_mi_plugin_vaciar', 'mi_plugin_vaciar' );
```

### `rest_api_init`

Para registrar rutas de la API REST.

```php
function mi_plugin_rutas() {
	register_rest_route(
		'mi-plugin/v1',
		'/horario',
		array(
			'methods'             => 'GET',
			'callback'            => 'mi_plugin_horario',
			'permission_callback' => '__return_true', // Pública: cualquiera puede leerla.
		)
	);
}
add_action( 'rest_api_init', 'mi_plugin_rutas' );

function mi_plugin_horario() {
	return array( 'lunes' => '10:00 a 20:00' );
}
```

## Ejemplos de filtros

### `the_content`

El contenido de la entrada, antes de mostrarlo.

```php
function mi_plugin_nota( $contenido ) {
	if ( is_singular( 'post' ) && is_main_query() ) {
		$contenido .= '<p>¿Te ha gustado? Ven a la biblioteca.</p>';
	}
	return $contenido;
}
add_filter( 'the_content', 'mi_plugin_nota' );
```

### `the_title`

El título de una entrada. Pasa también el ID: por eso el 2 del final.

```php
function mi_plugin_titulo( $titulo, $id ) {
	if ( ! is_admin() && has_category( 'noticias', $id ) ) {
		$titulo = 'Noticia: ' . $titulo;
	}
	return $titulo;
}
add_filter( 'the_title', 'mi_plugin_titulo', 10, 2 );
```

### `body_class`

La lista de clases de `<body>`. Es un array.

```php
function mi_plugin_clase( $clases ) {
	if ( is_user_logged_in() ) {
		$clases[] = 'es-socio';
	}
	return $clases;
}
add_filter( 'body_class', 'mi_plugin_clase' );
```

### `admin_footer_text`

El texto del pie del escritorio.

```php
function mi_plugin_pie_escritorio() {
	return 'Escritorio de la <strong>Biblioteca del barrio</strong>';
}
add_filter( 'admin_footer_text', 'mi_plugin_pie_escritorio' );
```

### `post_row_actions`

Los enlaces que salen al pasar el ratón por una entrada de la lista.

```php
function mi_plugin_enlace_fila( $enlaces, $entrada ) {
	$enlaces['mi_plugin_id'] = 'ID ' . (int) $entrada->ID;
	return $enlaces;
}
add_filter( 'post_row_actions', 'mi_plugin_enlace_fila', 10, 2 );
```

### `plugin_action_links_{carpeta/archivo.php}`

Los enlaces de tu plugin en la pantalla Plugins.

```php
function mi_plugin_enlace_ajustes( $enlaces ) {
	$ajustes = sprintf( '<a href="%s">Ajustes</a>', esc_url( admin_url( 'options-general.php?page=mi-plugin' ) ) );
	array_unshift( $enlaces, $ajustes );
	return $enlaces;
}
add_filter( 'plugin_action_links_mi-plugin/mi-plugin.php', 'mi_plugin_enlace_ajustes' );
```

### `manage_{tipo}_posts_columns`

Las columnas de la lista de entradas. Va con la acción que rellena cada celda.

```php
function mi_plugin_columnas( $columnas ) {
	$columnas['mi_plugin_autor'] = 'Autor del libro';
	return $columnas;
}
add_filter( 'manage_post_posts_columns', 'mi_plugin_columnas' );

function mi_plugin_celda( $columna, $id ) {
	if ( 'mi_plugin_autor' === $columna ) {
		echo esc_html( get_post_meta( $id, 'mi_plugin_autor', true ) );
	}
}
add_action( 'manage_post_posts_custom_column', 'mi_plugin_celda', 10, 2 );
```

## Tus propios hooks

Para que otros amplíen tu plugin sin tocarlo (lección [29](../lecciones/29-shortcodes-y-hooks/)):

```php
$horario = apply_filters( 'mi_plugin_horario', $horario ); // Otros pueden cambiarlo.
do_action( 'mi_plugin_despues_del_horario' );              // Otros pueden añadir algo aquí.
```

---

Fuentes: [Manual de hooks](https://developer.wordpress.org/plugins/hooks/) · [Buscador de hooks](https://developer.wordpress.org/reference/hooks/)

[Volver a los anexos](README.md)
