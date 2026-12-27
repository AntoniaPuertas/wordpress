# Lección 17: PHP, HTML, CSS y JavaScript aplicados a WordPress

*Tutorial de WordPress · Bloque 5: Fundamentos para desarrollar · Versión de referencia: WordPress 7.2 y PHP 8.4 en Playground (la última versión de PHP es la 8.6)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-17.json) · [solución](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-17-solucion.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Con esta lección empieza la parte de desarrollo del curso. No hace falta saber programar: vas a ver lo justo de cada lenguaje para entender el código de WordPress y escribir tus primeras líneas. Al acabar sabrás:

- Explicar qué hace cada lenguaje en WordPress: **PHP** en el servidor; **HTML**, **CSS** y **JavaScript** en el navegador.
- **Leer el HTML** que genera el editor de bloques y el que recibe el navegador.
- Escribir **CSS** con selectores y clases, y saber **dónde ponerlo** en WordPress.
- Entender lo básico de **PHP**: variables, arrays, condicionales, bucles y funciones, y las **funciones de WordPress** más comunes.
- Escribir un **JavaScript** sencillo que reaccione a un clic.
- **Editar código sin romper la web**: el editor de archivos, los errores fatales y por qué no se edita en producción.

Duración: 120 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 15, con un plugin de prácticas y la página «Horario»).

## 1. Cuatro lenguajes, dos sitios

Cuando alguien visita una página de WordPress, trabajan dos ordenadores: el **servidor**, donde está WordPress, y el **navegador** del visitante.

![Qué lenguaje trabaja en el servidor y cuál en el navegador](img/01-servidor-navegador.png)

| Lenguaje | Dónde se ejecuta | Para qué sirve en WordPress |
|---|---|---|
| **PHP** | Servidor | WordPress, los temas y los plugins están escritos en PHP. Lee la base de datos y **genera el HTML** de cada página. |
| **HTML** | Navegador | La **estructura** de la página: títulos, párrafos, listas, imágenes, enlaces. |
| **CSS** | Navegador | El **aspecto**: colores, tipos de letra, márgenes, versión móvil. Los estilos globales y `theme.json` acaban convertidos en CSS. |
| **JavaScript** | Navegador | El **comportamiento**: menús que se abren, botones que muestran u ocultan cosas. El editor de bloques entero está hecho en JavaScript (React). |

La base de datos (MySQL o MariaDB) guarda el contenido; la verás en la lección 18.

> **Idea clave:** el visitante **nunca ve el PHP**. Solo recibe el HTML que PHP ha generado, con enlaces a archivos CSS y JavaScript. Por eso «Ver código fuente» muestra HTML, no PHP.

## 2. HTML: lo que WordPress escribe

El HTML se escribe con **etiquetas** entre `<` y `>`. Casi todas se abren y se cierran:

```html
<p class="aviso">En agosto abrimos <strong>solo por las mañanas</strong>.</p>
```

- `<p>` … `</p>`: la etiqueta (un párrafo).
- `class="aviso"`: un **atributo**. La **clase** es un nombre que sirve para darle estilo con CSS o encontrarlo con JavaScript. Un elemento puede tener varias clases; el atributo `id` es un nombre único en toda la página.

| Etiqueta | Qué es | Bloque de WordPress que la genera |
|---|---|---|
| `<h1>` a `<h6>` | Títulos por niveles | Encabezado |
| `<p>` | Párrafo | Párrafo |
| `<ul>`, `<ol>`, `<li>` | Lista y sus elementos | Lista |
| `<a href="…">` | Enlace | Cualquier texto enlazado, Botón |
| `<img src="…" alt="…">` | Imagen (no se cierra) | Imagen |
| `<div>`, `<section>` | Cajas para agrupar | Grupo, Columnas |
| `<button>` | Botón que hace algo en la página | (lo escribes tú, apartado 5) |

### El HTML de los bloques

Cada bloque se guarda en la base de datos como HTML con **comentarios especiales** que le dicen al editor qué bloque es. Para verlos: en el editor, **Opciones (⋮) › Editor de código** (o `Ctrl + Mayús + Alt + M`).

![La página Horario en el editor de código](img/02-html-de-los-bloques.png)

1. Un bloque **Párrafo**: el comentario `<!-- wp:paragraph -->` lo abre, `<!-- /wp:paragraph -->` lo cierra y dentro está el HTML (`<p>…</p>`).
2. Un bloque **Shortcode** con `[horario]`. Un *shortcode* es un atajo entre corchetes que PHP sustituye por HTML al mostrar la página (lo verás a fondo en la lección 29).
3. Un bloque **HTML personalizado**: lo que escribes dentro llega tal cual al navegador. Aquí hay un botón y un pequeño programa en JavaScript (apartado 5).

### El HTML que recibe el navegador

En **tu** navegador (Chrome, Firefox, Edge), con la web abierta:

- **Ver código fuente** (`Ctrl + U`, en Mac `Cmd + Opción + U`): todo el HTML que ha enviado el servidor.
- **Inspeccionar** (`F12` o clic derecho › Inspeccionar): el HTML vivo, con el CSS que se aplica a cada elemento. Puedes cambiar estilos para probar; al recargar, desaparecen.

## 3. CSS: cómo se ve

Una regla CSS dice **a qué** elementos se aplica (el **selector**) y **qué** cambia (pares **propiedad: valor**):

```css
.horario-biblioteca {
	list-style: none;
	padding: 1rem 1.5rem;
	background: #F6F7F7;
	border-left: 4px solid #3858E9;
}

.horario-biblioteca li {
	margin: 0.25rem 0;
}
```

| Selector | Elige… |
|---|---|
| `p` | todos los párrafos |
| `.horario-biblioteca` | los elementos con esa **clase** (empieza por punto) |
| `#boton-horario` | el elemento con ese **id** (empieza por almohadilla) |
| `.horario-biblioteca li` | los `<li>` que están **dentro** de algo con esa clase |

Unidades frecuentes: `px` (píxeles), `rem` (relativo al tamaño de letra base), `%`. Los colores se escriben en hexadecimal (`#3858E9`) o con nombre (`red`).

### Dónde poner CSS en WordPress

Usa siempre la opción **más alta** de esta lista que te sirva:

1. **Estilos globales** del editor del sitio (lección 10): colores, tipografía y espaciado **sin código**.
2. **CSS adicional** de los estilos globales, para reglas propias de todo el sitio.
3. La casilla **Clase(s) CSS adicional(es)** de un bloque, para que tu CSS se aplique solo a ese bloque.
4. El archivo `style.css` o `theme.json` de **tu propio tema** (lecciones 22 a 26).

![CSS adicional en los estilos globales](img/03-css-adicional.png)

1. **Apariencia › Editor › Estilos**.
2. Menú **Más (⋮) › CSS adicional**.
3. El cuadro donde se escribe el CSS. Se aplica a todo el sitio al **Guardar**.

![Clase CSS adicional en un bloque](img/04-clase-css.png)

1. Selecciona el bloque (aquí, el párrafo de agosto).
2. En la barra lateral **Bloque**, abre **Avanzado**.
3. **Clase(s) CSS adicional(es)**: escribe el nombre **sin punto** (`aviso-destacado`). En el CSS lo escribes **con punto** (`.aviso-destacado`).

> **Ojo:** el CSS adicional se guarda con el **tema activo**. Si cambias de tema, deja de aplicarse.

## 4. PHP: el lenguaje de WordPress

### Lo básico

```php
<?php
// Comentario de una línea. /* Comentario de varias líneas */

$nombre = 'Biblioteca del barrio';   // una variable empieza por $
$libros = 6;                          // número
$abierta = true;                      // verdadero o falso

echo 'Bienvenida a la ' . $nombre;    // el punto une textos
$html  = '<p>';
$html .= 'Hola';                      // .= añade al final
$html .= '</p>';
```

- Todo el código PHP va después de `<?php`.
- **Cada instrucción termina en punto y coma** `;`. Olvidarlo es el error más común.
- Los textos van entre comillas simples `'…'` o dobles `"…"`.

### Arrays, condicionales, bucles y funciones

```php
// Array asociativo: clave => valor
$horario = array(
	'Lunes a viernes' => '9:00 a 20:00',
	'Sábados'         => '10:00 a 14:00',
);

// Condicional
if ( 7 === $dia ) {          // === compara valor y tipo
	echo 'Hoy está cerrada';
} else {
	echo 'Hoy abrimos';
}

// Bucle: recorre el array
foreach ( $horario as $dia => $horas ) {
	echo $dia . ': ' . $horas;
}

// Función: un trozo de código con nombre que se puede reutilizar
function biblioteca_saludo( $persona ) {
	return 'Hola, ' . $persona;   // return devuelve el resultado
}
echo biblioteca_saludo( 'Lucía' );
```

### Funciones de WordPress

WordPress trae miles de funciones listas para usar. Algunas que verás a menudo:

| Función | Qué hace |
|---|---|
| `get_bloginfo( 'name' )` | Devuelve el título del sitio (Ajustes › Generales) |
| `wp_date( 'N' )` | Fecha u hora en la zona horaria del sitio (`N` = día de la semana, 1 a 7) |
| `esc_html( $texto )` | **Escapa** un texto para mostrarlo dentro de HTML sin peligro |
| `esc_url( $url )`, `esc_attr( $valor )` | Lo mismo para direcciones y atributos |
| `add_shortcode( 'nombre', 'funcion' )` | Crea un shortcode |
| `add_action()`, `add_filter()` | Engancha tu código a WordPress (lección 19) |

> **Dos reglas de oro:** (1) **escapa todo lo que imprimas** con `esc_html()`, `esc_url()` o `esc_attr()`, aunque creas que el dato es seguro (lección 32); (2) pon un **prefijo propio** a tus funciones (`biblioteca_`) para que no choquen con las de otros plugins.

### Un plugin de verdad, línea a línea

El sitio de práctica trae el plugin **Biblioteca – Prácticas de código**. Ábrelo en **Herramientas › Editor de archivos de plugins**:

![El plugin de prácticas en el editor de archivos](img/05-editor-de-plugins.png)

1. **Elige el plugin a editar** y pulsa **Seleccionar**.
2. La **cabecera**: un comentario con `Plugin Name`, `Description`, `Version`… Es lo que WordPress lee para mostrar el plugin en la lista (lección 28).
3. **Seguridad**: si alguien abre el archivo directamente desde el navegador, `exit` lo para.
4. La **función** `biblioteca_horario()` con un **array asociativo** de días y horas.
5. Un **bucle** `foreach` que construye el HTML de la lista con `.=` y escapa cada texto con `esc_html()`. Al final (línea 38), `add_shortcode()` hace que `[horario]` llame a esta función.

## 5. JavaScript: comportamiento

JavaScript se ejecuta en el navegador y puede cambiar la página sin recargarla:

```html
<p><button type="button" id="boton-horario">Ocultar horario</button></p>
<script>
const boton = document.querySelector('#boton-horario');
const lista = document.querySelector('.horario-biblioteca');
boton.addEventListener('click', function () {
	lista.hidden = !lista.hidden;
	boton.textContent = lista.hidden ? 'Mostrar horario' : 'Ocultar horario';
});
</script>
```

- `const` guarda un valor en una **constante**.
- `document.querySelector()` **busca** un elemento con un selector CSS (los mismos del apartado 3).
- `addEventListener('click', …)` ejecuta una función **cuando** pasa algo (un clic).
- `hidden` oculta o muestra el elemento; `textContent` cambia su texto. `!` invierte verdadero y falso.

Para ver los errores de JavaScript, abre la **Consola** de las herramientas de desarrollo (`F12 › Consola`).

> **Solo para practicar:** escribir `<script>` en un bloque HTML personalizado sirve para probar, y solo funciona con usuarios administradores. En un tema o plugin, el JavaScript va en su propio archivo `.js` y se carga con `wp_enqueue_script()` (lección 26).

## 6. Editar código sin romper la web

### El editor de archivos

**Herramientas › Editor de archivos de temas** y **de plugins** permiten editar el código desde el escritorio. La primera vez avisan:

![Aviso del editor de archivos de plugins](img/06-aviso-editor.png)

1. El aviso: editar plugins directamente **puede romper la web**, y los cambios **se pierden** al actualizar el plugin.
2. **Entendido** abre el editor.

Al pulsar **Actualizar archivo**, WordPress comprueba si el cambio provoca un **error fatal** y, si es así, lo **deshace**. Para comprobarlo, el sitio tiene que poder llamarse a sí mismo; en Playground no puede, así que **cualquier** cambio en un plugin **activo** se revierte:

![Cambio revertido en un plugin activo](img/07-cambio-revertido.png)

1. El cambio (aquí, se ha borrado un `;`).
2. El aviso: «No ha sido posible comunicar con el sitio para comprobar los errores fatales, así que el cambio de PHP se ha revertido».
3. **Actualizar archivo**.

**En Playground**, edita con el plugin **desactivado**: guarda y luego actívalo en **Plugins**. Si el código tiene un error grave, WordPress no lo deja activar:

![El plugin no se activa por un error fatal](img/08-error-fatal.png)

1. «El plugin no ha podido activarse porque ha provocado un **error fatal**». Revisa la línea que has cambiado: casi siempre falta un `;`, un paréntesis o unas comillas.

### Buenas costumbres

- **Nunca edites en producción.** Trabaja en Playground, Studio o LocalWP (lección 2), con un editor de código como **VS Code**, y sube los cambios cuando funcionen (lección 16).
- **Copia de seguridad** antes de tocar código (lección 14).
- Activa **`WP_DEBUG`** en tu entorno local (en `wp-config.php`) para ver los errores y avisos de PHP.
- Si un error tumba la web, WordPress entra en **modo de recuperación** y envía al administrador un correo con un enlace para desactivar el plugin culpable.
- En producción, desactiva el editor de archivos con `define( 'DISALLOW_FILE_EDIT', true );` en `wp-config.php` (lección 14).
- Sigue los **estándares de código de WordPress**: tabulaciones para sangrar, espacios dentro de los paréntesis, prefijos en los nombres. Los verás en los proyectos de los bloques 6 y 7.

## 7. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-17.json). Se abre en **Plugins**. La Biblioteca tiene el plugin **Biblioteca – Prácticas de código** activo y una página nueva, **Horario**, que usa su shortcode.

**A. Leer el HTML.** En **Páginas**, edita **Horario**. Abre **Opciones (⋮) › Editor de código** y localiza los tres bloques: Párrafo, Shortcode y Párrafo. Vuelve con **Salir del editor de código**. Después, en **Ver página**, abre las herramientas de tu navegador (`F12`) y busca la clase `horario-biblioteca`: es la lista que ha generado el plugin.

**B. Tu primer cambio en PHP.**

1. En **Plugins**, **Desactiva** *Biblioteca – Prácticas de código* (en Playground no se puede guardar un plugin activo).
2. **Herramientas › Editor de archivos de plugins**, pulsa **Entendido**, elige *Biblioteca – Prácticas de código* y **Seleccionar**.
3. Añade una línea al array, debajo de `'Domingos'`: `'Festivos'        => 'Cerrado',` (con la coma final).
4. Debajo del array, crea una variable con el nombre del sitio y úsala en un título:

   ```php
   $nombre = get_bloginfo( 'name' );
   ```

   y cambia la línea `$html = '<ul class="horario-biblioteca">';` por estas dos:

   ```php
   $html  = '<p class="horario-titulo">Horario de ' . esc_html( $nombre ) . '</p>';
   $html .= '<ul class="horario-biblioteca">';
   ```

5. **Actualizar archivo**. Vuelve a **Plugins** y **Activa** el plugin. Mira la página Horario.

**C. Un condicional.** Desactiva de nuevo el plugin y, justo antes de `return $html;`, añade:

```php
if ( '7' === wp_date( 'N' ) ) {
	$html .= '<p class="horario-aviso">Hoy es domingo: la biblioteca está cerrada.</p>';
} else {
	$html .= '<p class="horario-aviso">Hoy abrimos. ¡Te esperamos!</p>';
}
```

Guarda, activa y comprueba el mensaje.

**D. Un error a propósito.** Desactiva el plugin, borra el `;` del final de una línea, guarda e intenta **activarlo**: verás el aviso de **error fatal**. Vuelve a poner el `;`, guarda y actívalo.

**E. CSS.** En **Apariencia › Editor › Estilos › Más (⋮) › CSS adicional**, pega el CSS del apartado 3 y esta regla:

```css
.aviso-destacado {
	background: #FCF0F1;
	padding: 0.75rem 1rem;
	border-radius: 6px;
}
```

Pulsa **Guardar**. Después edita la página **Horario**, selecciona el párrafo de agosto y, en **Avanzado › Clase(s) CSS adicional(es)**, escribe `aviso-destacado`. Guarda.

**F. JavaScript.** En la página **Horario**, añade un bloque **HTML personalizado** debajo del shortcode y pega el código del apartado 5. Guarda, abre la página y pulsa el botón.

Resultado:

![La página Horario al terminar la práctica](img/09-resultado.png)

1. El título con el **nombre del sitio** (`get_bloginfo`).
2. La lista con **Festivos** y el **CSS** de `.horario-biblioteca`.
3. El mensaje del **condicional** (cambia los domingos).
4. El **botón** de JavaScript: oculta y muestra la lista.
5. El párrafo con la clase **`aviso-destacado`**.

Puedes comparar con la [solución en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-17-solucion.json) y con el archivo [`biblioteca-practicas-solucion.php`](../../playground/codigo/leccion-17/biblioteca-practicas-solucion.php).

## 8. Ejercicio

En el mismo sitio de práctica:

1. Crea en el plugin una segunda función, `biblioteca_contacto()`, que devuelva un párrafo con el teléfono y el correo de la biblioteca (inventados), escapados con `esc_html()`. Regístrala como shortcode `[contacto_biblioteca]` y úsala en la página **Contacto**.
2. Dale a ese párrafo una clase y un estilo propio en **CSS adicional** (color de fondo, borde o tamaño de letra).
3. Cambia el JavaScript para que, en vez de `hidden`, el botón añada o quite una clase con `lista.classList.toggle('horario-plegado')`, y escribe en CSS qué hace esa clase.
4. Explica en tres líneas qué parte del ejercicio se ejecuta en el servidor y cuál en el navegador.

## 9. Resumen

- **PHP** se ejecuta en el **servidor** y genera el HTML; **HTML**, **CSS** y **JavaScript**, en el **navegador**.
- **HTML**: etiquetas, atributos, **clases** e **id**. Los bloques se guardan como HTML con comentarios `<!-- wp:… -->`.
- **CSS**: selector + propiedades. En WordPress: estilos globales → **CSS adicional** → **clase del bloque** → tu tema.
- **PHP**: `$variables`, `;` al final, `.` para unir, arrays, `if`, `foreach`, funciones con **prefijo**. **Escapa** al imprimir.
- **JavaScript**: `querySelector` + `addEventListener`. En temas y plugins, archivos `.js` con `wp_enqueue_script()`.
- **Nunca** edites código en producción. Entorno local, copia de seguridad, `WP_DEBUG` y `DISALLOW_FILE_EDIT`.

## 10. Autoevaluación

1. Un visitante pulsa «Ver código fuente». ¿Por qué no ve el PHP del tema?
2. ¿Qué diferencia hay entre `.aviso` y `#aviso` en CSS?
3. ¿Dónde pondrías una regla CSS para todo el sitio sin crear un tema?
4. ¿Qué falla en esta línea? `$texto = 'Hola'`
5. ¿Para qué sirve `esc_html()`?
6. Editas un plugin activo en Playground, pulsas **Actualizar archivo** y el cambio desaparece. ¿Por qué, y cómo lo haces?

<details>
<summary>Ver las respuestas</summary>

1. Porque PHP se ejecuta en el servidor: el navegador solo recibe el HTML que PHP ha generado.
2. `.aviso` elige los elementos con la **clase** `aviso` (puede haber muchos); `#aviso`, el elemento con ese **id** (único en la página).
3. En **Apariencia › Editor › Estilos › Más (⋮) › CSS adicional**.
4. Le falta el **punto y coma** final: `$texto = 'Hola';`.
5. Para escapar un texto antes de imprimirlo en HTML: convierte caracteres como `<` y `>` para que no se puedan colar etiquetas o código.
6. Porque WordPress no puede comprobar en Playground si el cambio provoca un error fatal y lo revierte. Hay que **desactivar** el plugin, editarlo, guardarlo y volver a **activarlo**.

</details>

---

Fuentes: [Requisitos de WordPress](https://wordpress.org/about/requirements/) · [PHP 8.6](https://www.php.net/releases/8.6/en.php) · [Estándares de código de WordPress](https://developer.wordpress.org/coding-standards/) · [Referencia de funciones](https://developer.wordpress.org/reference/) · [MDN: HTML, CSS y JavaScript](https://developer.mozilla.org/es/docs/Learn_web_development)
