# Lección 36: Proyecto: plugin publicable

*Tutorial de WordPress · Bloque 7: Crear plugins · Versión de referencia: WordPress 7.2 «Vince», WP-CLI 3.0.1 y Plugin Check 2.2.0 (capturas y normas comprobadas el 26 de diciembre de 2026)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36-solucion.json) · [sitio limpio](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36-limpio.json) · [plugin terminado (ZIP)](../../codigo/agenda-barrio-1.0.0.zip) · [código del plugin](../../playground/codigo/leccion-36/agenda-barrio/) · [índice del curso](../../README.md)

## Objetivos

Otra biblioteca ha visto la agenda y la quiere. Hasta hoy el plugin solo tenía que funcionar en tu web; ahora tiene que funcionar en la de alguien que no conoces. Al acabar sabrás:

- Revisar un plugin de principio a fin y decidir qué hacer con cada aviso.
- Escribir un `readme.txt` que se entienda sin ti.
- Crear un ZIP limpio y probarlo como lo recibirá la gente.
- Publicarlo en GitHub y saber qué pide el directorio de WordPress.org.
- Mantenerlo sin romper las webs que ya lo usan.

Duración: 120 minutos. Necesitas: Agenda del barrio 0.8.0 (lección 35) y la terminal de Playground (lección 21). Node.js es opcional.

## 1. Qué significa «publicable»

![Revisar, empaquetar, probar en un sitio limpio y publicar](img/01-camino.png)

Un plugin publicable cumple tres cosas:

- **Funciona fuera de tu web**, con otro tema, otros plugins y otro idioma.
- **Se explica solo.** Quien lo instala no puede preguntarte.
- **Se puede actualizar y borrar** sin perder el trabajo de nadie.

## 2. La última revisión

### Primero, tú

Ninguna herramienta usa el plugin como una persona. Repasa esta lista:

| Qué | Cómo se comprueba | Lección |
|---|---|---|
| Se activa sin avisos | Con `WP_DEBUG` y el registro vacío | 28 |
| Cada texto dice la verdad | Lee **todas** las pantallas, despacio | 31 |
| Cada persona hace solo lo suyo | Entra como administradora, editora y autora | 32 |
| La API no enseña de más | Abre las rutas sin iniciar sesión | 33 |
| El bloque funciona | Insértalo en una página nueva | 34 |
| Se puede traducir | Cambia el idioma de tu perfil | 35 |
| No depende de tu tema | Prueba con el tema por defecto | 23 |

Nosotros hemos encontrado un fallo así. En **Agenda › Ajustes** se lee: «Se aplican a la caja del escritorio y al shortcode». Era verdad en la lección 31, pero desde la 34 también se aplican al bloque. El código funciona; el texto se quedó viejo.

### Después, Plugin Check

Ya lo usaste en la lección 32 con la categoría de seguridad. Ahora, con todas:

![Plugin Check con las cinco categorías marcadas](img/02-plugin-check.png)

1. Marca las cinco categorías. Por defecto solo viene **Plugin Repo**.
2. `Update URI` no se admite en el directorio.
3. El readme está en español, y el directorio lo pide en inglés.

En la 0.8.0 salen además dos avisos amarillos en `actividades.php`: `slow_db_query_meta_key` y `slow_db_query_meta_query`.

### Error o aviso

| Tipo | Qué significa | Qué haces |
|---|---|---|
| **ERROR** | Con eso no se puede enviar al directorio | Arreglarlo, si vas a enviarlo |
| **WARNING** | Puede ser un problema. Depende del caso | Pensarlo y **decidir** |

Los dos avisos dicen que buscar por un campo personalizado es lento. Es cierto con cientos de miles de entradas. Una biblioteca tiene unas decenas de actividades, y necesitamos ordenarlas por día. Decidimos dejarlo, y lo escribimos junto al código:

```php
// Buscar por un campo es más lento. Con cientos de actividades no se nota, y así se ordena por día.
'meta_key' => 'agenda_barrio_fecha', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
```

> **`phpcs:ignore` no es una goma de borrar.** Se escribe el nombre completo del aviso y, al lado, el motivo. Si no sabes explicar el motivo, no lo ignores.

Los tres errores se quedan: nuestro plugin se reparte desde GitHub y está en español. En la sección 7 verás qué cambiaría para enviarlo.

## 3. El readme, la cara del plugin

`readme.txt` empezó en la lección 28 y ha crecido a trozos. Para la 1.0.0 se ordena pensando en quien llega por primera vez:

| Sección | Qué contesta |
|---|---|
| La frase de arriba | ¿Qué es? En 150 caracteres como máximo |
| `== Description ==` | ¿Me sirve? Primero lo que hace; después los detalles |
| `== Installation ==` | ¿Cómo empiezo? De la instalación a la primera actividad |
| `== Frequently Asked Questions ==` | Lo que te preguntarían por correo |
| `== Changelog ==` | ¿Qué ha cambiado en cada versión? |
| `== Upgrade Notice ==` | ¿Me conviene actualizar? Una o dos frases |

Los títulos de las secciones van siempre en inglés: WordPress.org los busca con ese nombre. Dentro de cada una puedes poner apartados con `= Título =`.

No te dejes dos cosas:

- **La privacidad.** Di qué datos guarda el plugin y si se conecta a algún servicio externo. El nuestro: «no recoge datos personales, no usa cookies y no se conecta a ningún servicio externo».
- **El código fuente.** `build/agenda/index.js` está comprimido y no se puede leer. Hay que decir dónde está el original: la carpeta `src`.

Para ver cómo quedaría la ficha, pega el texto en el [validador de readme](https://wordpress.org/plugins/developers/readme-validator/).

## 4. Versión y licencia

### ¿Qué número toca?

| Cambia… | Cuándo | Ejemplo |
|---|---|---|
| El último: 1.0.**1** | Solo arreglas fallos | Una fecha mal escrita |
| El del medio: 1.**1**.0 | Añades algo y lo de antes sigue igual | Un atributo nuevo |
| El primero: **2**.0.0 | Algo de antes deja de funcionar | Quitar un shortcode |

El 0 del principio avisa de que todo puede cambiar. Con **1.0.0** haces una promesa: el shortcode, el bloque, los hooks y la ruta de la API seguirán ahí.

La versión está escrita en varios sitios, y tienen que coincidir:

- `agenda-barrio.php`: la cabecera **y** la constante.
- `readme.txt`: `Stable tag`.
- `package.json` y `src/agenda/block.json`. Después, `npm run build` la copia en `build`.

### La licencia

Quien recibe el plugin tiene derecho a usarlo, cambiarlo y repartirlo. Lo dicen `License:` en la cabecera y en el readme, y el texto completo va en un archivo [LICENSE](../../playground/codigo/leccion-36/agenda-barrio/LICENSE). Todo lo que incluyas (imágenes, iconos, librerías) tiene que ser compatible con la GPL.

## 5. El ZIP

![Lo que va dentro del ZIP y lo que no](img/03-zip.png)

### Con Node.js

```bash
npm install
npm run zip
```

Usa la lista `files` de `package.json` (lección 34) y crea `agenda-barrio.zip`. Son 37 archivos y 45 KB.

### Sin Node.js

En **Developer Tools › Terminal › PHP**, en Playground:

```php
$carpeta = WP_PLUGIN_DIR . '/agenda-barrio';
$zip     = new ZipArchive();
$zip->open( wp_upload_dir()['basedir'] . '/agenda-barrio-1.0.0.zip', ZipArchive::CREATE | ZipArchive::OVERWRITE );
foreach ( new RecursiveIteratorIterator( new RecursiveDirectoryIterator( $carpeta, FilesystemIterator::SKIP_DOTS ) ) as $archivo ) {
	if ( ! str_starts_with( $archivo->getFilename(), '.' ) ) { // Los archivos ocultos, fuera.
		$zip->addFile( $archivo, 'agenda-barrio/' . substr( $archivo, strlen( $carpeta ) + 1 ) );
	}
}
echo $zip->numFiles, ' archivos';
$zip->close();
```

Queda en `wp-content/uploads`. Para llevarlo a tu ordenador, usa **Export › Download as .zip** y búscalo dentro.

> **Dentro tiene que haber una sola carpeta, `agenda-barrio`.** Si los archivos van sueltos, WordPress usa el nombre del ZIP como carpeta: el plugin se instala en `agenda-barrio-1.0.0`, y la próxima vez no se actualizará, sino que habrá dos.

## 6. Probar como quien lo recibe

Tu sitio de siempre no sirve para esto: ya tiene los datos y los ajustes. Hace falta uno vacío. Haz siempre estas cuatro pruebas, **con el ZIP**:

| Prueba | Qué tiene que pasar |
|---|---|
| **Instalar** de cero y activar | Sale la bienvenida y ningún error. La agenda vacía muestra su mensaje |
| **Actualizar** desde la versión anterior | WordPress compara las dos versiones y te deja reemplazarla. Ajustes y actividades siguen |
| **Desactivar** | La web no se rompe |
| **Borrar** y volver a instalar | Los ajustes vuelven a los de partida. Las actividades reaparecen |

![La versión 1.0.0 instalada](img/04-instalado.png)

1. La versión que acabas de publicar.
2. Otro plugin depende del tuyo. Es un buen motivo para no cambiar los hooks.

## 7. Dónde publicarlo

| | GitHub o tu web | Directorio de WordPress.org |
|---|---|---|
| Quién decide | Tú | Un equipo revisa la primera versión |
| Cuándo está | Hoy | Tras la revisión |
| Idioma | El que quieras | Readme en inglés |
| Actualizaciones | Hay que subir el ZIP a mano | Llegan solas al escritorio |
| Te encuentran | Si das el enlace | Desde **Plugins › Añadir plugin** |
| Te sirve para | Un encargo, una asociación, empezar | Llegar a cualquiera |

### En GitHub

En tu repositorio, entra en **Releases › Draft a new release**. Crea la etiqueta `1.0.0`, copia los cambios del `Changelog` y adjunta el ZIP. No sirve el «Source code (zip)» que GitHub añade solo: lleva el repositorio entero.

> **¿Para qué era `Update URI`?** Si alguien publica en el directorio otro plugin con la carpeta `agenda-barrio`, WordPress podría ofrecerte **el suyo** como actualización del tuyo. Con esa línea sabe que el tuyo viene de otro sitio.

### En el directorio de WordPress.org

![De la cuenta a la ficha pública](img/05-directorio.png)

Nuestro plugin está pensado para aquí y está en español. Para enviarlo habría que cambiar esto:

| Qué | Por qué |
|---|---|
| Quitar `Update URI` | Las actualizaciones las sirve WordPress.org |
| El `readme.txt`, en inglés | Lo exige el equipo desde julio de 2025 |
| Los textos del código, en inglés | Las traducciones de la comunidad parten del inglés. El español pasaría a ser una traducción |
| `Contributors`, con usuarios reales | Son nombres de usuario de WordPress.org |

Los dos primeros son los que mira Plugin Check. Lo hemos probado con [este readme en inglés](../../playground/codigo/leccion-36/para-el-directorio/readme.txt) y sin `Update URI`: *Checks complete. No errors found.*

El proceso, paso a paso:

1. **La cuenta.** En WordPress.org, con la verificación en dos pasos activada.
2. **El envío.** Se sube el ZIP, de menos de 10 MB, en [Add your plugin](https://wordpress.org/plugins/developers/add/). Solo se puede tener uno en revisión.
3. **El nombre.** De `Plugin Name` sale la dirección de la ficha. Se puede cambiar una vez antes de que empiece la revisión; después de aprobarse, nunca. No uses marcas ajenas.
4. **La revisión.** Una persona lee el código. Su objetivo es contestar en 5 días laborables, pero hay mucha cola: 5599 plugins el 21 de diciembre de 2026, y casi dos de cada tres esperaban respuesta **de su autor**. Lee los correos. A los tres meses sin terminar, se rechaza y hay que enviarlo otra vez.
5. **La publicación.** Te dan un repositorio de Subversion (SVN), que es más antiguo que Git:

```bash
svn co https://plugins.svn.wordpress.org/agenda-barrio mi-copia
cd mi-copia
# Copia los archivos del plugin en trunk y sigue:
svn add trunk/*
svn cp trunk tags/1.0.0
svn ci -m "Versión 1.0.0"
```

| Carpeta | Qué lleva |
|---|---|
| `trunk` | El código de ahora, sin carpeta intermedia |
| `tags/1.0.0` | Una copia de cada versión. `Stable tag` dice cuál se ofrece |
| `assets` | Las imágenes de la ficha: `icon-256x256.png`, `banner-772x250.png`, `screenshot-1.png` |

> **Desde junio de 2026**, cada versión nueva espera 6 horas antes de llegar a las webs. En ese tiempo se analiza sola, y si parece peligrosa se bloquea y te avisan por correo.

## 8. Después de publicar

- **Prueba cada WordPress nuevo** antes de que salga y sube `Tested up to`.
- **Avisa antes de quitar algo.** Una función vieja se mantiene al menos una versión, con su aviso en el `Changelog`.
- **Un fallo de seguridad no se cuenta en público** hasta que hay arreglo. Di en el readme a dónde escribirte.
- **Contesta.** Un plugin sin respuesta parece abandonado, aunque funcione.
- **Di que no.** Lo que solo necesita una web va en otro plugin, como hicimos con «Biblioteca – Avisos».

## 9. Cuando algo falla

| Qué ves | Qué ha pasado | Qué haces |
|---|---|---|
| Al subir el ZIP dice que no hay ningún plugin válido | El archivo principal no está, o va dos carpetas más adentro | Abre el ZIP: `agenda-barrio/agenda-barrio.php` |
| Hay dos «Agenda del barrio» en la lista | La carpeta del ZIP tiene otro nombre | Deja una sola, sin número de versión |
| El plugin va, pero sin estilos o sin bloque | Falta una carpeta en `files` | Añade `assets` o `build` |
| Se ven los estilos viejos | No has cambiado `AGENDA_BARRIO_VERSION` | Es lo que renueva la caché |
| Plugin Check dice *Mismatched* | `Stable tag` y `Version` no coinciden | Iguálalos |
| `wp plugin check` falla con `fclose()` | En Playground el comando falla a ratos | Usa la pantalla de Plugin Check |
| La pantalla de Plugin Check dice *is not valid JSON* | En Playground también puede fallar la primera vez | Pulsa otra vez **Check it!** |
| *Hidden files are not permitted* | Has metido un `.gitignore` o un `.DS_Store` | Crea el ZIP con las herramientas de la sección 5 |

## 10. Práctica guiada: Agenda del barrio 1.0.0

Abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36.json). Edita en **Developer Tools › Files** y pulsa **Save** después de cada cambio.

**Paso 1. Revisa tú.** Recorre la lista de la sección 2. Lee todos los textos de **Agenda › Ajustes** y apunta lo que no sea verdad.

**Paso 2. Plugin Check.** Instálalo en **Plugins › Añadir plugin**. En **Herramientas › Plugin Check**, elige «Agenda del barrio», marca las cinco categorías y revisa. Tienen que salir 3 errores y 2 avisos.

**Paso 3. El texto.** En `includes/pantalla-ajustes.php`:

```php
esc_html__( 'Se aplican a la caja del escritorio, al bloque y al shortcode %s.', 'agenda-barrio' )
```

**Paso 4. Los avisos.** En `includes/actividades.php`, añade los dos `phpcs:ignore` y su explicación, como en [actividades.php](../../playground/codigo/leccion-36/agenda-barrio/includes/actividades.php).

**Paso 5. La traducción.** Has cambiado un texto, así que su traducción ya no vale. Repite `make-pot` y sigue con esto:

```bash
wp i18n update-po wp-content/plugins/agenda-barrio/languages/agenda-barrio.pot
```

Traduce el texto nuevo en el PO y ejecuta `make-mo`, `make-php` y `make-json` (lección 35).

**Paso 6. El readme y la licencia.** Ordena `readme.txt` como en la sección 3. Escribe tú la descripción antes de mirar [la nuestra](../../playground/codigo/leccion-36/agenda-barrio/readme.txt). Crea el archivo `LICENSE` con el [texto de la GPL](../../playground/codigo/leccion-36/agenda-barrio/LICENSE).

**Paso 7. La versión.** Cambia `0.8.0` por `1.0.0` en todos los sitios de la sección 4. Sin Node.js, cámbiala también a mano en `build/agenda/block.json` y `build/blocks-manifest.php`.

**Paso 8. Otra vez Plugin Check.** Quedan los tres errores del directorio y ningún aviso. ¿Sabes explicar cada uno?

**Paso 9. El ZIP.** Créalo con el código de la sección 5. Tienen que salir 37 archivos.

**Paso 10. El sitio limpio.** Descarga tu ZIP, o usa [el nuestro](../../codigo/agenda-barrio-1.0.0.zip). Abre un [Playground vacío](https://playground.wordpress.net/?language=es_ES&url=/wp-admin/plugin-install.php) y súbelo en **Plugins › Añadir plugin › Subir plugin**. Crea una actividad, ponle día y añade el bloque a una página. Después desactívalo, bórralo e instálalo otra vez.

Para comparar, abre la [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36-solucion.json), con el plugin en la biblioteca, o el [sitio limpio](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-36-limpio.json), donde solo está la agenda. Los dos lo instalan desde el ZIP.

## 11. Proyecto final: tu plugin

Crea un plugin pequeño que resuelva **un** problema real, tuyo o de alguien que conozcas. Ideas:

- El horario de un negocio, con un aviso los días festivos.
- Un directorio de socios, comercios o voluntarios.
- Un banner para anuncios, con fecha de inicio y de fin.
- Una lista de preguntas frecuentes por temas.

Está terminado cuando cumple todo esto:

| Requisito | Lección |
|---|---|
| Tiene una sola función, y se explica en una frase | 28 |
| Prefijo propio en funciones, opciones y hooks | 28 |
| Shortcode o bloque para enseñarlo | 29 y 34 |
| Limpia lo que entra, escapa lo que sale y comprueba sello y permiso | 32 |
| Todos los textos se pueden traducir | 35 |
| `readme.txt`, `LICENSE` y `uninstall.php` | 28 y 36 |
| Plugin Check sin errores, o con cada uno explicado | 36 |
| El ZIP pasa las cuatro pruebas en un sitio limpio | 36 |
| Está publicado en GitHub, con su versión | 21 y 36 |

Pide a otra persona que lo instale **sin ayudarla**. Apunta dónde se para: eso es lo que hay que arreglar.

> **¿Quieres practicar el envío?** Prepara la versión en inglés de Agenda del barrio y consigue el *No errors found*. No la envíes al directorio: tiene que ser un plugin tuyo y que vayas a mantener.

## 12. Resumen

- Revisa como persona y después con Plugin Check, con todas las categorías.
- Un error se arregla; un aviso se decide, y se escribe el motivo.
- El readme contesta: qué es, si me sirve y cómo empiezo.
- La misma versión en todos los sitios. **1.0.0** es una promesa.
- El ZIP lleva una sola carpeta, `build` y `src`, y nunca `node_modules`.
- Se prueba instalar, actualizar, desactivar y borrar, en un sitio limpio.
- GitHub, hoy y en tu idioma. El directorio, con revisión y en inglés.

### Has terminado el curso

En la lección 1 preguntábamos qué es WordPress. Ahora sabes crear contenido, diseñar una web, mantenerla, hacer un tema (**Barrio**) y hacer un plugin (**Agenda del barrio**). Por dónde seguir:

- [Learn WordPress](https://learn.wordpress.org/), con cursos gratuitos, casi todos en inglés.
- [Developer Resources](https://developer.wordpress.org/), los manuales oficiales.
- La [comunidad en español](https://es.wordpress.org/), con reuniones locales y WordCamps.
- Traducir un plugin que uses en [translate.wordpress.org](https://translate.wordpress.org/): es una buena primera colaboración.

## 13. Autoevaluación

1. Plugin Check no da errores. ¿Está listo el plugin?
2. ¿Qué diferencia hay entre un ERROR y un WARNING?
3. ¿Cuándo es correcto usar `phpcs:ignore`?
4. Añades un atributo al shortcode y nada más cambia. ¿Qué versión toca después de la 1.0.0?
5. ¿Por qué va `src` en el ZIP si WordPress usa `build`?
6. ¿Por qué no se prueba el ZIP en el sitio donde lo has programado?
7. Borras el plugin y las actividades siguen en la base de datos. ¿Es un olvido?
8. ¿Qué dos cambios hacen que Plugin Check no dé ningún error en nuestro plugin?

<details>
<summary>Ver las respuestas</summary>

1. No. No sabe si los textos son verdad, si se entiende ni si hace lo que promete. Eso lo pruebas tú.
2. Con un ERROR no se puede enviar al directorio. Un WARNING puede ser un problema o no: hay que pensarlo.
3. Cuando has entendido el aviso, no se aplica a tu caso y escribes el motivo al lado.
4. La 1.1.0: hay algo nuevo y lo de antes sigue igual.
5. Porque `build` está comprimido y no se puede leer. La GPL y el directorio piden el código legible.
6. Porque ese sitio ya tiene los datos, los ajustes y otros plugins. Escondería lo que falta.
7. No. Son el trabajo de las personas. Los ajustes sí se borran, y el readme lo dice.
8. Quitar `Update URI` y escribir el readme en inglés.

</details>

---

Fuentes: [Normas del directorio de plugins](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/) · [Preguntas frecuentes para desarrolladores](https://developer.wordpress.org/plugins/wordpress-org/plugin-developer-faq/) · [Enviar un plugin](https://wordpress.org/plugins/developers/add/) · [El readme, en inglés](https://make.wordpress.org/plugins/2025/07/28/requiring-the-readme-to-be-written-in-english/) · [Problemas habituales](https://developer.wordpress.org/plugins/wordpress-org/common-issues/) · [Usar Subversion](https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/) · [Imágenes de la ficha](https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/) · [Revisión automática de cada versión](https://make.wordpress.org/plugins/2026/09/09/automated-security-review-for-plugin-releases/) · [Cola de revisión, 21/12/2026](https://make.wordpress.org/updates/2026/12/21/plugins-team-21-dec-2026/) · [Plugin Check](https://wordpress.org/plugins/plugin-check/)
