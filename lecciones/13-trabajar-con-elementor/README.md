# Lección 13: Trabajar con Elementor

*Tutorial de WordPress · Bloque 4: Administración · Versión de referencia: WordPress 7.2 y Elementor 4.4*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-13.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Elementor es el maquetador visual más usado en WordPress: tarde o temprano te tocará mantener una web hecha con él. Al acabar sabrás:

- **Reconocer** una web hecha con Elementor.
- **Editar** una página existente sin romper el diseño.
- **Crear** una página nueva con contenedores y widgets.
- Usar los **ajustes del sitio** (colores y fuentes globales).
- Conocer los **riesgos de mantenimiento**: versión gratuita y Pro, complementos, actualizaciones y qué pasa al desactivarlo.
- Decidir **cuándo migrar** una página a bloques y cómo hacerlo.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 12, con Elementor instalado).

## 1. Qué es Elementor

Elementor es un **plugin maquetador** (*page builder*): sustituye el editor de bloques por un editor propio de arrastrar y soltar, con su propio panel, sus propios elementos (llamados **widgets**) y sus propios estilos. Tiene más de 10 millones de instalaciones activas y su versión gratuita está en el directorio oficial. Datos a 7 de diciembre de 2026: **Elementor 4.4.2**, compatible con WordPress 7.2.

> **Idea clave:** una página hecha con Elementor no está hecha con bloques. Su diseño se guarda en un formato propio que solo Elementor sabe dibujar. Mientras el plugin esté activo, todo funciona; si lo desactivas, el diseño desaparece.

Elementor convive hoy con dos generaciones de elementos:

| Generación | Cómo la reconoces | Dónde la encontrarás |
| --- | --- | --- |
| **V3 (clásica)** | Contenedores (o, en webs antiguas, secciones y columnas) y widgets como Encabezado, Editor de texto o Botón | La gran mayoría de las webs existentes |
| **V4 (elementos atómicos)** | Categoría «Elementos atómicos» del panel, con clases y variables del sistema de diseño | Webs nuevas; todavía en evolución |

En esta lección trabajamos con los widgets **V3**, que son los que verás en casi todas las webs que te encarguen.

## 2. Reconocer una web hecha con Elementor

*Figura 1. Páginas, con una página hecha con Elementor.*

![Lista de páginas con una página de Elementor](img/01-paginas.png)

1. El menú **Elementor** en el escritorio (Inicio, Editor, Maquetador de temas, Envíos…).
2. La etiqueta **— Elementor** junto al título de la página.
3. El enlace **Editar con Elementor** al pasar el ratón por la página.

*Figura 2. La página en la web, con la barra de administración.*

![Barra de administración con Editar con Elementor](img/02-web.png)

1. **Editar con Elementor**, también en la barra superior cuando ves la página.
2. **Ajustes del sitio**: colores, fuentes y estilos globales de Elementor.
3. **Maquetador de temas**: plantillas de cabecera, pie y archivo. Es de **Elementor Pro** (de pago).

Otras pistas: en Plugins aparecen **Elementor**, a menudo **Elementor Pro** y paquetes de **complementos** de otros autores (*addons*) que añaden más widgets. Muchas webs usan además el tema **Hello Elementor**, un tema casi vacío pensado para que Elementor lo dibuje todo.

> **Antes de tocar nada:** apunta qué plugins de Elementor hay, sus versiones y si Pro tiene la licencia activa. Y haz una copia de seguridad (lección 14).

## 3. El editor de Elementor

*Figura 3. El editor, abierto en «Actividades de invierno».*

![Editor de Elementor](img/03-editor.png)

1. El **panel lateral**. Ahora muestra los elementos que puedes añadir; al seleccionar algo, muestra sus ajustes.
2. La barra de herramientas: menú de Elementor (logotipo), **Añadir un elemento** (+), asistente de IA, **Historial**, **Diseño del sistema** y **Ajustes de página**.
3. Los **modos de dispositivo**: escritorio, tableta (hasta 1024 px) y móvil (hasta 767 px).
4. El **lienzo**: la página tal como se verá. Haz clic en cualquier elemento para editarlo.
5. **Estructura**: el árbol de contenedores y widgets. Es la forma más segura de seleccionar lo que quieres.
6. **Publicar** guarda los cambios. Si está gris, no hay nada pendiente.

*Figura 4. El panel de elementos.*

![Panel de widgets](img/04-widgets.png)

1. **Buscar widget**: escribe «botón», «imagen»…
2. **Elementos atómicos**: la generación V4.
3. **Pro**: los widgets de pago aparecen con el aviso *Actualizar*; no se pueden usar con la versión gratuita.
4. **Disposición**: **Contenedor** y **Grid**, las cajas que agrupan y colocan los widgets.
5. **Básico**: Encabezado, Imagen, Editor de texto, Vídeo, Botón, Separador, Espaciador, Google Maps, Icono…

La regla es siempre la misma: **contenedores** que contienen **widgets** (y otros contenedores). Equivale a los grupos, filas y columnas del editor de bloques.

## 4. Editar una página existente sin romper el diseño

*Figura 5. Editar un widget.*

![Editar el encabezado](img/05-editar.png)

1. En **Estructura**, abre el primer contenedor y elige **Encabezado**.
2. El widget queda marcado en el lienzo.
3. El panel muestra sus pestañas: **Contenido** (texto, enlace), **Estilo** (color, tipografía) y **Avanzado** (márgenes, animaciones, visibilidad).
4. Cambia el **Título**. El lienzo se actualiza mientras escribes.
5. **Publicar** se activa: hay cambios sin guardar.

*Figura 6. Comprobar la vista móvil.*

![Vista móvil](img/06-movil.png)

1. **Móvil vertical**.
2. El lienzo se estrecha al ancho de un móvil: comprueba que nada se sale ni queda cortado.
3. El menú del tema se convierte en un botón de hamburguesa.

> **Cuidado:** si cambias un ajuste de estilo con el modo móvil activo, **solo se aplica a móvil**. Para cambiar el diseño en todos los tamaños, vuelve a **Escritorio** antes de tocar el estilo.

*Figura 7. Historial › Revisiones.*

![Historial y revisiones](img/07-historial.png)

1. **Historial**.
2. **Acciones** (lo que has hecho en esta sesión; equivale a deshacer) y **Revisiones** (versiones guardadas).
3. **Aplicar** restaura la revisión elegida; **Descartar** cancela.
4. **Versión actual**: lo que hay publicado ahora.
5. Las revisiones anteriores, con fecha, hora y autor.

Reglas para no romper nada:

- Cambia **textos, imágenes y enlaces**; evita mover contenedores si no sabes por qué están donde están.
- Selecciona desde **Estructura**: en el lienzo es fácil pinchar el contenedor en vez del widget.
- Revisa **escritorio, tableta y móvil** antes de publicar.
- Si algo sale mal, usa **Ctrl + Z** o **Historial**.

## 5. Ajustes del sitio: estilos globales

Abre el menú del logotipo de Elementor › **Ajustes del sitio** (o la barra superior › Editar con Elementor › Ajustes del sitio).

*Figura 8. Ajustes del sitio.*

![Ajustes del sitio](img/08-ajustes-sitio.png)

1. **Colores globales** y **Fuentes globales**: la paleta (Principal, Secundario, Texto, Acento) y las fuentes de la web.
2. **Estilo del tema**: tipografía de títulos, botones, imágenes y campos de formulario.
3. **Ajustes**: identidad del sitio, fondo, disposición (ancho del contenido), caja de luz, CSS personalizado…
4. Este botón usa el color global **Acento**. Si cambias el Acento, cambian todos los botones que lo usen.
5. **Guardar cambios**.

> **Consejo:** cuando edites una web ajena, mira si los colores de un widget vienen de un **color global** (el control muestra el nombre del color global en lugar de un código). Cambiar el global es mejor que cambiar widget a widget.

Son el equivalente de los **estilos globales** del editor del sitio (lección 10), pero solo afectan a lo hecho con Elementor.

## 6. Crear una página nueva

1. **Páginas › Añadir página**, escribe el título y pulsa **Editar con Elementor**.
2. En el lienzo, pulsa **Añadir nuevo contenedor** (+) y elige una estructura (una columna, dos…).
3. Arrastra widgets del panel al contenedor: **Encabezado**, **Editor de texto**, **Imagen**, **Botón**.
4. Para cada widget, rellena **Contenido** y, si hace falta, **Estilo**. Usa colores y fuentes **globales**.
5. **Ajustes de página** (icono de la hoja) › **Estructura de página**: Por defecto, Lienzo de Elementor (sin cabecera ni pie), Elementor ancho completo, Tema o Página sin título.
6. Revisa la vista móvil y pulsa **Publicar**.

También puedes empezar desde **Añadir plantilla** (la carpeta del lienzo): la biblioteca de Elementor ofrece bloques y páginas completas, y los **kits** aplican un diseño entero de golpe. Muchos necesitan conectar una cuenta de Elementor y algunos son Pro.

## 7. Mantenimiento y riesgos

| Tema | Qué saber |
| --- | --- |
| **Gratis y Pro** | Elementor (gratis) y **Elementor Pro** (de pago, licencia anual) son dos plugins. Pro añade formularios, maquetador de temas, widgets dinámicos… Si caduca la licencia, deja de recibir actualizaciones. |
| **Complementos** | Los paquetes de widgets de otros autores amplían Elementor, pero cada uno es otro plugin que mantener. Revísalos con la lista de la lección 12. |
| **Actualizar** | Actualiza Elementor y Pro **juntos** y siempre después de una copia de seguridad. Prueba antes en una copia de la web si es posible. |
| **Rendimiento** | Elementor añade su propio CSS y JavaScript a cada página. Una web sencilla con bloques suele cargar más rápido. |
| **Caché de estilos** | Si un cambio no se ve, usa Editar con Elementor › **Vaciar archivos y datos** (regenera el CSS). |
| **Dependencia** | El diseño solo existe mientras Elementor esté activo. |

*Figura 9. La página de Elementor vista desde el editor de bloques.*

![Editor de bloques con Editar con Elementor](img/09-editor-bloques.png)

1. **Editar con WordPress**: devuelve la página al editor de bloques. **No lo pulses** en una página que funciona: la página dejaría de usar el diseño de Elementor.
2. **Editar con Elementor**: abre el editor de Elementor.
3. El editor de bloques no muestra el diseño: el contenido vive en los datos de Elementor.
4. La **plantilla** de la página la eligió Elementor (aquí, Página sin título).

*Figura 10. La misma página con Elementor desactivado.*

![Página sin Elementor](img/10-sin-elementor.png)

1. El título del contenido aparece tal cual, sin fondo ni colores.
2. Los botones se convierten en enlaces de texto.
3. Las imágenes aparecen a tamaño completo, una debajo de otra: se pierden las columnas.

Elementor guarda una copia de seguridad del texto en el contenido normal de la página, así que **no se pierde la información**, pero sí todo el diseño. Al volver a activarlo, el diseño reaparece.

## 8. Migrar a bloques

Migrar significa **rehacer** la página con bloques y patrones: no hay un botón que lo convierta.

**Merece la pena cuando:** la web es pequeña, solo usa widgets sencillos, quieres quitar la dependencia de Pro o de complementos, o necesitas que cargue más rápido.

**Mejor esperar cuando:** la web tiene muchas páginas, usa mucho el maquetador de temas o formularios de Pro, o no hay tiempo para revisarla entera.

Pasos:

1. **Copia de seguridad** de la web.
2. **Inventario**: lista las páginas hechas con Elementor (Páginas, etiqueta «— Elementor»).
3. Para cada página, crea una **nueva página** con bloques. Usa **patrones** (lección 11) que se parezcan a cada contenedor: portada con imagen de fondo → bloque **Fondo** o un patrón de Banners; tres cajas de imagen → patrón de Servicios en 3 columnas; lista con iconos → bloque **Lista**.
4. Copia los **textos** y reutiliza las **imágenes** de la biblioteca de medios.
5. Comprueba **escritorio, tableta y móvil**.
6. Cambia la antigua a **borrador**, y da a la nueva el **mismo slug** para no romper enlaces ni menús.
7. Cuando no quede ninguna página con Elementor, desactívalo y, tras unos días sin problemas, bórralo.

## 9. Práctica guiada

Abre el sitio de la lección (la Biblioteca al terminar la lección 12, con Elementor y la página «Actividades de invierno»): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-13.json). Se abre en Páginas.

**Parte A · Reconocer**

1. Localiza la etiqueta **— Elementor** y el menú **Elementor**.
2. Pasa el ratón por «Actividades de invierno», pulsa **Ver** y busca **Editar con Elementor** en la barra superior.

**Parte B · Editar sin romper**

3. Pulsa **Editar con Elementor**. Abre **Estructura** si no está abierta.
4. Selecciona el **Encabezado** del primer contenedor y cambia el título a «Actividades de invierno 2027».
5. En el tercer contenedor, selecciona el botón **Contacta con nosotros** y cambia el texto a «Escríbenos».
6. Pasa a **Móvil vertical** y revisa la página. Vuelve a **Escritorio**.
7. Pulsa **Publicar** y mira **Historial › Revisiones**.

**Parte C · Colores globales**

8. Menú del logotipo › **Ajustes del sitio** › **Colores globales**. Cambia **Acento** a un verde (por ejemplo, `#1E7B34`) y pulsa **Guardar cambios**.
9. Comprueba que **los dos botones** de la página han cambiado de color. Vuelve a dejar `#3858E9`.

**Parte D · Crear una página**

10. Menú del logotipo › **Salir a WordPress**. **Páginas › Añadir página**, título «Hazte socio», y **Editar con Elementor**.
11. **Añadir nuevo contenedor** › una columna. Arrastra **Encabezado** («Hazte socio de la biblioteca»), **Editor de texto** (dos líneas sobre el carné) y **Botón** («Pide tu carné», enlazado a `/contacto/`).
12. Revisa el móvil y pulsa **Publicar**.

**Parte E · Qué pasa sin Elementor**

13. **Plugins** › Elementor › **Desactivar** › **Saltar y desactivar**.
14. Abre «Actividades de invierno» en la web y compara con la figura 10.
15. Vuelve a **activar** Elementor y comprueba que el diseño reaparece.

## 10. Ejercicio

1. Cambia una imagen: en «Actividades de invierno», cambia la imagen de la caja **Taller de escritura** por *Parque de lectura* y publica.
2. En **Ajustes del sitio › Fuentes globales**, cambia la fuente **Principal** y observa qué cambia.
3. Rehaz «Actividades de invierno» con **bloques** en una página nueva, «Actividades de invierno (bloques)», usando patrones y las mismas imágenes.
4. Compara las dos versiones en móvil. ¿Cuál te resulta más fácil de mantener? ¿Por qué?
5. Describe, en cinco líneas, qué harías antes de **actualizar Elementor** en una web real de un cliente.

<details>
<summary>Ver la solución</summary>

- Selecciona el **Cuadro de imagen** desde Estructura (tercer contenedor dentro del segundo), en Contenido › Elegir imagen abre la biblioteca de medios y elige *Parque de lectura*. Publica.
- La fuente Principal la usan los encabezados que tienen la tipografía global. Si un widget tiene una tipografía propia, no cambia: por eso conviene usar siempre los globales.
- Por ejemplo: patrón de Banners o bloque **Fondo** con *Cuentacuentos* de fondo, título, párrafo y **Botones**; patrón **Servicios, 3 columnas** con las tres actividades; **Columnas** 50/50 con la imagen de la fachada y una **Lista**, más un botón a Contacto.
- Respuesta abierta. La versión con bloques no depende de ningún plugin y usa los estilos globales del tema; la de Elementor ofrece más controles de diseño.
- Copia de seguridad completa; comprobar compatibilidad con la versión de WordPress; actualizar Elementor y Pro (y complementos) a la vez, primero en una copia de pruebas; revisar las páginas clave en escritorio y móvil; vaciar la caché de Elementor si algo se ve mal.

</details>

## 11. Resumen

- Elementor es un **maquetador**: sus páginas no están hechas con bloques y dependen del plugin.
- Se reconoce por el menú **Elementor**, la etiqueta **— Elementor** y el enlace **Editar con Elementor**.
- El editor tiene **panel**, **lienzo**, **Estructura**, **modos de dispositivo**, **Historial** y **Publicar**.
- **Contenedores** que contienen **widgets**; cada widget tiene Contenido, Estilo y Avanzado.
- Los **Ajustes del sitio** guardan los colores y fuentes globales.
- Gratis y **Pro** son dos plugins; actualízalos juntos y con copia de seguridad.
- Si desactivas Elementor, se conserva el texto pero **se pierde el diseño**.
- Migrar a bloques es **rehacer** cada página con patrones y mantener el mismo slug.

## 12. Autoevaluación

1. Nombra tres pistas que indican que una página está hecha con Elementor.
2. ¿Qué diferencia hay entre un contenedor y un widget?
3. Cambias el tamaño de un título con el modo móvil activo. ¿Dónde se aplica el cambio?
4. ¿Para qué sirven los colores globales?
5. ¿Qué pasa con una página de Elementor si desactivas el plugin?
6. Vas a migrar una página a bloques. ¿Cómo evitas que se rompan los enlaces que apuntan a ella?

<details>
<summary>Ver las respuestas</summary>

1. La etiqueta «— Elementor» en Páginas, el enlace «Editar con Elementor» y el menú Elementor del escritorio (también el tema Hello Elementor o Elementor Pro en Plugins).
2. El contenedor es una caja que agrupa y coloca elementos; el widget es el contenido (encabezado, texto, imagen, botón).
3. Solo en móvil. Los demás tamaños conservan su valor.
4. Para definir la paleta una sola vez: los widgets que usan un color global cambian todos a la vez al modificarlo.
5. Se ve solo el contenido básico (títulos, textos, enlaces e imágenes sueltas), sin el diseño. Al reactivarlo, el diseño vuelve.
6. Pasando la antigua a borrador y dando a la nueva el mismo slug (la misma dirección).

</details>
