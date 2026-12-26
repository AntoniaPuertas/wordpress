# Lección 32: Seguridad: sanitizar, escapar, nonces y capacidades

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» y Plugin Check 2.2.0 (capturas tomadas el 26 de diciembre de 2026 en Playground)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-32.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-32-solucion.json) · [código del plugin](../../playground/codigo/leccion-32/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

El club de lectura se repite cada mes. La Biblioteca quiere un enlace **Duplicar** para no escribirlo todo otra vez. Es una función pequeña, pero crea contenido con un solo clic: hay que protegerla bien. Al acabar sabrás:

- **Limpiar** lo que entra con la función adecuada para cada dato.
- **Escapar** lo que sale según el sitio donde se escribe.
- Poner y comprobar un **sello** (*nonce*) en un enlace y en un formulario.
- Comprobar el **permiso** de quien hace la petición.
- Preparar una consulta a la base de datos con `$wpdb->prepare()`.
- Revisar tu plugin con **Plugin Check** y saber qué no detecta.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.4.0 (lección 31), los roles (lección 4) y la terminal de Playground (lección 21).

## 1. Cuatro protecciones, cuatro huecos

![Cada protección tapa un hueco](img/02-protecciones.png)

Las has usado desde la lección 28 sin detenerte en ellas. La idea de fondo es una sola: **no te fíes de lo que llega de fuera**. Y «fuera» es casi todo: un formulario, la dirección de la página, otro plugin e incluso tu propia base de datos.

## 2. Limpiar al entrar

Limpiar (*sanitizar*) es quitar de un dato lo que no debería tener. Cada clase de dato tiene su función:

| El dato | La función | Qué hace |
|---|---|---|
| Un número de contenido | `absint()` | Lo deja en un entero sin signo |
| Una línea de texto | `sanitize_text_field()` | Quita etiquetas, saltos de línea y espacios sobrantes |
| Un texto con varias líneas | `sanitize_textarea_field()` | Igual, pero respeta los saltos de línea |
| Una clave interna | `sanitize_key()` | Solo minúsculas, números, guiones y guiones bajos |
| Un correo | `sanitize_email()` | Quita lo que no puede ir en un correo |
| Una dirección web que se guarda | `sanitize_url()` | Quita lo que no puede ir en una dirección |
| Una opción de una lista | `in_array( $valor, $lista, true )` | No limpia: acepta o rechaza |

La última fila es **validar**: comprobar si el dato es correcto. Cuando sabes qué valores son posibles, valida. Es más seguro que limpiar.

Antes de limpiar un texto de `$_POST` o `$_GET` va siempre `wp_unslash()`:

```php
sanitize_text_field( wp_unslash( $_POST['agenda_barrio_fecha'] ) );
```

WordPress añade barras invertidas a esos datos. Sin `wp_unslash()`, `L'hora del conte` puede guardarse como `L\'hora del conte`.

## 3. Escapar al salir

Escapar es preparar un dato para el lugar donde se escribe. No cambia lo guardado: cambia cómo se muestra.

| Dónde lo escribes | La función |
|---|---|
| Entre etiquetas: `<p>…</p>` | `esc_html()` |
| Dentro de un atributo: `value="…"` | `esc_attr()` |
| En `href` o `src` | `esc_url()` |
| Un texto que puede llevar formato | `wp_kses_post()` |
| Un texto traducible | `esc_html__()`, `esc_html_e()`, `esc_attr__()` |

**Se escapa lo más tarde posible**, en la misma línea que escribe. Así se ve de un vistazo que está hecho.

Este es el mismo texto después de pasar por varias funciones:

![El laboratorio en la terminal](img/06-laboratorio.png)

Fíjate en tres resultados:

- `sanitize_text_field()` **quita** las etiquetas; `esc_html()` las **conserva** como texto visible.
- `wp_kses_post()` deja `<b>`, porque es una etiqueta permitida en una entrada.
- `esc_url()` devuelve una cadena vacía: esa clase de dirección no está permitida.

> **¿Si he limpiado, tengo que escapar?** Sí. El dato pudo guardarse antes de que existiera tu limpieza, o pudo cambiarlo otro plugin.

## 4. El sello

Piensa en el enlace que queremos: una dirección que, al abrirla, crea una copia. Si alguien pone esa dirección en otra página y tú entras en ella con la sesión abierta, **tu navegador la pide por ti**. WordPress te reconoce y obedece. Ese engaño se llama **CSRF**, o petición falsificada.

El remedio es añadir a la dirección un código que otra página no puede adivinar. WordPress lo llama ***nonce***; aquí lo llamamos **sello**.

| Dónde | Para ponerlo | Para comprobarlo |
|---|---|---|
| Un enlace | `wp_nonce_url()` | `check_admin_referer()` |
| Un formulario | `wp_nonce_field()` | `check_admin_referer()` o `wp_verify_nonce()` |
| Una petición de JavaScript | `wp_create_nonce()` | `check_ajax_referer()` |

`check_admin_referer()` detiene la página si el sello no vale. `wp_verify_nonce()` solo responde, y tú decides qué hacer.

Así se pone en nuestro enlace:

```php
$direccion = wp_nonce_url( $direccion, 'agenda_barrio_duplicar_' . $actividad->ID, 'agenda_barrio_sello' );
```

1. La dirección.
2. **La acción**: qué se va a hacer y con qué. Con el número al final, el sello de una actividad no sirve para otra.
3. El nombre del dato en la dirección.

Tres cosas que conviene saber:

- **Caduca** entre 12 y 24 horas después.
- **No es de un solo uso**, aunque *nonce* venga de *number used once*.
- **No es un permiso.** Dice de dónde viene la petición, no si esa persona puede hacerla.

![El enlace ha caducado](img/05-caducado.png)

Este es el mensaje cuando el sello falta, ha caducado o es de otra cosa. Habla de caducidad en los tres casos.

## 5. El permiso

```php
function agenda_barrio_puede_duplicar( $id ) {
	$tipo = get_post_type_object( 'agenda_actividad' );

	// Dos permisos: editar esta actividad en concreto y crear actividades nuevas.
	return current_user_can( 'edit_post', $id ) && current_user_can( $tipo->cap->create_posts );
}
```

Pregunta por la **capacidad**, nunca por el rol: un sitio puede tener roles que no conoces. Y, cuando la acción es sobre un contenido, pasa su número.

En la Biblioteca, Marisa tiene el rol Autor:

![Los permisos de Marisa](img/07-permisos.png)

`edit_posts` y `edit_post` se distinguen solo en una letra, pero preguntan cosas distintas:

| La pregunta | Marisa |
|---|---|
| `edit_posts`: ¿puede escribir actividades? | Sí |
| `edit_post` con un número: ¿puede editar **esta**? | No, no es suya |
| `manage_options`: ¿puede cambiar los ajustes? | No |

> **Esconder no es proteger.** Marisa no verá «Duplicar» en las actividades ajenas, pero podría escribir la dirección a mano. La comprobación que cuenta es la que se hace **al recibir la petición**.

## 6. Todo junto: Duplicar

![Cuatro preguntas antes de hacer nada](img/01-preguntas.png)

```php
function agenda_barrio_duplicar() {
	// 1. Limpiar: de la dirección solo interesa un número.
	$id = isset( $_GET['actividad'] ) ? absint( $_GET['actividad'] ) : 0;

	// 2. El sello: ¿la petición ha salido de nuestro enlace? Si no, WordPress se para aquí.
	check_admin_referer( 'agenda_barrio_duplicar_' . $id, 'agenda_barrio_sello' );

	// 3. El dato: ¿existe y es una actividad?
	$original = get_post( $id );
	if ( ! $original || 'agenda_actividad' !== $original->post_type ) {
		wp_die( /* …«Esa actividad no existe.»… */ );
	}

	// 4. El permiso: ¿esta persona puede?
	if ( ! agenda_barrio_puede_duplicar( $id ) ) {
		wp_die( /* …«No tienes permiso para duplicar esta actividad.»… */ );
	}

	// …se crea la copia…

	wp_safe_redirect( add_query_arg( 'agenda_barrio_copia', $copia, admin_url( 'edit.php?post_type=agenda_actividad' ) ) );
	exit;
}
add_action( 'admin_post_agenda_barrio_duplicar', 'agenda_barrio_duplicar' );
```

- **`admin-post.php`** es el archivo de WordPress que recibe acciones propias. Busca el hook `admin_post_` seguido del nombre de la acción.
- **`wp_safe_redirect()`** solo lleva a direcciones de tu propio sitio. Al volver a la lista, recargar la página no crea otra copia.
- **`exit`** va siempre detrás: redirigir no detiene el código.
- **La copia es un borrador sin día.** Así nadie publica por error la fecha antigua.

![El aviso de la copia](img/04-aviso.png)

1. El aviso. El título pasa por `esc_html()` y el enlace, por `esc_url()`.
2. La copia: borrador, sin fecha y con su lugar.

### Cuándo no hace falta sello

El aviso lee de la dirección el número de la copia. No lleva sello, porque **no cambia nada**: solo enseña un mensaje. Sí comprueba el permiso, porque muestra el título de un borrador.

| La petición | Limpiar | Sello | Permiso |
|---|---|---|---|
| Cambia algo | Sí | Sí | Sí |
| Solo enseña algo público | Sí | No | No |
| Solo enseña algo privado | Sí | No | Sí |

## 7. La base de datos

`WP_Query`, `get_posts()` y `update_post_meta()` ya protegen sus consultas. Si algún día escribes una tuya, no pegues nunca un dato dentro del texto. Usa `$wpdb->prepare()`:

```php
global $wpdb;
$wpdb->get_var(
	$wpdb->prepare( "SELECT ID FROM {$wpdb->posts} WHERE post_title = %s AND ID > %d", "L'hora del conte", '7 gatos' )
);
```

`%s` es un texto; `%d`, un entero. En la captura de los permisos de Marisa, la última línea enseña el resultado: el apóstrofo queda protegido y «7 gatos» se convierte en 7. **Las comillas de `%s` las pone WordPress**; no las escribas tú.

## 8. Plugin Check, el revisor

[Plugin Check](https://wordpress.org/plugins/plugin-check/) es la herramienta oficial que revisa plugins. Está en **Herramientas › Plugin Check**. Aquí hemos quitado un `esc_url()` y la línea del sello, a propósito:

![Plugin Check encuentra un error](img/08-plugin-check.png)

1. Elige el plugin y pulsa **Check it!**
2. Marca **Security**.
3. El resultado: un error.
4. Qué ha fallado. `OutputNotEscaped` significa «salida sin escapar». El número de línea depende de tu archivo.

> **¿Te sale en español?** Es la misma pantalla. Se llama **Herramientas › Comprobar plugins** y cambian estos nombres: **Check it!** es **¡Pruébalo!**, **Security** es **Seguridad** y **Plugin Repo** es **Repositorio de plugins**. Los códigos, como `OutputNotEscaped`, no se traducen.

**Encontró el escapado, pero no el sello.** Con la categoría **Plugin Repo** marcada sí avisa: `NonceVerification.Recommended`. Y aun así se le escapan cosas: no sabe si has elegido la capacidad correcta. Es una ayuda, no un certificado.

A veces avisa de algo que está bien, como el número que lee nuestro aviso. En ese caso se explica por qué en un comentario y se desactiva la regla **solo en esa línea**:

```php
// Aquí no hace falta sello: solo se lee un número para enseñar un mensaje. No se cambia nada.
$id = isset( $_GET['agenda_barrio_copia'] ) ? absint( $_GET['agenda_barrio_copia'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
```

> Con **Plugin Repo** verás también errores que no son de seguridad: el directorio de WordPress.org no admite la cabecera `Update URI` y pide el `readme.txt` en inglés. Lo dejamos para la lección 36.

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| «El enlace que has seguido ha caducado» siempre | La acción o el nombre del sello no coinciden | Compara `wp_nonce_url()` y `check_admin_referer()` |
| Una página en blanco al pulsar el enlace, y nada se copia | El hook no se llama `admin_post_` más el nombre de la acción | Compara los dos nombres |
| Una página en blanco, pero la copia se crea | Falta `wp_safe_redirect()` | Vuelve a la lista al terminar |
| Se lee `<a href=…` en la pantalla | Has escapado la etiqueta entera | Escapa solo los datos |
| Aparecen barras: `L\'hora` | Falta `wp_unslash()` | Ponlo antes de limpiar |
| Desaparecen las barras del texto copiado | `wp_insert_post()` quita una capa | Pásale los datos con `wp_slash()` |
| `wp plugin check` acaba con un error de `fclose()` en la terminal de Playground | El comando no funciona allí con la versión 2.2.0 | Usa la pantalla del escritorio |

## 10. Práctica guiada: Agenda del barrio 0.5.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-32.json) o sigue con tu plugin de la lección 31. Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. El laboratorio.** En **Developer Tools › Terminal › PHP**, prueba el mismo texto con seis funciones. Antes de pulsar **Run**, apunta qué esperas:

```php
$texto = ' <b>Club</b> de "cine" & té ';

echo 'sanitize_text_field: ', sanitize_text_field( $texto ), "\n";
echo 'sanitize_key:        ', sanitize_key( $texto ), "\n";
echo 'absint:              ', absint( '-7 gatos' ), "\n";
echo 'esc_html:            ', esc_html( $texto ), "\n";
echo 'wp_kses_post:        ', wp_kses_post( $texto ), "\n";
echo 'esc_url:             ', esc_url( 'javascript:hola' ), "\n";
```

**Paso 2. Duplicar, sin protección.** Crea `includes/duplicar.php` con esta primera versión. **Solo para practicar**: le faltan el sello y el permiso.

```php
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function agenda_barrio_enlace_duplicar( $acciones, $actividad ) {
	if ( 'agenda_actividad' !== $actividad->post_type ) {
		return $acciones;
	}
	$direccion = admin_url( 'admin-post.php?action=agenda_barrio_duplicar&actividad=' . $actividad->ID );

	$acciones['agenda_barrio_duplicar'] = '<a href="' . esc_url( $direccion ) . '">Duplicar</a>';
	return $acciones;
}
add_filter( 'post_row_actions', 'agenda_barrio_enlace_duplicar', 10, 2 );

function agenda_barrio_duplicar() {
	$id       = isset( $_GET['actividad'] ) ? absint( $_GET['actividad'] ) : 0;
	$original = get_post( $id );
	if ( ! $original || 'agenda_actividad' !== $original->post_type ) {
		wp_die( 'Esa actividad no existe.' );
	}

	wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'agenda_actividad',
				'post_status'  => 'draft',
				'post_title'   => $original->post_title . ' (copia)',
				'post_content' => $original->post_content,
			)
		)
	);

	wp_safe_redirect( admin_url( 'edit.php?post_type=agenda_actividad' ) );
	exit;
}
add_action( 'admin_post_agenda_barrio_duplicar', 'agenda_barrio_duplicar' );
```

Cárgalo en `agenda-barrio.php`, dentro de `if ( is_admin() )`, después de `edicion.php`. En **Agenda**, pasa el ratón por una actividad y pulsa **Duplicar**.

![El enlace Duplicar](img/03-duplicar.png)

**Paso 3. El problema.** Copia la dirección del enlace desde `/wp-admin/`, pégala en la barra de Playground y pulsa Intro. Se crea otra copia y nadie ha pulsado el enlace. Cualquier página que consiga que tu navegador abra esa dirección hará lo mismo.

**Paso 4. El sello.** Añade `wp_nonce_url()` al enlace y `check_admin_referer()` a la función, justo después de `absint()`. Recarga la lista: el enlace sigue funcionando. Pega otra vez la dirección del paso 3: «El enlace que has seguido ha caducado».

**Paso 5. El permiso.** Escribe `agenda_barrio_puede_duplicar()`. Úsala dos veces: en el enlace, para no enseñarlo, y en la función, para proteger. Compruébalo en la terminal PHP como si fueras Marisa:

```php
require_once AGENDA_BARRIO_DIR . 'includes/duplicar.php'; // Aquí no se carga sola: no estamos en el escritorio.
wp_set_current_user( get_user_by( 'login', 'marisa' )->ID );

$ajena = get_posts( array( 'post_type' => 'agenda_actividad' ) )[0];
var_dump( agenda_barrio_puede_duplicar( $ajena->ID ) );
```

Tiene que responder `bool(false)`.

**Paso 6. La copia completa.** Añade el lugar y la imagen destacada, y comprueba si `wp_insert_post()` ha fallado. Compara con [duplicar.php](../../playground/codigo/leccion-32/agenda-barrio/includes/duplicar.php).

**Paso 7. El aviso.** Añade el número de la copia a la dirección de vuelta y escribe `agenda_barrio_aviso_copia()`, primero **sin** `esc_html()`. Crea en la terminal PHP una actividad con etiquetas en el título:

```php
wp_insert_post( array( 'post_type' => 'agenda_actividad', 'post_status' => 'draft', 'post_title' => 'Club de <b>cine</b>' ) );
```

Duplícala: el aviso sale con una palabra en negrita. Un título ha cambiado tu página. Pon `esc_html()` y repite: ahora se leen las etiquetas.

**Paso 8. Plugin Check.** En **Plugins › Añadir plugin**, busca «Plugin Check», instálalo y actívalo. Revisa la agenda con **Security**. Después quita un `esc_url()`, revisa otra vez y vuelve a ponerlo.

**Paso 9. Audita lo que ya tenías.** Abre [edicion.php](../../playground/codigo/leccion-32/agenda-barrio/includes/edicion.php) y busca en `agenda_barrio_guardar_fecha()` el sello, el permiso y la limpieza. Escribe encima de cada uno un comentario con su nombre. ¿Por qué se usa allí `wp_verify_nonce()` y no `check_admin_referer()`? Porque las actividades también se guardan desde otros sitios, sin nuestro campo: hay que salir sin detener la página.

**Paso 10. La versión.** Cambia `0.4.0` por `0.5.0` en la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-32/agenda-barrio/readme.txt), y anota la novedad.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-32-solucion.json). Las fechas de las actividades se calculan el día que la abres. Verás también más menús y avisos, los de los otros plugins del sitio.

> **Guarda tu trabajo.** En la lección 33 seguirás con este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 11. Ejercicio

1. **Quitar el día.** Añade el enlace «Quitar el día» a las actividades que tengan fecha. Usa su propia acción, su propio sello y su permiso.
2. **Un sello para todo.** Cambia la acción del sello por `agenda_barrio_duplicar`, sin el número. Prueba el sello de una actividad con el número de otra. ¿Qué has perdido? Déjalo como estaba.
3. **Que Marisa pueda.** La Biblioteca quiere que las personas autoras dupliquen también actividades ajenas. ¿Qué cambias en `agenda_barrio_puede_duplicar()`? ¿Qué podrían copiar entonces que hoy no ven?
4. **Audita la pantalla de ajustes.** En la lección 31 no escribiste ningún sello. ¿Quién lo pone, quién lo comprueba, quién mira el permiso y quién limpia?
5. **Una consulta propia.** Cuenta en la terminal cuántas actividades llevan «club» en el título. Usa `$wpdb->prepare()` y `$wpdb->esc_like()`.

## 12. Resumen

- **Limpia al entrar, escapa al salir.** Una cosa no sustituye a la otra.
- Cada dato, su limpieza. Si conoces los valores posibles, **valida**.
- Escapa tarde y según el lugar: texto, atributo o dirección.
- El **sello** dice de dónde viene la petición; el **permiso**, si esa persona puede. Hacen falta los dos.
- Pregunta por la **capacidad**, no por el rol, y pasa el número del contenido.
- Esconder un enlace no protege.
- Después de cambiar algo: `wp_safe_redirect()` y `exit`.
- Plugin Check ayuda, pero **no lo ve todo**.

En la lección 33 abriremos la agenda a otras aplicaciones con la API REST. Allí el permiso tendrá su propio sitio: `permission_callback`.

## 13. Autoevaluación

1. ¿En qué se diferencian limpiar y escapar?
2. ¿Qué función usas para escribir un título dentro de `aria-label="…"`?
3. Una petición trae un sello válido. ¿Puedes saltarte `current_user_can()`?
4. ¿Por qué la acción del sello termina con el número de la actividad?
5. ¿Qué diferencia hay entre `edit_posts` y `edit_post`?
6. Has escondido el enlace a quien no tiene permiso. ¿Qué falta?
7. El aviso de la copia no lleva sello. ¿Es un descuido?
8. Plugin Check no encuentra errores. ¿Tu plugin es seguro?

<details>
<summary>Ver las respuestas</summary>

1. Limpiar prepara el dato para guardarlo o usarlo; escapar lo prepara para mostrarlo en un lugar concreto.
2. `esc_attr()`, porque es un atributo.
3. No. El sello dice de dónde viene la petición, no si esa persona puede hacerla.
4. Para que el sello de una actividad no sirva para otra.
5. `edit_posts` pregunta si puede escribir contenidos en general; `edit_post`, con un número, si puede editar ese.
6. Comprobar el permiso al recibir la petición: la dirección se puede escribir a mano.
7. No. Solo enseña un mensaje y no cambia nada. Sí comprueba el permiso, porque muestra el título de un borrador.
8. No necesariamente. Encuentra muchos descuidos, pero no sabe, por ejemplo, si has elegido la capacidad correcta.

</details>

---

Fuentes: [Seguridad (Common APIs Handbook)](https://developer.wordpress.org/apis/security/) · [Sanitizar](https://developer.wordpress.org/apis/security/sanitizing/) · [Escapar](https://developer.wordpress.org/apis/security/escaping/) · [Nonces](https://developer.wordpress.org/apis/security/nonces/) · [Roles y capacidades](https://developer.wordpress.org/apis/security/user-roles-and-capabilities/) · [check_admin_referer()](https://developer.wordpress.org/reference/functions/check_admin_referer/) · [wpdb::prepare()](https://developer.wordpress.org/reference/classes/wpdb/prepare/) · [Plugin Check](https://wordpress.org/plugins/plugin-check/)
