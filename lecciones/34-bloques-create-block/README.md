# Lección 34: Bloques con @wordpress/create-block

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince» y @wordpress/create-block 5.4.1 (capturas tomadas el 26 de diciembre de 2026 en Playground)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-34.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-34-solucion.json) · [código del plugin](../../playground/codigo/leccion-34/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

Marisa quiere poner la agenda en una página nueva. Para hacerlo tiene que recordar `[agenda_barrio cantidad="2" lugar="Sala de estudio"]`, sin una comilla de menos, y publicar para ver cómo queda. Hoy le darás un **bloque**: lo busca, elige en un panel y ve el resultado al momento. Al acabar sabrás:

- Crear un bloque sencillo **solo con PHP**.
- Generar el código inicial con `@wordpress/create-block`.
- Entender qué hace cada archivo y la diferencia entre `src` y `build`.
- Guardar los ajustes en **atributos** y mostrarlos en el panel lateral.
- Pintar el bloque con PHP en `render.php`.
- Añadir colores y espacios con `supports`.
- Compilar el plugin y crear su ZIP.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.6.0 (lección 33) y un ordenador con Node.js 26 y un editor de código (lección 21). Si hoy no tienes ordenador, puedes hacer en Playground el paso 1 y el 9.

## 1. Tres formas de ofrecer lo mismo

| | Shortcode | Bloque solo con PHP | Bloque con JavaScript |
|---|---|---|---|
| Cómo se usa | Se escribe entre corchetes | Se elige y se rellena un panel | Se elige y se rellena un panel |
| Vista previa | No | Sí | Sí |
| Controles | Ninguno | Los pone WordPress: texto, número, casilla y lista fija | Los que tú quieras |
| Se compila | No | No | Sí, con Node.js |
| Desde | Siempre | WordPress 7.0 | WordPress 5.0 |

Nuestro bloque necesita una lista de **lugares que cambia** cada vez que alguien crea uno. Eso pide JavaScript. Pero empezaremos por el camino corto, porque muchas veces basta.

## 2. Un bloque solo con PHP

Desde WordPress 7.0, un bloque puede nacer sin una línea de JavaScript:

```php
function agenda_barrio_bloque_de_prueba() {
	register_block_type(
		'agenda-barrio/prueba',
		array(
			'title'           => 'Agenda de prueba',
			'icon'            => 'calendar-alt',
			'attributes'      => array(
				'titulo'   => array( 'type' => 'string', 'default' => '', 'label' => 'Título' ),
				'cantidad' => array( 'type' => 'integer', 'default' => 3, 'label' => 'Cantidad' ),
			),
			'supports'        => array( 'autoRegister' => true ),
			'render_callback' => 'agenda_barrio_pintar_prueba',
		)
	);
}
add_action( 'init', 'agenda_barrio_bloque_de_prueba' );

function agenda_barrio_pintar_prueba( $atributos ) {
	return '<div ' . get_block_wrapper_attributes() . '>' . agenda_barrio_shortcode( $atributos ) . '</div>';
}
```

![Un bloque hecho solo con PHP](img/03-solo-php.png)

1. La vista previa es la lista de siempre: la pinta la función del shortcode.
2. Los dos controles los ha creado WordPress a partir de `type` y `label`.

- **`autoRegister`** le pide a WordPress que haga él la parte del editor.
- **`render_callback`** es la función que devuelve el HTML.
- El nombre lleva siempre dos partes: `quién/qué`, en minúsculas.

> **Cuándo te basta.** Un aviso, una lista automática, un dato con dos o tres ajustes. No sirve si quieres escribir dentro del bloque, elegir imágenes o meter otros bloques dentro.

## 3. Tu código y el que usa WordPress

El bloque con JavaScript se escribe en un lenguaje cómodo para ti, **JSX**, que el navegador no entiende. Hace falta traducirlo.

![De src a build](img/01-src-build.png)

- En **`src`** escribes tú.
- **`build`** la genera un programa. No la edites: cada compilación la sustituye.
- WordPress solo mira `build`.

Dos paquetes oficiales hacen el trabajo:

- **`@wordpress/create-block`** genera los archivos iniciales. Se usa una vez por bloque.
- **`@wordpress/scripts`** traduce y comprime. Se usa todos los días:

| Orden | Qué hace |
|---|---|
| `npm start` | Compila cada vez que guardas. Se deja abierta y se para con **Ctrl + C** |
| `npm run build` | Compila una vez, con los archivos comprimidos. Es la versión que se entrega |
| `npm run zip` | Crea el ZIP para instalar |

### Lo que genera create-block

Desde la carpeta `src` de tu plugin:

```bash
npx @wordpress/create-block@latest agenda --no-plugin --variant dynamic --namespace agenda-barrio --title "Agenda del barrio" --textdomain agenda-barrio
```

- **`npx`** descarga la herramienta y la ejecuta, sin instalarla.
- **`agenda`** es el nombre del bloque y de su carpeta.
- **`--no-plugin`** crea solo el bloque. Sin esta opción genera un plugin entero, que es lo cómodo cuando empiezas de cero.
- **`--variant dynamic`** prepara un bloque que se pinta con PHP.

| Archivo | Para qué | ¿Lo usamos? |
|---|---|---|
| `block.json` | La ficha del bloque | Sí |
| `index.js` | Da de alta el bloque en el editor | Sí |
| `edit.jsx` | Lo que se ve en el editor | Sí |
| `render.php` | Lo que se ve en la web | Sí |
| `style.scss` | Estilos del editor y de la web | No: ya tenemos `agenda.css` |
| `editor.scss` | Estilos solo del editor | No |
| `view.js` | JavaScript de la web pública | No |

En muchos tutoriales verás `edit.js` en vez de `edit.jsx`. Es el mismo archivo con el nombre anterior.

## 4. block.json: la ficha

```json
{
	"$schema": "https://schemas.wp.org/trunk/block.json",
	"apiVersion": 3,
	"name": "agenda-barrio/agenda",
	"version": "0.7.0",
	"title": "Agenda del barrio",
	"category": "widgets",
	"icon": "calendar-alt",
	"description": "Muestra las próximas actividades.",
	"keywords": [ "actividades", "eventos", "calendario" ],
	"textdomain": "agenda-barrio",
	"attributes": {
		"titulo": { "type": "string", "default": "" },
		"cantidad": { "type": "integer", "default": 3 },
		"lugar": { "type": "string", "default": "" }
	},
	"example": { "attributes": { "cantidad": 2 } },
	"supports": {
		"html": false,
		"align": [ "wide", "full" ],
		"color": { "background": true, "text": true, "link": true },
		"spacing": { "margin": true, "padding": true }
	},
	"editorScript": "file:./index.js",
	"style": "agenda-barrio",
	"render": "file:./render.php"
}
```

- **`name`** no se cambia nunca una vez publicado: es lo que queda escrito en las páginas.
- **`keywords`** son otras palabras con las que se encuentra en el insertador.
- **`attributes`** son los datos que recuerda cada bloque. Cada uno necesita su tipo.
- **`example`** es la muestra que aparece al pasar el ratón por el insertador.
- **`style`** lleva aquí el nombre del CSS que registramos en la lección 29. Así el bloque y el shortcode comparten estilos.
- **`$schema`** hace que tu editor de código te avise de los errores. JSON no admite comentarios ni una coma detrás del último elemento.

Para que WordPress encuentre los bloques, un archivo nuevo, `includes/bloque.php`:

```php
function agenda_barrio_registrar_bloques() {
	if ( ! file_exists( AGENDA_BARRIO_DIR . 'build/blocks-manifest.php' ) ) {
		return;
	}

	wp_register_block_types_from_metadata_collection(
		AGENDA_BARRIO_DIR . 'build',
		AGENDA_BARRIO_DIR . 'build/blocks-manifest.php'
	);
}
add_action( 'init', 'agenda_barrio_registrar_bloques' );
```

`blocks-manifest.php` es una lista con las fichas de todos tus bloques. La crea la opción `--blocks-manifest` al compilar. Si mañana haces otro bloque, aparece solo.

## 5. render.php: lo que ve la visita

```php
<div <?php echo get_block_wrapper_attributes(); ?>>
	<?php echo agenda_barrio_shortcode( $attributes ); ?>
</div>
```

Dos líneas, porque la lista ya sabías pintarla. Nuestros atributos se llaman igual que los del shortcode: `titulo`, `cantidad` y `lugar`.

- **`$attributes`** ya existe dentro de este archivo. Trae los ajustes del bloque.
- **`get_block_wrapper_attributes()`** escribe la clase del bloque, sus colores y sus espacios. **Sin ella, los ajustes de diseño no hacen nada en la web.**
- Todo lo que escribas aquí se escapa, como siempre. La función del shortcode ya lo hace, y `get_block_wrapper_attributes()` también.

### Un bloque dinámico no guarda HTML

![Qué se guarda y qué se pinta](img/02-dinamico.png)

En la página solo queda un comentario con los ajustes. Por eso la agenda está siempre al día, y si mejoras `render.php` cambian a la vez todas las páginas.

Un bloque **estático**, como Párrafo, guarda su HTML con una función `save`. Es lo adecuado cuando el contenido lo escribe una persona y no cambia solo.

## 6. edit.jsx: lo que ve quien edita

Es una función que recibe los atributos y devuelve lo que se ve. Esta es la versión corta, con un solo control:

```jsx
export default function Edit( { attributes, setAttributes } ) {
	const { titulo } = attributes;

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Qué se muestra', 'agenda-barrio' ) }>
					<TextControl
						label={ __( 'Título', 'agenda-barrio' ) }
						value={ titulo }
						onChange={ ( valor ) => setAttributes( { titulo: valor } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<div { ...useBlockProps() }>
				<Disabled>
					<ServerSideRender
						block={ metadata.name }
						attributes={ attributes }
						skipBlockSupportAttributes
					/>
				</Disabled>
			</div>
		</>
	);
}
```

Cuatro reglas para leer JSX:

- Parece HTML, pero está dentro de JavaScript. Las etiquetas con mayúscula son piezas ya hechas.
- Entre llaves `{ }` va JavaScript.
- La función devuelve **un solo** elemento. `<>` y `</>` agrupan sin añadir nada.
- Toda etiqueta se cierra: `<TextControl />`.

Y las piezas:

| Pieza | Para qué |
|---|---|
| `attributes` | Lo que está guardado |
| `setAttributes` | La única forma de cambiarlo. Al llamarla, el bloque se vuelve a pintar |
| `InspectorControls` | Lo que va dentro aparece en el panel lateral |
| `useBlockProps()` | Convierte tu `div` en un bloque que se puede seleccionar. Es la pareja de `get_block_wrapper_attributes()` |
| `ServerSideRender` | Le pide a PHP el HTML y lo enseña |
| `Disabled` | Evita que un clic abra los enlaces mientras editas |

![El bloque y sus ajustes](img/04-ajustes.png)

1. El bloque seleccionado, con su vista previa.
2. Los tres atributos: `TextControl`, `RangeControl` y `SelectControl`.
3. La pestaña de estilos, que veremos en la sección 7.

### La lista de lugares

```jsx
const { records: lugares } = useEntityRecords( 'taxonomy', 'agenda_lugar', {
	per_page: 100,
} );
```

`useEntityRecords` lee la API REST que conociste en la lección 33. Mientras llega la respuesta, `lugares` está vacío, y por eso el código completo escribe `lugares ?? []`.

> **¿Es ServerSideRender la mejor vista previa?** Para bloques nuevos, la documentación recomienda pedir los datos a la API REST y pintarlos con JavaScript: responde más rápido y no hace una petición por cada cambio. Lo usamos porque nuestra lista ya está hecha en PHP y así se ve también lo que añaden otros plugins con los ganchos de la lección 31, como la frase del carné. En el ejercicio 5 harás la otra versión.

## 7. supports: diseño sin programar

![La pestaña Estilos](img/05-estilos.png)

Fondo, texto, enlaces, relleno y margen. No has escrito ningún control: aparecen porque lo pide `supports` y usan los colores y espacios de **tu tema**.

1. `"color"` da el fondo, el texto y los enlaces.
2. `"spacing"` da el relleno y el margen.

`"align"` añade los anchos amplio y completo. `"html": false` quita la opción **Editar como HTML**, que en un bloque dinámico no tiene sentido.

Y así queda en la web:

![La página Agenda con dos bloques](img/06-web.png)

## 8. Compilar y entregar

`package.json` es la ficha de tu proyecto para Node.js:

```json
{
	"name": "agenda-barrio",
	"version": "0.7.0",
	"private": true,
	"scripts": {
		"start": "wp-scripts start --blocks-manifest",
		"build": "wp-scripts build --blocks-manifest",
		"zip": "wp-scripts plugin-zip"
	},
	"devDependencies": {
		"@wordpress/scripts": "^38.0.1"
	},
	"files": [ "assets", "build", "includes", "src", "templates", "agenda-barrio.php", "uninstall.php" ]
}
```

> **No olvides `files`.** Sin esa lista, `npm run zip` mete solo las carpetas habituales y deja fuera `assets` y `templates`. El plugin se instala, pero sin estilos y sin la ficha de actividad.

| Carpeta | ¿Va en el ZIP? | ¿Va en Git? |
|---|---|---|
| `src` | Sí, para que se pueda leer tu código | Sí |
| `build` | **Sí**: es la que usa WordPress | Aquí sí, para que Playground funcione. Muchos proyectos no la suben |
| `node_modules` | **Nunca**: son cientos de megas | No. Va en `.gitignore` |

Quien instala tu plugin no necesita Node.js.

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| Cambias el código y no pasa nada | `npm start` no está en marcha | Arráncalo y recarga el editor |
| El bloque no sale en el insertador | Falta `build`, o `bloque.php` no se carga | Ejecuta `npm run build` y revisa el `require_once` |
| Un aviso de que tu sitio no reconoce el bloque, y en la web no sale nada | La página tiene el bloque, pero el plugin no lo ha registrado | Lo mismo. Los ajustes no se han perdido |
| `Can't resolve './editor.scss'` | Has borrado un archivo que otro sigue importando | Quita la línea `import` |
| «Error loading block: Invalid block», o su traducción | Falta `render` en `block.json` | Añádelo y compila |
| La vista previa habla de un error crítico (*critical error*) | Hay un fallo de PHP en `render.php` | Mira el registro de errores |
| El fondo se ve en el editor y no en la web | Falta `get_block_wrapper_attributes()` | Escríbela en el `div` |
| Editas `build` y luego desaparece | Se ha vuelto a compilar | Edita siempre `src` |
| `npm` se queja de la versión de Node.js | Es antigua: `wp-scripts` 38 pide la 22.22, la 24.15 o la 26 | `node -v` y actualiza |

El texto exacto de los avisos puede cambiar con el idioma y la versión.

## 10. Práctica guiada: Agenda del barrio 0.7.0

**Paso 1. Un bloque sin compilar.** Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-34.json). En **Developer Tools › Files**, pega el código de la sección 2 al final de `agenda-barrio.php` y pulsa **Save**. Edita la página **Agenda**, busca «prueba» en el insertador y añade el bloque. Cambia el título y la cantidad. Después, borra el bloque y el código: era solo una prueba.

**Paso 2. El proyecto, en tu ordenador.** Descarga el [repositorio](https://github.com/AntoniaPuertas/wordpress) con **Code › Download ZIP** y copia la carpeta `playground/codigo/leccion-33/agenda-barrio` donde guardes tus proyectos. También vale tu propio plugin. Abre la carpeta en tu editor de código y crea dentro el `package.json` de la sección 8. En la terminal, dentro de esa carpeta:

```bash
node -v
npm install
```

La primera vez tarda unos minutos. Aparece `node_modules`: no la toques. Crea también un archivo `.gitignore` con la línea `node_modules/`.

**Paso 3. El código inicial.** Crea la carpeta `src`, entra en ella y ejecuta create-block. Si pregunta si puede instalar el paquete, responde `y`:

```bash
mkdir src
cd src
npx @wordpress/create-block@latest agenda --no-plugin --variant dynamic --namespace agenda-barrio --title "Agenda del barrio" --textdomain agenda-barrio
cd ..
```

Abre los siete archivos y búscalos en la tabla de la sección 3.

**Paso 4. Verlo funcionar.** Crea `includes/bloque.php` con el código de la sección 4. Empieza por `<?php` y la comprobación de `ABSPATH`, como los demás. Cárgalo en `agenda-barrio.php`, después de `ficha.php`:

```php
require_once AGENDA_BARRIO_DIR . 'includes/bloque.php';
```

Ahora, dos terminales abiertas en la carpeta del plugin. En la primera, el compilador; en la segunda, un WordPress de prueba:

```bash
npm start
```

Y en la segunda terminal:

```bash
npx @wp-playground/cli@latest start
```

El segundo abre WordPress en tu navegador con el plugin ya activado. Crea dos o tres actividades en **Agenda**. Luego crea una página y añade el bloque «Agenda del barrio». Verás un texto de ejemplo en inglés, con un fondo azul: el de create-block.

> **¿No arranca el segundo?** Compila con `npm run build`, crea el ZIP con `npm run zip` y súbelo a [Playground](https://playground.wordpress.net/) en **Plugins › Añadir plugin › Subir plugin**. Es más lento, porque hay que repetirlo con cada cambio, pero llegas al mismo sitio.

**Paso 5. La ficha.** Sustituye `src/agenda/block.json` por el de la sección 4. Borra `view.js`, `style.scss` y `editor.scss`. Quita sus líneas: `import './style.scss';` en `index.js` e `import './editor.scss';` en `edit.jsx`. Recarga el editor: cambian el icono y los colores, y el texto de ejemplo sigue ahí.

**Paso 6. La web.** Sustituye el contenido de `render.php` por el de la sección 5. Mira la página publicada: ahí está la agenda. En el editor todavía no. Son dos sitios distintos.

**Paso 7. El editor.** Copia en `edit.jsx` el código completo de [edit.jsx](../../playground/codigo/leccion-34/agenda-barrio/src/agenda/edit.jsx). Localiza los tres controles y la lista de lugares. Recarga y prueba cada uno.

**Paso 8. El diseño.** En la pestaña de estilos, pon un color de fondo y algo de relleno. Quita `"color"` de `supports`, guarda y recarga: el control desaparece. Vuelve a ponerlo.

**Paso 9. Cambiar el shortcode por el bloque.** En la página que tenga `[agenda_barrio]`, añade el bloque con los mismos ajustes y borra el shortcode. El shortcode **sigue funcionando** en las demás páginas: no lo quites del plugin. Si no tienes ordenador, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-34-solucion.json), edita la página **Agenda** y añade un tercer bloque.

**Paso 10. La versión.** Cambia `0.6.0` por `0.7.0` en la cabecera, la constante, `package.json`, `block.json` y el `Stable tag` de [readme.txt](../../playground/codigo/leccion-34/agenda-barrio/readme.txt). Pon `Requires at least: 6.9`. Para `npm start` con **Ctrl + C** y ejecuta:

```bash
npm run build
npm run zip
```

Abre el ZIP y comprueba que están `build`, `assets` y `templates`, y que no está `node_modules`. Instálalo en un Playground vacío.

> **Guarda tu trabajo.** En la lección 36 volverás a este plugin.

## 11. Ejercicio

1. **La ficha.** Cambia el icono por otro de [Dashicons](https://developer.wordpress.org/resource/dashicons/) y añade la palabra clave «cultura». Búscala en el insertador.
2. **Un atributo nuevo.** Añade `nota`, un texto que se ve debajo de la lista. Necesita tres cambios: `block.json`, `edit.jsx` y `render.php`. ¿Cuál escapa el texto?
3. **Un punto de partida.** Con `variations`, en `index.js`, ofrece en el insertador «Próxima actividad», que ya viene con cantidad 1.
4. **Del shortcode al bloque.** Con `transforms`, consigue que al pegar `[agenda_barrio cantidad="2"]` en el editor aparezca el bloque. Pista: `type: 'shortcode'` y `tag: 'agenda_barrio'`. Los atributos del shortcode llegan como texto, y `cantidad` tiene que ser un número.
5. **Sin ServerSideRender.** Haz otra vista previa con la ruta de la lección 33: pide `/agenda-barrio/v1/actividades` con `apiFetch` dentro de `useEffect` y pinta una lista. ¿Qué texto se ve en la web y ya no se ve en el editor?

## 12. Resumen

- Un bloque sustituye al shortcode con un panel y una vista previa.
- Si es sencillo, `autoRegister` te deja hacerlo **solo con PHP**.
- `create-block` genera los archivos; `wp-scripts` los compila.
- Escribes en `src`; WordPress usa `build`.
- `block.json` es la ficha, `edit.jsx` el editor y `render.php` la web.
- Los datos viven en **atributos** y se cambian con `setAttributes`.
- `useBlockProps()` en el editor, `get_block_wrapper_attributes()` en PHP.
- `supports` da colores y espacios sin programar.
- El ZIP lleva `build` y no lleva `node_modules`.

El plugin tiene ya más de sesenta textos, todos en español. En la lección 35 los prepararás para que se puedan traducir, también los de JavaScript.

## 13. Autoevaluación

1. ¿Cuándo te basta con un bloque hecho solo con PHP?
2. Cambias `src/agenda/edit.jsx`, recargas y todo sigue igual. ¿Qué has olvidado?
3. ¿Qué guarda la página cuando añades nuestro bloque?
4. Has mejorado `render.php`. ¿Tienes que volver a guardar cada página?
5. ¿Por qué no se escribe `attributes.titulo = 'Hoy'`?
6. El color de fondo se ve en el editor, pero no en la web. ¿Qué falta?
7. ¿Necesita Node.js la Biblioteca para usar tu plugin?
8. ¿Por qué no se puede cambiar `name` después de publicar?

<details>
<summary>Ver las respuestas</summary>

1. Cuando los controles son sencillos y no hay que escribir dentro, elegir imágenes ni contener otros bloques.
2. Compilar: `npm start` no está en marcha, o falta `npm run build`.
3. Un comentario con el nombre del bloque y sus ajustes. La lista no se guarda.
4. No. PHP pinta el bloque en cada visita.
5. Porque el editor no se entera. Con `setAttributes` guarda el cambio, vuelve a pintar el bloque y permite deshacer.
6. `get_block_wrapper_attributes()` en el `div` de `render.php`.
7. No. Solo hace falta para compilar. El ZIP ya lleva `build`.
8. Porque está escrito en cada página que usa el bloque. Con otro nombre, WordPress no lo reconocería.

</details>

---

Fuentes: [@wordpress/create-block](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-create-block/) · [@wordpress/scripts](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-scripts/) · [Referencia de block.json](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-metadata/) · [Supports](https://developer.wordpress.org/block-editor/reference-guides/block-api/block-supports/) · [Bloques solo con PHP](https://make.wordpress.org/core/2026/03/03/php-only-block-registration/) · [@wordpress/server-side-render](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-server-side-render/) · [Playground CLI](https://wordpress.github.io/wordpress-playground/developers/local-development/wp-playground-cli)
