# Lección 29: Shortcodes y hooks

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 18 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-29.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-29-solucion.json) · [código de los dos plugins](../../playground/codigo/leccion-29/) · [índice del curso](../../README.md)

## Objetivos

Hasta ahora, Agenda del barrio solo se ve en el escritorio. Hoy sale a la web pública y, además, se abre a otros plugins. Al acabar sabrás:

- Crear un **shortcode** con **atributos** y valores por defecto.
- Explicar por qué un shortcode **devuelve** y no imprime.
- Cargar el CSS **solo en las páginas que lo necesitan**.
- Poner en tu plugin **hooks propios**: un filtro y dos acciones.
- **Ampliar un plugin desde otro**, sin tocar su código.
- Declarar que un plugin **necesita** a otro.

Duración: 100 minutos. Necesitas: Agenda del barrio 0.1.0 (lección 28), el shortcode `[horario]` de la lección 17 y los hooks de la lección 19.

## 1. Qué es un shortcode

Un shortcode es una **palabra entre corchetes** que WordPress cambia por el resultado de una función. En la lección 17 hiciste uno sencillo, `[horario]`. El de hoy admite opciones:

```text
[agenda_barrio cantidad="2" lugar="Sala de estudio" titulo="Club de lectura"]
```

![El viaje de un shortcode](img/01-viaje.png)

En la página solo se guardan los corchetes. Si mañana cambia una actividad, cambia en todas las páginas que usan el shortcode, sin editarlas.

> **¿Shortcode o bloque?** Para quien escribe la página, un bloque es más cómodo: se ve en el editor y sus opciones tienen botones. Un shortcode es más corto de programar y funciona también con el editor clásico y con muchos maquetadores. Agenda del barrio tendrá los dos: el bloque llega en la lección 34.

## 2. Primero, ordenar la casa

La caja del escritorio y el shortcode enseñan **la misma lista**. Si copias el código, tendrás que corregir cada fallo dos veces. Mejor una función que los dos usan, en `includes/lista.php`:

```php
function agenda_barrio_lista( $actividades ) {
	if ( ! $actividades ) {
		return '<p>' . esc_html__( 'No hay actividades previstas.', 'agenda-barrio' ) . '</p>';
	}

	$html = '<ul class="agenda-barrio">';
	foreach ( $actividades as $actividad ) {
		$fecha = wp_date( 'j \d\e F', strtotime( $actividad['fecha'] . ' 12:00' ) );
		$html .= sprintf(
			'<li><strong>%1$s</strong> %2$s <span>%3$s</span></li>',
			esc_html( $fecha ),
			esc_html( $actividad['titulo'] ),
			esc_html( $actividad['lugar'] )
		);
	}

	return $html . '</ul>';
}
```

El plugin queda repartido así:

| Archivo | Su tarea |
|---|---|
| `actividades.php` | **Qué** actividades hay |
| `lista.php` | **Cómo** se escriben en HTML |
| `escritorio.php` | Enseñarlas en el escritorio |
| `shortcode.php` | Enseñarlas en la web |

La caja del escritorio se reduce a una línea: `echo agenda_barrio_lista( $actividades );`.

## 3. El shortcode, paso a paso

Todo está en `includes/shortcode.php`. Se carga **fuera** de `if ( is_admin() )`, porque ahora trabajamos para la web pública.

**Registrarlo.** El primer dato es la palabra; el segundo, la función:

```php
function agenda_barrio_registrar_shortcode() {
	add_shortcode( 'agenda_barrio', 'agenda_barrio_shortcode' );
}
add_action( 'init', 'agenda_barrio_registrar_shortcode' );
```

La palabra lleva el prefijo del plugin. Si dos plugins registran `[agenda]`, gana el último y el otro deja de funcionar, sin ningún aviso.

**Los atributos.** Llegan a la función en una lista. `shortcode_atts()` la completa con tus valores por defecto:

```php
$atributos = shortcode_atts(
	array(
		'cantidad' => $ajustes['cantidad'],
		'lugar'    => '',
		'titulo'   => '',
	),
	$atributos,
	'agenda_barrio'
);
```

| Se escribe | La función recibe |
|---|---|
| `[agenda_barrio]` | Todos los valores por defecto |
| `[agenda_barrio cantidad="2"]` | `cantidad` es `'2'`; el resto, por defecto |
| `[agenda_barrio color="rojo"]` | `color` se descarta: no está en tu lista |

La cantidad por defecto sale de los ajustes que creaste en la lección 28. En la lección 31 se podrán cambiar desde una pantalla.

**Limpiar y escapar.** Cualquiera que pueda escribir una entrada puede poner lo que quiera en un atributo. Dos reglas:

- **Al recibir:** convierte cada valor en lo que esperas. Los atributos son siempre texto, incluso los números. `absint()` da un número entero sin signo.
- **Al escribir:** escapa. `esc_html( $atributos['titulo'] )` convierte una etiqueta HTML en texto normal.

**En la página.** Añade un bloque **Shortcode** y escribe los corchetes:

![El bloque Shortcode en el editor](img/03-bloque.png)

1. Sin atributos.
2. Con los tres. En el editor se ve el texto, no el resultado.

![La página Agenda](img/04-agenda.png)

1. El primer shortcode: tres actividades, la cantidad de los ajustes.
2. El segundo: dos actividades, de un solo lugar y con título.
3. El azul viene del tema Barrio (apartado 5).

## 4. Devolver, no imprimir

Es el error más común. Cambia `return` por `echo` en la última línea y mira la página:

![El shortcode con echo](img/05-echo.png)

1. La lista aparece arriba del todo, por encima de la cabecera.
2. En su sitio no hay nada.

¿Por qué? WordPress prepara primero el contenido y lo coloca después. `return` entrega el texto a WordPress, que lo pone donde estaban los corchetes. `echo` lo envía al navegador en ese mismo momento, antes de que empiece la página.

A veces necesitas usar funciones que imprimen. La solución es un **cubo** que recoge lo que cae:

```php
ob_start();              // Pon el cubo.
echo '<h2>Agenda</h2>';  // Cae en el cubo, no en la página.
return ob_get_clean();   // Entrega lo recogido y retira el cubo.
```

Agenda del barrio lo usa porque dentro de la lista hay acciones de otros plugins, y las acciones imprimen (apartado 6).

## 5. El CSS, solo donde hace falta

La mayoría de las páginas no tendrán agenda. Cargar su CSS en todas las haría un poco más lentas. Se hace en dos tiempos:

```php
// En init: le dice a WordPress dónde está. No carga nada.
wp_register_style( 'agenda-barrio', AGENDA_BARRIO_URL . 'assets/css/agenda.css', array(), AGENDA_BARRIO_VERSION );

// Dentro del shortcode: ahora sí, cárgalo.
wp_enqueue_style( 'agenda-barrio' );
```

Si nadie usa el shortcode en esa página, la segunda línea no se ejecuta y el CSS no viaja.

Un plugin no sabe qué tema tendrá la web. Por eso el color se pide así:

```css
color: var(--wp--preset--color--azul, #3858e9);
```

«Usa el azul del tema; si no existe, usa este.» Con Barrio, la lista se adapta a sus colores. Con otro tema, sigue viéndose bien.

## 6. Hooks propios: los enchufes de tu plugin

La Biblioteca quiere anunciar un mercadillo y poner una nota debajo de la lista. Podría abrir tu plugin y cambiarlo, pero la siguiente actualización borraría el cambio. Es el mismo problema que resolvió el tema hijo.

La solución es que tu plugin ofrezca **enchufes**. Hasta ahora usabas los de WordPress; hoy los pones tú:

![Los hooks de Agenda del barrio](img/02-enchufes.png)

| | Filtro | Acción |
|---|---|---|
| Se crea con | `apply_filters()` | `do_action()` |
| Pregunta | «¿Alguien cambia este dato?» | «He llegado aquí. ¿Alguien hace algo?» |
| Quien se conecta | **Devuelve** el dato | **Imprime** o trabaja; no devuelve nada |

**El filtro**, en `actividades.php`:

```php
/**
 * Permite añadir, quitar o cambiar actividades.
 *
 * @since 0.2.0
 *
 * @param array $actividades Cada una con 'fecha' (AAAA-MM-DD), 'titulo' y 'lugar'.
 */
$actividades = apply_filters( 'agenda_barrio_actividades', $actividades );
$actividades = (array) $actividades;
```

Fíjate en el lugar: está **antes** de ordenar por fecha y de recortar. Así, quien añade una actividad no tiene que buscarle su sitio.

La última línea es un seguro. Si otro plugin se olvida del `return`, en vez de la lista llega `null`, y ordenar `null` es un error fatal. Con `(array)` la agenda queda vacía, pero la web sigue en pie.

**Las acciones**, en `shortcode.php`:

```php
do_action( 'agenda_barrio_antes_de_la_lista', $actividades );
echo agenda_barrio_lista( $actividades );
do_action( 'agenda_barrio_despues_de_la_lista', $actividades );
```

Si nadie se conecta, no pasa nada: el filtro devuelve la lista igual que entró y las acciones no escriben nada.

> **Un hook es una promesa.** Otros plugins dependerán de su nombre y de sus datos. Elige un nombre claro con tu prefijo, explícalo en un comentario y en `readme.txt`, y no lo cambies después. Pon pocos, donde veas una necesidad real.

## 7. Ampliar un plugin desde otro

El código propio de la Biblioteca va en **Biblioteca – Avisos**, el plugin que creaste en la lección 21:

```php
function biblioteca_avisos_mercadillo( $actividades ) {
	$actividades[] = array(
		'fecha'  => '2027-01-09',
		'titulo' => 'Mercadillo solidario de libros',
		'lugar'  => 'Patio',
	);

	return $actividades; // Un filtro siempre devuelve.
}
add_filter( 'agenda_barrio_actividades', 'biblioteca_avisos_mercadillo' );

function biblioteca_avisos_gratis() {
	echo '<p>' . esc_html__( 'Todas las actividades son gratuitas. Solo necesitas el carné de socio.', 'biblioteca-avisos' ) . '</p>';
}
add_action( 'agenda_barrio_despues_de_la_lista', 'biblioteca_avisos_gratis' );
```

![La agenda ampliada por otro plugin](img/07-hooks.png)

1. El mercadillo, en su sitio por fecha. Como la cantidad es 3, el taller del día 21 ya no cabe.
2. La nota, debajo de la primera lista.
3. Y también debajo de la segunda: la acción se ejecuta **cada vez** que se usa el shortcode.

El mercadillo aparece además en la caja del escritorio, porque usa los mismos datos. La nota no: las acciones están en el shortcode.

### Si el otro plugin no está

Conectarse a un hook que no existe **no da error**: tu función espera y nadie la llama. En cambio, llamar directamente a `agenda_barrio_proximas()` con la agenda desactivada detiene la web con un error fatal. Es otra razón para usar hooks.

Aun así, Biblioteca – Avisos no sirve de nada sin la agenda. Dilo en su cabecera:

```php
 * Requires Plugins:  agenda-barrio
```

![Un plugin que necesita a otro](img/08-requiere.png)

1. La agenda ya no se puede desactivar por descuido.
2. WordPress explica por qué.
3. El plugin dice qué necesita.

## 8. Cuando algo falla

![Los shortcodes con el plugin desactivado](img/06-desactivado.png)

1. Con el plugin desactivado, los visitantes ven los corchetes.
2. Los atributos también, con las comillas cambiadas.

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| Se ven los corchetes | El plugin está desactivado o la palabra está mal escrita | Actívalo. Revisa la palabra: `[Agenda_barrio]`, con mayúscula, no funciona |
| La lista sale arriba del todo | La función usa `echo` | Usa `return` |
| No sale nada | La función no llega a ningún `return` | Comprueba la última línea |
| «No hay actividades previstas» | `lugar` no coincide letra por letra, o `cantidad` no es un número | `aula 2` no es `Aula 2`. Revisa también las comillas: si copias de un documento, pueden ser tipográficas |
| La lista se queda vacía al activar otro plugin | Su filtro no devuelve nada | Busca el `return` que falta |

Antes de borrar un plugin con shortcodes, busca en Páginas y Entradas dónde se usan.

> **Enseñar un shortcode sin que funcione.** Escribe dobles corchetes: `[[agenda_barrio]]` se ve en la página como `[agenda_barrio]`.

## 9. Práctica guiada: Agenda del barrio 0.2.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-29.json) o sigue con tu plugin de la lección 28. Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. La lista compartida.** Crea [includes/lista.php](../../playground/codigo/leccion-29/agenda-barrio/includes/lista.php) y cárgalo desde el archivo principal, después de `actividades.php`. En `escritorio.php`, cambia la lista por `echo agenda_barrio_lista( $actividades );`. Mira la caja del escritorio: tiene que verse igual que antes.

**Paso 2. Un shortcode mínimo.** Crea `includes/shortcode.php`, cárgalo y escribe la versión más corta:

```php
function agenda_barrio_shortcode() {
	return agenda_barrio_lista( agenda_barrio_proximas() );
}
add_shortcode( 'agenda_barrio', 'agenda_barrio_shortcode' );
```

**Paso 3. La página.** Crea una página «Agenda» con una frase y un bloque **Shortcode** con `[agenda_barrio]`. Publícala y ábrela.

**Paso 4. Rómpelo a propósito.** Cambia `return` por `echo`, guarda y recarga la página. ¿Dónde está la lista? Vuelve a poner `return`.

**Paso 5. Los atributos.** Completa [shortcode.php](../../playground/codigo/leccion-29/agenda-barrio/includes/shortcode.php) con `shortcode_atts()` y los tres atributos. Para que funcione `lugar`, cambia también [actividades.php](../../playground/codigo/leccion-29/agenda-barrio/includes/actividades.php). Añade a la página un segundo bloque Shortcode:

```text
[agenda_barrio cantidad="2" lugar="Sala de estudio" titulo="Club de lectura"]
```

Prueba también `titulo="<b>Hola</b>"`. ¿Sale en negrita? ¿Por qué?

**Paso 6. El CSS.** Crea [assets/css/agenda.css](../../playground/codigo/leccion-29/agenda-barrio/assets/css/agenda.css). Regístralo en `init` y encólalo dentro del shortcode.

**Paso 7. Desactiva el plugin** y recarga la página: verás los corchetes. Actívalo otra vez.

**Paso 8. Los hooks.** Añade el filtro en `actividades.php` y las dos acciones en `shortcode.php`, cada uno con su comentario. Recarga: todo tiene que seguir igual.

**Paso 9. El otro plugin.** Abre `biblioteca-avisos/biblioteca-avisos.php`. Completa la cabecera, con `Requires Plugins`, y añade [el filtro y la acción](../../playground/codigo/leccion-29/biblioteca-avisos/biblioteca-avisos.php). Mira la página, el escritorio y la lista de **Plugins**.

**Paso 10. La versión.** Cambia `0.1.0` por `0.2.0` en tres sitios: la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-29/agenda-barrio/readme.txt). Explica ahí el shortcode y los hooks.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-29-solucion.json). Se abre en la página Agenda.

> **Guarda tu trabajo.** En la lección 30 seguirás con este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 10. Ejercicio

1. **Solo para peques.** En la página que quieras, muestra únicamente las actividades de la Sala infantil, con el título «Para peques».
2. **Un atributo nuevo.** Añade `vacio`, con el texto que se muestra cuando no hay actividades. Por ejemplo: `[agenda_barrio lugar="Patio" vacio="Este mes no hay nada en el patio."]`.
3. **Quitar una actividad.** Desde Biblioteca – Avisos, quita de la agenda el taller de escritura, sin tocar Agenda del barrio. Pista: `array_filter()`.
4. **Cuántas hay.** Con `agenda_barrio_antes_de_la_lista`, escribe «Próximas actividades: 3», con el número real. Pista: la acción te entrega la lista.
5. **Un enlace en la lista de plugins.** El filtro `plugin_action_links_agenda-barrio/agenda-barrio.php` recibe los enlaces que hay debajo del nombre del plugin. Añade uno que lleve a la página Agenda.

## 11. Resumen

- Un shortcode cambia `[palabra]` por lo que **devuelve** una función.
- `shortcode_atts()` pone los valores por defecto y descarta lo que no conoces.
- Los atributos son texto y los escribe cualquiera: **limpia al recibir, escapa al escribir**.
- Si algo imprime, recógelo con `ob_start()` y `ob_get_clean()`.
- **Registra** el CSS en `init` y **encólalo** dentro del shortcode.
- `apply_filters()` ofrece un dato para cambiarlo; `do_action()` ofrece un momento para hacer algo.
- Con hooks, un plugin amplía a otro **sin tocar su código**.
- `Requires Plugins` avisa de que un plugin necesita a otro.

En la lección 30, las actividades dejan de estar escritas en el código: tendrán su propio tipo de contenido y se crearán desde el escritorio.

## 12. Autoevaluación

1. Tu shortcode aparece arriba del todo, encima de la cabecera. ¿Qué has escrito mal?
2. ¿Qué hace `shortcode_atts()` con un atributo que no está en tu lista?
3. Una persona escribe `cantidad="dos"`. ¿Qué devuelve `absint()` y qué se ve en la página?
4. ¿Para qué sirven `ob_start()` y `ob_get_clean()`?
5. ¿Qué diferencia hay entre `wp_register_style()` y `wp_enqueue_style()`?
6. Quieres que otros plugins puedan cambiar el título de la lista. ¿`apply_filters()` o `do_action()`?
7. Activas un plugin que usa el filtro `agenda_barrio_actividades` y la agenda se queda vacía. ¿Qué es lo primero que miras?
8. Desactivas un plugin y en la web aparece `[galeria_fotos id="4"]`. ¿Qué ha pasado?

<details>
<summary>Ver las respuestas</summary>

1. La función usa `echo` en lugar de `return`.
2. Lo descarta: la función no llega a verlo.
3. Devuelve 0. Se ve «No hay actividades previstas.».
4. Para recoger lo que se imprime entre las dos y poder devolverlo con `return`.
5. La primera le dice a WordPress dónde está el archivo; la segunda pide que se cargue en esa página.
6. `apply_filters()`, porque el título es un dato que vuelve cambiado.
7. Si la función conectada al filtro termina con `return $actividades;`.
8. Ese plugin creaba el shortcode `[galeria_fotos]`. Sin él, WordPress muestra el texto tal cual. Hay que activarlo o quitar el shortcode de la página.

</details>

---

Fuentes: [Shortcodes (Plugin Handbook)](https://developer.wordpress.org/plugins/shortcodes/) · [Shortcodes con parámetros](https://developer.wordpress.org/plugins/shortcodes/shortcodes-with-parameters/) · [Hooks propios](https://developer.wordpress.org/plugins/hooks/custom-hooks/) · [shortcode_atts()](https://developer.wordpress.org/reference/functions/shortcode_atts/) · [Cabecera de un plugin: Requires Plugins](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/)
