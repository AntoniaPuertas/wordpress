# Lección 30: Tipos de contenido y taxonomías personalizados

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 20 de diciembre de 2026 en Playground)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-30.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-30-solucion.json) · [código del plugin](../../playground/codigo/leccion-30/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

Hasta ahora, para añadir una actividad había que abrir el código. Hoy la Biblioteca las creará desde el escritorio, igual que una entrada. Al acabar sabrás:

- Crear un **tipo de contenido** propio, con su menú.
- Crear una **taxonomía** para clasificarlo.
- Guardar un dato suelto, la fecha, en un **campo**.
- Pedir esos contenidos a la base de datos, **ordenados por su fecha**.
- Dar a cada actividad **su página** y resolver el error 404 más típico.
- Decidir qué pasa con los datos al desactivar y al borrar el plugin.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.2.0 (lección 29), `WP_Query` (lección 20) y las tablas de la base de datos (lección 18).

## 1. Las tres piezas

Una actividad tiene un título, un texto, un lugar y un día. Cada dato va a un sitio distinto:

![Tipo de contenido, taxonomía y campo](img/01-piezas.png)

No hace falta crear ninguna tabla. Las entradas y las páginas ya son **tipos de contenido**; las categorías y las etiquetas ya son **taxonomías**. Hoy añades los tuyos.

¿Cómo elegir la pieza? Hazte estas preguntas:

| Pregunta | Pieza | Ejemplo |
|---|---|---|
| ¿Es una cosa con título y página propia? | Tipo de contenido | Actividad, libro, receta |
| ¿Se repite y sirve para agrupar o filtrar? | Taxonomía | Lugar, género, dificultad |
| ¿Es un dato de una sola cosa? | Campo | Fecha, precio, número de páginas |

> **¿Plugin o tema?** Los tipos de contenido van en un **plugin**. Si los pones en el tema, al cambiar de tema desaparece el menú y nadie puede llegar a sus actividades.

## 2. El tipo de contenido

Todo lo de este apartado y los dos siguientes está en un archivo nuevo, `includes/contenido.php`. Se registra en `init`:

```php
register_post_type(
	'agenda_actividad',
	array(
		'labels'       => array(
			'name'          => __( 'Actividades', 'agenda-barrio' ),
			'singular_name' => __( 'Actividad', 'agenda-barrio' ),
			'menu_name'     => __( 'Agenda', 'agenda-barrio' ),
			// …y los demás textos: «Añadir actividad», «Buscar actividades»…
		),
		'public'       => true,
		'show_in_rest' => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		'taxonomies'   => array( 'agenda_lugar' ),
		'rewrite'      => array( 'slug' => 'actividad' ),
	)
);
```

| Argumento | Qué decide |
|---|---|
| `labels` | Los textos del escritorio. Si faltan, verás «Añadir entrada» donde esperas «Añadir actividad» |
| `public` | Que tenga menú y páginas en la web |
| `show_in_rest` | Que use el **editor de bloques**. Sin él se abre el editor clásico |
| `has_archive` | Que WordPress cree una página con la lista. No la necesitamos: ya está la página Agenda |
| `supports` | Qué partes tiene: título, texto, imagen destacada, revisiones… |
| `rewrite` | La dirección: `/actividad/club-de-lectura/` |

**El nombre interno**, `agenda_actividad`, tiene reglas:

- Como máximo **20 caracteres**. Con más, WordPress no lo registra.
- En minúsculas, sin espacios ni acentos.
- Con **prefijo**. Si otro plugin registra `actividad`, los dos chocan.
- **No lo cambies después.** Cada actividad guarda ese nombre en la base de datos; si lo cambias, las antiguas dejan de verse.

La dirección (`slug`) sí puede ser corta y bonita, porque es otra cosa.

## 3. La taxonomía

```php
register_taxonomy(
	'agenda_lugar',
	'agenda_actividad',
	array(
		'labels'             => array( /* … */ ),
		'hierarchical'       => true,
		'show_in_rest'       => true,
		'show_admin_column'  => true,
		'publicly_queryable' => false,
		'rewrite'            => false,
	)
);
```

El segundo dato dice **a qué** se aplica. El más importante de los demás es `hierarchical`:

| `hierarchical` | Se comporta como | En el editor |
|---|---|---|
| `true` | Las categorías | Casillas para marcar |
| `false` | Las etiquetas | Un campo para escribir |

Los lugares de la Biblioteca son pocos y fijos: mejor casillas. Así nadie escribe «Aula2» un día y «Aula 2» otro.

`show_admin_column` añade la columna Lugares a la lista. `publicly_queryable` en `false` evita que cada lugar tenga su propia página: no la necesitamos.

## 4. El campo de la fecha

WordPress ya guarda una fecha, la de **publicación**. No sirve para esto: el club de lectura se publica hoy y se celebra el 7 de enero. Necesitamos otra.

```php
register_post_meta(
	'agenda_actividad',
	'agenda_barrio_fecha',
	array(
		'type'              => 'string',
		'single'            => true,
		'sanitize_callback' => 'agenda_barrio_limpiar_fecha',
	)
);
```

La función de limpieza solo acepta fechas reales escritas como `AAAA-MM-DD`. El 31 de febrero se convierte en un texto vacío. Como está en el registro, se aplica **siempre**: desde el editor, desde WP-CLI o desde otro plugin.

¿Por qué `2027-01-07` y no `7/1/2027`? Porque escrito así, **el orden alfabético es el orden del calendario**. Y `wp_date()` ya lo convierte en «7 de enero» al mostrarlo.

### La caja para escribirla

Registrar el campo no crea nada en la pantalla. El recuadro se añade en `includes/edicion.php` con `add_meta_box()`:

```php
function agenda_barrio_registrar_caja_fecha() {
	add_meta_box(
		'agenda_barrio_fecha',
		__( 'Fecha de la actividad', 'agenda-barrio' ),
		'agenda_barrio_pintar_caja_fecha', // La función que escribe el campo.
		'agenda_actividad',
		'side'                             // En la barra lateral.
	);
}
add_action( 'add_meta_boxes', 'agenda_barrio_registrar_caja_fecha' );
```

![El editor de una actividad](img/03-editor.png)

1. La plantilla que aporta el plugin (apartado 7).
2. La taxonomía, con casillas.
3. La fecha. El navegador la muestra en el orden de su idioma; aquí, mes/día/año. Se guarda siempre como `2027-01-07`.

Para guardarla se usa la acción `save_post_agenda_actividad`, que solo se ejecuta con nuestro tipo:

```php
function agenda_barrio_guardar_fecha( $id ) {
	// 1. ¿Viene de nuestra caja?
	if ( ! isset( $_POST['agenda_barrio_sello'], $_POST['agenda_barrio_fecha'] ) ) {
		return;
	}
	// 2. ¿El sello es auténtico?
	if ( ! wp_verify_nonce( sanitize_key( $_POST['agenda_barrio_sello'] ), 'agenda_barrio_guardar_fecha' ) ) {
		return;
	}
	// 3. ¿Esta persona puede editar esta actividad?
	if ( ! current_user_can( 'edit_post', $id ) ) {
		return;
	}

	update_post_meta( $id, 'agenda_barrio_fecha', sanitize_text_field( wp_unslash( $_POST['agenda_barrio_fecha'] ) ) );
}
add_action( 'save_post_agenda_actividad', 'agenda_barrio_guardar_fecha' );
```

Las tres preguntas del principio son de seguridad. Por ahora, cópialas tal cual: la lección 32 está dedicada a ellas.

## 5. El menú y la lista

![La lista de actividades](img/02-lista.png)

1. El menú **Agenda**, con la lista, el botón de añadir y los lugares.
2. La columna **Día**, que añade el plugin.
3. La columna **Lugares**, que sale sola con `show_admin_column`.

La columna Día necesita dos hooks, un filtro y una acción:

| Hook | Para qué |
|---|---|
| `manage_agenda_actividad_posts_columns` (filtro) | Poner el título de la columna |
| `manage_agenda_actividad_posts_custom_column` (acción) | Escribir el dato de cada fila |

Si una actividad no tiene día, la columna dice «Sin fecha». Es útil: esas actividades no salen en la agenda.

> En tu sitio de práctica verás más columnas, como las de Yoast SEO. Otros plugins también detectan tu tipo de contenido. Se ocultan en **Opciones de pantalla**.

## 6. De la base de datos a la agenda

Llega la parte más agradecida. La lista escrita a mano de `actividades.php` desaparece y en su lugar hay una consulta:

```php
$hoy      = wp_date( 'Y-m-d' );
$consulta = new WP_Query(
	array(
		'post_type'      => 'agenda_actividad',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'no_found_rows'  => true,
		'meta_key'       => 'agenda_barrio_fecha',
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		'meta_query'     => array(
			array(
				'key'     => 'agenda_barrio_fecha',
				'value'   => $hoy,
				'compare' => '>=',
				'type'    => 'DATE',
			),
		),
	)
);
```

En palabras: «las actividades publicadas con fecha de hoy o posterior, de la más cercana a la más lejana».

- `meta_key` y `orderby` ordenan por **nuestra** fecha, no por la de publicación.
- `meta_query` descarta las pasadas. La agenda se limpia sola.
- `no_found_rows` evita contar el total, que solo sirve para paginar.

Después, cada resultado se convierte en lo mismo que había antes: una lista con `fecha`, `titulo` y `lugar`. Solo se añade `enlace`:

```php
$actividades = array();
foreach ( $consulta->posts as $actividad ) {
	$actividades[] = array(
		'fecha'  => get_post_meta( $actividad->ID, 'agenda_barrio_fecha', true ),
		'titulo' => get_the_title( $actividad ),
		'lugar'  => agenda_barrio_lugar( $actividad->ID ),
		'enlace' => get_permalink( $actividad ),
	);
}
```

![La página Agenda](img/06-agenda.png)

1. El título enlaza a la página de la actividad.
2. El mercadillo lo añade Biblioteca – Avisos con el filtro. No tiene página y por eso no lleva enlace.
3. El atributo `lugar` sigue funcionando.

Fíjate en lo que **no** has tocado: ni el shortcode, ni la caja del escritorio, ni Biblioteca – Avisos. Como cada archivo tenía una sola tarea, cambiar de dónde salen los datos no afecta a los demás. Y el filtro `agenda_barrio_actividades` cumple su promesa de la lección 29.

## 7. Cada actividad, su página

### El 404 más famoso de WordPress

Creas una actividad, pulsas «Ver la actividad» y…

![Error 404](img/04-404.png)

No has hecho nada mal. WordPress guarda una lista con las direcciones que conoce y la tuya, `/actividad/…`, todavía no está. A veces es más raro: en vez del error, te lleva a otra página de nombre parecido.

**La solución:** entra en **Ajustes › Enlaces permanentes** y pulsa **Guardar cambios**, sin cambiar nada. WordPress rehace la lista.

Las personas que instalen tu plugin no tienen por qué saberlo. Hazlo tú al activar:

```php
function agenda_barrio_activar() {
	// …
	agenda_barrio_registrar_contenido();
	flush_rewrite_rules();
}
```

El orden importa: en la activación, `init` ya ha pasado, así que primero hay que registrar el tipo y después rehacer la lista.

> **Nunca** llames a `flush_rewrite_rules()` en `init`. Es una operación lenta y se repetiría en cada visita.
>
> **Ojo:** la activación no se ejecuta al **actualizar** un plugin ni al editar sus archivos. Por eso, en la práctica de hoy, te tocará guardar los enlaces permanentes a mano.

### El día y el lugar

La página muestra el título y el texto, pero no nuestros datos. Se añaden con el filtro `the_content`, que ya conoces de la lección 19, en `includes/ficha.php`:

![La página de una actividad](img/05-ficha.png)

1. El título. Debajo no sale la fecha de publicación, que confundiría.
2. El día y el lugar, añadidos por el plugin.

### Una plantilla desde el plugin

La plantilla `single` del tema Barrio enseña la fecha de publicación. Para las actividades queremos otra. Según la jerarquía de plantillas (lección 18), se llama `single-agenda_actividad`. Un plugin puede ofrecerla:

```php
register_block_template(
	'agenda-barrio//single-agenda_actividad',
	array(
		'title'      => __( 'Actividad de la agenda', 'agenda-barrio' ),
		'post_types' => array( 'agenda_actividad' ),
		'content'    => file_get_contents( AGENDA_BARRIO_DIR . 'templates/single-agenda_actividad.html' ),
	)
);
```

Es solo una propuesta. Si el tema trae un archivo con ese nombre, gana el del tema. Y en **Apariencia › Editor › Plantillas** se puede cambiar como cualquier otra. Esta función existe desde WordPress 6.7, la versión mínima que pide nuestro plugin.

## 8. ¿Y si se desactiva o se borra?

| Qué haces | Las actividades | Qué ves |
|---|---|---|
| Desactivar | Siguen en la base de datos | Nada: sin el plugin, WordPress no conoce ese tipo |
| Activar otra vez | Las mismas | Todo vuelve |
| Borrar el plugin | Siguen en la base de datos | Nada, hasta que se instale de nuevo |

En la lección 28, `uninstall.php` borraba los ajustes. ¿Debería borrar también las actividades? Hemos decidido que **no**: un ajuste se vuelve a elegir en un momento; un año de actividades, no. Lo importante es decidirlo y **contarlo en `readme.txt`**.

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| No sale el menú Agenda | El nombre tiene más de 20 caracteres o el archivo no se carga | Cuenta los caracteres y revisa el `require_once` |
| Se abre el editor clásico | Falta `show_in_rest` en el tipo | Ponlo en `true` |
| Lugares no sale en el editor | Falta `show_in_rest` en la taxonomía | Ponlo en `true` |
| Error 404 al ver una actividad | Las direcciones no se han rehecho | Guarda los enlaces permanentes |
| La actividad no sale en la agenda | No tiene día, ya ha pasado, es un borrador o no cabe en `cantidad` | Mira la columna Día y el estado |
| La actividad sale sin lugar | No has marcado ninguno | Edítala y marca la casilla |

## 10. Práctica guiada: Agenda del barrio 0.3.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-30.json) o sigue con tu plugin de la lección 29. Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio. Usa siempre **fechas futuras**.

**Paso 1. Un tipo mínimo.** Crea `includes/contenido.php` y cárgalo desde el archivo principal, **antes** de `activacion.php`:

```php
<?php
function agenda_barrio_registrar_contenido() {
	register_post_type(
		'agenda_actividad',
		array(
			'label'  => 'Actividades',
			'public' => true,
		)
	);
}
add_action( 'init', 'agenda_barrio_registrar_contenido' );
```

Recarga el escritorio. Ya hay un menú nuevo. Pulsa el botón de añadir: ¿qué editor se abre?

**Paso 2. Completa el tipo** con [contenido.php](../../playground/codigo/leccion-30/agenda-barrio/includes/contenido.php): textos, icono, `show_in_rest` y lo demás. Deja la taxonomía y el campo para después. Comprueba que ahora se abre el editor de bloques.

**Paso 3. Los lugares.** Añade `register_taxonomy()`. En **Agenda › Lugares**, crea «Sala de estudio», «Sala infantil» y «Aula 2».

**Paso 4. La fecha.** Añade `register_post_meta()` y `agenda_barrio_limpiar_fecha()`. Crea [edicion.php](../../playground/codigo/leccion-30/agenda-barrio/includes/edicion.php) y cárgalo dentro de `if ( is_admin() )`. La columna Día usa una función del paso siguiente: no abras la lista todavía.

**Paso 5. La consulta.** Sustituye [actividades.php](../../playground/codigo/leccion-30/agenda-barrio/includes/actividades.php) y [lista.php](../../playground/codigo/leccion-30/agenda-barrio/includes/lista.php). Abre la página Agenda: solo queda el mercadillo, si todavía no ha pasado. Las actividades escritas a mano ya no están.

**Paso 6. Crea dos actividades** desde el escritorio: «Club de lectura», en la Sala de estudio, y «Cuentacuentos para peques», en la Sala infantil. Pon su día y publícalas. Mira la lista, la caja del escritorio y la página Agenda.

**Paso 7. Otra, desde la terminal.** En **Developer Tools › Terminal › WP-CLI**, con la fecha que quieras:

```bash
wp post create --post_type=agenda_actividad --post_status=publish --post_title="Taller de encuadernación" --meta_input='{"agenda_barrio_fecha":"2027-01-28"}' --user=admin
```

Responde con un número, por ejemplo `Success: Created post 1722.` Úsalo para ponerle el lugar y mira el resultado:

```bash
wp post term add 1722 agenda_lugar aula-2
wp post list --post_type=agenda_actividad --fields=ID,post_title,agenda_barrio_fecha
```

![Las actividades en la terminal](img/07-terminal.png)

Prueba a crear otra con la fecha `2027-02-31`. ¿Qué dice la columna Día?

**Paso 8. El 404.** En la página Agenda, pulsa «Cuentacuentos para peques». Guarda los enlaces permanentes y vuelve a probar.

**Paso 9. La ficha y la plantilla.** Crea [ficha.php](../../playground/codigo/leccion-30/agenda-barrio/includes/ficha.php) y [templates/single-agenda_actividad.html](../../playground/codigo/leccion-30/agenda-barrio/templates/single-agenda_actividad.html). Carga `ficha.php` **fuera** de `is_admin()`.

**Paso 10. Activar, desactivar y borrar.** Completa [activacion.php](../../playground/codigo/leccion-30/agenda-barrio/includes/activacion.php) y el comentario de [uninstall.php](../../playground/codigo/leccion-30/agenda-barrio/uninstall.php). Para probarlo, desactiva primero Biblioteca – Avisos, que necesita la agenda, y luego Agenda del barrio. Actívalos otra vez: las actividades siguen ahí.

**Paso 11. La versión.** Cambia `0.2.0` por `0.3.0` en la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-30/agenda-barrio/readme.txt). Explica ahí qué pasa con las actividades al borrar el plugin.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-30-solucion.json). Sus actividades siempre son futuras: las fechas se calculan el día que la abres y no coincidirán con las capturas.

> **Guarda tu trabajo.** En la lección 31 seguirás con este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 11. Ejercicio

1. **El mercadillo, de verdad.** Crea «Mercadillo solidario de libros» como actividad, en un lugar nuevo, «Patio». Después quita el filtro de Biblioteca – Avisos para que no salga dos veces.
2. **Otra taxonomía.** Añade «Público» (`agenda_publico`), con Peques, Jóvenes y Adultos. ¿Con casillas o como etiquetas?
3. **La hora.** Añade un campo `agenda_barrio_hora` en la misma caja, con `<input type="time">`, y enséñalo en la ficha.
4. **Ordenar por día.** Haz que se pueda pulsar el título de la columna Día. Pistas: el filtro `manage_edit-agenda_actividad_sortable_columns` y la acción `pre_get_posts` de la lección 20.
5. **La lista automática.** Pon `'has_archive' => 'actividades'`, guarda los enlaces permanentes y abre `/actividades/`. ¿En qué orden salen? Arréglalo con `pre_get_posts` e `is_post_type_archive()`.

## 12. Resumen

- **Tipo de contenido** para las cosas, **taxonomía** para agruparlas, **campo** para sus datos sueltos.
- Se registran en `init` y en un **plugin**, no en el tema.
- El nombre interno: 20 caracteres como máximo, con prefijo y para siempre.
- `show_in_rest` trae el editor de bloques, en el tipo y en la taxonomía.
- Las fechas se guardan como `AAAA-MM-DD`: así se ordenan bien.
- `WP_Query` ordena con `meta_key` y filtra con `meta_query`.
- ¿Un 404? Guarda los enlaces permanentes. En el plugin, `flush_rewrite_rules()` **solo** al activar y al desactivar.
- Desactivar o borrar el plugin **no borra** las actividades.

En la lección 31, la cantidad de actividades y otros ajustes se podrán cambiar desde una pantalla propia.

## 13. Autoevaluación

1. Una web de recetas tiene recetas, ingredientes y minutos de cocción. ¿Qué pieza usas para cada cosa?
2. ¿Por qué no se registra el tipo de contenido en `functions.php` del tema?
3. Registras `biblioteca_actividades_del_mes` y no sale ningún menú. ¿Por qué?
4. Se abre el editor clásico en lugar del de bloques. ¿Qué falta?
5. ¿Por qué se guarda `2027-01-07` y no `07/01/2027`?
6. Publicas una actividad y al verla sale un 404. ¿Qué haces?
7. ¿Qué tiene de malo llamar a `flush_rewrite_rules()` en `init`?
8. Desactivas Agenda del barrio y el menú desaparece. ¿Has perdido las actividades?

<details>
<summary>Ver las respuestas</summary>

1. Receta, tipo de contenido. Ingredientes, taxonomía: se repiten y permiten buscar recetas con tomate. Minutos, campo.
2. Porque al cambiar de tema desaparecería el menú y no se podría llegar a las actividades.
3. Porque el nombre tiene más de 20 caracteres.
4. `'show_in_rest' => true` en el tipo de contenido.
5. Porque con el año delante, el orden alfabético es el del calendario.
6. Entrar en Ajustes › Enlaces permanentes y pulsar Guardar cambios.
7. Que es lento y se repite en cada visita. Solo hace falta al activar y al desactivar.
8. No. Siguen en la base de datos y vuelven al activar el plugin.

</details>

---

Fuentes: [Registrar tipos de contenido (Plugin Handbook)](https://developer.wordpress.org/plugins/post-types/registering-custom-post-types/) · [register_post_type()](https://developer.wordpress.org/reference/functions/register_post_type/) · [register_taxonomy()](https://developer.wordpress.org/reference/functions/register_taxonomy/) · [register_post_meta()](https://developer.wordpress.org/reference/functions/register_post_meta/) · [WP_Query](https://developer.wordpress.org/reference/classes/wp_query/) · [register_block_template()](https://developer.wordpress.org/reference/functions/register_block_template/)
