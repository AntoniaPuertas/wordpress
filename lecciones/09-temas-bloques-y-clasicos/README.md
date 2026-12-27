# Lección 9: Temas de bloques y temas clásicos; cómo instalar temas

*Tutorial de WordPress · Bloque 3: Diseñar sin código · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-09.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección sabrás qué es un tema, distinguir un tema de bloques de uno clásico y cambiar el diseño de tu web con seguridad.

- Entender qué hace un tema y qué no toca (tu contenido).
- Distinguir un **tema de bloques** de un **tema clásico** por lo que aparece en el menú Apariencia.
- Usar la pantalla **Apariencia › Temas**: detalles, vista previa, activar y borrar.
- Buscar e instalar temas del directorio oficial con búsqueda y filtros.
- Probar un tema con la **vista previa en directo** antes de activarlo.
- Saber qué cambia al activar un tema clásico: Personalizar, Menús y Widgets.
- Subir un tema en formato .zip y elegir temas fiables.

Duración: 60 minutos. Necesitas: el sitio de la lección 8 o el enlace de Playground de la práctica guiada.

## 1. Qué es un tema

Un tema es el conjunto de archivos que decide **cómo se ve** tu web: la cabecera y el pie, los colores, las tipografías, la anchura del contenido y cómo se muestran una entrada, una página o la lista de entradas. El contenido (entradas, páginas, medios, comentarios, usuarios) se guarda en la base de datos y es independiente del tema.

> **Idea clave:** el tema es la ropa, el contenido es la persona. Puedes cambiar de tema todas las veces que quieras y tus entradas siguen ahí. Lo que sí puede cambiar o perderse es lo que depende del tema: menús colocados en sus zonas, widgets, colores o plantillas que personalizaste.

En un sitio solo hay **un tema activo** a la vez, pero puede haber varios instalados. Todos viven en la carpeta `wp-content/themes/` (la verás en el bloque 5). WordPress trae instalado un tema por defecto: hasta la versión 7.1 era **Twenty Twenty-Five**, el que llevamos usando todo el curso.

Novedad: WordPress 7.2, publicado el 8 de diciembre de 2026, estrena un tema por defecto llamado **Ipsum**, el primero en más de 15 años que no lleva el nombre de un año. Las instalaciones nuevas lo traen activo; los sitios que se actualizan conservan su tema. El sitio de práctica de esta lección usa Twenty Twenty-Five.

## 2. Temas de bloques y temas clásicos

Hoy conviven dos tipos de tema. Los **temas de bloques** (desde 2022) construyen toda la web con bloques, también la cabecera y el pie, y se editan en el editor del sitio. Los **temas clásicos** se basan en plantillas PHP y se ajustan con el Personalizador. Ambos usan el editor de bloques para escribir entradas y páginas.

| | Tema de bloques | Tema clásico |
| --- | --- | --- |
| Ejemplos | Twenty Twenty-Five, Twenty Twenty-Four, Ipsum | Twenty Twenty-One, Twenty Twenty, Astra, GeneratePress |
| Dónde se diseña | Apariencia › Editor (editor del sitio) | Apariencia › Personalizar |
| Cabecera y pie | Partes de plantilla hechas con bloques | Fijos en el tema; se cambian solo con sus opciones |
| Menús | Bloque Navegación (lección 8) | Apariencia › Menús y ubicaciones del tema |
| Barras laterales | Se montan con bloques en la plantilla | Apariencia › Widgets |
| Estilos | Estilos globales y variaciones (theme.json) | Opciones del Personalizador y CSS adicional |
| Submenú Apariencia | Temas, Añadir tema, Editor, Fuentes | Temas, Añadir tema, Diseño, Personalizar, Widgets, Fuentes, Menús… |

La forma más rápida de saber qué tipo de tema tienes activo es mirar el menú **Apariencia**: si ves **Editor**, es un tema de bloques; si ves **Personalizar**, **Widgets** y **Menús**, es clásico. En el directorio, los temas de bloques llevan la característica «Editor del sitio».

¿Cuál elegir? Para una web nueva, un tema de bloques: es la dirección en la que avanza WordPress y te permite cambiar todo sin código. Los temas clásicos siguen funcionando y recibiendo actualizaciones, y los encontrarás a menudo en webs que ya existen.

## 3. La pantalla Apariencia › Temas

Entra en **Apariencia › Temas**. Verás una tarjeta por cada tema instalado; el activo aparece siempre el primero.

*Figura 1. La pantalla Temas con dos temas instalados.*

![Pantalla Apariencia › Temas](img/01-temas.png)

1. **Añadir tema** abre el directorio de temas. El número junto a «Temas» indica cuántos hay instalados.
2. La barra azul marca el tema **activo**. Su botón **Personalizar** abre el editor del sitio (o el Personalizador, si el tema es clásico).
3. Al pasar el ratón por otro tema aparece **Detalles del tema**.
4. Y debajo, los botones **Activar** y **Vista previa**.
5. La tarjeta **Añadir tema** es otro acceso al directorio.

Al pulsar Detalles del tema se abre una ficha:

*Figura 2. Ficha de detalles de un tema instalado.*

![Ficha de detalles de Twenty Twenty-One](img/02-detalles.png)

1. Nombre y **versión** del tema. Si hay una versión nueva, aquí aparece el aviso para actualizar.
2. **Activar las actualizaciones automáticas**: el tema se actualizará solo cuando salga una versión nueva.
3. Las **etiquetas** describen el tema: columnas, «Listo para accesibilidad», «Editor del sitio», etc.
4. Botones **Vista previa**, **Activar** y **Borrar**. Borrar solo aparece en temas inactivos: el tema activo no se puede borrar.

Las flechas de la parte superior pasan al tema anterior o siguiente sin cerrar la ficha.

## 4. Instalar un tema desde el directorio

El directorio oficial de WordPress.org reúne miles de temas gratuitos que han pasado una revisión de código y seguridad. Desde el escritorio se consulta sin salir de tu web: **Apariencia › Añadir tema** (o con el botón Añadir tema de la pantalla Temas).

*Figura 3. La pantalla Añadir temas.*

![Pantalla Añadir temas](img/03-directorio.png)

1. **Subir tema**: para instalar un tema desde un archivo .zip (sección 7).
2. El número total de temas y las pestañas **Populares**, **Recientes**, **Temas de bloques** y **Favoritos** (los que hayas marcado en tu cuenta de WordPress.org).
3. **Filtrar por características** abre el filtro avanzado.
4. **Buscar temas** por nombre o palabra clave.
5. Los temas que ya tienes llevan la etiqueta **Instalado**.

El día de las capturas, el directorio mostraba 8870 temas, 2030 de ellos de bloques.

### Filtrar por características

*Figura 4. Filtro por características.*

![Filtro por características](img/04-filtros.png)

1. **Temática**: blog, comercio electrónico, educación, noticias, porfolio…
2. **Características**: marca «Listo para accesibilidad» para temas que cumplen las pautas de accesibilidad del directorio, y «Editor del sitio» para quedarte solo con temas de bloques.
3. **Estructura**: número de columnas y barras laterales.
4. **Aplica filtros** muestra los resultados; **Borrar** quita las marcas.

### Ver antes de instalar

Al pulsar un tema del directorio (o su botón Previsualizar) se abre una vista previa con contenido de demostración:

*Figura 5. Vista previa de Twenty Twenty-Four en el directorio.*

![Vista previa de Twenty Twenty-Four en el directorio](img/05-previsualizar.png)

1. **Instalar** descarga el tema a tu sitio. Cuando termina, el botón cambia a **Activar**.
2. La **valoración** media y el número de reseñas.
3. La **versión** del tema.
4. La demostración usa contenido de ejemplo, no el tuyo. Para ver tu web con ese tema, instálalo y usa la vista previa en directo (sección 5).

Instalar un tema **no lo activa**: tu web no cambia hasta que pulses Activar.

## 5. Vista previa en directo y activación

Antes de activar un tema instalado, pruébalo con **tu** contenido. En Apariencia › Temas, pasa el ratón por el tema y pulsa **Vista previa**. Lo que se abre depende del tipo de tema.

### Tema de bloques: vista previa en el editor del sitio

*Figura 6. Vista previa de Twenty Twenty-Four con el contenido de la Biblioteca.*

![Vista previa en directo de un tema de bloques](img/06-vista-previa-bloques.png)

1. El panel indica **Previsualizando Twenty Twenty-Four**. Puedes recorrer sus Estilos, Páginas, Patrones y Plantillas sin que nada cambie en la web pública.
2. Tu menú y tu título se mantienen: el bloque Navegación del nuevo tema muestra el «Menú principal» que creaste en la lección 8. La portada, en cambio, usa la plantilla del tema nuevo.
3. **Activar Twenty Twenty-Four** lo pone en marcha. Si sales con la flecha de arriba, todo sigue como estaba.

### Tema clásico: vista previa en el Personalizador

*Figura 7. Vista previa de Twenty Twenty-One en el Personalizador.*

![Vista previa de un tema clásico en el Personalizador](img/07-personalizador.png)

1. **Activar y publicar** activa el tema y guarda los ajustes que hayas cambiado. La X de la izquierda sale sin activar.
2. **Vista previa del tema** y el botón **Cambiar**, para probar otro tema instalado.
3. Las secciones de ajustes del tema: Identidad del sitio, Colores, Imagen de fondo, Menús, Ajustes de la página de inicio y CSS adicional. Cada tema clásico añade las suyas.
4. La vista previa de tu web. Los lápices permiten editar ese elemento. Fíjate en que la cabecera ya no muestra el menú (sección 6).
5. Botones para ver la web en **Escritorio**, **Tableta** o **Móvil**.

> **Consejo:** cambia de tema en un sitio de pruebas (Playground o tu entorno local) y, si te convence, repite el cambio en la web real. Antes de hacerlo en producción, haz una copia de seguridad (bloque 4).

## 6. Qué cambia al activar un tema clásico

Para ver la diferencia de primera mano, activa un momento **Twenty Twenty-One** (el blueprint de la lección ya lo trae instalado). Aparece el aviso «Nuevo tema activado» y el menú Apariencia cambia:

*Figura 8. Twenty Twenty-One activo y el nuevo menú Apariencia.*

![Twenty Twenty-One activo y menú Apariencia clásico](img/08-clasico-activo.png)

1. Twenty Twenty-One pasa a ser el tema **activo**; Twenty Twenty-Five sigue instalado.
2. El submenú de Apariencia muestra ahora las pantallas de los temas clásicos: **Diseño** (solo patrones), **Personalizar**, **Widgets**, **Fuentes**, **Menús**, **Fondo** y el **Editor de archivos de temas**. Ya no aparece Editor.

Visita la web:

*Figura 9. La Biblioteca con Twenty Twenty-One.*

![La web con Twenty Twenty-One, sin menú](img/09-web-clasico.png)

1. Las entradas, las imágenes y los comentarios siguen ahí, con otro aspecto. Pero la cabecera solo muestra el título y la descripción: **el menú ha desaparecido**. El «Menú principal» de la lección 8 es un menú de bloques y un tema clásico no lo usa.
2. En la barra superior, **Personalizar** sustituye al acceso al editor del sitio.

### Apariencia › Menús

En un tema clásico, los menús se crean aquí y se asignan a las **ubicaciones** que define el tema:

*Figura 10. La pantalla Menús de un tema clásico.*

![Pantalla Menús de un tema clásico](img/10-menus-clasico.png)

1. **Añadir elementos al menú**: páginas, entradas, enlaces personalizados y categorías. Se marcan y se pulsa Añadir al menú.
2. **Nombre del menú**.
3. **Ubicación del menú**: Twenty Twenty-One ofrece Menú principal y Menú secundario. Sin ubicación, el menú no se ve.
4. **Crear menú** lo guarda. Después se ordena arrastrando los elementos.

### Apariencia › Widgets

Los widgets son bloques que se colocan en las **áreas de widgets** del tema (barra lateral, pie de página):

*Figura 11. La pantalla Widgets de Twenty Twenty-One.*

![Pantalla Widgets de Twenty Twenty-One](img/11-widgets.png)

1. El área **Pie de página**, la única que define este tema.
2. Los widgets son bloques: Buscar, Entradas recientes, Comentarios recientes, Archivos, Categorías… Se añaden con el + y se guardan con **Actualizar**.
3. El panel derecho explica qué son las áreas de widgets y enlaza a la vista previa en el Personalizador.

Al volver a un tema de bloques, menús y widgets del tema clásico dejan de verse, pero no se borran. Para seguir con el curso, **vuelve a activar Twenty Twenty-Five**: el menú de la lección 8 reaparece tal cual.

## 7. Subir un tema en .zip

Los temas que no están en el directorio (temas de pago o hechos a medida) se entregan como un archivo .zip. Se instalan en **Apariencia › Temas › Añadir tema › Subir tema**:

*Figura 12. Formulario para subir un tema.*

![Formulario Subir tema](img/12-subir.png)

1. **Subir tema** despliega el formulario.
2. **Elegir archivo** (en Playground, «Choose File»): selecciona el .zip tal como lo descargaste, sin descomprimirlo.
3. **Instalar ahora**. Si ya tenías ese tema, WordPress te ofrece sustituir la versión instalada por la subida.

Errores frecuentes: subir el paquete completo que da la tienda (que a veces incluye documentación y el tema dentro de otro .zip) o superar el tamaño máximo de subida del servidor. En ese caso, descomprime el paquete y busca el .zip del tema, o pide al hosting que aumente el límite.

> **Cuidado:** descarga los temas de pago solo de la web de su autor. Los temas «nulled» (de pago distribuidos gratis por terceros) suelen llevar código malicioso.

## 8. Elegir, actualizar y borrar temas

Antes de instalar un tema, comprueba en su ficha de WordPress.org:

| Criterio | Qué mirar |
| --- | --- |
| Actualizado | Última actualización en los últimos meses y compatible con tu versión de WordPress y PHP |
| Uso | Número de instalaciones activas |
| Valoraciones | Media y, sobre todo, reseñas recientes |
| Soporte | Foro del tema con preguntas respondidas |
| Tipo | Tema de bloques (característica «Editor del sitio») si empiezas una web nueva |
| Accesibilidad e idioma | Etiquetas «Listo para accesibilidad» y traducción al español |
| Ligereza | Que no obligue a instalar muchos plugins para funcionar |

**Actualizar.** Cuando un tema instalado tiene versión nueva, aparece un aviso en su tarjeta de Apariencia › Temas y en **Escritorio › Actualizaciones**. Si has modificado sus archivos, la actualización borrará tus cambios: por eso los cambios de código se hacen en un **tema hijo** (lección 22). Los cambios hechos en el editor del sitio se guardan en la base de datos y no se pierden.

**Borrar.** Abre Detalles del tema de un tema inactivo y pulsa **Borrar** (junto a Activar). Conserva siempre un tema por defecto instalado como reserva: si el tema activo falla, WordPress puede volver a él. Borra los temas que no uses: un tema olvidado y sin actualizar también puede ser una puerta de entrada para ataques.

## 9. Práctica guiada

Abre el sitio de la lección con este enlace (la Biblioteca al terminar la lección 8, con el tema clásico Twenty Twenty-One ya instalado): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-09.json). Se abre en Apariencia › Temas.

**Parte A · Reconocer los temas**

1. Comprueba qué tema está activo (barra azul) y cuántos hay instalados.
2. Abre **Detalles del tema** de Twenty Twenty-One. Anota su versión y busca en las etiquetas si es «Listo para accesibilidad». Cierra la ficha.
3. Despliega **Apariencia** en el menú lateral: ¿ves Editor o Personalizar? Deduce qué tipo de tema está activo.

**Parte B · Instalar un tema del directorio**

4. Pulsa **Añadir tema** y abre la pestaña **Temas de bloques**.
5. Escribe «Twenty Twenty-Four» en Buscar temas y abre **Detalles y vista previa**.
6. Mira su valoración y su versión y pulsa **Instalar**. Cuando el botón cambie a Activar, **no lo pulses**: cierra con la X.

**Parte C · Vista previa con tu contenido**

7. En Apariencia › Temas, pasa el ratón por Twenty Twenty-Four y pulsa **Vista previa**. Comprueba que la cabecera muestra tu «Menú principal». Sal con la flecha de arriba a la izquierda sin activar.
8. Pulsa **Vista previa** en Twenty Twenty-One. Se abre el Personalizador: prueba los botones Tableta y Móvil y sal con la **X**.

**Parte D · Un tema clásico por dentro**

9. Activa **Twenty Twenty-One** y pulsa **Visitar sitio**. Comprueba que el menú ha desaparecido de la cabecera.
10. Ve a **Apariencia › Menús**. Escribe «Menú clásico» en Nombre del menú, marca la ubicación **Menú principal** y pulsa **Crear menú**.
11. En el panel Páginas, marca Quiénes somos, Servicios y Contacto, pulsa **Añadir al menú** y después **Guardar menú**. Visita la web: el menú ha vuelto.
12. Abre **Apariencia › Widgets** y localiza el área Pie de página con sus widgets.

**Parte E · Volver y ordenar**

13. En Apariencia › Temas, activa de nuevo **Twenty Twenty-Five**. Visita la web y comprueba que vuelve tu menú de bloques.
14. Abre Detalles del tema de **Twenty Twenty-Four**, pulsa **Borrar** y confirma el aviso.

## 10. Ejercicio

La Biblioteca quiere valorar un cambio de diseño. Prepáralo sin tocar la web pública:

1. Con el filtro por características, busca temas que cumplan a la vez **Blog**, **Listo para accesibilidad** y **Editor del sitio**. Instala uno que te guste (sin activarlo).
2. Revisa la ficha de ese tema en el directorio y anota versión y valoración. ¿Lo recomendarías según la tabla de la sección 8?
3. Pruébalo con la **vista previa en directo** y comprueba si conserva el menú principal y cómo se ven las entradas.
4. Activa las **actualizaciones automáticas** de Twenty Twenty-One.
5. Deja instalados solo tres temas: Twenty Twenty-Five (activo), Twenty Twenty-One (reserva clásica) y el que has elegido.

<details>
<summary>Ver la solución</summary>

- Apariencia › Temas › Añadir tema › Filtrar por características. Marca Blog (Temática), Listo para accesibilidad y Editor del sitio (Características) y pulsa Aplica filtros. Pasa el ratón por un tema y pulsa Instalar.
- Pulsa Detalles y vista previa: la valoración y la versión aparecen en el panel izquierdo. Para la fecha de actualización e instalaciones activas, búscalo en wordpress.org/themes.
- Apariencia › Temas, pasa el ratón por el tema y pulsa Vista previa. Navega por Plantillas y Páginas; sal con la flecha sin activar.
- Detalles del tema de Twenty Twenty-One › Activar las actualizaciones automáticas.
- Si hay otros temas, abre sus detalles y pulsa Borrar. El tema activo no tiene ese botón.

</details>

## 11. Resumen

- El tema decide cómo se ve la web; el contenido está en la base de datos y no se pierde al cambiar de tema.
- Los **temas de bloques** se diseñan en Apariencia › Editor; los **clásicos**, en Personalizar, Menús y Widgets. El menú Apariencia te dice cuál tienes.
- En Apariencia › Temas ves los temas instalados, sus detalles, y puedes activar, previsualizar, actualizar y borrar los inactivos.
- **Añadir tema** abre el directorio oficial: búsqueda, pestañas y filtro por características. Instalar no es activar.
- La **vista previa en directo** prueba un tema con tu contenido sin cambiar la web pública.
- Al pasar de un tema de bloques a uno clásico, el menú de bloques no se muestra: hay que crearlo en Apariencia › Menús y asignarle una ubicación.
- Los temas en .zip se instalan con Subir tema. Desconfía de temas de origen dudoso y borra los que no uses.

## 12. Autoevaluación

1. Cambias de tema. ¿Qué pasa con tus entradas y páginas?
2. ¿Cómo sabes, mirando solo el menú lateral, si el tema activo es de bloques o clásico?
3. ¿Qué diferencia hay entre instalar y activar un tema?
4. ¿Qué característica del filtro usarías para ver solo temas de bloques?
5. ¿Dónde se abre la vista previa de un tema clásico? ¿Y la de uno de bloques?
6. Activas Twenty Twenty-One y el menú desaparece de la cabecera. ¿Por qué y cómo lo recuperas?
7. ¿Por qué no aparece el botón Borrar en la ficha del tema activo y por qué conviene borrar los temas que no usas?

<details>
<summary>Ver las respuestas</summary>

1. No les pasa nada: están en la base de datos. Solo cambia cómo se muestran.
2. Si Apariencia muestra Editor, es de bloques; si muestra Personalizar, Widgets y Menús, es clásico.
3. Instalar copia los archivos del tema en tu sitio; activar lo pone en uso en la web. Puedes tener muchos instalados y solo uno activo.
4. Editor del sitio (o la pestaña Temas de bloques).
5. El clásico, en el Personalizador; el de bloques, en el editor del sitio en modo Previsualizando.
6. El menú de la lección 8 es un menú de bloques, que los temas clásicos no usan. Se crea un menú en Apariencia › Menús y se asigna a la ubicación Menú principal.
7. Porque la web siempre necesita un tema activo. Los temas sin uso y sin actualizar pueden tener fallos de seguridad.

</details>
