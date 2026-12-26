# Lección 35: Internacionalización

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» y WP-CLI 3.0.1 (capturas tomadas el 26 de diciembre de 2026)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-35.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-35-solucion.json) · [código del plugin](../../playground/codigo/leccion-35/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

Emily, una voluntaria nueva, ayuda con la agenda. Tiene su escritorio en inglés, pero nuestro plugin le sigue hablando en español. Y peor aún: mezcla los dos idiomas y escribe «10 de February de 2027». Hoy lo arreglarás. Al acabar sabrás:

- Escribir textos que se puedan traducir, en PHP y en JavaScript.
- Resolver los plurales, las fechas y las palabras con dos sentidos.
- Extraer todos los textos con WP-CLI.
- Traducir un archivo `.po` y convertirlo en lo que lee WordPress.
- Distinguir el idioma del sitio, el del usuario y el del contenido.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.7.0 (lección 34) y la terminal de Playground (lección 21). No hace falta Node.js.

## 1. El problema

![El plugin mezcla idiomas](img/03-antes.png)

1. Los títulos y los botones no cambian.
2. La fecha sale a medias: WordPress traduce «febrero», pero los «de» son nuestros.
3. El submenú sigue en español, dentro de un menú en inglés.

Dos palabras largas que verás abreviadas:

| Palabra | Abreviatura | Qué es | Quién lo hace |
|---|---|---|---|
| **Internacionalización** | i18n | Preparar el código para que se pueda traducir | Tú, una vez |
| **Localización** | l10n | Traducirlo a un idioma concreto | Quien traduce, una vez por idioma |

El número es la cantidad de letras que se han quitado: entre la *i* y la *n* hay 18.

### ¿Quién traduce cada cosa?

![Textos de WordPress, del plugin y del contenido](img/02-quien-traduce.png)

Fíjate en la tercera columna. Aunque traduzcas el plugin entero, «Club de lectura» seguirá en español: lo ha escrito una persona y está en la base de datos.

## 2. Lo que ya tienes hecho

Desde la lección 28 escribes los textos así:

```php
__( 'Todas las actividades', 'agenda-barrio' )
```

- El primer dato es el texto **original**. Si no hay traducción, se ve ese.
- El segundo es el **dominio**: dice de qué plugin es. Tiene que ser igual que la carpeta del plugin.

| Función | Qué hace |
|---|---|
| `__()` | **Devuelve** la traducción |
| `_e()` | La **escribe** |
| `esc_html__()`, `esc_attr__()` | La devuelven ya escapada |
| `_x()` | Como `__()`, con una explicación para quien traduce |
| `_n()` | Elige entre singular y plural |

Quedan tres cosas: decir dónde están las traducciones, arreglar los casos difíciles y ocuparse del JavaScript.

### Dónde están las traducciones

Una línea en la cabecera de `agenda-barrio.php`, debajo de `Text Domain`:

```php
 * Text Domain:       agenda-barrio
 * Domain Path:       /languages
```

Con esas dos líneas basta. WordPress carga el archivo del idioma la primera vez que lo necesita.

> **¿Y `load_plugin_textdomain()`?** Lo verás en muchos tutoriales. Desde WordPress 6.8 no hace falta si la cabecera tiene `Text Domain` y `Domain Path`. Los textos de JavaScript usan también esa carpeta desde la 6.9, que es la versión mínima de nuestro plugin.

## 3. Cuatro casos difíciles

### Huecos para los datos

El orden de las palabras cambia en cada idioma. Por eso no se unen trozos:

```php
// Mal: tres trozos sueltos no se pueden traducir.
__( 'Hay ', 'agenda-barrio' ) . $total . __( ' actividades', 'agenda-barrio' );

// Mal: la herramienta que busca los textos no ejecuta PHP. No sabe qué hay en $total.
__( "Hay $total actividades", 'agenda-barrio' );

// Bien: una frase entera, con un hueco.
/* translators: %s: el título de la actividad. */
sprintf( __( 'Duplicar «%s»', 'agenda-barrio' ), $titulo );
```

- `%s` es un hueco para un texto y `%d`, para un número. Con dos o más se numeran: `%1$s`, `%2$s`.
- El comentario **`translators:`** explica qué va en el hueco. Se escribe justo encima.
- Lo que **no** se debe traducir, fuera de la frase: `[agenda_barrio]` entra por un hueco.

### Plurales

```php
sprintf(
	/* translators: %s: cuántas actividades hay. */
	_n( 'Hay %s actividad prevista.', 'Hay %s actividades previstas.', $total, 'agenda-barrio' ),
	number_format_i18n( $total )
)
```

`$total` aparece dos veces: una para **elegir** la frase y otra para **escribir** el número. No lo resuelvas con un `if`: el polaco tiene tres formas y el árabe, seis. `_n()` sabe usarlas.

`number_format_i18n()` pone el separador de cada idioma: 1.234 en español y 1,234 en inglés.

### Fechas

`wp_date()` ya traduce los meses. Pero el **orden** lo decide el formato, así que el formato también se traduce:

```php
/* translators: Formato de fecha de PHP: el día y el mes. Ejemplo: 27 de enero. */
$formato = _x( 'j \d\e F', 'formato de fecha corta', 'agenda-barrio' );
```

En inglés será `F j`, y el resultado, «January 27».

### Palabras con dos sentidos

`_x()` añade un **contexto**. No se ve en pantalla: sirve para que dos textos iguales puedan tener traducciones distintas. «Cerrado» puede ser *Closed*, si es una tienda, o *Locked*, si es un documento.

## 4. Los textos de JavaScript

### En el bloque

No hay que hacer nada. En la lección 34 ya escribiste `__()`, importado de `@wordpress/i18n`, y en `block.json` pusiste `"textdomain": "agenda-barrio"`. WordPress traduce también el título, la descripción y las palabras clave de la ficha.

### En un archivo sin compilar

`dia.js` no pasa por `wp-scripts`. Ahora enseñará «Guardando…» mientras espera, y ese texto se tiene que poder traducir. Hacen falta tres cosas:

```php
wp_enqueue_script(
	'agenda-barrio-dia',
	AGENDA_BARRIO_URL . 'assets/js/dia.js',
	array( 'wp-api-fetch', 'wp-i18n' ), // 1. La herramienta de traducir.
	AGENDA_BARRIO_VERSION,
	true
);

wp_set_script_translations( 'agenda-barrio-dia', 'agenda-barrio' ); // 2. Este archivo tiene traducciones.
```

Y en `dia.js`:

```js
const __ = i18n.__; // 3. El mismo nombre que en PHP.

boton.textContent = __( 'Guardando…', 'agenda-barrio' );
```

> **Sin la segunda, no hay ningún error**: el botón sale en español y ya está. Es el olvido más habitual.

## 5. El camino de una traducción

![Del código al POT, al PO y a los archivos que lee WordPress](img/01-camino.png)

| Archivo | Qué es | ¿Se edita? |
|---|---|---|
| `agenda-barrio.pot` | La **plantilla**: todos los textos, sin traducir | No: se genera |
| `agenda-barrio-en_US.po` | La **traducción** a un idioma | **Sí** |
| `agenda-barrio-en_US.mo` y `.l10n.php` | Lo mismo, preparado para PHP | No: se generan |
| `agenda-barrio-en_US-9ffd….json` | Lo mismo, para un archivo de JavaScript | No: se genera |

**El nombre importa.** Es el dominio, un guion y el código del idioma: `en_US`, `fr_FR`, `pt_BR`, `ca`, `eu`, `gl`. Con `agenda-barrio-en.po` no funciona.

El código raro del `.json` sale de la ruta del archivo de JavaScript. No lo cambies.

### Las órdenes

Desde la carpeta del plugin:

```bash
wp i18n make-pot . languages/agenda-barrio.pot --exclude=src
wp i18n make-mo languages
wp i18n make-php languages
wp i18n make-json languages
```

![make-pot en la terminal de Playground](img/06-terminal.png)

¿Por qué `--exclude=src`? Porque los textos del bloque están dos veces: en `src` y en `build`. WordPress carga `build`, y el `.json` tiene que llevar ese nombre.

`make-pot` también te avisa si a una frase con huecos le falta su comentario `translators:`.

### Cómo es un PO por dentro

```text
#. translators: %s: cuántas actividades hay.
#: includes/escritorio.php:41
msgid "Hay %s actividad prevista."
msgid_plural "Hay %s actividades previstas."
msgstr[0] "There is %s upcoming activity."
msgstr[1] "There are %s upcoming activities."
```

- `msgid` es el original: no se toca. `msgstr` es la traducción.
- `#:` dice de qué archivo sale. `make-json` lo usa para repartir los textos.
- `msgctxt`, si aparece, es el contexto de `_x()`.
- Los huecos se conservan: si hay un `%s`, la traducción también lo lleva.

Puedes editarlo como texto o con [Poedit](https://poedit.net/), un programa gratuito que además crea los archivos `.mo`.

### Cuando cambia el plugin

No se empieza de nuevo. Se repite `make-pot` y se pasan los textos nuevos a cada PO:

```bash
wp i18n update-po languages/agenda-barrio.pot
```

Las traducciones que ya había se quedan. Después, otra vez `make-mo`, `make-php` y `make-json`.

## 6. El resultado

![La misma pantalla, en inglés](img/04-despues.png)

Los títulos de las actividades y los lugares siguen en español: son contenido.

![El bloque en inglés](img/05-bloque.png)

1. El panel, traducido con el `.json`.
2. La vista previa, traducida con PHP: por eso cambia el orden de la fecha.

### El idioma del sitio y el del usuario

| Dónde | Qué idioma se usa | Dónde se elige |
|---|---|---|
| La web pública | El del **sitio** | Ajustes › Generales |
| El escritorio | El del **usuario** | Usuarios › Perfil › Idioma |
| La vista previa del bloque | El del **usuario** | El mismo |

Emily ve «January 13» mientras edita, y las visitas leen «13 de enero» en la web. No es un fallo.

> **Tu original está en español.** Funciona bien para una asociación de aquí. Pero el directorio de WordPress.org da por hecho que el original está en **inglés**, y las traducciones las hace la comunidad en translate.wordpress.org. Lo veremos en la lección 36.

> **Novedad de WordPress 7.2.** En Escritorio › Actualizaciones, las traducciones salen ahora una a una y puedes elegir cuáles instalar.

## 7. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| Todo sigue en español | Falta `Domain Path`, o el nombre del archivo no es `dominio-idioma` | Revisa la cabecera y el nombre |
| Solo falla el JavaScript | Falta el `.json` | Ejecuta `make-json` |
| El bloque va bien y `dia.js` no | Falta `wp_set_script_translations()` | Añádela detrás de `wp_enqueue_script()` |
| Has cambiado el PO y no se nota | WordPress lee antes el `.l10n.php`, y está viejo | Ejecuta también `make-php` |
| Un texto no está en el POT | Va con una variable, o el dominio es otro | Escribe el texto y el dominio entre comillas |
| La fecha sale «27 de January» | El formato no se puede traducir | Ponlo dentro de `_x()` |
| Aviso *Translation loading… was triggered too early* | Hay un `__()` fuera de una función | Muévelo a una función enganchada a `init` o después |
| El plural sale mal | `Plural-Forms`, en la cabecera del PO, no es el de ese idioma | Corrígelo. Poedit lo pone solo |

## 8. Práctica guiada: Agenda del barrio 0.8.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-35.json). Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. Ponte en el lugar de Emily.** En **Usuarios › Perfil**, cambia el **Idioma** a *English (United States)* y guarda. Vuelve a **Agenda**. Apunta todo lo que sigue en español. ¿Qué es del plugin y qué es contenido?

**Paso 2. La carpeta de idiomas.** Añade `Domain Path` a la cabecera, como en la sección 2.

**Paso 3. Las fechas.** En `includes/actividades.php`, cambia el principio de `agenda_barrio_fecha_escrita()`:

```php
function agenda_barrio_fecha_escrita( $fecha, $formato = '' ) {
	if ( '' === $formato ) {
		/* translators: Formato de fecha de PHP: el día y el mes. Ejemplo: 27 de enero. */
		$formato = _x( 'j \d\e F', 'formato de fecha corta', 'agenda-barrio' );
	}
```

El valor por defecto queda vacío porque ahí PHP no permite llamar a una función. Haz lo mismo con el formato de `agenda_barrio_dia_escrito()` y con el de [ficha.php](../../playground/codigo/leccion-35/agenda-barrio/includes/ficha.php).

**Paso 4. Un plural.** En `includes/escritorio.php`, haz que la caja diga cuántas actividades hay en total, con el código de la sección 3. Copia la función `agenda_barrio_pintar_caja()` de [escritorio.php](../../playground/codigo/leccion-35/agenda-barrio/includes/escritorio.php) y léela línea a línea.

**Paso 5. El JavaScript.** Aplica los tres cambios de la sección 4 en `includes/edicion.php` y en [dia.js](../../playground/codigo/leccion-35/agenda-barrio/assets/js/dia.js).

**Paso 6. La plantilla.** En **Developer Tools › Terminal › WP-CLI**:

```bash
wp i18n make-pot wp-content/plugins/agenda-barrio wp-content/plugins/agenda-barrio/languages/agenda-barrio.pot --exclude=src
```

Abre el `.pot` en **Files**. Busca «Hay %s actividad prevista.» y su comentario.

**Paso 7. Tu primera traducción.** En la carpeta `languages`, crea `agenda-barrio-en_US.po`:

```text
msgid ""
msgstr ""
"Content-Type: text/plain; charset=UTF-8\n"
"Language: en_US\n"
"Plural-Forms: nplurals=2; plural=(n != 1);\n"

#: includes/contenido.php:42
msgid "Actividades"
msgstr "Activities"

#: includes/contenido.php:22
#: build/agenda/index.js:1
msgid "Lugar"
msgstr "Place"

#: build/agenda/index.js:1
msgid "Cantidad de actividades"
msgstr "Number of activities"
```

**Paso 8. Convertir.** Ejecuta las tres órdenes, una a una:

```bash
wp i18n make-mo wp-content/plugins/agenda-barrio/languages
wp i18n make-php wp-content/plugins/agenda-barrio/languages
wp i18n make-json wp-content/plugins/agenda-barrio/languages
```

Mira la lista de actividades y el bloque de la página **Agenda**. Hay tres textos en inglés y el resto en español: una traducción incompleta no rompe nada.

**Paso 9. La traducción completa.** Sustituye el PO por [el del plugin](../../playground/codigo/leccion-35/agenda-barrio/languages/agenda-barrio-en_US.po), con sus 68 textos, y repite el paso 8. Abre también la web pública: sigue en español.

**Paso 10. La versión.** Cambia `0.7.0` por `0.8.0` en la cabecera, la constante y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-35/agenda-barrio/readme.txt). Si trabajas en tu ordenador, cámbiala también en `package.json` y `block.json`, añade `"languages"` a la lista `files` y ejecuta `npm run build`. Devuelve tu perfil al español.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-35-solucion.json). El escritorio se abre en inglés; la web, en español.

> **Guarda tu trabajo.** En la próxima lección terminaremos el plugin.

## 9. Ejercicio

1. **Otro idioma.** Traduce diez textos al catalán, al gallego, al euskera o al francés. ¿Qué nombre lleva el archivo? Para probarlo, instala antes el idioma en **Ajustes › Generales**.
2. **Caza de errores.** ¿Qué está mal en cada línea?

   ```php
   echo __( 'Guardar', 'agenda-barrio' );
   __( $mensaje, 'agenda-barrio' );
   sprintf( __( '%s en %s', 'agenda-barrio' ), $titulo, $lugar );
   1 === $n ? __( '1 plaza', 'agenda-barrio' ) : __( 'Varias plazas', 'agenda-barrio' );
   ```

3. **El segundo plugin.** «Biblioteca – Avisos» añade una frase sobre el carné, y en la vista previa de Emily sigue en español. Mira cómo está escrita en su código: ¿por qué no sirve el PO de la agenda? ¿Qué le falta a ese plugin?
4. **Un texto nuevo.** Añade un mensaje al plugin, repite `make-pot` y usa `update-po`. Comprueba que las demás traducciones siguen ahí.
5. **La auditoría.** Ejecuta `wp i18n audit wp-content/plugins/agenda-barrio --exclude=src`. Borra un comentario `translators:` y repite.

## 10. Resumen

- **i18n** es preparar el código; **l10n**, traducirlo.
- Frases enteras, con huecos y comentario `translators:`.
- `_n()` para los plurales, `_x()` para el contexto y para los formatos de fecha.
- `Text Domain` y `Domain Path` en la cabecera. Nada más.
- En JavaScript, `wp-i18n` y `wp_set_script_translations()`. En los bloques es automático.
- POT, la plantilla; PO, lo que traduces; MO, PHP y JSON, lo que lee WordPress.
- Si cambias el PO, ejecuta las tres órdenes.
- El contenido no se traduce solo.

En la lección 36 cerramos el curso: revisarás el plugin de principio a fin y lo dejarás listo para publicar.

## 11. Autoevaluación

1. ¿Qué diferencia hay entre i18n y l10n?
2. ¿Por qué no se puede escribir `__( "Hola, $nombre", 'agenda-barrio' )`?
3. En `_n()`, ¿por qué se pasa el número si ya va en `sprintf()`?
4. Has traducido el PO y nada cambia. ¿Qué falta?
5. El panel del bloque está en español y el resto en inglés. ¿Qué archivo no está?
6. ¿Para qué sirve el comentario `translators:`?
7. Emily ve las fechas en inglés en la vista previa y la web las muestra en español. ¿Es un error?
8. ¿Por qué «Sala de estudio» no aparece en el POT?

<details>
<summary>Ver las respuestas</summary>

1. Con i18n se prepara el código, una sola vez. Con l10n se traduce, una vez por idioma.
2. Porque la herramienta lee el código sin ejecutarlo: no sabe cuánto vale `$nombre`. Se usa `sprintf()` con `%s`.
3. Porque `_n()` lo necesita para elegir la frase. `sprintf()` solo lo escribe.
4. Generar los archivos: `make-mo`, `make-php` y `make-json`.
5. El `.json` de `build/agenda/index.js`.
6. Para explicar a quien traduce qué va en cada hueco. No se ve en pantalla.
7. No. La vista previa usa el idioma del usuario, y la web, el del sitio.
8. Porque es contenido: está en la base de datos, no en el código.

</details>

---

Fuentes: [Internacionalizar un plugin](https://developer.wordpress.org/plugins/internationalization/how-to-internationalize-your-plugin/) · [Mejoras de i18n en WordPress 6.8](https://make.wordpress.org/core/2025/03/12/i18n-improvements-6-8/) · [Mejoras de i18n en WordPress 6.7](https://make.wordpress.org/core/2024/10/21/i18n-improvements-6-7/) · [Domain Path en los scripts](https://core.trac.wordpress.org/ticket/63944) · [i18n en el editor de bloques](https://developer.wordpress.org/block-editor/how-to-guides/internationalization/) · [wp i18n](https://developer.wordpress.org/cli/commands/i18n/) · [Traducciones en la pantalla Actualizaciones](https://core.trac.wordpress.org/changeset/65226)
