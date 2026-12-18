# Lección 28: Anatomía de un plugin

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 18 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-28.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-28-solucion.json) · [código del plugin](../../playground/codigo/leccion-28/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

Empieza el bloque 7. En nueve lecciones vas a construir un plugin completo, **Agenda del barrio**, que gestiona las actividades de la Biblioteca. Hoy haces el esqueleto. Al acabar sabrás:

- Decidir si un código va en un **plugin** o en el **tema**.
- Crear un plugin con un solo archivo y escribir su **cabecera**.
- Repartir el código en **carpetas y archivos**.
- Elegir un **prefijo** para no chocar con otros plugins.
- Usar rutas y direcciones que funcionen en cualquier web.
- Programar qué pasa al **activar**, **desactivar** y **borrar** el plugin.

Duración: 100 minutos. Necesitas: el enlace de Playground de la práctica, los hooks de la lección 19 y la Terminal de la lección 21.

## 1. ¿Plugin o tema?

En la lección 26 escribiste código en `functions.php`. Funciona, pero pertenece al tema: si mañana cambias de tema, ese código deja de ejecutarse.

La pregunta que decide es: **si cambio de tema, ¿quiero conservar esto?**

| Si es… | Va en… | Ejemplo |
|---|---|---|
| Aspecto: colores, plantillas, patrones | El **tema** | El botón «Volver arriba» de Barrio |
| Función o contenido | Un **plugin** | El shortcode `[horario]`, la agenda de actividades |

Ya lo has vivido sin darte cuenta. La Biblioteca ha usado tres temas distintos y `[horario]` ha funcionado con todos, porque está en el plugin *Biblioteca – Prácticas de código*.

## 2. El plugin más pequeño del mundo

Un plugin es una carpeta dentro de `wp-content/plugins/` con un archivo PHP que se presenta. Esto es un plugin completo:

```php
<?php
/**
 * Plugin Name: Agenda del barrio
 */
```

Guárdalo como `agenda-barrio/agenda-barrio.php` y abre **Plugins**:

![El plugin mínimo en la lista](img/03-minimo.png)

1. WordPress lo reconoce y te deja activarlo o borrarlo.
2. No hay descripción, versión ni autor, porque no los has escrito.

WordPress busca en cada carpeta de `plugins/` un archivo `.php` que tenga la línea `Plugin Name:`. Ese es el **archivo principal**. Si la línea falta o está mal escrita, el plugin no aparece en la lista, y WordPress no avisa.

> **Solo mira en el primer nivel.** Si el archivo principal está dentro de otra subcarpeta (`agenda-barrio/src/agenda-barrio.php`), no lo encuentra.

Por costumbre, la carpeta y el archivo principal se llaman igual, en minúsculas y con guiones. Ese nombre es el **slug** del plugin.

## 3. La cabecera

```php
/**
 * Plugin Name:       Agenda del barrio
 * Plugin URI:        https://github.com/AntoniaPuertas/wordpress
 * Description:       Las próximas actividades de tu asociación, biblioteca o centro, a la vista en el escritorio.
 * Version:           0.1.0
 * Requires at least: 6.7
 * Requires PHP:      7.4
 * Author:            Tutorial de WordPress
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       agenda-barrio
 * Update URI:        https://github.com/AntoniaPuertas/wordpress
 */
```

Es un comentario: PHP no lo ejecuta, pero WordPress lo lee. Se parece mucho a la cabecera de `style.css` de los temas.

| Línea | Para qué sirve |
|---|---|
| `Plugin Name` | El nombre. Es la **única obligatoria** |
| `Description` | Una frase, con menos de 140 caracteres |
| `Version` | Tres números, como en la lección 27 |
| `Requires at least` y `Requires PHP` | Las versiones mínimas. Si la web no las cumple, WordPress no deja activarlo |
| `Text Domain` | El dominio de las traducciones: igual que la carpeta (lección 35) |
| `Update URI` | De dónde vienen las actualizaciones, si no está en WordPress.org |
| `Requires Plugins` | Los plugins que necesita, por su slug y separados por comas. Agenda del barrio no necesita ninguno |

Un plugin que trabaja con Contact Form 7, por ejemplo, llevaría `Requires Plugins: contact-form-7`, y WordPress no dejaría activarlo sin él. Es lo que viste en la lección 12 con «Se necesitan plugins adicionales».

## 4. La carpeta

Un solo archivo sirve para un plugin pequeño. Agenda del barrio va a crecer durante nueve lecciones, así que lo repartimos desde el principio:

![La carpeta de Agenda del barrio](img/01-carpeta.png)

WordPress solo necesita el archivo principal. Las carpetas `includes/` y `assets/` son una costumbre muy extendida: puedes llamarlas de otra forma, pero quien abra tu código las espera.

La regla para repartir es **un archivo, una tarea**. Cuando dentro de un mes quieras cambiar la caja del escritorio, sabrás qué archivo abrir sin buscar.

## 5. El archivo principal

El archivo principal no hace el trabajo: **presenta el plugin y llama a los demás archivos**.

![El archivo principal en Files](img/04-archivo-principal.png)

1. El archivo, en **Developer Tools › Files**.
2. La cabecera.
3. El candado de `ABSPATH`.
4. Las constantes.
5. Las cargas de los demás archivos.
6. Qué hacer al activar y al desactivar.

**El candado.** Cualquiera puede escribir en el navegador la dirección de un archivo de tu plugin. `ABSPATH` es una constante que define WordPress. Si no existe, es que alguien ha abierto el archivo por su cuenta, y `exit` lo para. Ponlo al principio de todos los archivos PHP.

**Las rutas.** No escribas nunca `/wp-content/plugins/agenda-barrio/`: en otra web, esa carpeta puede estar en otro sitio. Hay dos funciones que lo calculan, y conviene no confundirlas:

| Función | Devuelve | Para… |
|---|---|---|
| `plugin_dir_path( __FILE__ )` | Una **ruta** del servidor: `/var/www/…/agenda-barrio/` | `require`, leer archivos |
| `plugin_dir_url( __FILE__ )` | Una **dirección** web: `https://…/agenda-barrio/` | CSS, JavaScript, imágenes |

`__FILE__` es «este mismo archivo». Por eso las constantes se definen en el archivo principal: desde `includes/`, las dos funciones darían la carpeta `includes/`.

**Cargar solo lo necesario.** El archivo principal se ejecuta en **cada visita**, también en la web pública. La caja del escritorio ahí no hace falta:

```php
if ( is_admin() ) {
	require_once AGENDA_BARRIO_DIR . 'includes/escritorio.php';
}
```

> **`is_admin()` no pregunta si eres administrador.** Pregunta si la página que se está abriendo es del escritorio. Para saber qué puede hacer una persona está `current_user_can()`, que verás en la lección 32.

## 6. Un prefijo para todo

Todos los plugins de una web comparten el mismo espacio. Si dos definen una función `activar()`, PHP se detiene con un error fatal y la web deja de funcionar.

La solución es poner un **prefijo** propio a todo lo que creas:

| Qué | Sin prefijo | Con prefijo |
|---|---|---|
| Función | `activar()` | `agenda_barrio_activar()` |
| Constante | `VERSION` | `AGENDA_BARRIO_VERSION` |
| Opción de la base de datos | `ajustes` | `agenda_barrio_ajustes` |
| Clase de CSS | `.lista` | `.agenda-barrio` |

Elige uno largo y poco común: WordPress recomienda **cuatro letras como mínimo, mejor cinco**. No uses `wp_` ni un guion bajo delante, porque están reservados para el propio WordPress.

En plugins grandes verás clases y *namespaces* de PHP, que resuelven el mismo problema de otra manera. Para este plugin basta con el prefijo.

## 7. Algo que se vea: la caja del escritorio

Los datos están en `includes/actividades.php`. De momento es una lista escrita a mano; en la lección 30 vendrá de la base de datos:

```php
function agenda_barrio_proximas( $cantidad = 3 ) {
	$actividades = array(
		array(
			'fecha'  => '2027-01-07',
			'titulo' => 'Club de lectura',
			'lugar'  => 'Sala de estudio',
		),
		// …
	);

	return array_slice( $actividades, 0, $cantidad );
}
```

La caja está en `includes/escritorio.php`. Es una acción, como las de la lección 19:

```php
function agenda_barrio_registrar_caja() {
	wp_add_dashboard_widget(
		'agenda_barrio_caja',                       // Identificador.
		__( 'Agenda del barrio', 'agenda-barrio' ), // Título.
		'agenda_barrio_pintar_caja'                 // Función que escribe el contenido.
	);
}
add_action( 'wp_dashboard_setup', 'agenda_barrio_registrar_caja' );
```

![La caja en el escritorio](img/06-caja.png)

1. El título de la caja.
2. La fecha. `wp_date()` la escribe en el idioma de la web.
3. El lugar.

El CSS se encola igual que en el tema (lección 26), con dos diferencias: el hook es `admin_enqueue_scripts`, porque es el escritorio, y solo se carga en la pantalla que lo necesita.

```php
function agenda_barrio_estilos( $pantalla ) {
	if ( 'index.php' !== $pantalla ) {
		return;
	}
	wp_enqueue_style(
		'agenda-barrio-escritorio',
		AGENDA_BARRIO_URL . 'assets/css/escritorio.css',
		array(),
		AGENDA_BARRIO_VERSION
	);
}
add_action( 'admin_enqueue_scripts', 'agenda_barrio_estilos' );
```

Separar los datos de la caja tiene premio: en la lección 29 mostrarás la misma lista en la web pública sin tocar `actividades.php`.

## 8. La vida de un plugin

![La vida de un plugin](img/02-ciclo-de-vida.png)

### Activar

```php
// En el archivo principal:
register_activation_hook( __FILE__, 'agenda_barrio_activar' );

// En includes/activacion.php:
function agenda_barrio_activar() {
	add_option( 'agenda_barrio_ajustes', array( 'cantidad' => 3 ) );
	set_transient( 'agenda_barrio_bienvenida', 1, MINUTE_IN_SECONDS );
}
```

- `add_option()` guarda los ajustes iniciales **solo si no existen**. Con `update_option()`, cada activación borraría lo que la persona hubiera cambiado.
- `set_transient()` guarda un dato con fecha de caducidad: aquí, 60 segundos. Sirve para enseñar la bienvenida una sola vez.

![El plugin recién activado](img/05-activado.png)

1. La bienvenida. La escribe nuestro plugin con `admin_notices`.
2. Ahora se puede desactivar.
3. Los datos de la cabecera.

> **¿Por qué no poner un `echo` en la función de activación?** Porque después de activar, WordPress te lleva a otra página y ese texto no se ve. En su lugar aparece un aviso de «salida inesperada». Por eso se deja una nota (el *transient*) y la siguiente página la lee.

### Desactivar

Desactivar es una **pausa**. Mucha gente lo hace solo para buscar un fallo (lección 12). Se borra lo temporal y **nada más**:

```php
function agenda_barrio_desactivar() {
	delete_transient( 'agenda_barrio_bienvenida' );
}
```

### Borrar

Borrar es una **despedida**. WordPress busca un archivo llamado exactamente `uninstall.php` en la carpeta del plugin, lo ejecuta y después borra los archivos:

```php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'agenda_barrio_ajustes' );
delete_transient( 'agenda_barrio_bienvenida' );
```

El candado aquí es otro: `WP_UNINSTALL_PLUGIN` solo existe cuando es WordPress quien está borrando el plugin.

Un plugin que no limpia deja sus opciones en la base de datos para siempre. Compruébalo en la Terminal, pestaña **WP-CLI**:

![Los ajustes después de desactivar y de desinstalar](img/07-ajustes.png)

1. El comando que pregunta por los ajustes.
2. Con el plugin desactivado, siguen ahí.
3. Después de desinstalar, ya no existen.

> **Para probarlo sin perder el código,** usa `wp plugin uninstall agenda-barrio --skip-delete`: ejecuta `uninstall.php` y conserva los archivos. El enlace **Borrar** del escritorio sí los elimina.

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| El plugin no sale en la lista | Falta `Plugin Name:` o el archivo está en una subcarpeta | Revisa la cabecera y la carpeta |
| «El plugin no ha podido activarse porque ha provocado un error fatal» | Un error de PHP: un punto y coma, un paréntesis, un archivo que no existe | Lee el archivo y la línea del mensaje. El plugin se queda desactivado y la web sigue funcionando |
| El plugin se desactiva solo | Has cambiado el nombre de la carpeta o del archivo principal | Actívalo otra vez. Para WordPress es otro plugin |
| La web entera falla tras guardar un cambio | El plugin ya estaba activo y tiene un error | Corrige el archivo o cambia el nombre de su carpeta: WordPress lo desactiva |

Mientras programas, la costumbre más útil es **desactivar, cambiar, guardar y activar**. WordPress prueba el plugin al activarlo y, si falla, te protege.

## 10. Práctica guiada: Agenda del barrio 0.1.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-28.json). Se abre en **Plugins**; si aparece un globo de Performance Lab, pulsa **Descartar**. Los archivos se editan en **Developer Tools › Files**. Pulsa **Save** después de cada cambio.

**Paso 1. El mínimo.** En `wp-content/plugins`, crea la carpeta `agenda-barrio` y, dentro, el archivo `agenda-barrio.php` con las cuatro líneas del apartado 2. Recarga **Plugins** y búscalo. Actívalo: no pasa nada, y eso es lo correcto.

**Paso 2. La cabecera.** Desactívalo y completa la cabecera con las líneas del apartado 3. Pon **tu nombre** en `Author`. Recarga y mira qué ha cambiado.

**Paso 3. Rómpelo a propósito.** Cambia `Requires PHP: 7.4` por `9.9`, guarda e intenta activarlo. Lee el mensaje y vuelve a poner `7.4`.

**Paso 4. El archivo principal.** Añade el candado y las tres constantes. Escríbelos tú, sin copiar.

**Paso 5. Los datos.** Crea la carpeta `includes` y el archivo [actividades.php](../../playground/codigo/leccion-28/agenda-barrio/includes/actividades.php). Cárgalo con `require_once` desde el archivo principal.

**Paso 6. La caja.** Crea [includes/escritorio.php](../../playground/codigo/leccion-28/agenda-barrio/includes/escritorio.php) y cárgalo dentro de `if ( is_admin() )`. Crea también [assets/css/escritorio.css](../../playground/codigo/leccion-28/agenda-barrio/assets/css/escritorio.css). Activa el plugin, ve al **Escritorio** y baja hasta la caja.

**Paso 7. Activar y desactivar.** Crea [includes/activacion.php](../../playground/codigo/leccion-28/agenda-barrio/includes/activacion.php), cárgalo y añade los dos `register_…_hook()` al final del archivo principal. Desactiva y vuelve a activar: aparece la bienvenida. Recarga la página: ya no está.

**Paso 8. Los ajustes.** En la Terminal, pestaña WP-CLI:

```bash
wp option get agenda_barrio_ajustes
wp option update agenda_barrio_ajustes '{"cantidad":2}' --format=json
```

Mira la caja: ahora salen dos actividades. Desactiva el plugin, actívalo otra vez y vuelve a mirar. ¿Se ha conservado el 2?

**Paso 9. La despedida.** Crea [uninstall.php](../../playground/codigo/leccion-28/agenda-barrio/uninstall.php). Ejecuta estos tres comandos, uno a uno:

```bash
wp plugin deactivate agenda-barrio
wp plugin uninstall agenda-barrio --skip-delete
wp option get agenda_barrio_ajustes
```

El último tiene que dar un error: la opción ya no existe. Activa el plugin para terminar.

**Paso 10. La ficha.** Añade [readme.txt](../../playground/codigo/leccion-28/agenda-barrio/readme.txt). Usa el mismo formato que el del tema.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-28-solucion.json).

> **Guarda tu trabajo.** En la lección 29 seguirás con este plugin. Descárgalo con **Export › Download as .zip**, o parte de la solución.

## 11. Ejercicio

1. **¿Plugin o tema?** Decide dónde iría cada cosa y por qué: un formulario de inscripción, el color de los botones, un aviso de cierre por festivos, la plantilla de la página 404, las estadísticas de visitas.
2. **Pon orden en «Biblioteca – Avisos».** Es el plugin que creaste con `wp scaffold plugin` en la lección 21, y en la lista todavía dice «PLUGIN DESCRIPTION HERE». Completa su cabecera.
3. **Un enlace a la web.** Debajo de la lista de la caja, añade un enlace a la página `/noticias/` con `home_url()`. ¿Qué función usarás para escribir la dirección de forma segura?
4. **Investiga un plugin de verdad.** Abre en Files la carpeta de **Contact Form 7**. ¿Cuál es el archivo principal? ¿Tiene `uninstall.php`? ¿Qué prefijo usa?
5. **Tu propio plugin.** Piensa en una necesidad de tu web y crea el esqueleto: carpeta, archivo principal, cabecera, candado y constantes, con tu prefijo.

## 12. Resumen

- Si quieres conservarlo al cambiar de tema, es un **plugin**.
- Un plugin es una carpeta en `wp-content/plugins/` con un archivo que tiene `Plugin Name:`.
- El archivo principal **presenta y carga**. El trabajo está en `includes/`.
- Candado de `ABSPATH` en todos los archivos PHP.
- `plugin_dir_path()` para el servidor; `plugin_dir_url()` para el navegador.
- **Prefijo** en funciones, constantes, opciones y clases de CSS.
- Activar crea los ajustes con `add_option()`. Desactivar **conserva** los ajustes. Borrar lo limpia todo con `uninstall.php`.
- Desactivar, cambiar, guardar y activar.

En la lección 29, Agenda del barrio sale del escritorio: la lista aparecerá en la web pública con un **shortcode**, y otros podrán cambiarla con **hooks** propios.

## 13. Autoevaluación

1. Quieres añadir un contador de préstamos a la web. ¿Plugin o `functions.php`?
2. Has creado la carpeta y el archivo, pero el plugin no sale en la lista. ¿Qué revisas primero?
3. ¿Qué diferencia hay entre `plugin_dir_path()` y `plugin_dir_url()`?
4. ¿Para qué sirve `if ( ! defined( 'ABSPATH' ) ) { exit; }`?
5. Usas `update_option()` en la función de activación. ¿Qué problema tiene?
6. Una persona desactiva tu plugin y, al volver a activarlo, ha perdido sus ajustes. ¿Qué has hecho mal?
7. `is_admin()` devuelve `true`. ¿Significa que quien visita la página es administrador?
8. Cambias el nombre de la carpeta de un plugin activo. ¿Qué ocurre?

<details>
<summary>Ver las respuestas</summary>

1. Plugin. Es una función de la web y tiene que seguir ahí aunque cambie el tema.
2. Que la cabecera tenga la línea `Plugin Name:` bien escrita y que el archivo esté en `plugins/nombre/`, no en una subcarpeta.
3. La primera da una ruta del servidor y sirve para `require`. La segunda da una dirección web y sirve para CSS, JavaScript e imágenes.
4. Para que el archivo no haga nada si alguien lo abre directamente en el navegador, sin pasar por WordPress.
5. Que cada activación vuelve a los valores iniciales y borra lo que la persona había cambiado. Se usa `add_option()`, que solo guarda si la opción no existe.
6. Borrar los ajustes al desactivar. Eso va en `uninstall.php`.
7. No. Significa que se está abriendo una pantalla del escritorio. Para saber qué puede hacer una persona se usa `current_user_can()`.
8. WordPress no encuentra el archivo y lo desactiva. Con el nombre nuevo es, para él, otro plugin, y hay que activarlo.

</details>

---

Fuentes: [Cabecera de un plugin (Plugin Handbook)](https://developer.wordpress.org/plugins/plugin-basics/header-requirements/) · [Buenas prácticas](https://developer.wordpress.org/plugins/plugin-basics/best-practices/) · [Activación y desactivación](https://developer.wordpress.org/plugins/plugin-basics/activation-deactivation-hooks/) · [Desinstalación](https://developer.wordpress.org/plugins/plugin-basics/uninstall-methods/) · [Código de WordPress 7.2: plugin.php](https://github.com/WordPress/WordPress/blob/7.2-branch/wp-admin/includes/plugin.php) · [wp plugin uninstall](https://developer.wordpress.org/cli/commands/plugin/uninstall/)
