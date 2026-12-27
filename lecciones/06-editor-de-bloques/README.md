# Lección 6: El editor de bloques: bloques, patrones y bloques sincronizados

*Tutorial de WordPress · Bloque 2: Crear contenido · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-06.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás maquetar una entrada o una página con bloques y reutilizar diseños con patrones.

- Entender qué es un bloque y cómo se organiza el contenido con ellos.
- Añadir bloques con el insertador y con la barra «/».
- Cambiar un bloque con su barra de herramientas y su panel de ajustes.
- Mover, agrupar y ordenar bloques con la vista de lista.
- Insertar patrones y crear tus propios patrones, sincronizados o no.

**Duración:** 75 minutos. **Necesitas:** tu sitio de Playground o tu entorno local, con el contenido de la lección 5.

## 1. Qué es un bloque

En el editor de WordPress todo el contenido está hecho de **bloques**: cada párrafo, título, lista, imagen o botón es una pieza que puedes mover, cambiar o borrar por separado. Abre el borrador *Programa de actividades de enero* (lo preparaste en el último paso de la práctica de la lección 5) y haz clic en el párrafo.

1. **Barra de herramientas del bloque:** aparece encima del bloque seleccionado. Cambia el tipo, lo mueve (flechas o arrastrando los puntos), da formato al texto y abre más opciones (⋮).
2. **El bloque seleccionado:** tiene un borde fino. Lo que escribas va dentro de él.
3. **Pestaña Bloque:** la barra lateral pasa de *Entrada* a *Bloque* y muestra los ajustes del bloque elegido.
4. **Estilos:** variantes de diseño ya preparadas por el tema (Por defecto, Decorativo…).
5. **Tipografía, Fondo, Dimensiones…:** color, tamaño de letra, márgenes y bordes. El botón ⋮ de cada grupo muestra opciones ocultas.

![Párrafo seleccionado con su barra de herramientas y la pestaña Bloque](img/01-bloque.png)

*Figura 1. Un bloque seleccionado, su barra de herramientas y sus ajustes.*

> Si no ves la barra lateral, pulsa el icono **Ajustes** (el cuadrado con una columna, arriba a la derecha).

## 2. Añadir bloques

Hay dos formas principales de añadir un bloque.

### El insertador

1. Pulsa el botón azul **+** (*Insertador de bloques*), arriba a la izquierda.
2. El panel tiene tres pestañas: **Bloques**, **Patrones** y **Medios**.
3. Usa el **buscador** si sabes el nombre del bloque.
4. Los bloques están agrupados por tipo: Texto, Medios, Diseño, Widgets… Haz clic en uno para añadirlo, o arrástralo al lugar exacto.

![Insertador de bloques abierto en la pestaña Bloques](img/02-insertador.png)

*Figura 2. El insertador de bloques.*

### La barra inclinada «/»

Es la forma más rápida mientras escribes. En un bloque vacío, teclea **/** seguido del nombre del bloque (1). WordPress muestra las coincidencias (2): elige una con las flechas e Intro.

![Menú de bloques al escribir /tab](img/03-barra-inclinada.png)

*Figura 3. Insertar una tabla escribiendo «/tab».*

| Atajo | Bloque |
| --- | --- |
| `/encabezado` o `##` + espacio | Encabezado H2 |
| `/lista` o `-` + espacio | Lista |
| `/imagen` | Imagen |
| `/boton` | Botones |
| `/columnas` | Columnas |
| `/separador` | Separador |

## 3. Organizar los bloques: la vista de lista

Cuando la entrada crece, es difícil seleccionar el bloque correcto. La **vista de lista** muestra todos los bloques como un índice.

1. Ábrela con el botón **Resumen del documento** (tres líneas), junto a Deshacer y Rehacer.
2. Cada fila es un bloque. Los que contienen otros (Lista, Cita, Botones) se despliegan con la flecha. Arrastra una fila para cambiar el orden.
3. Al pulsar una fila se selecciona ese bloque en el contenido.

![Vista de lista con los bloques de la entrada](img/04-vista-de-lista.png)

*Figura 4. La vista de lista con el párrafo seleccionado.*

El menú ⋮ de cada bloque (en su barra o en la vista de lista) tiene acciones muy útiles: **Duplicar**, **Añadir antes/después**, **Copiar estilos**, **Agrupar**, **Bloquear**, **Renombrar**, **Ocultar**, **Crear patrón** y **Borrar**.

> **Agrupar** mete varios bloques en un bloque *Grupo*, para darles un fondo común o moverlos juntos. Selecciona varios con Mayús + clic en la vista de lista.

## 4. Patrones

Un **patrón** es un conjunto de bloques ya diseñado: una cabecera con imagen, una tabla de precios, una sección de contacto… Lo insertas y solo cambias los textos y las imágenes.

1. En el insertador, abre la pestaña **Patrones**.
2. Elige una categoría, por ejemplo *Llamada a la acción*.
3. Pulsa una vista previa (o arrástrala) para insertar el patrón.

![Pestaña Patrones con la categoría Llamada a la acción](img/05-patrones.png)

*Figura 5. Patrones de la categoría Llamada a la acción.*

Los patrones que ves dependen del **tema**. Con Twenty Twenty-Five hay más de 70, y el directorio oficial ([wordpress.org/patterns](https://wordpress.org/patterns/)) ofrece cientos más para copiar y pegar.

## 5. Tus propios patrones: sincronizados o no

Puedes guardar cualquier bloque (o grupo de bloques) como patrón para reutilizarlo. Selecciónalo y elige **⋮ › Crear patrón**.

1. **Nombre:** cómo lo encontrarás en el insertador.
2. **Sincronizado:** decide qué pasa al editarlo después.
3. Pulsa **Añadir**.

![Diálogo Añadir patrón con la opción Sincronizado](img/06-crear-patron.png)

*Figura 6. Crear un patrón a partir de la cita «Aviso para socios».*

| | Sincronizado (antes, «bloque reutilizable») | No sincronizado |
| --- | --- | --- |
| Al editar el original | El cambio aparece en **todas** las entradas que lo usan | No afecta a las copias ya insertadas |
| Al insertarlo | Es una referencia al original | Es una copia normal que puedes cambiar |
| Color en el editor | Morado | Como cualquier bloque |
| Ejemplo | Horario, aviso legal, datos de contacto | Una sección de diseño que adaptas cada vez |

Un patrón sincronizado se reconoce en el editor:

1. En la vista de lista aparece con su nombre y el icono de patrón, en **morado**.
2. En el contenido se marca con un borde morado. No se puede escribir dentro directamente.
3. **Editar original** abre el patrón para cambiarlo en todas partes.
4. La pestaña Bloque recuerda que reutiliza el diseño en toda la web.

![Patrón sincronizado en morado y botón Editar original](img/07-patron-sincronizado.png)

*Figura 7. Un patrón sincronizado en una entrada.*

> ¿Quieres cambiar un patrón sincronizado solo en una entrada? En su menú ⋮ elige **Desvincular**: se convierte en bloques normales.

### Dónde se guardan

Todos tus patrones están en **Apariencia › Editor › Patrones › Patrones del sitio** (1). Desde ahí puedes crear uno nuevo con **Añadir patrón** (2), editarlos, cambiarles el nombre o borrarlos. Cada tarjeta indica si está sincronizado (3).

![Sección Patrones del sitio del editor del sitio](img/08-mis-patrones.png)

*Figura 8. La sección Patrones del sitio.*

## 6. Práctica guiada

Trabaja sobre el borrador *Programa de actividades de enero*, que preparaste al final de la lección 5. Si usas Playground y empiezas de cero, abre el [sitio de práctica](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-06.json): ya trae la entrada preparada.

1. **Añade una tabla con la barra inclinada.** Haz clic al final del párrafo de introducción, pulsa Intro para crear un bloque vacío y escribe `/tabla`. Elige 3 columnas y 4 filas. Rellena la cabecera con *Actividad*, *Día* y *Hora*, y una fila por cada actividad de la lista.
2. **Dale estilo a la tabla.** Con la tabla seleccionada, en la pestaña **Bloque** elige el estilo **Franjas** y activa **Sección de cabecera**.
3. **Reordena con la vista de lista.** Abre **Resumen del documento › Vista de lista** y arrastra la *Tabla* para que quede justo debajo del encabezado. Después, borra la *Lista*, que ya está repetida en la tabla (⋮ › Borrar).
4. **Inserta un patrón.** Abre el insertador › **Patrones › Llamada a la acción** y añade uno al final de la entrada. Cambia sus textos por una invitación a hacerse socio de la biblioteca.
5. **Crea un patrón sincronizado.** Selecciona la *Cita* «Todas las actividades son gratuitas para las personas socias.», elige **⋮ › Crear patrón**, llámalo *Aviso para socios*, deja **Sincronizado** activado y pulsa **Añadir**. Comprueba que se vuelve morado.
6. **Guarda el borrador** con **Guardar borrador** y pulsa **Vista previa** para ver el resultado.
7. **Reutiliza el patrón.** Abre cualquier otra entrada (por ejemplo *Nuevo horario de verano*), escribe `/aviso` en un bloque vacío y elige **Aviso para socios**.
8. **Comprueba la sincronización.** Ve a **Apariencia › Editor › Patrones › Patrones del sitio**, abre *Aviso para socios*, cambia el texto a «Todas las actividades son gratuitas para socios y socias.» y guarda. Abre las dos entradas: el cambio aparece en ambas.

> Si algo sale mal, usa **Deshacer** (Ctrl + Z) o abre **Revisiones** en la pestaña *Entrada* para volver a una versión anterior.

## 7. Ejercicio

Prepara una página **Horario y contacto** para la Biblioteca del barrio, construida solo con bloques y patrones.

1. Crea la página y añade un encabezado H2 *Horario*.
2. Usa el bloque **Columnas** (2 columnas): en la primera, una lista con el horario de lunes a viernes; en la segunda, el de sábado.
3. Debajo, inserta un patrón de la categoría **Contacto** y adapta los datos.
4. Agrupa las columnas y el encabezado (**⋮ › Agrupar**) y dale al grupo un color de fondo suave.
5. Convierte el grupo en un patrón **sincronizado** llamado *Horario de la biblioteca* y añádelo también a la página *Quiénes somos*.
6. Usa la vista de lista para renombrar el grupo de la página como *Bloque de contacto* (⋮ › Renombrar).

<details>
<summary>Solución orientativa</summary>

- Columnas: escribe `/columnas` y elige la variante 50 / 50.
- Para agrupar, selecciona el encabezado y las columnas en la vista de lista con Mayús + clic.
- El color de fondo está en la pestaña Bloque › Estilos › Color › Fondo.
- Al crear el patrón, el grupo entero queda dentro; en *Quiénes somos* insértalo con `/horario`.
- Si cambias el horario en **Patrones del sitio**, debe cambiar en las dos páginas. Si no ocurre, el patrón no estaba sincronizado.

</details>

## 8. Resumen

- Todo el contenido son **bloques**. Al seleccionar uno aparecen su barra de herramientas y sus ajustes en la pestaña **Bloque**.
- Se añaden con el **insertador (+)** o escribiendo **/** en un bloque vacío.
- La **vista de lista** sirve para seleccionar, reordenar, agrupar y renombrar bloques.
- Un **patrón** es un diseño de varios bloques listo para usar; el tema trae muchos.
- Tus patrones pueden ser **sincronizados** (un cambio afecta a todas las copias) o **no sincronizados** (cada copia es independiente). Se gestionan en **Apariencia › Editor › Patrones**.

### Autoevaluación

1. ¿Qué dos formas hay de añadir un bloque nuevo?
2. ¿Dónde cambias el color de fondo de un párrafo?
3. ¿Para qué sirve la vista de lista cuando una entrada es larga?
4. ¿Qué diferencia hay entre un patrón sincronizado y uno no sincronizado?
5. Quieres cambiar un patrón sincronizado solo en una página. ¿Qué haces?

<details>
<summary>Respuestas</summary>

1. Con el botón **+** (insertador) o escribiendo **/** y el nombre del bloque.
2. Seleccionando el párrafo › pestaña **Bloque** › **Color › Fondo**.
3. Para ver todos los bloques como un índice, seleccionarlos con precisión y moverlos arrastrando.
4. En el sincronizado, editar el original cambia todas las copias; en el no sincronizado, cada copia es independiente.
5. **⋮ › Desvincular** el patrón en esa página: pasa a ser bloques normales.

</details>

## Fuentes

- Capturas tomadas en Playground en diciembre de 2026: las figuras del insertador y de Patrones del sitio, en WordPress 7.2; el resto, en la 7.1.5.
- [Documentación de WordPress: WordPress Block Editor](https://wordpress.org/documentation/article/wordpress-block-editor/)
- [Documentación de WordPress: Synced Patterns (Reusable blocks)](https://wordpress.org/documentation/article/reusable-blocks/)
- [Directorio de patrones de WordPress.org](https://wordpress.org/patterns/)

**Siguiente lección:** 7 · Biblioteca de medios: imágenes, galerías y vídeo.
