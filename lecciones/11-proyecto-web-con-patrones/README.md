# Lección 11: Proyecto: una web completa con patrones

*Tutorial de WordPress · Bloque 3: Diseñar sin código · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-11.json) · [solución en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-11-solucion.json&url=/) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Esta lección cierra el bloque 3 con un proyecto: terminar la web de la Biblioteca del barrio usando solo lo que ya sabes. Al acabar sabrás:

- Planificar una web antes de construirla: páginas, menú y contenido de la portada.
- Montar una página de inicio con **patrones** del tema, en lugar de bloque a bloque.
- **Adaptar** un patrón: cambiar textos, botones e imágenes por los tuyos.
- Comprobar cómo se ve la web en **móvil** y **tableta**.
- Elegir qué página se muestra como **portada** en Ajustes › Lectura.
- Revisar la web antes de darla por terminada con una **lista de comprobación**.

Duración: 90 minutos. Necesitas: el sitio de la lección 10 o el enlace de Playground de la práctica guiada.

## 1. El proyecto: la portada de la Biblioteca

Hasta ahora la portada de la Biblioteca era el listado del blog. Vas a sustituirla por una **página de inicio** de verdad, con una presentación, los servicios y una llamada a hacerse socio, y a mover el blog a una página propia llamada «Noticias».

> **Idea clave:** un patrón es un diseño ya hecho con bloques normales. Lo insertas, cambias los textos y las imágenes, y en pocos minutos tienes una sección profesional. No hace falta diseñar desde cero.

Antes de abrir el editor, haz un plan sencillo en papel:

| Sección de la portada | Patrón de Twenty Twenty-Five | Contenido propio |
| --- | --- | --- |
| Presentación | Banners › «Encabezado corto y párrafo con imagen a la izquierda» | Fachada, eslogan y botón «Hazte socio» |
| Servicios | Servicios › «Servicios, 3 columnas» | Préstamo, wifi y club de lectura |
| Llamada a la acción (ejercicio) | Llamada a la acción | Horario y botón de contacto |

*Figura 1. Páginas › Añadir página para crear la portada.*

![Lista de páginas de la Biblioteca](img/01-paginas.png)

1. **Añadir página** crea la página nueva. Llámala «Inicio».
2. Las páginas que ya existen: Quiénes somos, Servicios (con dos subpáginas) y Contacto. La portada se suma a ellas.

## 2. Insertar patrones

Los patrones están en el **insertador** (el botón **+** azul), en la pestaña **Patrones**, ordenados por categorías.

*Figura 2. El insertador de bloques, pestaña Patrones.*

![Categorías de patrones](img/02-categorias.png)

1. La pestaña **Patrones**.
2. El **buscador**: escribe «servicios» o «contacto» para encontrar un patrón rápido.
3. **Patrones del sitio**: los que has creado tú (lección 6).
4. Las categorías del tema, como **Páginas**, **Banners**, Llamada a la acción o Servicios.

*Figura 3. La categoría Páginas: diseños de página completa.*

![Patrones de la categoría Páginas](img/03-patrones-pagina.png)

1. Al elegir una categoría se abre un panel con sus patrones.
2. Los patrones de **página completa**, como «Página de inicio empresarial», montan una portada entera de una vez.
3. Basta con pulsar la miniatura para insertarlo, o arrastrarla al lienzo.

> **Consejo:** para tu primera portada es más fácil combinar dos o tres patrones de sección (banner, servicios, contacto) que adaptar una página completa con diez secciones que luego tendrás que borrar.

*Figura 4. El patrón insertado, con sus textos e imágenes de ejemplo.*

![Patrón recién insertado](img/04-patron-insertado.png)

1. Al insertarlo, el patrón queda seleccionado como un único bloque.
2. **Editar el patrón** permite cambiar también su estructura (mover o borrar bloques interiores). Para cambiar textos e imágenes no hace falta.
3. Los textos de ejemplo («Novedades») se reemplazan haciendo clic sobre ellos y escribiendo.
4. El aviso confirma qué patrón se ha insertado.

## 3. Adaptar el patrón a la Biblioteca

Un patrón sin adaptar delata que la web está a medio hacer. Cambia **todos** los textos y **todas** las imágenes de ejemplo.

*Figura 5. El patrón de presentación ya adaptado.*

![Patrón adaptado con la fachada de la biblioteca](img/05-patron-adaptado.png)

1. Con la imagen seleccionada, **Reemplazar › Abrir la biblioteca de medios** te deja elegir una imagen propia. El texto alternativo se toma de la biblioteca (lección 7).
2. La fachada de la Biblioteca sustituye a la foto de flores del tema.
3. Encabezado, párrafo y botón con el contenido propio: «Tu biblioteca, cerca de casa» y «Hazte socio».

Inserta debajo el patrón **Servicios › «Servicios, 3 columnas»** y adáptalo igual.

*Figura 6. La sección de servicios con contenido de la Biblioteca.*

![Sección de servicios adaptada](img/06-servicios.png)

1. Cada columna tiene una imagen propia.
2. Título y descripción de cada servicio.
3. La barra del bloque Imagen, con **Reemplazar**, aparece al seleccionar cada imagen.

> **Cuidado:** el botón del patrón no lleva a ningún sitio hasta que le pongas un enlace. Selecciona el texto del botón, pulsa **Enlace** (o Ctrl+K) y elige la página Contacto.

## 4. Comprobar la versión móvil

Más de la mitad de las visitas llegan desde el móvil. Los patrones de un buen tema ya son **adaptables**: las columnas se apilan solas en pantallas estrechas. Aun así, compruébalo siempre.

*Figura 7. Vista previa en móvil dentro del editor.*

![Vista previa móvil](img/07-movil.png)

1. El botón **Ver** permite cambiar entre **Escritorio**, **Tableta** y **Móvil**.
2. En móvil, la imagen y el texto se colocan uno debajo del otro, y las tres columnas de servicios también.
3. Puedes arrastrar los tiradores laterales para probar anchos intermedios.

En el mismo menú, **Vista previa** abre la página como la verá el público.

## 5. Elegir la portada del sitio

Publica la página «Inicio». Crea también una página vacía llamada «Noticias»: será la que muestre el blog.

*Figura 8. Ajustes › Lectura con una página estática como portada.*

![Ajustes de lectura](img/08-lectura.png)

1. En **Tu página de inicio muestra**, elige **Una página estática**.
2. **Página de inicio**: «Inicio».
3. **Página de entradas**: «Noticias». Esa página mostrará las entradas con la plantilla Inicio del blog (lección 10).
4. **Guardar cambios**.

*Figura 9. La portada nueva de la Biblioteca.*

![Portada terminada](img/09-portada.png)

1. El tema muestra el **título** de la página («Inicio») encima del contenido. En una portada sobra: aplica la plantilla «Página sin título», que ya trae Twenty Twenty-Five (lo harás en el ejercicio).
2. La sección de presentación con la fachada.
3. Eslogan, descripción y botón.

> **Consejo:** si quieres que una página se vea igual que la portada de otro sitio, no copies el diseño a mano: busca un patrón parecido y adáptalo. Es más rápido y el resultado se ve bien en todos los dispositivos.

## 6. Lista de comprobación antes de publicar

Recorre la web como si fueras una vecina que la visita por primera vez:

- No queda **texto de ejemplo** del tema (ni en la portada, ni en el pie: lección 10).
- Todas las **imágenes** son propias y tienen **texto alternativo**.
- Todos los **botones y enlaces** llevan a una página real.
- El **menú** contiene las páginas importantes (lección 8).
- La portada y las páginas se ven bien en **móvil**.
- Ajustes › Generales tiene el **título** y la **descripción corta** correctos (lección 4).
- La página **Noticias** muestra las entradas del blog.

## 7. Práctica guiada

Abre el sitio de la lección (la Biblioteca al terminar la lección 10): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-11.json). Se abre en Páginas.

**Parte A · Crear la página**

1. Pulsa **Añadir página**, cierra la guía de bienvenida y escribe el título «Inicio».

**Parte B · Presentación**

2. Abre el insertador (**+**) › **Patrones** › **Banners** e inserta «Encabezado corto y párrafo con imagen a la izquierda».
3. Cambia el encabezado por «Tu biblioteca, cerca de casa», el párrafo por una frase sobre los servicios y el botón por «Hazte socio».
4. Selecciona la imagen › **Reemplazar** › **Abrir la biblioteca de medios** › «Fachada de la biblioteca» › **Seleccionar**.
5. Selecciona el texto del botón y enlázalo con la página **Contacto**.

**Parte C · Servicios**

6. Selecciona el patrón entero (en las migas de pan, abajo) y vuelve a abrir **Patrones** › **Servicios** › «Servicios, 3 columnas».
7. Cambia los tres títulos por «Préstamo de libros», «Wifi y ordenadores» y «Club de lectura», y escribe una descripción para cada uno.
8. Reemplaza las tres imágenes por «Estantería de novedades», «Parque de lectura» y «Club de lectura».

**Parte D · Revisar y publicar**

9. **Ver › Móvil**: comprueba que todo se apila bien. Vuelve a **Escritorio**.
10. Pulsa **Publicar** dos veces.
11. Crea otra página vacía, «Noticias», y publícala.

**Parte E · Portada**

12. **Ajustes › Lectura**: Una página estática, Página de inicio «Inicio», Página de entradas «Noticias». **Guardar cambios**.
13. Visita el sitio: la portada nueva aparece al entrar. Abre **Noticias** en otra pestaña y comprueba que muestra las entradas.

Compara tu resultado con la [solución en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-11-solucion.json&url=/).

## 8. Ejercicio

Completa la web de la Biblioteca:

1. Añade al final de la portada un patrón de **Llamada a la acción** con el horario («Lunes a viernes, de 9:00 a 20:00») y un botón «Cómo llegar» que lleve a Contacto.
2. Rehaz la página **Quiénes somos** con un patrón de la categoría **Acerca de**.
3. Rehaz la página **Contacto** con un patrón de la categoría **Contacto** y pon la dirección, el teléfono y el correo de la Biblioteca (inventados).
4. Quita el título «Inicio» de la portada aplicándole la plantilla «Página sin título». Pista: en la portada no se puede cambiar desde el editor.
5. Añade «Noticias» al menú principal (lección 8) y pasa la lista de comprobación del apartado 6.

<details>
<summary>Ver la solución</summary>

- Portada › insertador › Patrones › **Llamada a la acción**: elige uno con encabezado, texto y botón; cambia los textos y enlaza el botón con Contacto.
- Páginas › Quiénes somos › borra el contenido (o déjalo y añade debajo) › Patrones › **Acerca de**. Adapta textos e imagen y pulsa **Actualizar**.
- Igual con Contacto y la categoría **Contacto**. Usa datos inventados, como «Calle del Libro, 12» y «biblioteca@example.com».
- Páginas › pasa el ratón por Inicio › **Edición rápida** › **Plantilla** › «Página sin título» › **Actualizar**. En WordPress 7.2, la fila Plantilla del editor está desactivada en la página de portada; en las demás páginas sí funciona (lección 10).
- Apariencia › Editor › Navegación › Menú principal › añade un enlace a la página Noticias. Después revisa la lista punto por punto.

</details>

## 9. Resumen

- Antes de construir, **planifica**: qué secciones tendrá la portada y con qué contenido.
- Los **patrones** del insertador (pestaña Patrones) montan secciones completas en un clic. Se buscan por categoría o con el buscador.
- Un patrón insertado son **bloques normales**: cambia textos con un clic y las imágenes con **Reemplazar**.
- No dejes nunca **contenido de ejemplo**: textos, imágenes y enlaces deben ser propios.
- **Ver › Móvil / Tableta** comprueba que la página se adapta a pantallas pequeñas.
- **Ajustes › Lectura** decide la portada: una **página estática** y otra página para las **entradas**.
- Termina siempre con una **lista de comprobación**.

## 10. Autoevaluación

1. ¿Qué ventaja tiene usar un patrón en lugar de colocar los bloques uno a uno?
2. ¿Dónde encuentras los patrones del tema dentro del editor?
3. ¿Cómo cambias la imagen de un patrón por una de tu biblioteca de medios?
4. ¿Qué dos páginas tienes que indicar en Ajustes › Lectura para tener portada y blog separados?
5. La portada muestra el título «Inicio» encima del contenido. ¿Cómo lo quitas sin borrar el título de la página?
6. Di tres cosas que debes revisar antes de dar una web por terminada.

<details>
<summary>Ver las respuestas</summary>

1. Que inserta una sección completa ya diseñada y adaptable a móvil; solo tienes que cambiar el contenido.
2. En el insertador de bloques (botón +), pestaña Patrones, por categorías o con el buscador.
3. Seleccionando la imagen y pulsando Reemplazar › Abrir la biblioteca de medios; después eliges la imagen y pulsas Seleccionar.
4. La Página de inicio (por ejemplo, «Inicio») y la Página de entradas (por ejemplo, «Noticias»).
5. Asignando a la página una plantilla que no tenga el bloque Título, como «Página sin título» de Twenty Twenty-Five. En la portada se elige desde Páginas › Edición rápida.
6. Por ejemplo: que no queden textos o imágenes de ejemplo, que todos los enlaces y botones funcionen, que la web se vea bien en móvil, que el menú esté completo y que las imágenes tengan texto alternativo.

</details>
