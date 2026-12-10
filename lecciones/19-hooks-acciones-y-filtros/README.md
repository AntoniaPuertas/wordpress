# Lección 19: Hooks: acciones y filtros

*Tutorial de WordPress · Bloque 5: Fundamentos para desarrollar · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 9 y el 10 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-19.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-19-solucion.json) · [código de la solución](../../playground/codigo/leccion-19/biblioteca-practicas-solucion.php) · [índice del curso](../../README.md)

## Objetivos

En la lección 18 viste el recorrido de una visita: WordPress carga plugins y tema, consulta la base de datos, elige una plantilla y genera el HTML. A lo largo de ese recorrido hay cientos de **puntos de enganche** donde tu código puede intervenir. Al acabar sabrás:

- Explicar qué es un **hook** y por qué es la forma correcta de cambiar WordPress **sin tocar el núcleo**.
- Distinguir una **acción** («haz algo ahora») de un **filtro** («cambia este dato»).
- Enganchar tus funciones con **`add_action()`** y **`add_filter()`**, y quitar otras con **`remove_action()`**.
- Usar la **prioridad** para decidir el orden.
- Crear un **hook propio** con **`apply_filters()`** o **`do_action()`**.
- Ver con **Query Monitor** qué funciones hay enganchadas a cada hook.

Duración: 120 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 18, con Query Monitor activo).

## 1. Qué es un hook

Imagina que WordPress es una línea de autobús que hace siempre el mismo recorrido. En cada parada, el conductor pregunta: «¿alguien se baja o se sube aquí?». Las **paradas** son los hooks; cada una tiene un nombre fijo (`init`, `wp_footer`, `the_content`…). Tu código puede **esperar en una parada** y hacer su trabajo cuando el autobús llega.

Así, un tema o un plugin cambia lo que hace WordPress **sin editar sus archivos**. Por eso, cuando actualizas WordPress, tus cambios siguen ahí (recuerda la lección 18: el núcleo no se toca).

![Acción y filtro](img/01-acciones-y-filtros.png)

Hay **dos tipos** de hooks:

| | Acción | Filtro |
|---|---|---|
| Para qué | **Hacer algo** en un momento concreto: imprimir HTML, guardar un dato, enviar un correo. | **Cambiar un dato** antes de que WordPress lo use: un texto, un número, una lista. |
| Dónde lo pone WordPress | `do_action( 'nombre' );` | `$valor = apply_filters( 'nombre', $valor );` |
| Cómo te enganchas | `add_action( 'nombre', 'tu_funcion' );` | `add_filter( 'nombre', 'tu_funcion' );` |
| Tu función | No necesita devolver nada. | Recibe el valor y **siempre** lo devuelve con `return`. |

> **Idea clave:** en una acción, tu función **hace**; en un filtro, tu función **devuelve**. Si un filtro no devuelve nada, el dato se pierde: por ejemplo, el contenido de todas las entradas desaparece.

## 2. Anatomía de add_action y add_filter

```php
add_action( 'wp_footer', 'biblioteca_aviso_pie', 10, 1 );
//          ↑ hook       ↑ tu función (callback)  ↑ prioridad  ↑ argumentos que recibe
```

1. **El nombre del hook.** Tiene que coincidir exactamente: `wp_footer`, no `wp-footer`.
2. **La función que se ejecutará**, escrita como texto (sin paréntesis). Se llama *callback*.
3. **La prioridad** (opcional, por defecto **10**). Número más bajo = se ejecuta antes.
4. **Cuántos argumentos** quiere recibir tu función (opcional, por defecto **1**). Algunos hooks pasan varios datos; por ejemplo, `save_post` pasa el ID y la entrada.

Dos reglas que evitan muchos errores:

- **Prefijo en los nombres.** Todas las funciones de PHP comparten espacio: si dos plugins crean `aviso_pie()`, la web se rompe con un error fatal. Empieza siempre por un prefijo propio: `biblioteca_aviso_pie()`.
- **Engancha, no llames.** Escribe `add_action( 'wp_footer', 'biblioteca_aviso_pie' )`, no `biblioteca_aviso_pie()` suelto en el archivo: la función debe ejecutarse **cuando llegue el momento**, no al cargar el plugin.

## 3. Los hooks más usados

![Recorrido de una visita con sus hooks](img/02-recorrido-de-hooks.png)

| Hook | Tipo | Cuándo se usa |
|---|---|---|
| `init` | Acción | Registrar tipos de contenido, taxonomías, shortcodes y bloques (lecciones 29 y 30). |
| `wp_enqueue_scripts` | Acción | Cargar el CSS y el JavaScript de un tema o un plugin en la parte pública (lección 26). |
| `wp_head` / `wp_footer` | Acción | Imprimir algo dentro de `<head>` o justo antes de `</body>`. |
| `admin_menu` | Acción | Añadir páginas al menú del escritorio (lección 31). |
| `admin_notices` | Acción | Mostrar avisos arriba de las pantallas del escritorio. |
| `save_post` | Acción | Hacer algo cada vez que se guarda una entrada. |
| `the_content` | Filtro | Cambiar el contenido de una entrada o página antes de mostrarlo. |
| `the_title` | Filtro | Cambiar los títulos. |
| `body_class` | Filtro | Añadir clases a la etiqueta `<body>`. |
| `admin_footer_text` | Filtro | Cambiar el texto del pie del escritorio. |

El núcleo tiene **más de 3000 hooks**. Nadie se los sabe: se buscan en la [referencia de hooks](https://developer.wordpress.org/reference/hooks/) o se observan con Query Monitor (apartado 7).

## 4. Un ejemplo de cada

**Una acción:** imprimir un aviso al final de todas las páginas públicas.

```php
function biblioteca_aviso_pie() {
	echo '<p class="aviso-pie">Préstamo gratuito con el carné de socio · Biblioteca del barrio</p>';
}
add_action( 'wp_footer', 'biblioteca_aviso_pie' );
```

![El aviso de wp_footer al final de la página](img/05-accion-wp-footer.png)

1. Lo que imprime tu función, justo antes de `</body>`.
2. El pie del tema, que no ha cambiado: la acción **añade**, no sustituye.

**Un filtro:** añadir una nota al final de cada **entrada**.

```php
function biblioteca_nota_entradas( $contenido ) {
	if ( is_singular( 'post' ) && is_main_query() ) {
		$contenido .= '<p class="aviso-destacado">¿Te ha gustado? En la biblioteca tienes más lecturas como esta.</p>';
	}
	return $contenido;
}
add_filter( 'the_content', 'biblioteca_nota_entradas' );
```

![La nota que añade el filtro the_content](img/06-filtro-the-content.png)

1. El contenido original de la entrada, que llega a tu función en `$contenido`.
2. La nota que tu función pega al final antes de devolverlo.

Fíjate en tres detalles del filtro:

- El `if` usa **etiquetas condicionales** (`is_singular( 'post' )`): la nota sale en las entradas, pero no en las páginas. Sin el `if`, saldría en todas.
- El `return` está **fuera** del `if`: cuando no es una entrada, el contenido vuelve **sin cambios**.
- Un filtro **no hace `echo`**: devuelve el valor y WordPress lo coloca donde toca.

## 5. Prioridad y quitar hooks

Varias funciones pueden engancharse al mismo hook. WordPress las ejecuta **por orden de prioridad**: primero la 1, luego la 10, luego la 20… Con la misma prioridad, en el orden en que se engancharon. En un filtro, **cada función recibe lo que devolvió la anterior**.

![La prioridad decide el orden](img/03-prioridad.png)

Para **quitar** una función que otro (el núcleo, un tema, un plugin) enganchó, usa `remove_action()` o `remove_filter()` con **el mismo hook, la misma función y la misma prioridad**:

```php
// WordPress imprime en <head> la etiqueta <meta name="generator" content="WordPress 7.2">.
// Así no dice qué versión usa la web:
remove_action( 'wp_head', 'wp_generator' );
```

## 6. Hooks propios

Tus plugins también pueden ofrecer hooks para que otros los amplíen sin tocar tu código. En el archivo de la práctica ya hay uno. En la función del shortcode `[horario]` (lección 17) se añadió esta línea:

```php
$horario = apply_filters( 'biblioteca_horario', $horario );
```

A partir de ahí, cualquiera puede cambiar el horario desde otro archivo:

```php
function biblioteca_horario_navidad( $horario ) {
	$horario['24 y 31 de diciembre'] = '10:00 a 14:00';
	return $horario;
}
add_filter( 'biblioteca_horario', 'biblioteca_horario_navidad', 20 );
```

![El filtro propio añade una fila al horario](img/09-filtro-propio.png)

1. El horario que define la función del shortcode.
2. La fila que añade el filtro, sin tocar la función original.

Con `do_action( 'biblioteca_despues_del_horario' );` crearías una **acción** propia. Los grandes plugins (WooCommerce, Yoast SEO, Elementor…) tienen cientos de hooks así: es la forma en que otros plugins se integran con ellos.

## 7. Ver los hooks con Query Monitor

Query Monitor tiene un panel **Ganchos y acciones** con todas las **acciones** que se ejecutaron en la página y las funciones enganchadas a cada una. Los filtros no aparecen en este panel: para comprobar un filtro, mira el resultado en la página.

![Query Monitor › Ganchos y acciones](img/10-qm-ganchos.png)

1. **Componente**: filtra por quién enganchó la función. Elige **Plugin: biblioteca-practicas**.
2. **Gancho**: el nombre del hook (aquí, `wp_footer`). Al filtrar por componente, se ven todas las funciones del hook, y la tuya aparece resaltada.
3. Tu función, con su **prioridad** (10), el archivo y la línea donde está.
4. Cuántas funciones se ven con el filtro y cuántas hay en total en la página.

## 8. Dónde va este código

En un **plugin** (como `biblioteca-practicas.php`) o en el archivo **`functions.php`** de un tema (lección 26). Regla práctica: si la función tiene que ver con el **aspecto**, va en el tema; si tiene que ver con lo que **hace** la web y debe seguir funcionando aunque cambies de tema, va en un plugin.

> **Si la web se queda en blanco o dice «Ha habido un error crítico»**, casi siempre es un error de PHP en lo último que escribiste: falta un `;`, un paréntesis o unas comillas. Vuelve al archivo, corrígelo, guarda y recarga. En una web real, el error aparece en el registro de errores (`WP_DEBUG_LOG`, lección 18) y WordPress te ofrece entrar en el **modo de recuperación**.

## 9. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-19.json). Se abre en la entrada **Abrimos el rincón de lectura del parque**, con Query Monitor activo. El enlace no oculta la barra de Playground, porque vas a usar sus herramientas.

**Antes de empezar: cómo se edita el archivo.**

1. Pulsa **Developer Tools › Files** en la barra de Playground (abajo).
2. Despliega `wp-content › plugins › biblioteca-practicas` y abre `biblioteca-practicas.php`.

   ![El archivo del plugin en Files](img/04-archivo-del-plugin.png)

   1. La ruta del archivo.
   2. El archivo, dentro de la carpeta del plugin.
   3. El hook propio `biblioteca_horario` (apartado 6).
   4. **Save**: guarda los cambios. Sin pulsarlo, no pasa nada.

3. Baja hasta el final: verás el comentario *«Lección 19: hooks (acciones y filtros)»*. Escribe cada función **debajo** de ese comentario.
4. Después de cada paso: **Save**, cierra el panel con **Esc** y pulsa el botón de **recargar** de la barra de Playground (la flecha circular, a la izquierda de la dirección).

**A. Acción `wp_footer`.** Escribe la función `biblioteca_aviso_pie()` del apartado 4. Puedes darle estilo en línea, por ejemplo `style="margin:0;padding:12px;text-align:center;background:#1D2327;color:#F6F7F7"`. Guarda, recarga y baja hasta el final de la entrada.

**B. Filtro `the_content`.** Escribe `biblioteca_nota_entradas()` del apartado 4. Recarga: la nota aparece al final de la entrada. Escribe `/horario/` en la barra de direcciones de Playground y pulsa **Go**: en esa **página** no aparece, gracias al `if`.

**C. Filtro `admin_footer_text`.** Cambia el texto del pie del escritorio:

```php
function biblioteca_pie_escritorio( $texto ) {
	return 'Escritorio de la <strong>Biblioteca del barrio</strong>';
}
add_filter( 'admin_footer_text', 'biblioteca_pie_escritorio' );
```

Ve a `/wp-admin/` y baja hasta el final de la página.

![El pie del escritorio cambiado](img/08-filtro-admin-footer-text.png)

1. El texto que devuelve tu filtro (antes decía «Gracias por crear con WordPress»).
2. La versión de la derecha viene de **otro** filtro, `update_footer`, que no has tocado.

**D. Acción `admin_notices`.** Muestra un aviso, pero **solo** en la portada del escritorio:

```php
function biblioteca_aviso_escritorio() {
	$pantalla = get_current_screen();
	if ( $pantalla && 'dashboard' === $pantalla->id ) {
		echo '<div class="notice notice-info"><p>Recuerda: el club de lectura vuelve el jueves 7 de enero.</p></div>';
	}
}
add_action( 'admin_notices', 'biblioteca_aviso_escritorio' );
```

![El aviso en el escritorio](img/07-accion-admin-notices.png)

1. Tu aviso, con las clases `notice notice-info` del escritorio (azul). Prueba también `notice-success` (verde), `notice-warning` (amarillo) y `notice-error` (rojo).
2. Los avisos de otros plugins usan el **mismo** hook.

Abre **Entradas**: tu aviso no aparece allí.

**E. Quitar un hook del núcleo.** Añade `remove_action( 'wp_head', 'wp_generator' );`. Para comprobarlo, en una entrada abre Query Monitor › **Ganchos y acciones** y, en **Gancho**, elige **head**: busca la fila `wp_head` y comprueba que `wp_generator()` ya no está entre sus funciones.

**F. Usa el hook propio.** Escribe `biblioteca_horario_navidad()` del apartado 6, con prioridad 20. Abre `/horario/`: el horario tiene una fila más.

**G. Míralo todo con Query Monitor.** En `/horario/`, pulsa las cifras de Query Monitor en la barra de herramientas, abre **Ganchos y acciones** y, en **Componente**, elige **Plugin: biblioteca-practicas**. Localiza tu función de `wp_footer` y su prioridad. ¿Por qué no aparecen tus filtros (`the_content`, `biblioteca_horario`)? Porque este panel solo muestra acciones.

Puedes comparar con la [solución en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-19-solucion.json) o leer el [código de la solución](../../playground/codigo/leccion-19/biblioteca-practicas-solucion.php).

## 10. Ejercicio

En el mismo sitio de práctica:

1. Con el filtro `the_title`, añade «📚 » delante del título **solo** de las entradas de la categoría Noticias, y solo en la parte pública. Pista: tu función recibe dos argumentos, `$titulo` y `$id`; engánchala con `add_filter( 'the_title', 'tu_funcion', 10, 2 );` y usa `has_category( 'noticias', $id )` y `! is_admin()`. ¿En cuántos sitios de la portada cambia el título?
2. Con el filtro `body_class`, añade la clase `biblioteca` a la etiqueta `<body>` de todas las páginas. Pista: recibe un **array** de clases; añade la tuya con `$clases[] = 'biblioteca';` y devuélvelo. Compruébalo con el inspector del navegador (clic derecho › **Inspeccionar**) o en Query Monitor › **Plantilla**, en el recuadro **Clases de «Body»**.
3. Crea una **acción propia**: al final de `biblioteca_horario()`, antes del `return`, añade `do_action( 'biblioteca_despues_del_horario' );`. Engancha una función que haga `echo` de un párrafo. ¿Por qué el párrafo no sale debajo del horario, sino en otro sitio de la página? (Pista: el shortcode **devuelve** el HTML; la acción **imprime** en el momento en que se ejecuta.) Arréglalo con un **filtro** propio que reciba el HTML y lo devuelva con el párrafo añadido.
4. Quita tu filtro `the_content` con `remove_filter()` desde otra función enganchada a `init`, y comprueba que la nota desaparece.

## 11. Resumen

- Un **hook** es un punto con nombre donde WordPress deja que tu código intervenga, **sin tocar el núcleo**.
- **Acción** (`do_action` / `add_action`): tu función **hace** algo en ese momento.
- **Filtro** (`apply_filters` / `add_filter`): tu función recibe un valor y lo **devuelve** con `return`, cambiado o no. Nunca hace `echo`.
- `add_action( hook, función, prioridad = 10, argumentos = 1 )`. Número de prioridad más bajo = antes.
- `remove_action()` / `remove_filter()` quitan funciones con el mismo hook, función y prioridad.
- Tus plugins pueden ofrecer **hooks propios**. Pon siempre un **prefijo** a tus funciones y a tus hooks.
- Query Monitor › **Ganchos y acciones** muestra qué hay enganchado a cada acción.

## 12. Autoevaluación

1. ¿Qué diferencia hay entre una acción y un filtro? Pon un ejemplo de cada.
2. Escribes un filtro para `the_content` y, al recargar, las entradas aparecen vacías. ¿Qué has olvidado?
3. ¿Qué pasa si dos plugins crean una función llamada `mostrar_aviso()`? ¿Cómo se evita?
4. Tres funciones están enganchadas a `the_title` con prioridades 5, 10 y 99. ¿En qué orden se ejecutan? ¿Qué título recibe la de prioridad 99?
5. Quieres que un plugin cargue su hoja de estilos en la parte pública. ¿Qué hook usarías?
6. ¿Para qué sirve escribir `apply_filters( 'biblioteca_horario', $horario )` dentro de tu propio plugin?

<details>
<summary>Ver las respuestas</summary>

1. Una acción hace algo en un momento (por ejemplo, `wp_footer` para imprimir un aviso al final de la página). Un filtro cambia un dato y lo devuelve (por ejemplo, `the_content` para añadir una nota al contenido).
2. El `return $contenido;`. Sin él, el filtro devuelve `null` y WordPress muestra el contenido vacío.
3. PHP da un error fatal («Cannot redeclare…») y la web deja de funcionar. Se evita con un prefijo propio en todos los nombres: `biblioteca_mostrar_aviso()`.
4. 5, 10 y 99. La de prioridad 99 recibe el título **ya cambiado** por las otras dos.
5. `wp_enqueue_scripts` (con `wp_enqueue_style()` dentro; lo verás en la lección 26).
6. Para crear un hook propio: otros plugins, o tú mismo desde otro archivo, pueden cambiar el horario con `add_filter()` sin editar esa función.

</details>

---

Fuentes: [Hooks (Plugin Handbook)](https://developer.wordpress.org/plugins/hooks/) · [Acciones](https://developer.wordpress.org/plugins/hooks/actions/) · [Filtros](https://developer.wordpress.org/plugins/hooks/filters/) · [Hooks propios](https://developer.wordpress.org/plugins/hooks/custom-hooks/) · [Referencia de hooks](https://developer.wordpress.org/reference/hooks/) · [Determining the correct hook (Learn WordPress)](https://learn.wordpress.org/lesson/determining-the-correct-hook/) · [Query Monitor](https://wordpress.org/plugins/query-monitor/)
