# Lección 27: Proyecto: tema completo y distribuible

*Tutorial de WordPress · Bloque 6: Crear plantillas (temas) · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 17 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-27.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-27-solucion.json) · [código del tema](../../playground/codigo/leccion-27/barrio/) · [barrio-1.0.0.zip](../../codigo/barrio-1.0.0.zip) · [índice del curso](../../README.md)

## Objetivos

Barrio funciona, pero solo en una web: la de la Biblioteca. Hoy lo conviertes en un tema que cualquiera puede instalar, entender y traducir. Al acabar sabrás:

- Separar lo que es **del tema** de lo que es **de una web concreta**.
- Hacer que **todos los textos** se puedan traducir, también los de las plantillas HTML.
- Generar los archivos de traducción (`.pot`, `.po` y `.mo`) con WP-CLI.
- Completar `style.css`, `readme.txt`, las licencias y la captura.
- Revisar el tema a mano y con **Theme Check**.
- **Empaquetarlo** en un zip y decidir dónde publicarlo.

Duración: 120 minutos. Necesitas: el enlace de Playground de la práctica (Barrio 0.4.0, tal como quedó en la lección 26) y lo que aprendiste de WP-CLI en la lección 21.

## 1. Qué le falta a Barrio

![Qué lleva un tema listo para distribuir](img/01-que-lleva.png)

Para WordPress, un tema de bloques necesita muy poco: `style.css` y `templates/index.html`. Las personas necesitan más: saber qué es, qué ha cambiado, con qué licencia se usa, y verlo en su idioma.

Los requisitos del directorio de WordPress.org son una buena lista aunque no pienses publicarlo allí. Para un tema de bloques exigen `style.css`, `theme.json`, `templates/index.html`, `readme.txt` y una captura.

## 2. ¿Es del tema o de la web?

Abre `patterns/pie.php` tal como está ahora. Dice «Biblioteca del barrio» y «Calle del Libro, 7». Si un club de ajedrez instala Barrio, su pie llevará la dirección de una biblioteca.

La regla: **el tema pone el diseño y la web pone el contenido**.

| En el tema, ahora | En la versión 1.0.0 |
|---|---|
| El nombre, escrito a mano | Bloque **Título del sitio** |
| La dirección, escrita a mano | Bloque **Descripción corta del sitio** |
| «© 2026 · Tema Barrio, hecho desde cero» | El año y el nombre de cada sitio, con `get_bloginfo( 'name' )` |

La Biblioteca no pierde su dirección: la puede añadir en **Apariencia › Editor › Patrones › Pie de página**. Ese cambio se guarda en su base de datos, no en el tema (lección 22).

> **¿Y el patrón del horario?** Se puede quedar. Un patrón del insertador es un **ejemplo** que cada persona cambia al usarlo. El pie, en cambio, aparece en todas las páginas sin que nadie lo elija.

## 3. Los textos de las plantillas

Desde la lección 25, los textos de los patrones van dentro de funciones como `esc_html_e( 'texto', 'barrio' )`. Las plantillas son archivos **HTML**: no ejecutan PHP, así que ahí no se puede llamar a ninguna función. La plantilla 404 tiene este texto fijo:

```html
<h1 class="wp-block-heading">Esta página no existe</h1>
```

La solución es la misma que usaste con el pie: el texto se lleva a un **patrón**, que es PHP, y la plantilla lo incluye.

`patterns/oculto-404.php`:

```php
<?php
/**
 * Title: Página no encontrada
 * Slug: barrio/oculto-404
 * Inserter: no
 */
?>
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Esta página no existe', 'barrio' ); ?></h1>
<!-- /wp:heading -->
```

`templates/404.html`:

```html
<!-- wp:pattern {"slug":"barrio/oculto-404"} /-->
```

- `Inserter: no` lo esconde del insertador: solo sirve para la plantilla.
- El prefijo `oculto-` no es obligatorio. Ayuda a distinguirlos cuando abres la carpeta.

Algunos textos no están entre etiquetas, sino en los **atributos** de un bloque, como el botón del buscador. Se hace igual, con `esc_attr_x()` o `esc_attr__()`:

```php
<!-- wp:search {"buttonText":"<?php echo esc_attr_x( 'Buscar', 'botón del buscador', 'barrio' ); ?>"} /-->
```

La `x` añade un **contexto**: una pista para quien traduce. «Buscar» en un botón y «Buscar» en una etiqueta pueden ser palabras distintas en otro idioma.

| Función | Qué hace |
|---|---|
| `__()` | Devuelve el texto traducido |
| `esc_html_e()` | Lo escribe, escapado para ir entre etiquetas |
| `esc_attr__()` | Lo devuelve, escapado para ir en un atributo |
| `esc_attr_x()` | Igual, con contexto |

**Textos con datos dentro.** No juntes trozos: en otro idioma el orden puede cambiar. Se escribe la frase entera con huecos y se rellenan con `sprintf()`:

```php
/* translators: 1: año actual, 2: nombre del sitio. */
echo esc_html( sprintf( __( '© %1$s %2$s', 'barrio' ), wp_date( 'Y' ), get_bloginfo( 'name' ) ) );
```

**Lo que se traduce solo.** Los nombres de colores, tamaños, plantillas y variaciones de `theme.json` y `styles/` no necesitan ninguna función. WordPress los busca en las traducciones del tema.

## 4. Del texto a otro idioma

![El camino de un texto hasta otro idioma](img/02-traduccion.png)

**Primero, dile a WordPress dónde mirar.** En `style.css`:

```css
Text Domain:       barrio
Domain Path:       /languages
```

El **dominio** (`barrio`) es el mismo que has puesto en cada función y tiene que coincidir con el nombre de la carpeta del tema. Desde WordPress 6.8 basta con esto. Barrio admite la 6.7, así que añade una línea a `barrio_soportes()`:

```php
load_theme_textdomain( 'barrio', get_template_directory() . '/languages' );
```

**Después, saca la lista de textos** desde la Terminal de Playground, en la pestaña WP-CLI:

```bash
wp i18n make-pot wp-content/themes/barrio wp-content/themes/barrio/languages/barrio.pot
```

![Generar el archivo .pot en la Terminal](img/03-make-pot.png)

1. **Developer Tools › Terminal**, con la pestaña **WP-CLI** marcada.
2. El comando: primero la carpeta del tema y después el archivo que quieres crear.
3. El resultado. En Barrio encuentra 74 textos.

**Traduce.** Copia `barrio.pot` con el nombre del idioma, `en_US.po`, y rellena cada `msgstr`:

```
#: patterns/oculto-404.php:10
msgid "Esta página no existe"
msgstr "This page does not exist"
```

Puedes hacerlo a mano o con un programa como [Poedit](https://poedit.net/).

**Compila** el archivo que lee WordPress:

```bash
wp i18n make-mo wp-content/themes/barrio/languages
```

> **El nombre importa.** Dentro de la carpeta del tema, el archivo se llama solo con el idioma: `en_US.mo`. Si lo llamas `barrio-en_US.mo`, WordPress no lo encuentra y no avisa. Ese otro nombre es el que se usa en `wp-content/languages/themes/`.

**Compruébalo** cambiando el idioma en **Ajustes › Generales › Idioma del sitio**:

![La página 404 en inglés](img/04-ingles.png)

1. Los textos del tema, en inglés.
2. El nombre y la descripción del sitio no cambian: son contenido.
3. El menú tampoco. Traducir el contenido es trabajo de un plugin multilingüe.

> **¿En qué idioma se escribe el original?** Barrio está escrito en español y traducido al inglés. Si quieres que lo traduzcan voluntarios de todo el mundo, escribe el original en inglés, que es lo habitual.

## 5. La ficha del tema: style.css

```css
Version:           1.0.0
Update URI:        https://github.com/AntoniaPuertas/wordpress
Tags:              blog, education, news, one-column, wide-blocks, block-patterns,
                   block-styles, full-site-editing, style-variations, translation-ready
```

(En el archivo, las etiquetas van en una sola línea.)

- **Version.** Tres números. Cambia el tercero si arreglas algo, el segundo si añades algo y el primero si algo que ya usaba la gente deja de funcionar igual. `1.0.0` significa «ya se puede usar en serio».
- **Tags.** Salen de una [lista cerrada](https://make.wordpress.org/themes/handbook/review/required/theme-tags/), en inglés y con un máximo de tres temáticas (`blog`, `education`, `news`).
- **Update URI.** WordPress busca actualizaciones por el nombre de la carpeta. Si mañana alguien publica otro tema llamado `barrio` en WordPress.org, tu web podría ofrecerte **su** versión. Esta línea dice que el tuyo viene de otro sitio.

![Los detalles del tema](img/06-detalles.png)

1. `screenshot.png`.
2. La versión.
3. La descripción de `style.css`.
4. Las etiquetas, traducidas por WordPress.

**La captura** mide como máximo 1200 × 900 píxeles, con proporción 4:3, y enseña **el tema de verdad**, no un anuncio. La de Barrio es una foto de su portada. Guárdala con pocos colores para que pese poco: la nuestra ocupa 27 KB.

## 6. readme.txt y las licencias

`readme.txt` tiene un formato propio: los títulos van entre signos `=`.

```
=== Barrio ===
Contributors: bibliotecadelbarrio
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.4
License: GPLv2 or later

Descripción de una línea (150 caracteres como máximo).

== Description ==
== Frequently Asked Questions ==

== Changelog ==
= 1.0.0 =
* Todos los textos se pueden traducir.

== Copyright ==
```

En el **Changelog** escribe lo que nota quien usa el tema, no lo que has tocado en el código. «Los enlaces del pie se leen bien sobre el fondo oscuro» ayuda. «Cambiado footer.html» no.

**Las licencias.** Para distribuir un tema en WordPress.org, todo lo que lleva dentro tiene que ser compatible con la **GPL**: código, fuentes, iconos e imágenes. Por cada cosa que no has hecho tú, anota en `readme.txt` el autor, la licencia y de dónde sale.

Barrio incluye dos fuentes con la licencia SIL Open Font License. Esa licencia pide que su texto **viaje con las fuentes**, y por eso está en `assets/fonts/OFL.txt`.

## 7. Revisar

### A mano

| Qué | Cómo |
|---|---|
| Todas las plantillas | Abre la portada, una página, una entrada con comentarios, una categoría, una búsqueda con y sin resultados y una dirección que no exista |
| El móvil | Estrecha la ventana. Nada se sale por la derecha |
| Solo con teclado | Recorre la página con Tab. Siempre se ve dónde estás |
| El contraste | 4,5 a 1 como mínimo en el texto normal, también en las variaciones |
| Un sitio vacío | Actívalo en un WordPress recién instalado, sin menú ni portada |
| Los errores | Query Monitor (lección 18) sin avisos de PHP |

En Barrio, esta revisión encontró un fallo que llevaba ahí desde la lección 24: si añades un enlace al pie, sale en azul sobre el fondo oscuro, con un contraste de **2,8 a 1**. Se arregla en `parts/footer.html`, dando al grupo su propio color de enlace: pasa a **14,8 a 1**.

### Con Theme Check

**Theme Check** es el plugin del equipo de Temas de WordPress.org. Pasa las mismas pruebas automáticas que el directorio. Instálalo y ve a **Apariencia › Theme Check**:

![El resultado de Theme Check](img/05-theme-check.png)

1. Elige el tema y pulsa **Check it!**
2. El número de pruebas.
3. **REQUIRED**: hay que arreglarlo para entrar en el directorio.
4. **INFO**: solo informa. También existen **WARNING** y **RECOMMENDED**.

Barrio tiene un REQUIRED, y lo vamos a **dejar**. El mensaje dice que `Update URI` es solo para temas que se distribuyen fuera del directorio, y eso es justo lo que hacemos. Si algún día lo envías a WordPress.org, borra esa línea.

> **Una herramienta no decide por ti.** Theme Check no sabe dónde vas a publicar el tema, y tampoco vio el problema de contraste. Lee cada mensaje y entiende por qué sale.

## 8. Empaquetar

Un tema se distribuye en un **zip con una carpeta dentro**, y la carpeta se llama como el tema:

```
barrio-1.0.0.zip
└── barrio/
    ├── style.css
    ├── theme.json
    └── …
```

**Desde el editor del sitio.** No hace falta instalar nada:

![Exportar el tema desde el editor](img/07-exportar.png)

1. **Opciones** (⋮), en **Apariencia › Editor** con una plantilla abierta.
2. **Exportar**. Se descarga `barrio.zip`.

Ten en cuenta dos cosas:

- **Incluye los cambios hechos en el editor.** Las plantillas y los estilos que hayas guardado en esa web pasan a los archivos. Es muy útil si diseñas en el editor. No lo es si la web tiene cosas que son solo suyas.
- **Los archivos van sueltos, sin la carpeta.** WordPress usa entonces el nombre del zip para crearla. Si el navegador lo guarda como `barrio (1).zip`, el tema se instala aparte, como si fuera otro. Para publicarlo, descomprímelo en una carpeta `barrio` y comprime la carpeta.

**Desde tu ordenador**, si el tema está en su propio repositorio de Git (lección 21):

```bash
git archive --prefix=barrio/ --output=barrio-1.0.0.zip HEAD
```

Solo entra lo que está en Git, así que `node_modules` y los archivos ignorados se quedan fuera. WP-CLI tiene un comando parecido, `wp dist-archive`, que se instala aparte y lee en `.distignore` qué debe excluir.

**La prueba que no se puede saltar:** instala el zip en un WordPress limpio. Si se te olvidó un archivo, lo verás ahí y no en la web de otra persona.

## 9. Publicar y actualizar

![Dónde publicar el tema](img/08-donde-publicar.png)

Para enviarlo al **directorio**: entra en [wordpress.org/themes/upload](https://wordpress.org/themes/upload/) con tu cuenta, confirma que cumples los requisitos y sube el zip. Pasa primero una revisión automática y después la de una persona, que te escribe si hay algo que cambiar.

**Cuando saques la siguiente versión:** cambia `Version` en `style.css`, añade su apartado al Changelog, vuelve a generar el `.pot`, pasa la revisión y crea el zip nuevo. Al subirlo en **Temas › Añadir tema › Subir tema**, WordPress avisa de que el tema ya está instalado, compara las dos versiones y te deja reemplazarlo.

> Quien haya cambiado archivos del tema a mano **pierde esos cambios** al actualizar. Los del editor del sitio se conservan, porque están en la base de datos. Para lo demás está el tema hijo de la lección 22.

## 10. Práctica guiada: Barrio 1.0.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-27.json). Se abre en **Apariencia › Temas**. Edita los archivos de `wp-content/themes/barrio` en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. Mide el punto de partida.** En la Terminal, pestaña WP-CLI, ejecuta `wp plugin install theme-check --activate`. Ve a **Apariencia › Theme Check** y pulsa **Check it!** No hay errores, pero te avisa de que faltan las etiquetas. Fíjate también en la captura: el menú tiene dos palabras montadas.

**Paso 2. El pie.** Sustituye [patterns/pie.php](../../playground/codigo/leccion-27/barrio/patterns/pie.php) y [parts/footer.html](../../playground/codigo/leccion-27/barrio/parts/footer.html). Recarga la portada: el pie muestra ahora el nombre y la descripción del sitio.

**Paso 3. La plantilla 404.** Escribe tú `patterns/oculto-404.php`, con el título, el párrafo y el buscador. Deja en `templates/404.html` solo el bloque `wp:pattern` dentro de `<main>`. Compruébalo en `/noexiste`.

**Paso 4. Los demás textos.** Copia los otros patrones [oculto-…](../../playground/codigo/leccion-27/barrio/patterns/) (buscador, extracto, sin resultados y navegación de entradas) y las plantillas [index, archive, search y single](../../playground/codigo/leccion-27/barrio/templates/). Prueba `/?s=enero` y `/?s=zzz`.

**Paso 5. La lista de textos.** Añade `Domain Path` a `style.css` y `load_theme_textdomain()` a `functions.php`. Ejecuta `wp i18n make-pot` como en el apartado 4 y abre `languages/barrio.pot`.

**Paso 6. Traduce cinco textos.** Crea `languages/en_US.po`, pega el contenido de `barrio.pot` y traduce los tres textos de la 404 y las dos palabras «Buscar». Ejecuta `wp i18n make-mo`. Cambia el idioma del sitio a **English (United States)** y abre `/noexiste`. Después vuelve al español. La traducción completa es [en_US.po](../../playground/codigo/leccion-27/barrio/languages/en_US.po).

**Paso 7. La ficha.** Completa [style.css](../../playground/codigo/leccion-27/barrio/style.css) y [readme.txt](../../playground/codigo/leccion-27/barrio/readme.txt), y añade [OFL.txt](../../playground/codigo/leccion-27/barrio/assets/fonts/OFL.txt). Cambia la versión a `1.0.0` y mira **Temas › Detalles del tema**.

**Paso 8. Revisa.** Repite la tabla del apartado 7 y vuelve a pasar Theme Check. Solo debe quedar el aviso de `Update URI`.

**Paso 9. El zip.** Abre **Apariencia › Editor › Plantillas**, entra en una y usa **Opciones › Exportar**. Descomprime el archivo y comprueba que está todo.

**Paso 10. La prueba final.** Abre un [WordPress limpio en español](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/curso-base.json) en otra pestaña, sube tu zip en **Temas › Añadir tema › Subir tema** y actívalo.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-27-solucion.json): instala Barrio desde [barrio-1.0.0.zip](../../codigo/barrio-1.0.0.zip).

## 11. Ejercicio

1. **Tu idioma.** Traduce Barrio al catalán (`ca.po`), al gallego (`gl_ES.po`), al euskera (`eu.po`) o al idioma que prefieras. Empieza por los textos que ve quien visita la web.
2. **La dirección de la Biblioteca.** Añádela al pie desde el editor del sitio. Después exporta el tema y mira `parts/footer.html` dentro del zip. ¿Qué ha pasado? ¿Publicarías ese zip?
3. **Barrio 1.0.1.** Arregla o mejora algo pequeño, cambia la versión, escribe el Changelog y crea el zip. Súbelo encima de la 1.0.0.
4. **Para el directorio.** Haz la lista de lo que habría que cambiar para enviar Barrio a WordPress.org. Usa los [requisitos](https://make.wordpress.org/themes/handbook/review/required/).
5. **Tu propio tema.** Copia Barrio con otro nombre. ¿En cuántos sitios aparece «barrio»? Haz la lista **antes** de empezar a cambiarlos.

## 12. Resumen

- El tema pone el diseño; la web, el contenido. Nada de nombres ni direcciones escritos a mano.
- Las plantillas HTML no ejecutan PHP: sus textos van en **patrones ocultos** con `Inserter: no`.
- `.pot` es la lista, `.po` la traducción y `.mo` lo que lee WordPress. En la carpeta del tema se llama solo con el idioma: `en_US.mo`.
- `style.css` y `readme.txt` son la ficha del tema: versión, etiquetas, cambios y licencias.
- Las fuentes y las imágenes también tienen licencia. Anótala.
- **Theme Check** hace las pruebas automáticas; el móvil, el teclado y el contraste los miras tú.
- El zip lleva dentro **una carpeta con el nombre del tema**. Pruébalo siempre en un WordPress limpio.
- `Update URI`, si lo distribuyes por tu cuenta. Sin ella, si va al directorio.

Con esto termina el bloque 6. Has pasado de un tema hijo a un tema propio que cualquiera puede instalar. En la lección 28 empieza el bloque 7, con la anatomía de un **plugin**.

## 13. Autoevaluación

1. ¿Por qué no se puede escribir `esc_html_e()` en `templates/404.html`?
2. Has creado `languages/barrio-en_US.mo` y la web sigue en español. ¿Qué pasa?
3. ¿Qué diferencia hay entre `.pot` y `.po`?
4. El sitio está en inglés y el menú sigue en español. ¿Es un error del tema?
5. Theme Check muestra un REQUIRED por `Update URI`. ¿Lo quitas?
6. Exportas el tema desde el editor y el zip se guarda como `barrio (1).zip`. ¿Qué problema puede dar?
7. Usas una foto de internet en `screenshot.png`. ¿Qué tienes que comprobar?
8. Publicas una versión nueva y olvidas cambiar `Version`. ¿Qué consecuencias tiene?

<details>
<summary>Ver las respuestas</summary>

1. Porque es un archivo HTML y WordPress no ejecuta el PHP que lleva dentro. El texto va en un patrón y la plantilla lo incluye con `wp:pattern`.
2. El nombre. Dentro de la carpeta del tema tiene que llamarse `en_US.mo`.
3. El `.pot` es la lista de textos sin traducir y hay uno por tema. El `.po` es una copia traducida y hay uno por idioma.
4. No. El menú es contenido de la web. El tema solo traduce sus propios textos.
5. Depende. Si lo distribuyes por tu cuenta, se queda. Si lo envías al directorio de WordPress.org, se quita.
6. Los archivos van sueltos en el zip y WordPress crea la carpeta con el nombre del archivo. El tema se instala aparte, como si fuera otro.
7. Que su licencia sea compatible con la GPL, y anotar el autor, la licencia y el origen en `readme.txt`. Lo más sencillo es que la captura enseñe solo el tema.
8. WordPress no sabe que hay una versión nueva, y los navegadores siguen usando el CSS y el JavaScript guardados, porque `?ver=` no cambia (lección 26).

</details>

---

Fuentes: [Requisitos del directorio de temas](https://make.wordpress.org/themes/handbook/review/required/) · [Theme Check](https://wordpress.org/plugins/theme-check/) · [Internacionalización (Theme Handbook)](https://developer.wordpress.org/themes/advanced-topics/internationalization/) · [Traducciones en WordPress 6.8](https://make.wordpress.org/core/2025/03/12/i18n-improvements-6-8/) · [Publicar un tema](https://developer.wordpress.org/themes/releasing-your-theme/) · [Enviar un tema a WordPress.org (Learn WordPress)](https://learn.wordpress.org/lesson/submitting-your-theme-to-wordpress-org/) · [wp i18n](https://developer.wordpress.org/cli/commands/i18n/) · [wp dist-archive](https://github.com/wp-cli/dist-archive-command) · [Código de WordPress 7.2: exportar el tema, en block-template-utils.php](https://github.com/WordPress/wordpress-develop/blob/7.2/src/wp-includes/block-template-utils.php)
