# Lección 7: Biblioteca de medios

*Tutorial de WordPress · Bloque 2: Crear contenido · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-07.json) · [imágenes de la práctica](../../playground/media/) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás subir, organizar y editar imágenes y otros archivos, y usarlos bien en tus entradas y páginas.

- Saber qué es la biblioteca de medios y qué archivos admite.
- Subir archivos desde Medios y desde el editor de bloques.
- Buscar y filtrar archivos en las vistas de cuadrícula y de lista.
- Rellenar el texto alternativo, el título, la leyenda y la descripción.
- Recortar, girar y escalar una imagen sin salir de WordPress.
- Usar los bloques Imagen, Galería, Fondo, Vídeo y Archivo.
- Entender los tamaños de imagen y preparar imágenes ligeras y accesibles.

**Duración:** 75 minutos. **Necesitas:** tu sitio de Playground o tu entorno local, con el contenido de la lección 6, y dos o tres fotos tuyas (JPG o PNG).

## 1. Qué es la biblioteca de medios

La **biblioteca de medios** es el almacén de todos los archivos que subes a WordPress: imágenes, documentos PDF, audio y vídeo. Cada archivo se sube una sola vez y puedes usarlo en tantas entradas y páginas como quieras. Se abre en **Medios › Biblioteca**.

1. **Añadir medios:** abre el área para subir archivos.
2. **Vista de lista / Vista de cuadrícula:** cambia la forma de ver los archivos.
3. **Filtros:** muestra solo un tipo de archivo (Imágenes, Audio, Vídeo, Documentos…) o los de un mes concreto.
4. **Selección en lotes:** permite marcar varios archivos para borrarlos de una vez.
5. **Buscar medios:** busca por nombre, título o texto alternativo.

![Biblioteca de medios en vista de cuadrícula](img/01-biblioteca.png)

*Figura 1. La biblioteca de medios en vista de cuadrícula.*

| Tipo | Formatos habituales | Para qué |
| --- | --- | --- |
| Imágenes | JPG, PNG, WebP, AVIF, GIF, HEIC | Fotos, ilustraciones, logotipos |
| Documentos | PDF, DOCX, XLSX, PPTX, ODT | Programas, formularios, folletos |
| Audio | MP3, M4A, OGG, WAV | Podcasts, grabaciones |
| Vídeo | MP4, MOV, WebM | Vídeos cortos propios |

> Por seguridad, WordPress no acepta cualquier archivo: los ejecutables (.exe), los scripts y, por defecto, los SVG se rechazan. Si un formato no aparece en la tabla, compruébalo antes de prometerlo en tu web.

## 2. Subir archivos

Hay tres caminos y todos llevan a la misma biblioteca:

- **Desde Medios:** pulsa **Añadir medios** (en la biblioteca o en el menú **Medios › Añadir medios**).
- **Desde el editor:** en un bloque Imagen, Galería, Vídeo o Archivo, pulsa **Subir**.
- **Arrastrando:** suelta el archivo desde tu ordenador sobre la biblioteca o sobre el editor.

Al pulsar **Añadir medios** aparece el área de subida:

1. **Zona para arrastrar:** suelta aquí uno o varios archivos a la vez.
2. **Seleccionar archivos:** abre el explorador de tu ordenador.
3. **Tamaño máximo de archivo:** el límite que admite tu servidor.

![Área de subida de archivos](img/02-subir.png)

*Figura 2. El área de subida de archivos.*

> En Playground el límite es de 2 GB, pero en un hosting normal suele estar entre 2 y 128 MB. Lo fija el servidor (PHP), no WordPress. Si un archivo no sube, reduce su peso o pide a tu proveedor que aumente el límite.

**Lo que hace WordPress al subir una imagen:**

- La guarda en `wp-content/uploads/año/mes/` (por ejemplo, `uploads/2026/12/`).
- Crea varias copias más pequeñas (miniatura, medio, grande…) para usar la más adecuada en cada sitio.
- Si la foto mide más de 2560 píxeles de ancho o de alto, crea una versión reducida con `-scaled` en el nombre y la usa en lugar del original.
- Lee los datos de la cámara (EXIF) para corregir la orientación de las fotos hechas con el móvil girado.

## 3. Vistas, filtros y búsqueda

La **vista de cuadrícula** es visual y abre cada archivo en una ventana. La **vista de lista** muestra los datos en una tabla, como la de Entradas:

1. **Columnas:** Archivo, Autor, Subido a y Fecha. Pulsa el nombre de una columna para ordenar.
2. **Acciones del archivo:** al pasar el ratón aparecen Editar, Borrar permanentemente, Ver, Copiar la URL y Descargar archivo.
3. **Subido a:** la entrada o página a la que está adjunto el archivo. «Sin adjuntar» significa que se subió desde Medios; con **Adjuntar** lo asocias a un contenido.
4. **Acciones en lote:** marca varias casillas y elige Borrar permanentemente.

![Biblioteca en vista de lista](img/03-lista.png)

*Figura 3. La biblioteca en vista de lista.*

> **Borrar permanentemente** no pasa por la papelera: el archivo desaparece del servidor y de todas las entradas que lo usaban, que mostrarán un hueco. Antes de borrar, comprueba en «Subido a» dónde se usa.

## 4. Detalles del adjunto

Al hacer clic en un archivo de la cuadrícula se abre la ventana **Detalles del adjunto**. Las flechas de arriba pasan al archivo anterior o siguiente.

1. **Datos del archivo:** fecha, autor, nombre, tipo, peso (KB) y dimensiones en píxeles.
2. **Texto alternativo:** describe la imagen para quien no puede verla.
3. **Título:** nombre interno para encontrarla en la biblioteca. Por defecto es el nombre del archivo.
4. **Leyenda de la imagen:** texto visible debajo de la imagen cuando la insertas.
5. **Descripción:** texto largo que aparece en la página propia del archivo.
6. **URL del archivo:** la dirección directa, con el botón para copiarla.
7. **Editar la imagen:** abre el editor de imágenes (apartado 5).
8. **Enlaces:** ver la página del archivo, editar más detalles, descargar o borrar.

![Ventana Detalles del adjunto](img/04-detalles.png)

*Figura 4. Detalles del adjunto de la fachada de la biblioteca.*

Los cambios se guardan solos al salir de cada campo: no hay botón Guardar.

| Campo | ¿Se ve en la web? | Ejemplo |
| --- | --- | --- |
| Texto alternativo | No; lo leen los lectores de pantalla y los buscadores | Fachada de la Biblioteca del barrio con la puerta de entrada y dos árboles |
| Título | No (solo en el escritorio) | Fachada de la biblioteca |
| Leyenda | Sí, debajo de la imagen | La biblioteca abre de lunes a sábado |
| Descripción | Solo en la página del adjunto | Foto tomada en diciembre de 2026 |

### Cómo escribir un buen texto alternativo

- Describe lo que la imagen **aporta** al texto, en una frase corta (menos de 125 caracteres).
- No empieces por «Imagen de…» ni «Foto de…»: el lector de pantalla ya lo anuncia.
- Si la imagen tiene texto importante (un cartel, un horario), escríbelo.
- Si es solo decorativa, déjalo vacío o marca **Marcar como decorativo** en el bloque Imagen.

## 5. Editar una imagen sin salir de WordPress

WordPress trae un editor sencillo para retoques rápidos. Ábrelo con **Editar la imagen** en los detalles del adjunto.

1. **Recortar:** primero arrastra sobre la imagen para dibujar la zona que quieres conservar; después pulsa Recortar.
2. **Escalar:** reduce las dimensiones del original manteniendo la proporción.
3. **Rotación de imagen:** gira 90° a la izquierda o a la derecha, o voltea en horizontal o vertical.
4. **Deshacer / Rehacer:** anulan o repiten el último cambio.
5. **Cancelar la edición / Guardar los cambios:** nada se aplica hasta que guardas.
6. **Panel Escalar imagen:** muestra las dimensiones originales y pide las nuevas.

![Editor de imágenes con el panel Escalar](img/05-editar.png)

*Figura 5. El editor de imágenes con el panel Escalar abierto.*

> WordPress no destruye el original: guarda la versión editada como un archivo nuevo. Si te equivocas, en **Editar más detalles › Editar imagen** aparece **Restaurar imagen original**.

Para retoques serios (luz, color, quitar objetos) usa un programa de fotos antes de subir la imagen. El editor de WordPress solo sirve para recortar, girar y reducir.

El bloque Imagen también tiene un botón para recortar, **Editar la imagen**, en su barra de herramientas. Ese recorte afecta solo a esa entrada: crea una copia recortada y deja intacta la imagen de la biblioteca.

## 6. Usar medios en el editor de bloques

En el insertador, la categoría **Medios** reúne los bloques que muestran archivos (1). Al pasar el ratón por encima de un bloque aparece una vista previa con su descripción (2).

![Bloques de la categoría Medios en el insertador](img/10-bloques-medios.png)

*Figura 6. Los bloques de la categoría Medios, con la vista previa del bloque Fondo.*

| Bloque | Para qué sirve | Atajo |
| --- | --- | --- |
| Imagen | Una sola imagen, con leyenda y enlace opcionales | `/imagen` |
| Galería | Varias imágenes en cuadrícula | `/galeria` |
| Fondo (antes «Portada») | Imagen o vídeo de fondo con texto encima | `/fondo` |
| Medios y texto | Imagen a un lado y texto al otro | `/medios` |
| Vídeo | Un vídeo subido a la biblioteca | `/video` |
| Audio | Un archivo de sonido con reproductor | `/audio` |
| Archivo | Enlace de descarga a un PDF u otro documento | `/archivo` |
| Incrustado | Contenido de YouTube, Vimeo, Spotify… pegando su URL | Pega la URL |

### El bloque Imagen

Al insertarlo, el bloque vacío ofrece tres opciones:

1. **Subir:** sube un archivo nuevo desde tu ordenador.
2. **Biblioteca de medios:** elige una imagen que ya está subida.
3. **Insertar desde una URL:** muestra una imagen alojada en otra web (no se copia a tu biblioteca).
4. **Texto alternativo:** en la barra lateral, pestaña Contenido.
5. **Marcar como decorativo:** oculta la imagen a los lectores de pantalla.

![Bloque Imagen vacío](img/06-bloque-imagen.png)

*Figura 7. Un bloque Imagen vacío y su panel de ajustes.*

Con **Biblioteca de medios** se abre la ventana **Selecciona o sube medios**:

1. **Pestañas:** Subir archivos o Biblioteca de medios.
2. **Imagen seleccionada:** marcada con una casilla azul.
3. **Texto alternativo:** si está vacío, rellénalo aquí antes de insertar. Se guarda en la biblioteca.
4. **Seleccionar:** inserta la imagen en el bloque.

![Ventana Selecciona o sube medios](img/07-seleccionar.png)

*Figura 8. Elegir una imagen de la biblioteca.*

Con la imagen ya insertada, el bloque muestra sus herramientas:

1. **Barra del bloque:** alineación, filtro de duotono, enlace, recortar, añadir texto encima (la convierte en bloque Fondo) y añadir leyenda.
2. **Reemplazar:** cambia la imagen por otra sin perder los ajustes.
3. **Medios:** el archivo que usa el bloque.
4. **Texto alternativo:** el que traía de la biblioteca; puedes cambiarlo solo para esta entrada.

![Imagen insertada con su barra de herramientas](img/08-imagen-insertada.png)

*Figura 9. La imagen del club de lectura insertada en el programa de enero.*

En la pestaña **Ajustes** (el engranaje, 1) eliges la **Resolución** (2): Miniatura, Medio, Grande o Tamaño completo. Por defecto WordPress usa Grande, que es suficiente para el ancho de una entrada.

![Ajuste de resolución de la imagen](img/09-resolucion.png)

*Figura 10. La resolución de la imagen.*

### El bloque Galería

En la ventana **Crear una galería** puedes marcar varias imágenes (1); abajo ves las seleccionadas (2). Pulsa **Crea una nueva galería** (3), ordena las imágenes arrastrándolas y termina con **Insertar galería**.

![Ventana Crear una galería con tres imágenes](img/11-crear-galeria.png)

*Figura 11. Selección de tres imágenes para la galería.*

Una galería es un grupo de bloques Imagen: cada imagen conserva su texto alternativo y su leyenda. Con la galería seleccionada, la pestaña Ajustes ofrece:

1. **La galería:** selecciónala entera; si tienes marcada una sola imagen, pulsa la flecha «Seleccionar bloque superior».
2. **Columnas:** de 1 a 8.
3. **Resolución:** el tamaño de copia que usan todas las imágenes.
4. **Recortar imágenes para ajustarlas:** iguala el alto de las imágenes de cada fila.
5. **Relación de aspecto:** fuerza la misma forma (1:1, 4:3, 16:9…) en todas.

![Galería de tres columnas y sus ajustes](img/12-galeria-ajustes.png)

*Figura 12. Una galería de tres columnas y sus ajustes.*

### Vídeo: mejor incrustado

Los vídeos pesan mucho y gastan el espacio y la transferencia de tu hosting. Lo recomendable es subirlos a YouTube o Vimeo y **pegar la URL** en un párrafo vacío: WordPress la convierte sola en un bloque Incrustado. Usa el bloque Vídeo solo para clips cortos (de menos de 1 minuto y unos pocos MB).

## 7. Tamaños de imagen y Ajustes › Medios

Cada vez que subes una imagen, WordPress genera copias en los tamaños que indica **Ajustes › Medios**:

1. **Miniatura:** 150 × 150 px, recortada a un cuadrado exacto. Se usa en listados y en la biblioteca.
2. **Tamaño medio:** como máximo 300 × 300 px, sin recortar.
3. **Tamaño grande:** como máximo 1024 × 1024 px, sin recortar. Es el que usa por defecto el bloque Imagen.
4. **Organizar en carpetas por mes y año:** crea `uploads/2026/12/`, `uploads/2027/01/`… Déjalo activado.

![Ajustes de medios](img/13-ajustes-medios.png)

*Figura 13. Ajustes de medios con sus valores por defecto.*

Además de estos tres, WordPress crea otros dos tamaños intermedios (768 px y 1536 px de ancho) y el tema puede añadir los suyos. Así, el navegador de cada visitante descarga la copia más pequeña que le sirva, gracias al atributo `srcset` que WordPress añade solo.

> Si cambias estos valores, solo afectan a las imágenes que subas a partir de ese momento. Para regenerar las antiguas hace falta un plugin (por ejemplo, Regenerate Thumbnails) o WP-CLI, que verás en la lección 21.

Una foto de 1600 × 1067 px como `club-de-lectura.jpg` acaba guardada así:

| Archivo | Dimensiones | Uso |
| --- | --- | --- |
| club-de-lectura.jpg | 1600 × 1067 | Original (Tamaño completo) |
| club-de-lectura-1536x1024.jpg | 1536 × 1024 | Pantallas grandes |
| club-de-lectura-1024x683.jpg | 1024 × 683 | Grande |
| club-de-lectura-768x512.jpg | 768 × 512 | Tabletas y móviles |
| club-de-lectura-300x200.jpg | 300 × 200 | Medio |
| club-de-lectura-150x150.jpg | 150 × 150 | Miniatura |

## 8. Buenas prácticas con las imágenes

Las imágenes son lo que más pesa en una web. Prepararlas bien antes de subirlas hace que el sitio cargue rápido y sea accesible.

| Antes de subir | Por qué | Ejemplo |
| --- | --- | --- |
| Nombre descriptivo, en minúsculas, sin espacios ni tildes | El nombre forma parte de la URL y ayuda a los buscadores | `club-de-lectura.jpg`, no `IMG_20261204_1823.jpg` |
| Ancho máximo de unos 2000 px | Más píxeles no se ven en pantalla y solo añaden peso | Una foto del móvil de 4000 px, reducida a 2000 px |
| Peso por debajo de 200-300 KB | Cada megabyte se nota en un móvil con mala cobertura | Comprime con Squoosh o TinyPNG |
| Formato adecuado | Cada formato sirve para algo | JPG o WebP para fotos; PNG o WebP para logotipos y capturas |
| Sin datos personales a la vista | Las fotos pueden mostrar caras, matrículas o documentos | Pide permiso a las familias antes de publicar fotos de niños |

Y al insertarlas:

- Escribe siempre el **texto alternativo** de las imágenes que aportan información.
- Usa **leyenda** cuando la imagen necesite contexto (quién, dónde, cuándo).
- Elige la **resolución** Grande para el contenido y Tamaño completo solo cuando la imagen ocupe todo el ancho.
- No subas la misma imagen dos veces: búscala antes en la biblioteca.

> **Novedad de WordPress 7.2:** la pestaña Medios del insertador muestra directamente un buscador y las vistas previas de tus archivos, y la Galería tiene una segunda variante en cuadrícula. Los pasos de esta lección siguen siendo válidos.

## 9. Práctica guiada

Trabaja sobre el borrador *Programa de actividades de enero*. Si usas Playground y empiezas de cero, carga el [sitio de práctica de esta lección](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-07.json): trae el contenido de la lección 6 y tres imágenes y un PDF en la biblioteca. Las dos imágenes que vas a subir están en la carpeta [`playground/media`](../../playground/media/) del repositorio.

1. **Explora la biblioteca.** Abre **Medios › Biblioteca**. Cambia a la vista de lista y después filtra por **Documentos**: solo debe quedar el PDF. Vuelve a **Todos los medios** y a la vista de cuadrícula.
2. **Sube dos imágenes.** Descarga `estanteria-novedades.jpg` y `parque-lectura-grande.jpg`. Pulsa **Añadir medios** y arrástralas a la zona de subida.
3. **Comprueba el escalado.** Abre `parque-lectura-grande`. El original medía 4000 × 3000 px y pesaba más de 4 MB, pero los detalles muestran 2560 × 1920 px y la URL del archivo termina en `-scaled.jpg`.
4. **Rellena los detalles.** En `estanteria-novedades` escribe el título *Estantería de novedades*, el texto alternativo *Estantería de madera llena de libros de colores* y la leyenda *Novedades de enero*.
5. **Edita una imagen.** En la misma ventana pulsa **Editar la imagen**, pulsa Escalar, escribe 1200 en la anchura, pulsa el botón azul Escalar y después **Guardar los cambios**. Comprueba que las dimensiones han cambiado.
6. **Completa el texto alternativo pendiente.** Abre *Cuentacuentos* y *Club de lectura* y escribe un texto alternativo para cada una.
7. **Añade una imagen al programa.** Abre el borrador *Programa de actividades de enero*, haz clic al final del encabezado, pulsa Intro y escribe `/imagen`. Elige **Biblioteca de medios › Club de lectura › Seleccionar**.
8. **Añade una galería.** Después del párrafo, inserta un bloque **Galería** con *Cuentacuentos*, *Club de lectura* y *Fachada de la biblioteca*. En Ajustes, deja 3 columnas y elige la relación de aspecto **Clásico 3:2**.
9. **Enlaza el PDF.** Al final de la entrada escribe `/archivo`, elige **Biblioteca de medios › Programa de actividades de enero** y comprueba que aparece el botón **Descargar**.
10. **Guarda y previsualiza.** Pulsa **Guardar borrador** y después **Vista previa**.

> En Playground, si recargas la página se pierden los cambios no guardados. Guarda el borrador a menudo.

## 10. Ejercicio

Prepara una entrada nueva, **Cuentacuentos de diciembre: así fue**, para contar cómo fue la actividad con fotos.

1. Crea la entrada en la categoría *Talleres infantiles*.
2. Empieza con un bloque **Fondo** que use la imagen *Cuentacuentos* y lleve encima el texto *¡Gracias por venir!*.
3. Escribe un párrafo de dos o tres líneas sobre la actividad.
4. Añade un bloque **Medios y texto** con *Fachada de la biblioteca* a la izquierda y, a la derecha, la dirección y el horario de la biblioteca.
5. Pon como **imagen destacada** de la entrada *Cuentacuentos* (pestaña Entrada › Establecer la imagen destacada).
6. Revisa que todas las imágenes tienen texto alternativo y que ninguna supera los 300 KB.
7. Guarda como borrador y previsualiza la entrada en el móvil con el botón **Ver › Móvil**.

<details>
<summary>Solución orientativa</summary>

- El bloque Fondo se inserta con `/fondo`; elige **Biblioteca de medios** y escribe el texto en el párrafo que aparece encima de la imagen.
- Otra forma: inserta un bloque Imagen y pulsa **Añadir texto encima de la imagen** en su barra; se convierte en Fondo.
- En Medios y texto, la imagen va a la izquierda por defecto; el botón «Mostrar medios a la derecha» la cambia de lado.
- La imagen destacada no se añade al contenido: la muestra el tema en los listados y en la cabecera de la entrada.
- El peso de cada imagen aparece en los detalles del adjunto (Tamaño del archivo).

</details>

## 11. Resumen

- La **biblioteca de medios** (Medios › Biblioteca) guarda todos los archivos subidos; cada archivo se sube una vez y se reutiliza.
- Se sube desde **Añadir medios**, desde los bloques del editor o arrastrando. El límite de tamaño lo pone el servidor.
- Cada imagen tiene **texto alternativo**, título, leyenda y descripción. El texto alternativo es el más importante para la accesibilidad.
- El **editor de imágenes** recorta, gira y escala sin perder el original.
- Los bloques **Imagen, Galería, Fondo, Medios y texto, Vídeo, Audio y Archivo** muestran los medios en el contenido; los vídeos largos, mejor incrustados desde YouTube o Vimeo.
- WordPress crea varias copias de cada imagen (**Ajustes › Medios**) y entrega la más adecuada a cada pantalla.

### Autoevaluación

1. ¿Dónde se guardan físicamente los archivos que subes y cómo se organizan?
2. ¿Qué diferencia hay entre el texto alternativo y la leyenda?
3. Subes una foto de 5000 px de ancho. ¿Qué hace WordPress con ella?
4. ¿Qué pasa en tus entradas si borras permanentemente una imagen de la biblioteca?
5. Quieres publicar un vídeo de 20 minutos. ¿Qué opción es mejor y por qué?

<details>
<summary>Respuestas</summary>

1. En `wp-content/uploads/`, en carpetas por año y mes (`2026/12/`) si está activada la opción de Ajustes › Medios.
2. El texto alternativo no se ve: describe la imagen para lectores de pantalla y buscadores. La leyenda sí se ve, debajo de la imagen.
3. La reduce a 2560 px en su lado mayor (archivo `-scaled`), usa esa versión como original y genera las copias de cada tamaño.
4. La imagen desaparece del servidor y las entradas que la usaban muestran un hueco o una imagen rota. No hay papelera para los medios.
5. Subirlo a YouTube o Vimeo y pegar la URL en el editor (bloque Incrustado): no ocupa espacio en tu hosting y se adapta a la conexión de cada visitante.

</details>

### Fuentes

- [Documentación de WordPress: Media Library Screen](https://wordpress.org/documentation/article/media-library-screen/)
- [Documentación de WordPress: Image Block](https://wordpress.org/documentation/article/image-block/)
- [Documentación de WordPress: Gallery Block](https://wordpress.org/documentation/article/gallery-block/)
- [Documentación de WordPress: Settings Media Screen](https://wordpress.org/documentation/article/settings-media-screen/)
- [W3C WAI: An alt Decision Tree](https://www.w3.org/WAI/tutorials/images/decision-tree/)

**Siguiente lección:** 8 · Menús, navegación y comentarios.
