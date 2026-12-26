# Lección 33: API REST y endpoints propios

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 26 de diciembre de 2026 en Playground)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-33.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-33-solucion.json) · [código del plugin](../../playground/codigo/leccion-33/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

El Ayuntamiento quiere enseñar la agenda de la Biblioteca en su web. Y en la Biblioteca hay otro problema: cada copia hecha con «Duplicar» nace sin día, y hay que entrar en ella para ponérselo. Las dos cosas se resuelven con la API REST. Al acabar sabrás:

- Leer las direcciones de la API que WordPress ya tiene.
- Crear una **ruta propia** que devuelve datos.
- Describir y comprobar los datos que recibe la ruta.
- Proteger una ruta que cambia cosas con `permission_callback`.
- Llamarla desde JavaScript con `wp.apiFetch`.
- Entender los códigos 400, 401, 403 y 404.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.5.0 (lección 32) y la terminal de Playground (lección 21). Ayuda haber visto algo de JavaScript, pero no es imprescindible.

## 1. Una web para programas

Una página web lleva menús, colores e imágenes: está hecha para personas. Un programa solo quiere los datos. La **API REST** es la parte de WordPress que se los da, en un formato de texto llamado **JSON**.

Ya la has usado sin verla: el editor de bloques guarda tus entradas a través de ella.

Todas sus direcciones empiezan por `/wp-json/`. Esta es la que crearemos hoy:

```text
/wp-json/agenda-barrio/v1/actividades?cantidad=2
         └── quién ──┘ └┘ └── qué ──┘ └ opciones ┘
                  versión
```

Y esto es lo que devuelve:

![La agenda en JSON](img/03-json.png)

- `[ ]` es una lista; `{ }`, una ficha con nombres y valores.
- `\/` es una barra normal: JSON la escribe así. Las tildes pueden salir como `\u00ed`. Quien lee el JSON las convierte solo.

> Si añades `&_pretty` al final de cualquier dirección de la API, WordPress ordena el resultado en varias líneas.

### Cuatro palabras

| Palabra | Qué es |
|---|---|
| **Ruta** | La dirección: `/agenda-barrio/v1/actividades` |
| **Método** | Qué quieres hacer: `GET` lee, `POST` crea o cambia, `DELETE` borra |
| **Endpoint** | Una ruta con un método. La misma ruta puede tener varios |
| **Espacio de nombres** | El principio: `agenda-barrio/v1`. Evita chocar con otros plugins |

Cada vez que abres una página en el navegador haces un `GET`.

## 2. Lo que WordPress ya te da

Abre `/wp-json/wp/v2/agenda_actividad?_pretty`. Las actividades **ya tienen su ruta**: apareció sola en la lección 30, con `'show_in_rest' => true`. Pero falta el día, porque es un dato nuestro.

Se añade con `register_rest_field()`:

```php
register_rest_field(
	'agenda_actividad',
	'agenda_barrio_fecha',
	array(
		'get_callback' => function ( $actividad ) {
			return get_post_meta( $actividad['id'], 'agenda_barrio_fecha', true );
		},
		'schema'       => array(
			'description' => __( 'El día de la actividad, como AAAA-MM-DD.', 'agenda-barrio' ),
			'type'        => 'string',
			'readonly'    => true, // Para cambiarla está nuestra ruta.
		),
	)
);
```

![La ruta de WordPress con el día](img/05-ruta-de-wordpress.png)

En la captura hemos pedido solo cuatro campos con `_fields=id,link,title,agenda_barrio_fecha`.

¿Y para qué crear otra ruta, entonces?

| Quieres… | Usa |
|---|---|
| Los contenidos tal como están guardados | La ruta de WordPress, con un campo añadido si falta algo |
| Una respuesta preparada: próximas, en orden y con el lugar escrito | Una ruta propia |
| Una acción concreta, como poner el día | Una ruta propia |

La ruta de WordPress no sabe qué actividades han pasado ya. La nuestra sí.

## 3. Una ruta para leer

```php
function agenda_barrio_registrar_api() {
	register_rest_route(
		'agenda-barrio/v1', // El plugin y la versión.
		'/actividades',     // La ruta.
		array(
			'methods'             => WP_REST_Server::READABLE, // GET.
			'callback'            => 'agenda_barrio_api_leer',
			'permission_callback' => '__return_true', // Pública a propósito: es lo mismo que enseña la web.
			'args'                => array( /* …sección 4… */ ),
		)
	);
}
add_action( 'rest_api_init', 'agenda_barrio_registrar_api' );
```

- **`methods`**: `WP_REST_Server::READABLE` significa `GET`; `EDITABLE`, `POST`, `PUT` y `PATCH`.
- **`callback`**: la función que prepara la respuesta.
- **`permission_callback`**: la función que decide quién puede. **Es obligatoria.** Para una ruta pública se escribe `__return_true`, y así queda claro que es a propósito.

La función recibe la petición y **devuelve** los datos. WordPress los convierte en JSON:

```php
function agenda_barrio_api_leer( $peticion ) {
	$respuesta = array();

	foreach ( agenda_barrio_proximas( $peticion['cantidad'], $peticion['lugar'] ) as $actividad ) {
		$respuesta[] = array(
			'fecha'         => $actividad['fecha'],
			'fecha_escrita' => agenda_barrio_fecha_escrita( $actividad['fecha'] ),
			'titulo'        => agenda_barrio_texto_plano( $actividad['titulo'] ),
			'lugar'         => agenda_barrio_texto_plano( $actividad['lugar'] ),
			'enlace'        => empty( $actividad['enlace'] ) ? '' : esc_url_raw( $actividad['enlace'] ),
		);
	}

	return rest_ensure_response( $respuesta );
}
```

Tres decisiones importantes:

- **Se elige campo por campo qué sale.** Nunca devuelvas un contenido entero: podrías publicar datos internos sin darte cuenta.
- **Aquí no se escapa.** Escapar depende del lugar donde se escribe, y la API no lo sabe. Los textos salen limpios de etiquetas y los escapa quien los muestra.
- **La función que busca es la de siempre**, `agenda_barrio_proximas()`. La usan la caja del escritorio, el shortcode y ahora la API.

> **El archivo no va dentro de `is_admin()`.** Una petición a la API no es una página del escritorio. Si cargas `api.php` ahí dentro, la ruta no existe para nadie.

## 4. Los datos que recibe

En `args` se describe cada dato. WordPress lo comprueba **antes** de llamar a tu función:

```php
'args' => array(
	'cantidad' => array(
		'type'    => 'integer',
		'minimum' => 1,
		'maximum' => 20,
		'default' => agenda_barrio_ajustes()['cantidad'],
	),
	'lugar'    => array(
		'type'              => 'string',
		'default'           => '',
		'validate_callback' => 'rest_validate_request_arg',
		'sanitize_callback' => 'sanitize_text_field',
	),
),
```

Si alguien pide `cantidad=500`:

![Un error 400](img/04-error-400.png)

No has escrito ni un `if`. El **máximo** también protege tu servidor: sin él, cualquiera podría pedir la agenda entera una y otra vez.

| En `args` | Para qué |
|---|---|
| `type`, `minimum`, `maximum`, `enum` | Qué clase de dato es y qué valores valen |
| `required` | Si tiene que venir siempre |
| `default` | Qué valor toma si no viene |
| `validate_callback` | Tu propia comprobación: acepta o rechaza |
| `sanitize_callback` | La limpieza |

> **Cuidado con `sanitize_callback`.** Si pones uno propio y nada más, WordPress deja de comprobar `type`. Por eso `lugar` lleva también `'validate_callback' => 'rest_validate_request_arg'`, que es la comprobación normal.

## 5. Una ruta para cambiar

La segunda ruta pone el día a una actividad:

```php
register_rest_route(
	'agenda-barrio/v1',
	'/actividades/(?P<id>\d+)', // Solo cifras. Llegan en $peticion['id'].
	array(
		'methods'             => WP_REST_Server::EDITABLE, // POST, PUT y PATCH.
		'callback'            => 'agenda_barrio_api_poner_dia',
		'permission_callback' => 'agenda_barrio_api_puede_editar',
		'args'                => array(
			'fecha' => array(
				'type'              => 'string',
				'required'          => true,
				'validate_callback' => 'agenda_barrio_api_validar_fecha',
			),
		),
	)
);
```

`(?P<id>\d+)` es una expresión regular. Se lee así: «aquí van una o más cifras; llámalas `id`».

El permiso es el de la lección 32, en su propio sitio:

```php
function agenda_barrio_api_puede_editar( $peticion ) {
	if ( 'agenda_actividad' !== get_post_type( $peticion['id'] ) ) {
		return new WP_Error( 'agenda_barrio_no_existe', __( 'Esa actividad no existe.', 'agenda-barrio' ), array( 'status' => 404 ) );
	}

	// Con false, WordPress responde 401 si no hay sesión y 403 si la hay.
	return current_user_can( 'edit_post', $peticion['id'] );
}
```

Para responder con un error se devuelve un `WP_Error` con su `status`. Si lo olvidas, la respuesta será un 500, que significa «se ha roto el servidor».

### El viaje completo

![El viaje de una petición](img/01-recorrido.png)

Fíjate en el orden: **primero los datos y después el permiso**. Una petición sin permiso y con una fecha imposible recibe un 400, no un 403.

| Código | Qué significa |
|---|---|
| 200 | Todo bien |
| 400 | Falta un dato o no vale |
| 401 | No sé quién eres |
| 403 | Sé quién eres, pero no puedes. También sale si el sello no vale |
| 404 | No existe, o no existe para ese método |
| 500 | Ha fallado el código |

## 6. Cinco peticiones de prueba

No hace falta un programa externo. `rest_do_request()` hace la petición por dentro, y con `wp_set_current_user()` eliges quién la hace:

![Cinco peticiones y cinco respuestas](img/07-terminal.png)

1. **401**: nadie ha iniciado sesión.
2. **403**: Marisa sí, pero la actividad no es suya.
3. **400**: el 31 de febrero no existe. El motivo está en `params`.
4. **404**: no hay ninguna actividad con ese número.
5. **200**: la fecha queda guardada.

## 7. Usarla desde JavaScript

En la lista de actividades, la columna **Día** tiene ahora un campo y un botón:

![El día se cambia desde la lista](img/06-columna-dia.png)

1. Eliges el día y pulsas **Guardar**. La página no se recarga. El campo escribe la fecha según el idioma de tu navegador: aquí, mes, día y año.
2. El texto cambia con la respuesta de la API.

```js
wp.apiFetch( {
	path: '/agenda-barrio/v1/actividades/' + boton.dataset.actividad,
	method: 'POST',
	data: { fecha: campo.value },
} )
	.then( function ( respuesta ) {
		texto.textContent = respuesta.fecha_escrita;
	} )
	.catch( function ( error ) {
		texto.textContent = error.message;
	} );
```

- **`wp.apiFetch`** viene con WordPress. Pone el principio de la dirección y el sello.
- **`.then()`** se ejecuta cuando llega la respuesta; **`.catch()`**, si hay un error. `error.message` es el mensaje de tu `WP_Error`.
- **`textContent`** escribe el dato como texto. Es el «escapar» de JavaScript. Con `innerHTML`, un título con etiquetas cambiaría tu página.

El archivo se carga solo en esa pantalla y declara de qué depende:

```php
wp_enqueue_script(
	'agenda-barrio-dia',
	AGENDA_BARRIO_URL . 'assets/js/dia.js',
	array( 'wp-api-fetch' ),
	AGENDA_BARRIO_VERSION,
	true
);
```

## 8. ¿Quién hace la petición?

![Tres formas de identificarse](img/02-quien-pide.png)

**Desde tu sitio.** La sesión no basta: hace falta el sello, y su acción tiene que llamarse `wp_rest`. Es la protección de la lección 32 contra las peticiones falsificadas. Sin sello, WordPress te trata **como si no hubieras entrado**. Si no usas `wp.apiFetch`, créalo con `wp_create_nonce( 'wp_rest' )` y envíalo en la cabecera `X-WP-Nonce`.

**Desde otro programa.** Se usa una **contraseña de aplicación**. Se crea en **Usuarios › Perfil**, abajo, y sirve solo para la API:

```bash
curl --user "USUARIO:CONTRASEÑA-DE-APLICACION" \
	--data "fecha=2027-02-24" \
	https://ejemplo.es/wp-json/agenda-barrio/v1/actividades/25
```

- Úsala siempre con `https`.
- Crea una para cada programa. Si uno deja de usarse, revocas la suya y los demás siguen funcionando.
- Dásela a un usuario con los permisos justos, no a la cuenta de administración.
- No la escribas nunca en un JavaScript público: cualquiera puede leerlo.

> **Novedades de la API en WordPress 7.2.** La ruta de comentarios admite varios estados a la vez en `status`. Y hay un filtro nuevo, `rest_allowed_cors_methods`, para limitar los métodos que se permiten desde otras webs. Ese filtro es una indicación para los navegadores: **no sustituye a `permission_callback`**.

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| 404 `rest_no_route` | El archivo está dentro de `is_admin()`, hay una letra distinta en la ruta o el método es otro | Compara la dirección y carga `api.php` fuera |
| La web enseña «página no encontrada» en `/wp-json/` | Los enlaces permanentes son simples | Usa `/?rest_route=/agenda-barrio/v1/actividades` o cámbialos en **Ajustes** |
| 401 aunque has iniciado sesión | Falta el sello | Usa `wp.apiFetch` o envía `X-WP-Nonce` |
| 403 `rest_cookie_invalid_nonce` | El sello ha caducado o su acción no es `wp_rest` | Recarga la página y revisa el nombre |
| Un mensaje de que la respuesta no es JSON válido | Hay un `echo` o un aviso de PHP antes de los datos | Devuelve con `return` y mira el registro de errores |
| La respuesta está vacía | Falta `return` en la función | Añádelo |
| Todo funciona, pero la cabecera `X-WP-DoingItWrong` se queja | Falta `permission_callback` | Escríbelo, aunque sea `__return_true` |
| Se guarda `lugar[]=x` o un dato de otra clase | Hay `sanitize_callback` sin `validate_callback` | Añade `rest_validate_request_arg` |

La cabecera `X-WP-DoingItWrong` solo aparece con `WP_DEBUG` activado. Se ve en las herramientas del navegador, pestaña **Red**.

## 10. Práctica guiada: Agenda del barrio 0.6.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-33.json) o sigue con tu plugin de la lección 32. Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio. Las direcciones se escriben en la barra de Playground.

**Paso 1. Lo que ya hay.** Abre `/wp-json/wp/v2/agenda_actividad?_pretty`. Busca el título y el enlace. Busca el día: no está.

**Paso 2. Tu primera ruta.** Crea `includes/api.php`:

```php
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function agenda_barrio_registrar_api() {
	register_rest_route(
		'agenda-barrio/v1',
		'/actividades',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'agenda_barrio_api_leer',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'agenda_barrio_registrar_api' );

function agenda_barrio_api_leer( $peticion ) {
	return rest_ensure_response( agenda_barrio_proximas( 3 ) );
}
```

Cárgalo en `agenda-barrio.php`, después de `ficha.php` y **fuera** de `if ( is_admin() )`. Abre `/wp-json/agenda-barrio/v1/actividades?_pretty`.

**Paso 3. Elige qué sale.** Copia de la sección 3 la función completa, con sus cinco campos. Añade al final la que limpia los textos:

```php
function agenda_barrio_texto_plano( $texto ) {
	return html_entity_decode( wp_strip_all_tags( $texto ), ENT_QUOTES, 'UTF-8' );
}
```

Aún falta describir los datos: hazlo en el paso siguiente antes de recargar.

**Paso 4. Los datos.** Añade `args` a la ruta, como en la sección 4. Prueba `?cantidad=2`, `?lugar=Aula 2`, `?cantidad=500` y `?cantidad=hola`.

**Paso 5. El día en la ruta de WordPress.** Añade `register_rest_field()` dentro de `agenda_barrio_registrar_api()`. Vuelve a la dirección del paso 1: ahora sí está.

**Paso 6. Cambiar el día, sin protección.** Añade a `actividades.php` la función que escribe el día completo:

```php
function agenda_barrio_dia_escrito( $fecha ) {
	return $fecha ? agenda_barrio_fecha_escrita( $fecha, 'j \d\e F \d\e Y' ) : __( 'Sin fecha', 'agenda-barrio' );
}
```

Registra la segunda ruta con `'permission_callback' => '__return_true'` y sin `validate_callback`. **Solo para practicar.** Añade su función:

```php
function agenda_barrio_api_poner_dia( $peticion ) {
	$id = (int) $peticion['id'];

	if ( '' === $peticion['fecha'] ) {
		delete_post_meta( $id, 'agenda_barrio_fecha' );
	} else {
		update_post_meta( $id, 'agenda_barrio_fecha', $peticion['fecha'] );
	}

	$fecha = get_post_meta( $id, 'agenda_barrio_fecha', true );

	return rest_ensure_response(
		array(
			'id'            => $id,
			'fecha'         => $fecha,
			'fecha_escrita' => agenda_barrio_dia_escrito( $fecha ),
		)
	);
}
```

**Paso 7. Las cinco peticiones.** En **Developer Tools › Terminal › PHP**, pega esto y pulsa **Run**:

```php
$copia = get_posts( array( 'post_type' => 'agenda_actividad', 'post_status' => 'draft' ) )[0]->ID;

function pedir( $usuario, $id, $fecha ) {
	wp_set_current_user( $usuario ? get_user_by( 'login', $usuario )->ID : 0 );
	$peticion = new WP_REST_Request( 'POST', '/agenda-barrio/v1/actividades/' . $id );
	$peticion->set_param( 'fecha', $fecha );
	$respuesta = rest_do_request( $peticion );
	echo $respuesta->get_status(), ' ', wp_json_encode( $respuesta->get_data(), JSON_UNESCAPED_UNICODE ), "\n";
}
pedir( '', $copia, '2027-02-24' );       // Sin sesión.
pedir( 'marisa', $copia, '2027-02-24' ); // No es suya.
pedir( 'admin', $copia, '2027-02-31' );  // Ese día no existe.
pedir( 'admin', 99999, '2027-02-24' );   // Esa actividad no existe.
pedir( 'admin', $copia, '2027-02-24' );  // Correcta.
```

Las cinco responden 200, y ninguna debería, salvo la última:

- Cualquiera, sin sesión, puede cambiar tu agenda.
- La fecha imposible **borra el día** sin avisar: la limpieza de la lección 30 la deja vacía.
- La cuarta guarda una fecha para una actividad que no existe.

**Paso 8. La protección.** Escribe `agenda_barrio_api_puede_editar()` y la comprobación de la fecha, y ponlas en la ruta:

```php
function agenda_barrio_api_validar_fecha( $fecha ) {
	if ( '' === $fecha || '' !== agenda_barrio_limpiar_fecha( $fecha ) ) {
		return true;
	}

	return new WP_Error( 'agenda_barrio_fecha', __( 'Escribe una fecha que exista, como 2027-01-27.', 'agenda-barrio' ) );
}
```

Repite el paso 7: 401, 403, 400, 404 y 200.

**Paso 9. El botón.** En [edicion.php](../../playground/codigo/leccion-33/agenda-barrio/includes/edicion.php), cambia lo que escribe la columna **Día** y añade `agenda_barrio_guion_dia()`. Crea la carpeta `assets/js` y, dentro, [dia.js](../../playground/codigo/leccion-33/agenda-barrio/assets/js/dia.js). Abre **Agenda**, pon un día a «Taller de escritura (copia)» y pulsa **Guardar**. Recarga la página: el día sigue ahí.

**Paso 10. La versión.** Cambia `0.5.0` por `0.6.0` en la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-33/agenda-barrio/readme.txt). Escribe también qué rutas hay: es lo que leerá quien programe la web del Ayuntamiento.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-33-solucion.json). Las fechas de las actividades se calculan el día que la abres.

> **Guarda tu trabajo.** En la lección 36 volverás a este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 11. Ejercicio

1. **Los lugares.** Crea la ruta `/lugares`, que devuelva el nombre de cada lugar y cuántas actividades tiene. ¿Tiene que ser pública?
2. **Una sola actividad.** Añade un `GET` a `/actividades/(?P<id>\d+)`. Si es un borrador, responde 404. ¿Por qué no 403?
3. **El índice.** Abre `/wp-json/agenda-barrio/v1?_pretty` y busca `cantidad`. Cambia el máximo a 10 y recarga. ¿Quién ha escrito esa documentación?
4. **Una cabecera.** Envía el número de actividades en la cabecera `X-Agenda-Total`. Pista: `rest_ensure_response()` devuelve un objeto que tiene el método `header()`.
5. **La web del Ayuntamiento.** En una página, añade un bloque **HTML personalizado** que lea la agenda y la muestre como lista. Usa `textContent`. En la terminal PHP, `echo rest_url( 'agenda-barrio/v1/actividades' );` te da la dirección completa:

   ```html
   <ul id="agenda-api"></ul>
   <script>
   fetch( 'AQUÍ LA DIRECCIÓN' )
   	.then( function ( respuesta ) { return respuesta.json(); } )
   	.then( function ( actividades ) {
   		actividades.forEach( function ( actividad ) {
   			// Crea un <li>, escribe el día y el título y añádelo a la lista.
   		} );
   	} );
   </script>
   ```

## 12. Resumen

- La API REST da **datos** en JSON. Sus direcciones empiezan por `/wp-json/`.
- Tus contenidos ya tienen ruta. Con `register_rest_field()` les añades un campo.
- Una ruta propia necesita espacio de nombres, ruta, método, `callback` y **`permission_callback`**.
- Describe los datos en `args` y WordPress los comprueba por ti.
- **Devuelve**, no escribas con `echo`. Elige qué campos salen.
- El orden es ruta, datos, permiso y tu función: 404, 400, 401 o 403, y 200.
- Desde el escritorio, `wp.apiFetch` pone el sello. Desde fuera, contraseña de aplicación y `https`.
- En JavaScript, `textContent`; nunca `innerHTML` con datos.

En la lección 34 crearás tu primer bloque con `@wordpress/create-block`. El editor ya habla con la API; ahora le darás una pieza tuya.

## 13. Autoevaluación

1. ¿Qué diferencia hay entre una ruta y un endpoint?
2. ¿Por qué se escribe `'permission_callback' => '__return_true'` en una ruta pública?
3. Tu función termina con `echo wp_json_encode( $datos );`. ¿Qué cambias?
4. Pides `cantidad=500` y recibes un 400. ¿Se ha ejecutado tu función?
5. ¿Qué diferencia hay entre 401 y 403?
6. Has iniciado sesión y llamas a la ruta con `fetch()`, sin más. ¿Por qué responde 401?
7. ¿Por qué `api.php` no se carga dentro de `is_admin()`?
8. El título llega con `<b>` dentro. ¿Quién tiene que evitar que cambie la página?

<details>
<summary>Ver las respuestas</summary>

1. La ruta es la dirección. El endpoint es la ruta con un método concreto, como `GET`.
2. Porque es obligatorio decir quién puede. Así se ve que es pública a propósito y no por descuido.
3. `return $datos;` o `return rest_ensure_response( $datos );`. WordPress ya lo convierte en JSON.
4. No. WordPress ha comprobado `args` antes y ha respondido él.
5. Con 401 no se sabe quién hace la petición; con 403 se sabe, pero no tiene permiso.
6. Falta el sello `wp_rest`. Sin él, WordPress la trata como si no hubiera sesión.
7. Porque una petición a la API no es una página del escritorio, y la ruta no llegaría a existir.
8. Quien lo muestra, con `textContent`. Nuestra API además quita las etiquetas, pero no todas lo hacen.

</details>

---

Fuentes: [Manual de la API REST](https://developer.wordpress.org/rest-api/) · [Añadir endpoints propios](https://developer.wordpress.org/rest-api/extending-the-rest-api/adding-custom-endpoints/) · [Autenticación](https://developer.wordpress.org/rest-api/using-the-rest-api/authentication/) · [Cambiar las respuestas](https://developer.wordpress.org/rest-api/extending-the-rest-api/modifying-responses/) · [register_rest_route()](https://developer.wordpress.org/reference/functions/register_rest_route/) · [@wordpress/api-fetch](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-api-fetch/) · [Cambios de la API en WordPress 7.2](https://make.wordpress.org/core/2026/11/17/rest-api-changes-in-wordpress-7-2/)
