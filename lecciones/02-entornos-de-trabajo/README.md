# Lección 2: Entornos de trabajo

*Tutorial de WordPress · Bloque 1: Fundamentos · Versión de referencia: WordPress 7.1*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [índice del curso](../../README.md)

## Objetivos

Al terminar esta lección tendrás tu propio entorno para practicar y sabrás cuál usar en cada fase del curso.

- Entender qué es un entorno local y por qué se trabaja en él antes de publicar.
- Manejar WordPress Playground: cambiar versiones, guardar y exportar un sitio.
- Instalar WordPress Studio o LocalWP y crear un sitio en tu ordenador.
- Elegir el entorno adecuado para cada tarea.

**Duración:** 60 minutos. **Necesitas:** un navegador y, para instalar Studio o LocalWP, un ordenador con Windows, macOS o Linux en el que puedas instalar programas.

## 1. Por qué trabajar en local

Los profesionales no hacen pruebas en la web que ven los visitantes. Trabajan en una copia privada, el **entorno de desarrollo**, y solo publican cuando todo funciona. La web pública se llama **entorno de producción**.

Un entorno local tiene tres ventajas: es gratis, no necesita internet para la mayoría de tareas y, si algo se rompe, no lo ve nadie.

| Entorno | Qué es | Instalar | Guarda tu trabajo | Lo usaremos para |
| --- | --- | --- | --- | --- |
| WordPress Playground | WordPress dentro del navegador | Nada | En el navegador, o exportando un .zip | Bloques 1 a 4: practicar |
| WordPress Studio | Programa gratuito de Automattic | Sí (Windows, macOS, Linux) | En tu ordenador | Bloques 5 a 7: crear temas y plugins |
| LocalWP | Programa gratuito de WP Engine | Sí (Windows, macOS, Linux) | En tu ordenador | Alternativa a Studio |
| Hosting | Servidor en internet | El hosting lo prepara | En el servidor | Publicar (lección 15) |

En todos ellos funciona el mismo WordPress: lo que aprendas en uno te sirve en los demás.

## 2. WordPress Playground a fondo

Playground ejecuta un WordPress completo dentro del navegador, sin servidor. Se abre en [playground.wordpress.net/?language=es\_ES](https://playground.wordpress.net/?language=es_ES) y en unos segundos tienes un sitio con la sesión iniciada. Sus menús están en inglés, pero el WordPress de dentro aparece en español.

### La barra de Playground

Abajo de la pantalla está la barra de herramientas de Playground:

1. **Dirección:** escribe una ruta del sitio, como `/wp-admin`, y pulsa Intro.
2. **Estado de guardado:** *Autosaving* significa que está guardando; *Autosaved*, que ya ha guardado.
3. **New:** crea un sitio nuevo y vacío.
4. **Playgrounds:** lista tus sitios guardados.
5. **Site Settings:** versiones de WordPress y PHP, e idioma.
6. **Export:** descarga o comparte el sitio.
7. **Developer Tools:** herramientas para programadores (bloque 5).

![Barra de Playground](img/01-playground-barra.png)

*Figura 1. La barra de herramientas de Playground.*

### Ajustes del sitio

En **Site Settings** eliges la versión de WordPress (1), la de PHP (2) y el idioma (3). Los cambios se aplican con **Apply to this Playground** (4). Sirve para comprobar si un tema o plugin funciona en otra versión.

![Ajustes del sitio](img/02-playground-ajustes.png)

*Figura 2. Ajustes del sitio en Playground.*

### Tus sitios se guardan solos

Playground guarda el sitio automáticamente en tu navegador: lo indica la etiqueta **Autosaved** (1). Desde **New Playground** (2) creas otro sitio sin perder el anterior.

![Sitios guardados](img/04-playground-lista.png)

*Figura 3. Lista de sitios guardados.*

> **Cuidado:** el sitio se guarda en ese navegador y en ese ordenador. Si borras los datos de navegación o cambias de equipo, lo pierdes. Para conservarlo, expórtalo.

### Exportar el sitio

En **Export** tienes tres opciones:

1. **Download as .zip:** descarga una copia completa (archivos, base de datos y cambios) que puedes volver a importar.
2. **Copy link:** copia un enlace que reconstruye la configuración inicial, sin tus cambios.
3. **Export to GitHub:** sube el sitio a un repositorio de GitHub (lo usaremos en el bloque 5).

![Exportar](img/03-playground-exportar.png)

*Figura 4. Opciones de exportación.*

## 3. WordPress Studio

**WordPress Studio** es un programa gratuito y de código abierto, creado por Automattic, para tener sitios WordPress en tu ordenador. La versión actual es la 2.5. Desde la versión 2.0 (octubre de 2026) incluye un asistente de IA, *Studio Code*, que puede crear contenido, temas y plugins a partir de instrucciones escritas.

**Requisitos:** macOS 13 (Ventura) o superior, Windows de 64 bits o Linux de 64 bits basado en Debian.

### Instalar Studio

Entra en [developer.wordpress.com/studio/download](https://developer.wordpress.com/studio/download/). Verás dos formas de instalarlo:

1. **Studio Desktop:** el programa con ventanas. Elige tu sistema (Mac, Windows o Linux) y descarga el instalador.
2. **Studio CLI:** la versión para la línea de comandos. La usaremos en el bloque 5.

![Descarga de WordPress Studio](img/05-studio-descarga.png)

*Figura 5. Página de descarga de WordPress Studio.*

### Crear tu primer sitio

1. Abre Studio y sigue los pasos de bienvenida.
2. Cuando te pida iniciar sesión en WordPress.com, puedes saltarte ese paso: no hace falta cuenta para crear sitios locales.
3. En la ventana **Añadir sitio**, elige crear un sitio nuevo y escribe su nombre, por ejemplo «Pruebas».
4. Espera unos segundos a que el sitio esté listo.
5. Ábrelo en el navegador o entra en su panel con *Open in… › WP Admin*.

Para añadir más sitios, usa el botón **+** junto a *Sites* en la barra lateral.

**Otras funciones de Studio:** sitios de vista previa con enlace público para enseñar tu trabajo (requiere una cuenta gratuita de WordPress.com), sincronización con WordPress.com y Pressable, importación y exportación de copias, phpMyAdmin y registro de errores.

## 4. LocalWP

**Local** (conocido como LocalWP) es otro programa gratuito para tener WordPress en tu ordenador, de la empresa WP Engine. Es muy popular entre profesionales y funciona en macOS (Intel y Apple Silicon), Windows y Linux (distribuciones basadas en Debian y en RPM).

En [localwp.com](https://localwp.com/) encontrarás el botón de descarga (1). Su ventana muestra la lista de sitios (2) y, al seleccionar uno, sus datos: servidor web, versión de PHP, base de datos y versión de WordPress (3).

![Portada de LocalWP](img/06-local.png)

*Figura 6. Portada de LocalWP con una captura del programa.*

### Instalar Local y crear un sitio

1. Pulsa **Download for free**, elige tu sistema y descarga el instalador.
2. Instálalo y ábrelo.
3. Pulsa **+** (abajo a la izquierda) y elige *Create a new site*.
4. Escribe el nombre del sitio.
5. Elige el entorno **Preferred** (recomendado). La opción *Custom* permite elegir versiones de PHP, servidor web y base de datos.
6. Escribe un usuario, una contraseña y un correo para el panel de WordPress.
7. Pulsa **Add site** y espera a que termine.
8. Usa **WP Admin** para entrar al panel u **Open site** para ver la portada.

> **Studio o Local:** los dos sirven para este curso. Studio es más ligero y se integra con WordPress.com; Local da más control sobre el servidor (PHP, MySQL, Nginx o Apache). Elige uno y usa siempre el mismo.

## 5. ¿Cuál elijo?

| Si quieres… | Usa |
| --- | --- |
| Practicar ya, sin instalar nada | WordPress Playground |
| Probar una versión distinta de WordPress o PHP | WordPress Playground (Site Settings) |
| Guardar proyectos largos en tu ordenador | WordPress Studio o LocalWP |
| Crear temas y plugins (bloques 5 a 7) | WordPress Studio o LocalWP |
| Publicar el sitio para todo el mundo | Un hosting (lección 15) |

## 6. Práctica guiada

Haz estos pasos. Tardarás unos 20 minutos.

- [ ] Abre Playground en español y espera a que diga *Autosaved*.
- [ ] Escribe `/wp-admin` en la barra de dirección de Playground y pulsa Intro.
- [ ] En *Site Settings*, cambia PHP a 8.4 y aplica los cambios.
- [ ] Comprueba la versión *de PHP en Herramientas › Salud del sitio › Información › Servidor*.
- [ ] En *Export*, descarga el sitio como .zip y guárdalo en tu carpeta del curso.
- [ ] Si puedes instalar programas, descarga WordPress Studio o LocalWP y crea un sitio llamado «Pruebas».

## 7. Ejercicio

En tu entorno local (o en Playground si no puedes instalar nada):

1. Crea un sitio llamado «Mi portfolio».
2. Entra en el panel y cambia el título del sitio en *Ajustes › Generales*.
3. Haz una captura del escritorio en la que se vea la versión de WordPress.
4. Explica en tres líneas qué entorno has elegido y por qué.

## Resumen

- Se trabaja en un entorno de desarrollo y se publica en producción.
- Playground funciona en el navegador, guarda solo en ese navegador y exporta a .zip.
- WordPress Studio (Automattic) y LocalWP (WP Engine) instalan WordPress en tu ordenador.
- Para practicar usaremos Playground; para desarrollar, Studio o LocalWP.

## Autoevaluación

1. ¿Qué diferencia hay entre entorno de desarrollo y de producción?
2. ¿Dónde se guarda un sitio de Playground y cómo lo conservas?
3. ¿Dónde cambias la versión de PHP en Playground?
4. ¿Qué empresa desarrolla WordPress Studio? ¿Y LocalWP?
5. ¿Qué entorno usarás para crear un plugin y por qué?

<details>
<summary>Soluciones</summary>

1. El de desarrollo es una copia privada para trabajar; el de producción, la web pública.
2. En el navegador. Para conservarlo, expórtalo como .zip.
3. En *Site Settings › PHP version*.
4. Studio: Automattic. LocalWP: WP Engine.
5. WordPress Studio o LocalWP, porque guardan los archivos en tu ordenador y puedes editarlos con tu editor de código.

</details>

## Fuentes

- [WordPress Playground](https://wordpress.org/playground/)
- [WordPress Studio: documentación](https://developer.wordpress.com/docs/developer-tools/studio/) y [descarga](https://developer.wordpress.com/studio/download/)
- [LocalWP: versiones](https://localwp.com/releases/)

Versiones comprobadas el 4 de diciembre de 2026.
