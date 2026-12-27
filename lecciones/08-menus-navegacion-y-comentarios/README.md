# Lección 8: Menús, navegación y comentarios

*Tutorial de WordPress · Bloque 2: Crear contenido · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-08.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás construir el menú principal de tu web y gestionar la conversación con tus visitantes a través de los comentarios.

- Entender qué es un menú y dónde se gestiona en un tema de bloques.
- Crear y editar menús en **Apariencia › Editor › Navegación**.
- Añadir páginas, enlaces personalizados y submenús con el bloque Navegación.
- Ajustar el menú para móviles.
- Activar o cerrar los comentarios de una entrada.
- Moderar comentarios: aprobar, responder, marcar como spam y borrar.
- Configurar **Ajustes › Comentarios** para evitar el spam.

**Duración:** 75 minutos. **Necesitas:** tu sitio de Playground o tu entorno local, con el contenido de la lección 7.

## 1. Qué es un menú

Un **menú** es la lista de enlaces que permite moverse por la web: normalmente está en la cabecera («Quiénes somos · Servicios · Contacto») y a veces también en el pie. Un menú puede tener **submenús**: enlaces que cuelgan de otro y se despliegan al pasar el ratón o al hacer clic.

En los temas clásicos los menús se creaban en *Apariencia › Menús*. En los **temas de bloques**, como Twenty Twenty-Five, esa pantalla ya no existe: el menú es un **bloque Navegación** colocado en la cabecera, y su contenido se guarda aparte, como un **menú de navegación** con nombre propio. Gracias a eso puedes usar el mismo menú en varias plantillas o cambiar el menú de la cabecera por otro sin perder ninguno.

> **Idea clave:** el bloque Navegación es el *sitio* donde aparece el menú; el menú de navegación es la *lista de enlaces* que muestra. Puedes editar la lista desde el propio bloque o desde *Apariencia › Editor › Navegación*.

Cuando instalas un tema de bloques, WordPress crea solo un menú llamado «Navegación» que contiene un bloque **Lista de páginas**: muestra todas tus páginas publicadas y añade automáticamente las nuevas. Es cómodo para empezar, pero no te deja elegir el orden ni añadir enlaces externos. En esta lección lo convertirás en un menú hecho a mano.

## 2. Apariencia › Editor › Navegación

Entra en **Apariencia › Editor** y elige **Navegación** en el panel izquierdo. Verás tus menús de navegación; abre el que crea el tema.

![La sección Navegación del editor del sitio](img/01-navegacion.png)

*Figura 1. La sección Navegación del editor del sitio.*

1. El título del panel indica en qué menú estás. El botón **⋮** a su derecha abre las acciones del menú.
2. La lista con los elementos del menú. Aquí aparecen las páginas de la Biblioteca, con «Préstamo de libros» y «Wifi y ordenadores» dentro de «Servicios» porque son páginas hijas.
3. La vista previa muestra cómo se ve ese menú en la cabecera de la web.

Al pulsar **⋮** aparecen cuatro acciones:

![Acciones del menú de navegación](img/02-acciones.png)

*Figura 2. Acciones de un menú de navegación.*

1. El botón **⋮ Acciones**.
2. **Renombrar**: cambia el nombre interno del menú. Llámalo «Menú principal» para reconocerlo cuando tengas varios.
3. **Editar**: abre el menú en el editor para cambiar sus elementos.

**Duplicar** crea una copia (útil para probar cambios sin tocar el original) y **Borrar** lo elimina. Borrar un menú no borra las páginas a las que enlaza.

## 3. Editar el menú: páginas, enlaces y submenús

Al elegir **Editar** se abre el menú en el editor de bloques. Selecciona el bloque **Navegación** (desde *Resumen del documento* o la pestaña **Bloque** del panel derecho) para ver su estructura.

![El menú abierto en el editor](img/03-bloque-navegacion.png)

*Figura 3. El menú abierto en el editor.*

1. En el lienzo, el menú tal como se verá en la web.
2. En el panel derecho, la **estructura del menú**: cada elemento en su línea, con sangría para los submenús.
3. De momento todo está dentro de un único bloque **Lista de páginas**.

### Convertir la Lista de páginas en enlaces

Para ordenar o quitar páginas, primero hay que convertir la lista automática en enlaces sueltos. Selecciona **Lista de páginas**:

![La Lista de páginas y su botón Editar](img/04-lista-paginas.png)

*Figura 4. La Lista de páginas y su botón Editar.*

1. El botón **Editar** de la barra de herramientas del bloque.
2. En el panel, el aviso: al editarla podrás añadir, quitar o reordenar páginas, **pero las páginas nuevas ya no se añadirán solas**. Pulsa **Editar** para aceptarlo.

Cada página pasa a ser un bloque **Enlace a página** y cada página con hijas un bloque **Submenú**. Ahora cada elemento tiene su botón **⋮ Opciones** con *Subir*, *Bajar*, *Añadir enlace al submenú*, *Duplicar*, *Añadir antes/después* y *Eliminar*.

### Añadir un enlace personalizado

Pulsa el **+** del final del menú. Se abre un buscador:

![Añadir un enlace al menú](img/05-anadir-enlace.png)

*Figura 5. Añadir un enlace al menú.*

1. El nuevo elemento aparece como «Seleccionar una página».
2. Escribe el nombre de una página o entrada para buscarla, o pega una dirección completa (como `https://www.bne.es`) para un **enlace externo**, y pulsa Intro.
3. Desde aquí también puedes **crear una página nueva** sin salir del menú o añadir otro bloque (por ejemplo, un buscador).

![Ajustes del enlace personalizado](img/06-enlace-personalizado.png)

*Figura 6. Ajustes del enlace personalizado.*

1. El enlace ya está en el menú.
2. **Texto**: lo que lee el visitante. Cambia «www.bne.es» por «Catálogo BNE».
3. **Enlazar a**: la dirección, con la etiqueta *Enlace externo*.
4. **Abrir en una nueva pestaña**: actívalo solo en enlaces que salen de tu web, para que el visitante no la pierda.

### Crear un submenú

Un submenú se crea con **⋮ › Añadir enlace al submenú** sobre el elemento padre, o arrastrando un elemento a la derecha en la estructura. Para sacar un elemento de un submenú, arrástralo hacia la izquierda o usa *Mover a la izquierda* en la barra del bloque.

### Guardar

![El menú terminado](img/07-menu-final.png)

*Figura 7. El menú terminado.*

1. La estructura final: Quiénes somos · Servicios (con sus dos subpáginas) · Contacto · Catálogo BNE. «Página de ejemplo» se ha eliminado con **⋮ › Eliminar**.
2. Pulsa **Guardar**. Verás el aviso «Menú de navegación actualizado».

## 4. Ajustes del bloque Navegación y menú móvil

Los ajustes de *cómo se muestra* el menú pertenecen al bloque Navegación de la cabecera, no al menú en sí. Ábrelos desde **Apariencia › Editor › Patrones › Partes de plantilla › Cabecera** (o escribe «Cabecera» en la paleta de comandos, **Ctrl+K**) y selecciona el menú.

![Ajustes del bloque Navegación](img/08-ajustes-navegacion.png)

*Figura 8. Ajustes del bloque Navegación en la cabecera.*

1. La pestaña **Ajustes** (rueda dentada). Las otras dos son la vista de lista del menú y los **Estilos** (colores, tipografía, espacio entre elementos).
2. **Submenús**: elige si se abren *Al pasar el cursor* o con *Clic*, y si se muestra la flecha. «Clic» funciona mejor en pantallas táctiles.
3. **Superposición**: decide cuándo se cambia el menú por un botón de tres rayas que abre el menú a pantalla completa. *Móvil* (lo normal) lo hace solo en pantallas pequeñas; *Siempre* lo hace también en el ordenador; *Desactivado* nunca.
4. **Plantilla de superposición** (desde WordPress 7.1): permite diseñar con bloques el panel que se abre al pulsar el botón del menú.

Para comprobar el resultado, cambia la vista previa a móvil:

![Vista previa en móvil](img/09-movil.png)

*Figura 9. Vista previa en móvil.*

1. El selector **Ver** › *Móvil*.
2. En móvil, el menú se convierte en el botón de tres rayas.
3. Es el efecto del ajuste *Superposición: Móvil*.

Si has cambiado algo en la cabecera, pulsa **Guardar**.

![El menú en la web con el submenú desplegado](img/15-menu-web.png)

*Figura 10. El menú en la web, con el submenú de Servicios desplegado.*

1. El menú principal en la cabecera.
2. El submenú se despliega al pasar el ratón por «Servicios».

## 5. Los comentarios: cómo funcionan y dónde se activan

Los **comentarios** permiten que los visitantes respondan a tus entradas. Aparecen debajo del contenido, ordenados por fecha, y pueden ir **en hilos**: una respuesta se muestra con sangría bajo el comentario al que contesta.

El recorrido de un comentario es siempre el mismo:

1. Un visitante escribe en el formulario «Deja una respuesta» y lo envía.
2. WordPress lo revisa con tus reglas de *Ajustes › Comentarios*: puede publicarlo al momento, dejarlo **pendiente** de moderación, mandarlo a **spam** o a la **papelera**.
3. Tú lo apruebas, respondes, editas o descartas desde la pantalla **Comentarios**.

Los comentarios se activan o cierran **en cada entrada**. En el editor, panel **Entrada**, fila **Comentarios**:

![Opciones de comentarios de una entrada](img/16-comentarios-entrada.png)

*Figura 11. Opciones de comentarios de una entrada.*

1. La fila **Comentarios** indica el estado actual: *Abierto* o *Cerrados*.
2. Al pulsarla se abre el panel: **Abierto** admite comentarios nuevos; **Cerrados** los impide pero deja visibles los que ya hay. *Permitir pingbacks y trackbacks* controla los avisos automáticos que otras webs envían cuando enlazan tu entrada; en un sitio pequeño puedes desactivarlo.

Las entradas nuevas toman el valor por defecto de *Ajustes › Comentarios* (sección 7). Las páginas suelen llevar los comentarios cerrados.

![Comentarios de una entrada en la web](img/17-comentarios-web.png)

*Figura 12. Los comentarios de una entrada en la web.*

1. El comentario de Lucía.
2. La respuesta del administrador, con sangría porque es parte del hilo.
3. El enlace **Responder** de cada comentario abre el formulario como respuesta a ese comentario.

## 6. Moderar comentarios

Todo se gestiona en **Comentarios**, en el menú del escritorio. El número rojo del menú y de la barra superior indica cuántos comentarios esperan moderación.

![La pantalla Comentarios](img/10-comentarios.png)

*Figura 13. La pantalla Comentarios.*

1. Los filtros: **Todos**, **Míos**, **Pendientes**, **Aprobados**, **Spam** y **Papelera**, con el número de cada uno.
2. Los comentarios **pendientes** se distinguen por el fondo amarillo y la barra roja a la izquierda. No se ven en la web hasta que los apruebes.
3. Al pasar el ratón por un comentario aparecen sus acciones: **Aprobar** (o *Rechazar* si ya está aprobado), **Responder**, **Edición rápida**, **Editar**, **Spam** y **Papelera**.
4. **En respuesta a**: la entrada comentada, con enlace para verla y burbujas con los comentarios aprobados y pendientes que tiene.

| Acción | Qué hace |
| --- | --- |
| Aprobar | Publica el comentario en la web. |
| Rechazar | Lo devuelve a pendientes y deja de verse. |
| Responder | Escribe una respuesta desde el escritorio. Si el comentario estaba pendiente, el botón es *Aprobar y responder*. |
| Edición rápida / Editar | Corrige el texto, el nombre o el correo del autor. |
| Spam | Lo marca como publicidad. Los filtros antispam aprenden de esa marca. |
| Papelera | Lo borra; se puede recuperar durante 30 días. |

### Responder a un comentario

![Responder desde el escritorio](img/11-responder.png)

*Figura 14. Responder desde el escritorio.*

1. Pulsa **Responder** en el comentario de Andrés.
2. Escribe la respuesta en el recuadro.
3. Como el comentario estaba pendiente, el botón dice **Aprobar y responder**: aprueba el de Andrés y publica el tuyo a la vez.

![Comentario aprobado y respondido](img/12-respondido.png)

*Figura 15. Comentario aprobado y respondido.*

1. El comentario de Andrés ya no tiene fondo amarillo y su primera acción es *Rechazar*: está aprobado.
2. Tu respuesta aparece como «En respuesta a Andrés Gil».
3. Los contadores se actualizan: un pendiente menos, dos aprobados más.

> **Consejo:** abre **Spam** de vez en cuando por si un comentario legítimo ha caído ahí por error. Si es así, pulsa **No es spam**. Para vaciar el spam usa **Vaciar el spam**: se borran para siempre.

## 7. Ajustes › Comentarios

En **Ajustes › Comentarios** decides las reglas para todo el sitio.

![Ajustes de comentarios](img/13-ajustes-comentarios.png)

*Figura 16. Ajustes por defecto y otros ajustes.*

1. **Permitir que se envíen comentarios en las entradas nuevas**: el valor por defecto de cada entrada nueva. Cambiarlo no afecta a las entradas ya publicadas.
2. **El autor del comentario debe rellenar el nombre y el correo electrónico**: déjalo activado; reduce los comentarios anónimos.
3. **Los usuarios deben registrarse y acceder para comentar**: solo comentan los usuarios con cuenta. Útil en intranets o comunidades cerradas.
4. **Activar comentarios en hilos (anidados)**: permite responder a un comentario concreto. El número de niveles limita cuánto se anidan.

Un poco más abajo están los ajustes que deciden si un comentario aparece al momento o espera:

![Cuándo aparece un comentario y moderación](img/14-moderacion.png)

*Figura 17. Cuándo aparece un comentario y moderación.*

1. **El comentario debe aprobarse manualmente**: todos esperan tu aprobación. Es la opción más segura para empezar.
2. **El autor del comentario debe tener un comentario previamente aprobado**: quien ya tiene uno aprobado publica directamente; los nuevos esperan. Es la opción activa en el sitio de ejemplo.
3. **Moderación de comentarios**: los comentarios con más enlaces de los indicados (2) quedan pendientes. En el recuadro de debajo puedes escribir palabras, correos o IP que siempre envíen el comentario a moderación.

Más abajo, **Palabras rechazadas en comentarios** funciona igual, pero manda los comentarios directamente a la papelera. Y en **Enviarme un correo electrónico cuando** eliges si quieres aviso por correo de cada comentario nuevo o de cada uno pendiente.

> **Contra el spam:** combina «previamente aprobado» con la moderación por enlaces y activa un plugin antispam (Akismet o similar; los plugins se ven en el bloque 4). Si tu web no necesita comentarios, ciérralos en las entradas nuevas y en las antiguas.

## 8. Práctica guiada

Abre el sitio de la lección con este enlace (incluye las páginas, el programa de enero y varios comentarios de ejemplo): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-08.json). Se abre directamente en la pantalla Comentarios.

**Parte A · El menú principal**

1. Ve a **Apariencia › Editor › Navegación** y abre el menú «Navegación».
2. En **⋮**, elige **Renombrar** y llámalo «Menú principal».
3. En **⋮**, elige **Editar**. Abre la pestaña **Bloque** y selecciona **Lista de páginas**.
4. Pulsa **Editar** en el panel para convertirla en enlaces.
5. En el **⋮** de «Página de ejemplo», elige **Eliminar**.
6. Pulsa **+** al final del menú, escribe `https://www.bne.es` y pulsa Intro.
7. Cambia el **Texto** a «Catálogo BNE» y marca **Abrir en una nueva pestaña**.
8. Pulsa **Guardar**.
9. Abre la paleta de comandos (**Ctrl+K**), escribe «Cabecera» y abre la parte de plantilla. Selecciona el menú, ve a **Ajustes** y comprueba que la superposición está en **Móvil**. Cambia la vista a **Móvil** para ver el botón de tres rayas.
10. Visita la web y pasa el ratón por «Servicios» para ver el submenú.

**Parte B · Los comentarios**

1. Ve a **Comentarios**. Fíjate en los dos pendientes (fondo amarillo) y el de spam.
2. Responde a Andrés con **Responder › Aprobar y responder**: «No hace falta inscribirse: basta con venir el jueves a las 18:30».
3. Aprueba el comentario de Marta con **Aprobar**.
4. Abre el filtro **Spam**, comprueba que el comentario de «Ofertas Top» es publicidad y pulsa **Borrar permanentemente**.
5. Mueve a la **Papelera** el comentario de ejemplo de «Un comentarista de WordPress».
6. Ve a **Ajustes › Comentarios**, activa **El comentario debe aprobarse manualmente** y pulsa **Guardar cambios**.
7. Abre la entrada «El club de lectura vuelve en enero» en la web y comprueba que se ven los comentarios aprobados y las respuestas en hilo.

## 9. Ejercicio

Prepara la navegación y los comentarios de la Biblioteca para su publicación:

1. Crea una página «Horarios» y añádela al menú principal entre «Servicios» y «Contacto».
2. Añade una página nueva «Clubes» al submenú de «Servicios» usando **Crear página** desde el propio menú.
3. Configura los submenús para que se abran con **Clic** en lugar de al pasar el cursor.
4. Cierra los comentarios de la entrada «Nuevo horario de invierno»: es un aviso y no necesita respuestas.
5. Haz que cualquier comentario con la palabra «descuento» vaya a moderación.

<details><summary>Ver la solución</summary>

1. **Páginas › Añadir página**, título «Horarios», **Publicar**. Luego **Apariencia › Editor › Navegación › Menú principal › ⋮ › Editar**, **+** al final, busca «Horarios» y elígela. Arrástrala en la estructura hasta colocarla tras «Servicios» (o usa *Subir* en su **⋮**). **Guardar**.
2. En el **⋮** de «Servicios», **Añadir enlace al submenú**. En el buscador pulsa **Crear página**, escribe «Clubes» y confirma: WordPress crea la página como borrador. Ábrela después en **Páginas** y publícala. **Guardar** el menú.
3. Abre la **Cabecera** (Ctrl+K › «Cabecera»), selecciona el menú, pestaña **Ajustes** › **Visibilidad del submenú: Clic**. **Guardar**.
4. Edita la entrada, panel **Entrada › Comentarios › Cerrados** y pulsa **Guardar**.
5. **Ajustes › Comentarios › Moderación de comentarios**: escribe `descuento` en el recuadro (una palabra por línea) y pulsa **Guardar cambios**. Si prefieres que vayan directos a la papelera, escríbela en **Palabras rechazadas en comentarios**.

</details>

## 10. Resumen

- En un tema de bloques, el menú es un **bloque Navegación** que muestra un **menú de navegación** guardado aparte. Se gestionan en **Apariencia › Editor › Navegación**.
- El menú automático usa **Lista de páginas**. Pulsa **Editar** para convertirla en enlaces y poder ordenarlos, quitarlos o añadir otros.
- Desde el **+** del menú se añaden páginas, entradas, **enlaces externos** (con *Abrir en una nueva pestaña*) e incluso páginas nuevas. Los **submenús** se crean con **⋮ › Añadir enlace al submenú** o arrastrando.
- Los ajustes del bloque en la **Cabecera** controlan cómo se abren los submenús y la **superposición** (el menú móvil).
- Los comentarios se abren o cierran **en cada entrada**; el valor por defecto está en **Ajustes › Comentarios**.
- En **Comentarios** se aprueba, rechaza, responde, edita, marca como spam o borra. Los pendientes tienen fondo amarillo.
- **Ajustes › Comentarios** decide cuándo se publica un comentario (aprobación manual o autor ya aprobado) y qué palabras o enlaces lo mandan a moderación o a la papelera.

## 11. Autoevaluación

1. ¿Dónde se gestionan los menús en un tema de bloques como Twenty Twenty-Five?
2. ¿Qué inconveniente tiene convertir la Lista de páginas en enlaces?
3. ¿Qué ajuste del bloque Navegación hace que en el móvil aparezca el botón de tres rayas?
4. ¿Cuándo conviene marcar «Abrir en una nueva pestaña» en un enlace del menú?
5. Un comentario aparece con fondo amarillo en la pantalla Comentarios. ¿Qué significa y se ve ya en la web?
6. Cierras los comentarios de una entrada que tiene tres comentarios aprobados. ¿Qué pasa con ellos?
7. ¿Qué diferencia hay entre «Moderación de comentarios» y «Palabras rechazadas en comentarios»?

<details><summary>Ver las respuestas</summary>

1. En **Apariencia › Editor › Navegación**, o editando el bloque Navegación de la cabecera. La antigua pantalla *Apariencia › Menús* no existe en los temas de bloques.
2. Las páginas nuevas ya no se añaden solas al menú: tendrás que añadirlas a mano.
3. **Superposición** (visibilidad de la superposición) en la opción **Móvil**. Con *Siempre* aparece también en el ordenador.
4. Solo en enlaces que llevan fuera de tu web, como el catálogo de la BNE, para que el visitante no pierda tu página.
5. Está **pendiente** de moderación y **no** se ve en la web hasta que lo apruebes.
6. Siguen visibles; lo que se impide es añadir comentarios o respuestas nuevos.
7. Las palabras de **Moderación** mandan el comentario a pendientes para que lo revises; las de **Palabras rechazadas** lo mandan directamente a la papelera.

</details>
