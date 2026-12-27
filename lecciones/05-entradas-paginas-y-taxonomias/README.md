# Lección 5: Entradas y páginas; categorías y etiquetas

*Tutorial de WordPress · Bloque 2: Crear contenido · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-05.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás qué tipo de contenido crear en cada caso y cómo ordenarlo para que los visitantes lo encuentren.

- Distinguir una entrada de una página y saber cuándo usar cada una.
- Crear, guardar como borrador, programar y publicar una entrada.
- Crear páginas y ordenarlas con una página superior.
- Organizar las entradas con categorías y etiquetas.
- Usar la edición rápida y las acciones en lote para trabajar más deprisa.

**Duración:** 75 minutos. **Necesitas:** tu sitio de Playground o tu entorno local, con los ajustes de la lección 4 (enlaces permanentes con *Nombre de la entrada*).

## 1. Entradas o páginas: ¿cuál uso?

WordPress tiene dos tipos de contenido básicos. La pregunta clave es: **¿este contenido caduca o es fijo?**

| | Entradas | Páginas |
| --- | --- | --- |
| Para qué sirven | Noticias, avisos, artículos: contenido con fecha | Información estable: Quiénes somos, Servicios, Contacto |
| Cómo se muestran | En el blog, de la más nueva a la más antigua | Sueltas, normalmente enlazadas desde el menú |
| Cómo se ordenan | Con categorías y etiquetas | Con una página superior (jerarquía) |
| Fecha y autor | Importan y suelen mostrarse | Casi nunca se muestran |
| Se pueden fijar arriba del blog | Sí («Fijo») | No |

En la *Biblioteca del barrio*, «Nuevo horario de invierno» es una entrada; «Quiénes somos» es una página.

## 2. La pantalla Entradas

En *Entradas › Todas las entradas* están todas tus entradas, sea cual sea su estado.

1. **Añadir entrada:** abre el editor con una entrada en blanco.
2. **Filtros por estado:** Todo, Publicados, Programada, Borrador, Pendiente… El número indica cuántas hay.
3. **Acciones en lote y filtros:** filtra por fecha o por categoría, o aplica una acción a varias entradas a la vez.
4. **Categorías y Etiquetas:** cada entrada muestra las suyas. Pulsa una para ver solo las entradas que la tienen.
5. **Acciones de la fila:** aparecen al pasar el ratón por el título: Editar, Edición rápida, Papelera y Ver.

![Lista de entradas](img/01-entradas.png)

*Figura 1. La lista de entradas.*

> Lo que mandas a la **Papelera** no se borra del todo: puedes restaurarlo durante 30 días.

## 3. Escribir y publicar una entrada

Al pulsar *Añadir entrada* se abre el **editor de bloques**. Lo veremos a fondo en la lección 6; hoy basta con lo esencial.

1. **Título:** escríbelo arriba. WordPress crea con él el *slug*.
2. **Contenido:** escribe debajo. Cada párrafo es un bloque.
3. **Pestaña Entrada:** en la barra lateral están los ajustes del documento. Si no la ves, pulsa el icono de *Ajustes* (arriba a la derecha).
4. **Estado y Fecha:** quién puede ver la entrada y cuándo se publica.
5. **Slug:** la parte final de la dirección. Con los enlaces de la lección 4 queda así: `misitio.com/nuevo-horario-de-invierno/`.
6. **Publicar / Guardar:** en una entrada nueva el botón dice *Publicar*; en una ya publicada, *Guardar*.

![Editor de una entrada](img/02-editor-entrada.png)

*Figura 2. El editor de una entrada y su barra lateral.*

### Estados de publicación

Pulsa la fila **Estado** en la barra lateral para cambiarlo (1). También puedes protegerla con contraseña (2) o fijarla arriba del blog (3).

| Estado | Quién la ve | Cuándo usarlo |
| --- | --- | --- |
| Borrador | Solo los usuarios del panel con permiso | Todavía la estás escribiendo |
| Pendiente de revisión | Solo los usuarios del panel con permiso | Un Colaborador la termina y espera a que un Editor la publique |
| Privada | Solo administradores y editores | Notas internas |
| Programada | Nadie hasta la fecha elegida | Se publicará sola en el futuro |
| Publicada | Todo el mundo | Ya está lista |

![Menú Estado](img/03-estado-visibilidad.png)

*Figura 3. El menú Estado.*

> **Programar:** pulsa la fila **Fecha**, elige un día futuro y pulsa *Programar*. Comprueba antes que la zona horaria es la correcta (lección 4).

## 4. Categorías y etiquetas

Las dos sirven para agrupar entradas, pero de forma distinta. Las **categorías** son los grandes cajones del sitio; las **etiquetas**, palabras clave sueltas.

| | Categorías | Etiquetas |
| --- | --- | --- |
| Idea | El tema general (índice de un libro) | Detalles concretos (índice alfabético) |
| Jerarquía | Sí: puede haber subcategorías | No |
| ¿Obligatorias? | Sí: si no eliges, va a la categoría por defecto | No |
| Cuántas por entrada | Pocas: una o dos | Las que ayuden, sin pasarse |
| Ejemplo | Actividades › Club de lectura | novela, infantil, poesía |

### Desde el editor

En la pestaña *Entrada*, más abajo, están los paneles **Categorías** y **Etiquetas**.

1. Marca una o varias categorías. Las subcategorías aparecen sangradas bajo su categoría superior.
2. *Añadir categoría* crea una nueva sin salir del editor.
3. Escribe una etiqueta y pulsa Intro o una coma. Si ya existe, WordPress te la sugiere.

![Paneles Categorías y Etiquetas](img/04-categorias-etiquetas-editor.png)

*Figura 4. Paneles Categorías y Etiquetas del editor.*

### La pantalla Categorías

En *Entradas › Categorías* las creas y las ordenas con calma.

1. **Nombre:** como aparecerá en el sitio.
2. **Slug:** la versión para la dirección, en minúsculas y sin tildes. Si lo dejas vacío, WordPress lo crea.
3. **Categoría superior:** convierte la categoría en subcategoría de otra.
4. Las subcategorías se ven con un guion delante.
5. **Cantidad:** número de entradas publicadas en esa categoría.
6. La **categoría por defecto** no se puede borrar. Si borras otra, sus entradas pasan a esta.

![Pantalla Categorías](img/05-categorias.png)

*Figura 5. La pantalla Categorías.*

> WordPress llama a la categoría por defecto *Sin categoría*. Cámbiale el nombre por uno útil (aquí, *General*) con *Edición rápida*.

### La pantalla Etiquetas

*Entradas › Etiquetas* funciona igual (1), pero sin campo de categoría superior: las etiquetas no tienen jerarquía. En la lista (2) ves cuántas entradas usan cada una.

![Pantalla Etiquetas](img/06-etiquetas.png)

*Figura 6. La pantalla Etiquetas.*

### Lo que ve el visitante

Cada categoría y cada etiqueta tiene su propia página de archivo con todas sus entradas (1), por ejemplo `misitio.com/tag/novela/` o `misitio.com/category/actividades/club-de-lectura/`.

![Archivo de la etiqueta novela](img/07-archivo-etiqueta.png)

*Figura 7. Archivo público de la etiqueta «novela».*

## 5. Páginas y jerarquía

En *Páginas › Todas las páginas* la lista es parecida a la de entradas, pero sin categorías ni etiquetas.

1. **Añadir página** abre el mismo editor de bloques.
2. Las **páginas hijas** llevan un guion delante: *Préstamo de libros* y *Wifi y ordenadores* cuelgan de *Servicios*.

![Lista de páginas](img/08-paginas.png)

*Figura 8. La lista de páginas, con dos páginas hijas.*

En el editor de una página, la pestaña se llama *Página* (1). No hay paneles de categorías ni etiquetas; en su lugar tienes:

2. **Plantilla:** el diseño con el que se muestra (lo veremos en el bloque 3).
3. **Superior:** la página de la que cuelga. Su dirección queda anidada: `misitio.com/servicios/prestamo-de-libros/`.

![Ajustes de una página hija](img/09-editor-pagina.png)

*Figura 9. Ajustes de una página hija.*

## 6. Trabajar más rápido: edición rápida y en lote

No hace falta abrir el editor para cambios pequeños.

- **Edición rápida** (al pasar el ratón por una fila): cambia título, slug, fecha, categorías, etiquetas o estado de una sola entrada. En las páginas, también la página superior y el orden.
- **Editar en lote:** marca varias entradas, elige *Editar en lote* y pulsa *Aplicar*.

1. Las entradas seleccionadas. Pulsa la × para quitar alguna.
2. Marca categorías para **añadirlas** a todas. El guion indica que solo algunas la tienen.
3. Cambia el autor de todas a la vez.
4. Cambia el estado de todas a la vez.
5. Pulsa **Actualizar** para aplicar los cambios.

![Edición en lote](img/10-edicion-en-lote.png)

*Figura 10. Edición en lote de varias entradas.*

## 7. Práctica guiada

Seguimos con la web de la *Biblioteca del barrio* de la lección 4. Tardarás unos 30 minutos. Si empiezas de cero, abre el [sitio preparado de esta lección](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-05.json).

- [ ] En *Entradas › Categorías*, cambia el nombre de *Sin categoría* a «General» y su slug a `general` con *Edición rápida*.
- [ ] Crea las categorías «Noticias», «Actividades» y «Reseñas». Después crea «Club de lectura» y «Talleres infantiles» con *Actividades* como categoría superior.
- [ ] Crea una entrada «Nuevo horario de invierno» en *Noticias*, con la etiqueta «horarios». Publícala.
- [ ] Crea una entrada «Taller de cuentacuentos para peques» en *Talleres infantiles*, con la etiqueta «infantil». Prográmala para el día 20 a las 11:00.
- [ ] Escribe el principio de una entrada «Reseña: cinco novelas para el invierno» en *Reseñas* y guárdala como borrador.
- [ ] Crea las páginas «Quiénes somos», «Servicios» y «Contacto». Después crea «Préstamo de libros» y «Wifi y ordenadores» con *Servicios* como superior.
- [ ] Vuelve a *Entradas* y comprueba los filtros: 1 programada y 1 borrador.
- [ ] Visita el sitio y abre `/category/noticias/` y `/servicios/prestamo-de-libros/`.

### Último paso: prepara el borrador de la lección 6

En la lección 6 aprenderás a trabajar con bloques sobre una entrada ya escrita. Déjala preparada ahora; no hace falta entender todavía el código, solo copiarlo.

1. Ve a **Entradas › Añadir entrada** y escribe el título «Programa de actividades de enero».
2. Abre **Opciones** (⋮, arriba a la derecha) y elige **Editor de código** (o pulsa Ctrl + Mayús + Alt + M).
3. Copia el código de abajo y pégalo en el recuadro grande, *Empieza a escribir texto o HTML*.
4. Pulsa **Salir del editor de código**: verás un encabezado, un párrafo, una lista, una cita y un botón «Inscríbete».
5. En la pestaña **Entrada**, marca la categoría *Actividades* y pulsa **Guardar como borrador**. No la publiques.

```html
<!-- wp:heading -->
<h2 class="wp-block-heading">Actividades de enero</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Este mes vuelven el club de lectura, los cuentacuentos y un taller de escritura para adultos.</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li>Club de lectura: jueves 8 a las 18:30</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Cuentacuentos: sábado 17 a las 11:00</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Taller de escritura: martes 27 a las 19:00</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p>Todas las actividades son gratuitas para las personas socias.</p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button">Inscríbete</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
```

> Lo que ves en el código son los **bloques** de la entrada: cada pareja `<!-- wp:... -->` y `<!-- /wp:... -->` marca dónde empieza y acaba uno. Lo estudiaremos en la lección 6.

## 8. Ejercicio

La biblioteca te pasa esta lista de contenidos. Decide si cada uno es **entrada** o **página** y, si es entrada, qué categoría y qué etiquetas le pondrías:

1. Las normas para hacerse socio de la biblioteca.
2. La biblioteca cierra del 24 al 26 de diciembre.
3. Resultados del concurso de microrrelatos de este año.
4. Cómo llegar: dirección, autobuses y mapa.
5. El club de lectura comenta en febrero una novela de misterio.

Después, créalos en tu sitio. Usa *Editar en lote* para añadir la etiqueta «biblioteca» a todas las entradas publicadas a la vez.

## Resumen

- **Entradas** para contenido con fecha (noticias, avisos); **páginas** para contenido estable (Quiénes somos, Contacto).
- Una entrada puede estar en borrador, pendiente, privada, programada o publicada.
- Las **categorías** tienen jerarquía y son obligatorias; las **etiquetas** son palabras clave sueltas y opcionales.
- Las páginas no usan categorías: se ordenan con una **página superior**.
- *Edición rápida* y *Editar en lote* ahorran tiempo en cambios pequeños.

## Autoevaluación

1. ¿Crearías «Horario de verano 2027» como entrada o como página? ¿Por qué?
2. ¿Qué diferencia hay entre una entrada *Pendiente de revisión* y una *Borrador*?
3. ¿Qué pasa con las entradas de una categoría si la borras?
4. ¿Por qué no puedes poner «Noticias» como categoría superior de una etiqueta?
5. ¿Cómo consigues que la dirección de una página sea `/servicios/wifi-y-ordenadores/`?

<details>
<summary>Soluciones</summary>

1. Como entrada: es un aviso con fecha que dejará de estar vigente.
2. La pendiente está terminada y espera a que alguien con permiso la publique; el borrador aún se está escribiendo.
3. No se borran: pasan a la categoría por defecto (en nuestro sitio, *General*).
4. Porque las etiquetas no tienen jerarquía; solo las categorías pueden tener categoría superior.
5. Eligiendo *Servicios* como página *Superior* de «Wifi y ordenadores».

</details>

## Fuentes

- Capturas tomadas en Playground en diciembre de 2026: el editor, en WordPress 7.2; el resto, en la 7.1.5.
- [Documentación de WordPress: estados de las entradas](https://wordpress.org/documentation/article/post-status/)
