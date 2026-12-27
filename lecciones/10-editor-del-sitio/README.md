# Lección 10: El editor del sitio: plantillas, partes de plantilla y estilos globales

*Tutorial de WordPress · Bloque 3: Diseñar sin código · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-10.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás cambiar el diseño de toda la web con un tema de bloques sin escribir código.

- Recorrer el **editor del sitio** (Apariencia › Editor) y sus secciones.
- Entender qué es una **plantilla** y qué plantilla usa cada tipo de contenido.
- Editar una plantilla con bloques y la **Vista de lista**.
- Editar las **partes de plantilla** Cabecera y Pie de página, que se repiten en todas las plantillas.
- Crear una **plantilla personalizada** y aplicarla a una página.
- Cambiar los **estilos globales**: variaciones, colores, tipografía y estilos por bloque.
- Guardar, revisar el historial con **Revisiones** y **restablecer** cuando algo sale mal.

Duración: 75 minutos. Necesitas: el sitio de la lección 9 con Twenty Twenty-Five activo, o el enlace de Playground de la práctica guiada.

## 1. Qué es el editor del sitio

En la lección 6 usaste el editor de bloques para escribir el **contenido** de una entrada o una página. El **editor del sitio** usa los mismos bloques para diseñar lo que rodea a ese contenido: la cabecera, el pie, cómo se presenta una entrada, la lista del blog, los colores y las fuentes. Solo existe con **temas de bloques** como Twenty Twenty-Five, y se abre en **Apariencia › Editor**.

> **Idea clave:** el contenido se escribe en Entradas y Páginas; el diseño se hace en Apariencia › Editor. Lo que cambias en el editor del sitio afecta a todas las páginas que usan esa plantilla o esa parte, no a una sola.

*Figura 1. La pantalla de inicio del editor del sitio, con el menú Diseño.*

![Editor del sitio: menú Diseño y vista previa](img/01-editor.png)

1. **Identidad** (título, logo e icono del sitio) y **Estilos** (colores, fuentes y espaciados de toda la web).
2. **Páginas**, **Navegación** (los menús de la lección 8), **Patrones** (donde viven también las partes de plantilla) y **Plantillas**.
3. La **vista previa** de la web. Al pulsarla entras a editar la plantilla que se está mostrando, aquí «Inicio del blog».
4. El estado de guardado. **Guardado** indica que no hay cambios pendientes.

La flecha junto a «Diseño» te devuelve al escritorio. Dentro del editor, la paleta de comandos (**Ctrl+K**, o **Cmd+K** en Mac) te lleva directamente a cualquier plantilla, parte o ajuste escribiendo su nombre.

## 2. Plantillas: el molde de cada tipo de página

Una **plantilla** es el molde con el que WordPress muestra un tipo de contenido. Las entradas se muestran con la plantilla «Entradas individuales»; la portada del blog, con «Inicio del blog»; las páginas, con su propia plantilla. Cuando no hay una plantilla específica, WordPress usa **Índice**, la plantilla de reserva que todo tema de bloques tiene.

*Figura 2. Diseño › Plantillas con las plantillas de Twenty Twenty-Five.*

![Lista de plantillas](img/02-plantillas.png)

1. **Todas las plantillas** o solo las del tema activo (Twenty Twenty-Five).
2. **Añadir plantilla** crea una plantilla nueva (sección 5).
3. Cada tarjeta muestra una miniatura y una descripción de cuándo se usa. Al pulsarla se abre para editarla.
4. **Autor** indica de dónde viene: del tema o de un usuario, si la creaste tú.

| Si se visita… | WordPress busca la plantilla… | Y si no existe usa… |
| --- | --- | --- |
| La portada del blog | Inicio del blog | Índice |
| Una entrada | Entradas individuales | Índice |
| Una página | Páginas (o una plantilla personalizada asignada) | Índice |
| Una categoría o una etiqueta | Archivos de categorías / de etiquetas | Todos los archivos, luego Índice |
| Una búsqueda | Resultados de búsqueda | Índice |
| Una dirección que no existe | Página 404 | Índice |

Esta forma de elegir la plantilla más específica se llama **jerarquía de plantillas**; la verás en detalle en la lección 18.

## 3. Editar una plantilla

Abre la plantilla **Entradas individuales**. La interfaz es la del editor de bloques que ya conoces, con algunos cambios.

*Figura 3. La plantilla Entradas individuales abierta en el editor.*

![Plantilla Entradas individuales en el editor](img/03-plantilla-entrada.png)

1. El nombre de lo que estás editando y su tipo: «Entradas individuales · Plantilla».
2. La **Cabecera** forma parte de la plantilla, pero es una parte compartida (sección 4).
3. La pestaña **Plantilla** del panel de ajustes describe la plantilla; la pestaña **Bloque** muestra los ajustes del bloque seleccionado.
4. **Contenido** lista las partes de plantilla que usa: Cabecera y Pie de página. Pulsa una para seleccionarla.
5. **Guardar** se activa cuando hay cambios.

En una plantilla no ves el texto de una entrada concreta, sino **bloques de datos**: Título, Imagen destacada, Nombre del autor, Categorías, Contenido, Comentarios… Cada uno se rellena con los datos de la entrada que se esté visitando. Si mueves el bloque Imagen destacada encima del Título, todas las entradas cambian a la vez.

*Figura 4. La Vista de lista muestra la estructura de la plantilla.*

![Vista de lista de la plantilla](img/04-vista-lista.png)

1. El botón **Vista de lista** (tres líneas) abre el panel de estructura.
2. La plantilla tiene tres piezas: **Cabecera**, un **Grupo** con el contenido de la entrada y **Pie de página**. Despliega cada una con la flecha.
3. Al seleccionar un elemento en la lista, se resalta en el lienzo.

> **Consejo:** en las plantillas hay muchos bloques Grupo anidados. Selecciona en la Vista de lista en lugar de hacer clic en el lienzo: es más preciso.

## 4. Partes de plantilla: cabecera y pie

Una **parte de plantilla** es un bloque de diseño que se reutiliza en varias plantillas, como la cabecera y el pie. Funciona como un bloque sincronizado (lección 6): se edita una vez y el cambio aparece en todas las plantillas que la usan.

*Figura 5. La Cabecera seleccionada dentro de una plantilla.*

![Parte de plantilla Cabecera seleccionada](img/09-parte-cabecera.png)

1. La parte seleccionada se marca con un borde de color morado, el color de los elementos compartidos.
2. **Editar original** abre la parte sola, sin el resto de la plantilla.
3. **Editar navegación** salta a los ajustes del menú de la cabecera (lección 8).
4. Las **migas de pan** indican dónde estás: Plantilla › Cabecera.

*Figura 6. La parte Cabecera abierta con Editar original.*

![Editor de la parte de plantilla Cabecera](img/10-editar-cabecera.png)

1. El título indica «Cabecera · Parte de plantilla». **Volver** regresa a la plantilla de la que venías.
2. El lienzo muestra solo la cabecera.
3. **Contenido** lista los bloques principales: Título del sitio y Menú principal.
4. **Diseño** ofrece cabeceras alternativas del tema. Al elegir una se sustituye el diseño, pero se mantienen tu título y tu menú.

Todas las partes de plantilla están en **Diseño › Patrones**, en el grupo de categorías superior.

*Figura 7. Patrones › Todas las partes de plantilla.*

![Lista de partes de plantilla](img/11-partes.png)

1. Las partes se agrupan por **área**: Cabecera, Pie de página y General. Debajo están las categorías de patrones (lección 6).
2. **Añadir patrón** permite crear una parte de plantilla nueva.
3. Twenty Twenty-Five trae varias cabeceras y pies alternativos, como «Columnas del pie de página», «Boletín en pie de página» o «Cabecera con título grande».

> **Cuidado:** el pie de Twenty Twenty-Five trae enlaces de ejemplo (Blog, Acerca de, FAQs, Autores, Eventos, Tienda…) que no llevan a ningún sitio. Revisa el pie siempre antes de publicar una web.

## 5. Crear una plantilla personalizada

Puedes crear plantillas nuevas para un tipo de contenido que aún no tiene la suya, o plantillas **personalizadas** que se aplican a mano a una entrada o página concreta.

*Figura 8. El diálogo Añadir plantilla.*

![Diálogo Añadir plantilla](img/12-anadir-plantilla.png)

1. **Página de inicio**: una portada distinta del listado del blog.
2. **Páginas**: una plantilla para todas las páginas o solo para una página concreta.
3. Plantillas por tipo de archivo y **Elemento individual: Entrada**, para una entrada concreta.
4. **Plantilla personalizada**: una plantilla con nombre que eliges desde el editor de cada entrada o página.

Para crear una plantilla personalizada:

1. En Diseño › Plantillas, pulsa **Añadir plantilla › Plantilla personalizada**.
2. Escribe un nombre que describa su uso, por ejemplo «Página a ancho completo», y pulsa **Crear**.
3. En **Elige un patrón**, escoge «Contenido de respaldo» (cabecera, contenido y pie) o pulsa **Saltar** para empezar en blanco.
4. Edita los bloques y pulsa **Guardar**.

*Figura 9. La plantilla personalizada recién creada.*

![Plantilla personalizada en el editor](img/13-plantilla-personalizada.png)

1. El nombre que le diste, con el tipo «Plantilla».
2. Al partir de «Contenido de respaldo», ya incluye la Cabecera y el Pie del sitio.
3. Contenido lista las partes que usa.
4. **Guardar** la crea; aparece el aviso «Plantilla actualizada».

Para aplicarla, abre la página en el editor (Páginas › Contacto). En la pestaña **Página** del panel de ajustes, pulsa la fila **Plantilla**, elige la tuya en la lista desplegable y pulsa **Guardar**.

## 6. Estilos globales

Los **estilos globales** deciden el aspecto de toda la web: paleta de colores, fuentes, tamaños, espaciados y el estilo por defecto de cada bloque. Se abren con el botón **Estilos** (el círculo medio relleno) o desde Diseño › Estilos.

*Figura 10. El panel Estilos.*

![Panel Estilos](img/05-estilos.png)

1. El botón **Estilos** abre y cierra el panel.
2. **Ver estilos** muestra las variaciones de estilo del tema.
3. Los ajustes globales: **Tipografía**, **Colores**, **Fondo**, **Sombras** y **Estructura** (anchura del contenido y márgenes).
4. **Bloques y elementos** cambia el estilo de un elemento (los enlaces, los encabezados) o de un tipo de bloque en todo el sitio, por ejemplo, todos los botones o todas las citas.
5. **Libro de estilos** (el ojo) muestra todos los bloques con el estilo actual; **Revisiones** abre el historial; **Más** (⋮) incluye CSS adicional y Restablecer estilos.

### Variaciones de estilo

Una **variación** es un conjunto completo de colores y fuentes preparado por el tema. Twenty Twenty-Five incluye nueve variaciones, además de variaciones solo de color y solo de tipografía.

*Figura 11. Ver estilos: variaciones completas y variaciones de color.*

![Variaciones de estilo de Twenty Twenty-Five](img/06-variaciones.png)

1. **Variaciones de estilo**: al pulsar una, toda la vista previa cambia. La primera es la del tema por defecto.
2. **Variaciones de color**: cambian solo la paleta y mantienen las fuentes.

### Colores, bloques y elementos

*Figura 12. Estilos › Colores (izquierda) y Estilos › Bloques y elementos (derecha).*

![Paneles Colores y Bloques y elementos](img/07-colores.png)

1. **Paleta**: los colores disponibles en todo el sitio. Con **Editar paleta** puedes cambiar los del tema o añadir colores propios.
2. **Elementos**: el aspecto de los enlaces, las leyendas y las citas en toda la web. Entra en **Enlace** y pulsa **Color** para cambiar el color de los enlaces; en **Estados** eliges cómo se ven al pasar el ratón.
3. **Encabezados**: todos a la vez o cada nivel por separado. Más abajo están los controles de formulario y la lista de **Bloques**, donde encontrarás **Botón**.

> **Consejo:** usa colores de la paleta en vez de elegir colores sueltos. Si un día cambias la paleta, todo lo que use esos colores se actualiza solo.

### Tipografía

*Figura 13. Estilos › Tipografía.*

![Panel de tipografía](img/08-tipografia.png)

1. **Conjuntos de fuentes**: parejas de fuentes para títulos y texto preparadas por el tema, como «Literata & Fira Sans» o «Vollkorn & Fira Code».
2. **Fuentes** instaladas. El icono de ajustes abre la **biblioteca de fuentes**, donde puedes subir fuentes o instalar Google Fonts. Es lo mismo que **Apariencia › Fuentes**.
3. **Elementos › Texto**: fuente, tamaño e interlineado del texto general. Los enlaces, los encabezados, las leyendas y los botones se cambian en **Bloques y elementos**.

### Estilo de bloque y estilo local

Un bloque puede tener estilos a tres niveles. Gana siempre el más concreto:

| Nivel | Dónde se cambia | A qué afecta |
| --- | --- | --- |
| Tema | theme.json del tema (bloque 6) | Valores de partida |
| Global | Estilos (paleta, tipografía, Bloques y elementos) | Todo el sitio |
| Local | Pestaña Estilos del bloque seleccionado | Solo ese bloque |

Si cambias el color de un botón concreto en una entrada, ese botón ya no seguirá los cambios globales. Para un diseño coherente, cambia primero los estilos globales y usa los locales solo para excepciones.

## 7. Guardar, revisiones y restablecer

**Guardar.** Los cambios del editor del sitio no se publican hasta que pulsas **Guardar**. Si has tocado varias cosas (una plantilla, una parte y los estilos), aparece un panel que lista cada elemento modificado con una casilla; puedes desmarcar lo que no quieras guardar todavía.

**Revisiones de estilos.** Cada vez que guardas cambios de estilos se crea una revisión. El botón **Revisiones** (el reloj del panel Estilos) muestra el historial: al pulsar una revisión, la vista previa la muestra, y **Aplicar** la recupera.

**Restablecer.** Lo que modificas en el editor del sitio se guarda en la base de datos, sin tocar los archivos del tema. Por eso siempre puedes volver al original:

- Estilos: **Más (⋮) › Restablecer estilos**.
- Una plantilla o una parte del tema: en su lista, botón **Acciones (⋮) › Restablecer**.
- Una plantilla o una parte creada por ti: **Acciones › Eliminar**.

> **Cuidado:** si cambias a otro tema, tus personalizaciones de plantillas y estilos se quedan asociadas al tema anterior. Vuelven si reactivas ese tema, pero no pasan al nuevo.

## 8. Práctica guiada

Abre el sitio de la lección (la Biblioteca al terminar la lección 9, con Twenty Twenty-Five activo): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-10.json). Se abre en Apariencia › Editor.

**Parte A · Recorrer el editor**

1. Identifica en el menú Diseño las secciones Identidad, Estilos, Páginas, Navegación, Patrones y Plantillas.
2. Entra en **Plantillas** y lee la descripción de Índice, Inicio del blog y Entradas individuales.

**Parte B · Editar una plantilla**

3. Abre **Entradas individuales** y abre la **Vista de lista**.
4. Despliega el Grupo central y selecciona el bloque **Contenido**.
5. Añade justo debajo un bloque **Párrafo** con el texto «¿Te ha gustado? Pide el libro en el mostrador de la biblioteca.» y pulsa **Guardar**.
6. Visita la entrada «Programa de actividades de enero»: el párrafo aparece al final. Abre otra entrada: también aparece.

**Parte C · Editar una parte de plantilla**

7. Vuelve a Entradas individuales, haz clic en la cabecera y pulsa **Editar original**.
8. En **Diseño**, elige **Cabecera centrada del sitio**. Pulsa **Guardar** y después **Volver**.
9. Abre la plantilla **Inicio del blog**: la cabecera también ha cambiado, porque la parte es compartida.

**Parte D · Estilos globales**

10. Abre **Estilos › Ver estilos** y prueba varias variaciones. Quédate con la que más te guste.
11. En **Tipografía › Conjuntos de fuentes**, elige «Literata & Fira Sans».
12. En **Bloques y elementos › Enlace**, pulsa **Color** y elige otro color de la paleta. Después pulsa **Color** otra vez para cerrarla: si se queda abierta, tapa el botón Guardar del paso siguiente.
13. Pulsa **Guardar**. Revisa el panel de guardado y confirma.

**Parte E · Revisiones y restablecer**

14. Pulsa **Revisiones** (el reloj). Selecciona la revisión más antigua y observa la vista previa; sal sin aplicar.
15. En **Plantillas**, abre las **Acciones** (⋮) de Entradas individuales y pulsa **Restablecer**. El párrafo de la parte B desaparece.

**Parte F · Plantilla personalizada**

16. **Añadir plantilla › Plantilla personalizada**, llámala «Página a ancho completo» y pulsa **Crear**.
17. Elige el patrón **Contenido de respaldo**, borra el bloque Imagen destacada y pulsa **Guardar**.
18. Ve a **Páginas › Contacto**, ábrela, pulsa la fila **Plantilla** y elige «Página a ancho completo». Guarda y visita la página.

## 9. Ejercicio

La Biblioteca quiere renovar su imagen antes de enero. Hazlo solo con el editor del sitio:

1. Aplica una **variación de color** distinta y elige un **conjunto de fuentes** nuevo.
2. Haz que **todos los botones** del sitio tengan las esquinas redondeadas, desde Estilos › Bloques y elementos › Botón.
3. Edita la parte **Pie de página**: cambia el párrafo «Twenty Twenty-Five» por «© 2026 Biblioteca del barrio» y borra los enlaces de ejemplo en inglés del tema.
4. Crea una plantilla personalizada **«Página sin título ni imagen»** que no muestre los bloques Título e Imagen destacada y aplícala a la página Quiénes somos. Twenty Twenty-Five ya trae una parecida, «Página sin título».
5. Usa **Revisiones** para comprobar que se han guardado tus cambios de estilo.

<details>
<summary>Ver la solución</summary>

- Estilos › Ver estilos › Variaciones de color. Después, Estilos › Tipografía › Conjuntos de fuentes. Guarda.
- Estilos › Bloques y elementos › busca «Botón» › Bordes › Radio. Guarda. El cambio afecta a todos los botones que no tengan un estilo local.
- Patrones › Pie de página › Pie de página (o en una plantilla, selecciona el pie y pulsa Editar original). Edita el párrafo; en la Vista de lista, selecciona los bloques Navegación de ejemplo y elimínalos. Guarda.
- Plantillas › Añadir plantilla › Plantilla personalizada › «Página sin título ni imagen» › Contenido de respaldo. Borra los bloques Título e Imagen destacada y guarda. En Páginas › Quiénes somos › pestaña Página › fila Plantilla › «Página sin título ni imagen».
- Estilos › Revisiones: verás una revisión por cada vez que guardaste estilos.

</details>

## 10. Resumen

- El **editor del sitio** (Apariencia › Editor) diseña con bloques todo lo que rodea al contenido. Solo existe en temas de bloques.
- Una **plantilla** es el molde de un tipo de contenido. WordPress usa la más específica y, si no hay, **Índice**.
- En las plantillas hay bloques de datos (Título, Contenido, Imagen destacada…) que se rellenan con cada entrada o página.
- Las **partes de plantilla** (Cabecera, Pie) se comparten: un cambio llega a todas las plantillas. Se editan con **Editar original** o desde Patrones.
- **Añadir plantilla** crea plantillas por tipo de contenido o **personalizadas**, que se asignan a mano a cada página o entrada.
- Los **estilos globales** controlan variaciones, paleta, tipografía, estructura y el estilo de cada tipo de bloque. Lo local gana a lo global.
- Nada se publica sin **Guardar**. **Revisiones** recupera estilos anteriores y **Restablecer** devuelve una plantilla o los estilos al original del tema.

## 11. Autoevaluación

1. ¿Qué diferencia hay entre editar una página en Páginas y editar la plantilla Páginas en el editor del sitio?
2. Visitas una categoría y el tema no tiene plantilla de archivos. ¿Qué plantilla usa WordPress?
3. ¿Por qué un cambio en la Cabecera aparece en todas las plantillas?
4. ¿Qué significa el borde morado alrededor de un bloque en el editor del sitio?
5. ¿Cómo aplicas una plantilla personalizada a la página Contacto?
6. Cambias el color del enlace en Estilos › Colores, pero un enlace concreto no cambia. ¿Por qué?
7. Has estropeado la plantilla Entradas individuales. ¿Cómo vuelves a la versión del tema?

<details>
<summary>Ver las respuestas</summary>

1. En Páginas cambias el contenido de una sola página; en la plantilla cambias el diseño de todas las páginas que la usan.
2. Índice, la plantilla de reserva (o Todos los archivos, si existe).
3. Porque es una parte de plantilla: un único elemento que todas las plantillas incluyen.
4. Que es un elemento compartido (parte de plantilla o bloque sincronizado): si lo editas, cambia en todos los sitios donde aparece.
5. Abriendo la página en el editor y, en la pestaña Página, cambiando su plantilla por la tuya. Después, actualiza la página.
6. Porque ese enlace tiene un estilo local, que tiene prioridad sobre el global.
7. En Diseño › Plantillas, Acciones (⋮) de Entradas individuales › Restablecer.

</details>
