# Lección 31: Página de ajustes y Settings API

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 22 de diciembre de 2026 en Playground)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-31.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-31-solucion.json) · [código del plugin](../../playground/codigo/leccion-31/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

La agenda muestra tres actividades. ¿Y si la Biblioteca quiere cinco? Hoy tendría que escribir un comando. Con esta lección lo cambiará desde una pantalla del escritorio. Al acabar sabrás:

- Crear una **pantalla de ajustes** dentro del menú de tu plugin.
- Registrar un ajuste con la **Settings API** y dejar que WordPress haga el trabajo repetido.
- Escribir **campos** de tres clases: número, casilla y texto.
- **Limpiar** lo que llega antes de guardarlo y avisar cuando algo está mal.
- Leer los ajustes sin que falte ninguno, aunque el plugin crezca.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.3.0 (lección 30), los hooks (lección 19) y la terminal de Playground (lección 21).

## 1. El viaje de un ajuste

![El viaje de un ajuste](img/01-viaje.png)

La **Settings API** es el conjunto de funciones que WordPress ofrece para este recorrido. Podrías escribir tú el formulario entero, pero tendrías que comprobar los permisos, añadir el sello de seguridad, guardar, volver a la pantalla y mostrar el aviso. Con la Settings API solo escribes lo que es tuyo: **qué campos hay y qué valores se aceptan**.

Hoy añadimos dos archivos, uno por tarea:

| Archivo | Tarea | Cuándo se carga |
|---|---|---|
| `includes/ajustes.php` | Qué ajustes hay, cómo se leen y cómo se limpian | Siempre: la web también los lee |
| `includes/pantalla-ajustes.php` | La pantalla del escritorio | Solo con `is_admin()` |

## 2. Los ajustes, siempre completos

Desde la lección 28, el plugin guarda una opción, `agenda_barrio_ajustes`, con un solo dato: `cantidad`. Ahora serán tres:

| Ajuste | Qué decide | Al principio |
|---|---|---|
| `cantidad` | Cuántas actividades se ven | 3 |
| `mostrar_lugar` | Si se ve el lugar | 1 (sí) |
| `texto_vacio` | Qué se lee si no hay actividades | Vacío: el texto de siempre |

Los tres van juntos en **una sola opción**. Así hay una fila en la base de datos, un nombre que recordar y una línea en `uninstall.php`.

Pero hay una trampa. Quien actualice el plugin tiene guardado `{"cantidad":3}`, sin los otros dos. Si el código pide `mostrar_lugar`, PHP avisa de que no existe. La solución es leer siempre a través de una función:

```php
function agenda_barrio_ajustes_iniciales() {
	return array(
		'cantidad'      => 3,
		'mostrar_lugar' => 1,
		'texto_vacio'   => '',
	);
}

function agenda_barrio_ajustes() {
	return wp_parse_args( get_option( 'agenda_barrio_ajustes', array() ), agenda_barrio_ajustes_iniciales() );
}
```

`wp_parse_args()` toma lo guardado y rellena lo que falte con los valores de partida. Desde hoy, nadie más llama a `get_option()`: la caja, el shortcode y la lista usan `agenda_barrio_ajustes()`.

## 3. Registrar el ajuste

```php
function agenda_barrio_registrar_ajustes() {
	register_setting(
		'agenda_barrio',         // El grupo: lo usa el formulario.
		'agenda_barrio_ajustes', // La opción: así se llama en la base de datos.
		array(
			'type'              => 'object',
			'default'           => agenda_barrio_ajustes_iniciales(),
			'sanitize_callback' => 'agenda_barrio_limpiar_ajustes',
		)
	);
}
add_action( 'init', 'agenda_barrio_registrar_ajustes' );
```

| Dato | Para qué |
|---|---|
| `type` | Qué clase de valor es: `string`, `integer`, `boolean`, `array`, `object`… El nuestro es un grupo de valores con nombre: `object` |
| `default` | Lo que devuelve `get_option()` si no hay nada guardado |
| `sanitize_callback` | La función que limpia **antes de guardar** |

**¿Por qué en `init`?** En muchos ejemplos verás `admin_init`. También funciona, pero ese hook solo se ejecuta en el escritorio. Con `init`, la limpieza se aplica además a lo que llega de WP-CLI o de otro plugin.

> **Novedad de WordPress 7.2:** `register_setting()` acepta también `show_in_abilities`, para ofrecer el ajuste a la Abilities API. Está apagado si no lo pides, igual que `show_in_rest`. De la API REST hablaremos en la lección 33.

## 4. Limpiar antes de guardar

Lo que llega de un formulario puede ser cualquier cosa: un 500, un texto donde iba un número o un campo que ni siquiera existe. La función de limpieza recibe lo que se quiere guardar y **devuelve lo que se guarda de verdad**:

```php
function agenda_barrio_limpiar_ajustes( $nuevos ) {
	// Se parte de lo que ya había.
	$ajustes = agenda_barrio_ajustes();
	$nuevos  = is_array( $nuevos ) ? $nuevos : array();

	if ( isset( $nuevos['cantidad'] ) ) {
		$cantidad = (int) $nuevos['cantidad'];

		if ( $cantidad >= 1 && $cantidad <= 20 ) {
			$ajustes['cantidad'] = $cantidad;
		} elseif ( function_exists( 'add_settings_error' ) ) {
			add_settings_error( 'agenda_barrio_ajustes', 'cantidad', /* …el mensaje… */ );
		}
	}

	if ( isset( $nuevos['mostrar_lugar'] ) ) {
		$ajustes['mostrar_lugar'] = $nuevos['mostrar_lugar'] ? 1 : 0;
	}

	if ( isset( $nuevos['texto_vacio'] ) ) {
		$ajustes['texto_vacio'] = sanitize_text_field( $nuevos['texto_vacio'] );
	}

	return $ajustes;
}
```

Fíjate en tres decisiones:

- **Se copian los valores uno a uno.** Lo que no está en la lista, como un campo inventado, se descarta.
- **Un valor malo no borra el bueno.** Si llega un 500, se queda la cantidad que había.
- **Cada dato, su limpieza.** El número se comprueba, la casilla se reduce a 1 o 0 y `sanitize_text_field()` quita las etiquetas HTML del texto.

`add_settings_error()` prepara el aviso rojo. Solo existe en el escritorio; por eso se comprueba antes con `function_exists()`.

![El aviso de la limpieza](img/04-aviso.png)

1. El mensaje dice qué está mal, qué ha pasado y qué se ha guardado.
2. Se había escrito 500. La cantidad sigue en 3.

> **Nunca olvides el `return`.** Sin él se guarda `NULL` y se pierden todos los ajustes. Lo peor es que WordPress dirá «Ajustes guardados».

## 5. La pantalla

```php
function agenda_barrio_menu_ajustes() {
	add_submenu_page(
		'edit.php?post_type=agenda_actividad', // El menú donde se cuelga.
		__( 'Ajustes de la agenda', 'agenda-barrio' ),
		__( 'Ajustes', 'agenda-barrio' ),
		'manage_options',                      // Quién puede entrar.
		'agenda-barrio-ajustes',               // El nombre de la pantalla.
		'agenda_barrio_pintar_ajustes'         // La función que la escribe.
	);
}
add_action( 'admin_menu', 'agenda_barrio_menu_ajustes' );
```

¿Dónde poner la pantalla?

| Función | Dónde sale | Cuándo |
|---|---|---|
| `add_options_page()` | En el menú **Ajustes** | El plugin no tiene menú propio |
| `add_submenu_page()` | Dentro de otro menú | Ya hay uno, como nuestra **Agenda** |
| `add_menu_page()` | Un menú nuevo | Casi nunca para unos ajustes: la barra se llena |

La función que escribe la pantalla es corta, porque WordPress pone casi todo:

```php
function agenda_barrio_pintar_ajustes() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<?php settings_errors(); ?>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'agenda_barrio' );
			do_settings_sections( 'agenda-barrio-ajustes' );
			submit_button();
			?>
		</form>
	</div>
	<?php
}
```

| Función | Qué escribe |
|---|---|
| `settings_errors()` | Los avisos: «Ajustes guardados» o tus errores |
| `settings_fields()` | Campos ocultos: el grupo y el sello de seguridad |
| `do_settings_sections()` | Tus secciones con sus campos |
| `submit_button()` | El botón **Guardar cambios** |

El formulario se envía a `options.php`, un archivo de WordPress. Es quien comprueba el permiso y el sello, guarda y vuelve a la pantalla.

> **Ojo con los avisos.** En las pantallas del menú **Ajustes**, WordPress ya llama a `settings_errors()`. Si tu pantalla está allí, no lo repitas o saldrán dos veces.

## 6. Las secciones y los campos

La pantalla no tiene ningún campo todavía. Se registran en `admin_init`:

```php
add_settings_section(
	'agenda_barrio_lista',                             // El nombre de la sección.
	__( 'La lista de actividades', 'agenda-barrio' ),  // Su título.
	'agenda_barrio_pintar_seccion',                    // La frase de debajo.
	'agenda-barrio-ajustes'                            // La pantalla.
);

add_settings_field(
	'agenda_barrio_cantidad',
	__( 'Cantidad', 'agenda-barrio' ),
	'agenda_barrio_campo_cantidad',                    // Escribe el campo.
	'agenda-barrio-ajustes',                           // La pantalla.
	'agenda_barrio_lista',                             // La sección.
	array( 'label_for' => 'agenda_barrio_cantidad' )   // Une el texto con el campo.
);
```

![La pantalla de ajustes](img/03-pantalla.png)

1. El menú: `add_submenu_page()`.
2. La sección: `add_settings_section()`.
3. Un campo: `add_settings_field()`.
4. Otro campo, una casilla.
5. El botón: `submit_button()`.

### Un número

```php
function agenda_barrio_campo_cantidad() {
	printf(
		'<input type="number" id="agenda_barrio_cantidad" name="agenda_barrio_ajustes[cantidad]" value="%s" min="1" max="20" class="small-text">',
		esc_attr( agenda_barrio_ajustes()['cantidad'] )
	);
}
```

La clave está en el `name`: **`agenda_barrio_ajustes[cantidad]`**. El nombre de la opción y, entre corchetes, el del dato. Así llegan todos juntos en un array.

`min` y `max` ayudan a quien rellena el formulario, pero **no protegen nada**: se pueden quitar con las herramientas del navegador. Quien decide es la función de limpieza.

### Una casilla

```php
printf(
	'<input type="hidden" name="agenda_barrio_ajustes[mostrar_lugar]" value="0">
	<label><input type="checkbox" name="agenda_barrio_ajustes[mostrar_lugar]" value="1" %1$s> %2$s</label>',
	checked( agenda_barrio_ajustes()['mostrar_lugar'], 1, false ),
	esc_html__( 'Mostrar el lugar de cada actividad', 'agenda-barrio' )
);
```

Las casillas tienen una rareza: **sin marcar, no envían nada**. La limpieza pensaría que el dato no ha llegado y dejaría el valor anterior; no habría forma de desmarcarla. El campo oculto lo resuelve: siempre envía un 0 y, si la casilla está marcada, el 1 llega después y gana.

`checked()` escribe `checked` cuando los dos valores coinciden. Para los desplegables existe `selected()`.

### Un texto

El campo del texto es igual que el del número, con `type="text"`. Usa `placeholder` para enseñar el texto que saldrá si se deja en blanco.

## 7. Tres nombres que tienen que coincidir

![Los tres nombres](img/02-nombres.png)

Si tu pantalla no funciona, empieza por aquí. En nuestro plugin son parecidos a propósito, para que veas la diferencia: el grupo y la opción llevan guion bajo; la pantalla, guion.

## 8. Usar los ajustes

En `lista.php`, el lugar y el texto dependen ahora de los ajustes:

```php
$ajustes = agenda_barrio_ajustes();

if ( ! $actividades ) {
	$texto = '' !== $ajustes['texto_vacio'] ? $ajustes['texto_vacio'] : __( 'No hay actividades previstas.', 'agenda-barrio' );
	return '<p>' . esc_html( $texto ) . '</p>';
}
```

![La agenda con cinco actividades](img/05-agenda.png)

1. Cinco actividades y sin el lugar. Nadie ha tocado el código ni la página.

La página Agenda tiene otra lista, `[agenda_barrio cantidad="2" …]`, que sigue mostrando dos como máximo. **Lo más concreto gana:** el atributo del shortcode manda sobre el ajuste, y el ajuste, sobre el valor de partida.

### El enlace en Plugins

Muchas personas buscan los ajustes en la pantalla **Plugins**, junto a «Desactivar». Se añade con un filtro cuyo nombre termina con la ruta de tu plugin:

```php
add_filter( 'plugin_action_links_agenda-barrio/agenda-barrio.php', 'agenda_barrio_enlace_ajustes' );
```

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| Un error al guardar: la página de opciones no está en la lista de permitidas | El grupo de `settings_fields()` no es el de `register_setting()` | Compara los dos nombres |
| Sale el título, pero ningún campo | La pantalla de `do_settings_sections()` no es la de los campos | Compara los dos nombres |
| Guarda, pero no sale ningún aviso | Falta `settings_errors()` | Añádelo encima del formulario |
| El aviso sale dos veces | La pantalla está en el menú Ajustes | Quita `settings_errors()` |
| «Ajustes guardados», pero todo vuelve al principio | La limpieza no tiene `return` | Devuelve `$ajustes` |
| No se puede desmarcar la casilla | Falta el campo oculto | Ponlo **antes** de la casilla |
| Una editora entra, pero no puede guardar | `options.php` pide `manage_options` | Ejercicio 4 |

## 10. Práctica guiada: Agenda del barrio 0.4.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-31.json) o sigue con tu plugin de la lección 30. Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. El problema.** En **Developer Tools › Terminal › WP-CLI**:

```bash
wp option update agenda_barrio_ajustes '{"cantidad":500}' --format=json
wp option get agenda_barrio_ajustes --format=json
```

WordPress guarda el 500 sin protestar. **Déjalo otra vez en 3** antes de seguir:

```bash
wp option update agenda_barrio_ajustes '{"cantidad":3}' --format=json
```

**Paso 2. Leer los ajustes.** Crea `includes/ajustes.php` con `agenda_barrio_ajustes_iniciales()` y `agenda_barrio_ajustes()`. Cárgalo en el archivo principal, **el primero de todos**. En `escritorio.php` y `shortcode.php`, cambia `get_option( … )` por `agenda_barrio_ajustes()`. La página Agenda tiene que verse igual que antes.

**Paso 3. Registrar y limpiar.** Completa [ajustes.php](../../playground/codigo/leccion-31/agenda-barrio/includes/ajustes.php) con el registro y la limpieza. Repite el comando del 500. Ahora responde:

```
Success: Value passed for 'agenda_barrio_ajustes' option is unchanged.
```

La limpieza ha descartado el 500, así que no había nada que cambiar.

**Paso 4. Una pantalla casi vacía.** Crea `includes/pantalla-ajustes.php` y cárgalo dentro de `if ( is_admin() )`. Escribe el menú y la función que pinta la pantalla. Entra en **Agenda › Ajustes**: hay un título y un botón.

**Paso 5. El primer campo.** Añade la sección y el campo Cantidad, todavía **sin** `min` ni `max`. Guarda un 5 y mira la agenda. Después escribe 500 y guarda: sale el aviso rojo. Ahora añade `min="1" max="20"` y prueba otra vez el 500. ¿Quién te detiene esta vez?

**Paso 6. La casilla.** Añade el campo Lugar **sin** el campo oculto. Desmárcala y guarda: vuelve a salir marcada. Pon el campo oculto y repite.

**Paso 7. El texto.** Añade el tercer campo. Puedes comparar con [pantalla-ajustes.php](../../playground/codigo/leccion-31/agenda-barrio/includes/pantalla-ajustes.php).

**Paso 8. Que se note.** Cambia [lista.php](../../playground/codigo/leccion-31/agenda-barrio/includes/lista.php) para que use el lugar y el texto. Quita el lugar y mira la página Agenda. Para ver el texto, prueba en una página nueva `[agenda_barrio lugar="Azotea"]`.

**Paso 9. Míralo por dentro.** En la terminal:

```bash
wp option get agenda_barrio_ajustes --format=json
```

![Los ajustes en la terminal](img/06-terminal.png)

Los tres datos, en una sola opción.

**Paso 10. El enlace en Plugins.** Añade `agenda_barrio_enlace_ajustes()` y compruébalo en la pantalla Plugins.

**Paso 11. Activación y versión.** En [activacion.php](../../playground/codigo/leccion-31/agenda-barrio/includes/activacion.php), usa `agenda_barrio_ajustes_iniciales()`. Cambia `0.3.0` por `0.4.0` en la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-31/agenda-barrio/readme.txt), y anota las novedades. `uninstall.php` no cambia: ya borraba la opción entera.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-31-solucion.json). Las fechas de las actividades se calculan el día que la abres y no coincidirán con las capturas. Verás también más menús y avisos, los de los otros plugins del sitio.

> **Guarda tu trabajo.** En la lección 32 seguirás con este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 11. Ejercicio

1. **Un título para la agenda.** Añade el ajuste `titulo`. Se usa cuando el shortcode no lleva el suyo.
2. **Un desplegable.** Añade `formato_fecha`, con dos opciones: «7 de enero» y «jueves 7». Usa `selected()` y, en la limpieza, acepta solo esas dos con `in_array()`.
3. **Otra sección.** Crea la sección «El escritorio», con una casilla para mostrar u ocultar la caja de la agenda.
4. **Que las personas editoras puedan cambiarlos.** Cambia `manage_options` por `edit_others_posts` en los dos sitios de la pantalla. Entrarán, pero no podrán guardar: falta el filtro `option_page_capability_agenda_barrio`.
5. **De sitio.** Lleva la pantalla al menú Ajustes con `add_options_page()`. ¿Qué hay que quitar? ¿Qué enlace hay que corregir?

## 12. Resumen

- La **Settings API** pone el formulario, el sello, el permiso y el guardado. Tú pones los campos y la limpieza.
- Varios ajustes, **una sola opción** con un array.
- Léelos con **una función** que rellene lo que falta con `wp_parse_args()`.
- `register_setting()` en `init`, el menú en `admin_menu` y los campos en `admin_init`.
- La limpieza parte de lo que había, copia uno a uno y **siempre devuelve**.
- `min` y `max` ayudan; **quien decide es el servidor**.
- Las casillas necesitan un campo oculto con un 0.
- ¿No funciona? Revisa el grupo, la opción y la pantalla.

En la lección 32 veremos a fondo la seguridad: los sellos (*nonces*), los permisos, la limpieza y el escapado que llevamos usando desde la 28.

## 13. Autoevaluación

1. ¿Qué parte del trabajo te ahorra enviar el formulario a `options.php`?
2. ¿Por qué se leen los ajustes con `agenda_barrio_ajustes()` y no con `get_option()`?
3. Pones `max="20"` en el campo. ¿Puedes quitar la comprobación de la limpieza?
4. Guardas, sale «Ajustes guardados» y todo vuelve a los valores de partida. ¿Qué falta?
5. ¿Qué envía una casilla sin marcar?
6. Al guardar sale un error sobre la lista de opciones permitidas. ¿Qué dos nombres comparas?
7. El ajuste dice 5 y el shortcode, `cantidad="2"`. ¿Cuántas se ven como máximo?
8. ¿Qué ganas registrando el ajuste en `init` y no en `admin_init`?

<details>
<summary>Ver las respuestas</summary>

1. Comprobar el permiso y el sello, guardar, volver a la pantalla y preparar el aviso.
2. Porque rellena los que falten. Quien actualiza desde una versión anterior no los tiene todos guardados.
3. No. `max` se puede quitar desde el navegador, y WP-CLI ni siquiera pasa por el formulario.
4. El `return` de la función de limpieza.
5. Nada. Por eso se añade un campo oculto con un 0.
6. El grupo de `register_setting()` y el de `settings_fields()`.
7. Dos. El atributo del shortcode manda sobre el ajuste.
8. Que la limpieza se aplica también fuera del escritorio, por ejemplo con WP-CLI.

</details>

---

Fuentes: [Settings API (Plugin Handbook)](https://developer.wordpress.org/plugins/settings/settings-api/) · [Páginas de opciones propias](https://developer.wordpress.org/plugins/settings/custom-settings-page/) · [register_setting()](https://developer.wordpress.org/reference/functions/register_setting/) · [add_settings_field()](https://developer.wordpress.org/reference/functions/add_settings_field/) · [add_submenu_page()](https://developer.wordpress.org/reference/functions/add_submenu_page/) · [settings_errors()](https://developer.wordpress.org/reference/functions/settings_errors/)
