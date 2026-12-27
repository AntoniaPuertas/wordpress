# Lección 15: Rendimiento y SEO básico

*Tutorial de WordPress · Bloque 4: Administración · Versión de referencia: WordPress 7.2, Yoast SEO 29 y Performance Lab 4.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-15.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Una web rápida y fácil de encontrar recibe más visitas. Al acabar sabrás:

- Explicar qué mide la **velocidad** de una web (Core Web Vitals) y **medirla** con PageSpeed Insights.
- **Optimizar imágenes**, el problema de rendimiento más habitual.
- Entender qué es una **caché** y cuándo hace falta un plugin de caché.
- Explicar qué es el **SEO** y qué depende de ti: contenido, títulos, enlaces y estructura.
- Comprobar que los buscadores **pueden ver** tu web y darla de alta en **Google Search Console**.
- Usar **Yoast SEO** para escribir el título SEO, la meta descripción y revisar una entrada.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 14, con una entrada nueva con «problemas» para arreglar).

## 1. Por qué importa la velocidad

Una web lenta pierde visitas: la gente se va antes de que cargue, sobre todo en el móvil. Además, Google tiene en cuenta la experiencia de la página al ordenar los resultados.

Google resume la experiencia en tres medidas, las **Core Web Vitals**:

| Medida | Qué mide | Bien si… |
|---|---|---|
| **LCP** (Largest Contentful Paint) | Cuánto tarda en verse el elemento principal (una imagen grande, un titular) | 2,5 s o menos |
| **INP** (Interaction to Next Paint) | Cuánto tarda la página en responder cuando pulsas algo | 200 ms o menos |
| **CLS** (Cumulative Layout Shift) | Cuánto «salta» el contenido mientras carga | 0,1 o menos |

Se considera que una página pasa cuando cumple estos valores en el 75 % de las visitas, en móvil y en ordenador.

### Medir

- **[PageSpeed Insights](https://pagespeed.web.dev/)**: escribe la dirección de tu web y te da una nota de 0 a 100 para móvil y ordenador, las Core Web Vitals reales (si la web tiene suficientes visitas) y una lista de mejoras.
- El panel **Lighthouse** de las herramientas para desarrolladores de Chrome (F12) hace la misma prueba en tu navegador.
- **Search Console** (apartado 7) muestra las Core Web Vitals de todas tus páginas.

> **Idea clave:** mide **antes y después** de cada cambio, y siempre en **móvil**. Playground no sirve para medir: es una web dentro de tu navegador. Mide la web publicada.

## 2. Imágenes

Las imágenes son lo que más pesa en casi todas las webs. Una foto del móvil sin tocar ocupa varios megas; en la web, una imagen de contenido debería pesar **menos de 200-300 KB**.

![Una foto subida sin optimizar](img/01-imagen-pesada.png)

1. WordPress ha **reducido** la foto original de 4000 × 3000 píxeles (4 MB) a 2560 × 1920 (443 KB) y la ha renombrado `-scaled`. Lo hace con toda imagen de más de 2560 píxeles, pero sigue siendo mucho para una entrada.
2. **Texto alternativo** vacío: malo para la accesibilidad y para el SEO de imágenes.
3. **Título** con el nombre de la cámara (`IMG_20261203_101544`): no dice nada.

Buenas prácticas:

- **Reduce antes de subir**: 1600-2000 píxeles de ancho bastan para una imagen a todo lo ancho; 1200 para una entrada.
- **Comprime** y usa formatos modernos: **WebP** o **AVIF** pesan bastante menos que JPEG con la misma calidad. Herramientas gratis: [Squoosh](https://squoosh.app/) en el navegador.
- **Nombre del archivo** descriptivo y sin espacios: `rincon-lectura-parque.webp`.
- **Texto alternativo** que describa la imagen (lección 7).
- WordPress ya carga **en diferido** (*lazy loading*) las imágenes que están más abajo y pide primero la principal (*fetchpriority*). No hace falta un plugin para eso.

### Performance Lab

**Performance Lab** es el plugin del equipo de rendimiento de WordPress: reúne funciones que se están probando antes de llegar al núcleo. Se activan una a una en **Ajustes › Rendimiento**.

![Ajustes › Rendimiento (Performance Lab)](img/02-performance-lab.png)

1. **Ajustes › Rendimiento**.
2. **Modern Image Formats**: convierte a WebP o AVIF las imágenes que subas a partir de ahora.
3. **Speculative Loading**: el navegador prepara la página siguiente cuando el ratón se acerca a un enlace (desde WordPress 6.8 ya viene en el núcleo en su versión básica).

Otras útiles: **Image Prioritizer** (prioriza la imagen principal) e **Image Placeholders** (muestra el color dominante mientras carga). Activa una cada vez y **mide**.

## 3. Caché

Cada vez que alguien visita una página, WordPress ejecuta PHP y consulta la base de datos para construirla. Una **caché de página** guarda el resultado en HTML y lo sirve directamente a las siguientes visitas: mucho más rápido.

| Tipo de caché | Quién la pone |
|---|---|
| **De página** | El hosting (muchos la traen) o un plugin: WP Super Cache (gratis y sencillo), LiteSpeed Cache (si el servidor es LiteSpeed), WP Rocket (de pago) |
| **Del navegador** | El servidor: los archivos (imágenes, CSS) se guardan en el navegador del visitante |
| **CDN** | Un servicio (Cloudflare, el del hosting) que copia tu web en servidores de todo el mundo |

- **Primero pregunta al hosting**: si ya tiene caché, no instales otro plugin de caché (chocan entre sí).
- Usa **un solo** plugin de caché.
- Si haces un cambio y no lo ves, **vacía la caché** (el plugin tiene un botón «Borrar caché»).

## 4. Más trucos de rendimiento

- **Hosting y PHP**: un hosting lento no se arregla con plugins. Usa una versión de PHP con soporte (Salud del sitio › Información).
- **Menos plugins**: cada plugin añade código. Borra los que no uses (lección 14).
- **Tema ligero**: los temas de bloques como Twenty Twenty-Five cargan muy poco. Los maquetadores (Elementor) añaden CSS y JavaScript a cada página.
- **Vídeos**: súbelos a YouTube o Vimeo e insértalos; no los subas a la biblioteca de medios.
- **Fuentes**: pocas familias y pesos. Si usas Google Fonts, cárgalas desde tu web (la Biblioteca de fuentes de WordPress las descarga).

## 5. Qué es el SEO

El **SEO** (*Search Engine Optimization*, posicionamiento en buscadores) es conseguir que tu web aparezca **bien colocada** cuando alguien busca algo relacionado. El objetivo no es engañar al buscador, sino **ayudarle a entender** tu contenido y dar a la persona lo que busca.

| Depende de ti | Cómo |
|---|---|
| **Contenido útil** | Escribe para personas: responde lo que buscan, con tus palabras |
| **Títulos** | Un título claro por página (H1) y subtítulos (H2, H3) ordenados |
| **Título SEO y meta descripción** | Lo que se ve en Google: apartado 8 |
| **Enlaces permanentes** | `/rincon-de-lectura/` mejor que `/?p=38` (lección 4) |
| **Enlaces internos** | Enlaza tus páginas entre sí con textos que digan adónde llevan |
| **Imágenes** | Nombre de archivo y texto alternativo |
| **Velocidad y móvil** | Apartados 1-4 |

**SEO local**: para una biblioteca, un comercio o una asociación, lo más eficaz suele ser el **Perfil de empresa de Google** (la ficha del mapa) con dirección, horario y fotos, y la misma dirección y teléfono en la web.

> **Paciencia:** el SEO tarda **semanas o meses** en notarse. Desconfía de quien promete «el primer puesto en Google».

## 6. Que los buscadores puedan ver la web

Mientras construyes una web es normal ocultarla a los buscadores. El error clásico es **olvidarse de quitarlo** al publicarla.

![Ajustes › Lectura: visibilidad en los motores de búsqueda](img/03-visibilidad.png)

1. **Pedir a los motores de búsqueda que no indexen este sitio**: si está marcada, Google no mostrará la web. **Desmárcala** al publicar.
2. **Guardar cambios**.

Con Yoast SEO instalado, el olvido salta a la vista:

![Aviso de Yoast SEO al instalarlo](img/04-aviso-yoast.png)

1. **«Enorme problema de SEO: estás bloqueando el acceso a los robots»**, con el enlace a Ajustes › Lectura.
2. Menú **Yoast SEO**, con el número de avisos.
3. **Iniciar configuración**: un asistente de pocos pasos (tipo de sitio, organización o persona, redes sociales). Hazlo una vez.

## 7. Google Search Console

[Google Search Console](https://search.google.com/search-console) es la herramienta gratuita de Google para ver cómo te encuentra:

1. **Añade la propiedad** (tu dominio) y **verifícala**: el hosting o Yoast (Ajustes › Verificación de sitios web) te ayudan a pegar el código.
2. Envía el **sitemap**: la lista de páginas de tu web. WordPress genera uno en `/wp-sitemap.xml`; con Yoast es `/sitemap_index.xml`.
3. Revisa **Rendimiento** (con qué búsquedas te encuentran y cuántos clics), **Páginas** (cuáles están indexadas y cuáles no, y por qué) y **Métricas web principales** (Core Web Vitals).

Bing tiene su equivalente: **Bing Webmaster Tools** (puede importar los datos de Search Console).

## 8. Yoast SEO

**Yoast SEO** es el plugin de SEO más usado (más de 10 millones de instalaciones). Alternativas: Rank Math, All in One SEO, SEOPress. Usa **solo uno**. Su versión gratuita:

- Añade el **título SEO** y la **meta descripción** a cada entrada y página.
- Genera el **sitemap** y los **datos estructurados** (*schema*) que usan Google y las IA.
- **Analiza** cada entrada y te da recomendaciones.

En el editor, Yoast aparece como un botón con su logotipo en la barra superior.

![Yoast SEO en el editor de una entrada](img/05-frase-clave.png)

1. Botón **Yoast SEO** de la barra superior.
2. **Frase clave objetivo**: la búsqueda principal por la que quieres que te encuentren (aquí, «rincón de lectura»).
3. **Análisis SEO** con un semáforo: rojo, naranja o verde.
4. **Análisis de legibilidad**: frases largas, voz pasiva, párrafos, subtítulos.

![Resultados del análisis SEO](img/06-analisis-seo.png)

1. **Problemas**: lo más importante.
2. Faltan **enlaces salientes e internos**: añade un enlace a otra página de la web (por ejemplo, a Actividades) y a una fuente externa.
3. Falta la **meta descripción**. Abajo avisa también de que el texto es corto (72 palabras).

> **No persigas el verde a toda costa.** El semáforo es una guía. Una noticia corta puede estar perfecta con 150 palabras. Lo que importa es que el texto sea útil y natural, no repetir la frase clave.

### Apariencia en buscadores

En **Apariencia en buscadores** escribes lo que se verá en Google y ves una vista previa.

![Apariencia en buscadores](img/07-apariencia-buscadores.png)

1. **Vista previa de Google** (móvil u ordenador).
2. **Título SEO**: por defecto, el título de la entrada + el nombre del sitio. La barra verde indica la longitud adecuada.
3. **Slug**: la dirección de la entrada, corta y con la palabra clave.
4. **Meta descripción**: una o dos frases (unos 150 caracteres) que inviten a hacer clic. Si no la escribes, Google elige un trozo del texto.

**Apariencia en redes sociales** controla la imagen y el texto que salen al compartir el enlace en redes y mensajería.

## 9. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-15.json). Se abre en **Ajustes › Lectura**. La Biblioteca tiene una entrada nueva, «Abrimos el rincón de lectura del parque», con una foto de 4 MB sin optimizar.

**A. Visibilidad.** En **Ajustes › Lectura**, desmarca **Pedir a los motores de búsqueda que no indexen este sitio** y pulsa **Guardar cambios**.

**B. La imagen.** En **Medios**, abre `IMG_20261203_101544`. Apunta su peso y sus dimensiones. Escribe el **Texto alternativo** («Estantería de libros en el rincón de lectura del parque») y cambia el **Título** a «Rincón de lectura del parque».

**C. Performance Lab.** En **Plugins › Añadir plugin**, instala y activa **Performance Lab**. En **Ajustes › Rendimiento**, activa **Modern Image Formats**. Sube de nuevo la foto (descárgala con **Descargar archivo** y súbela en **Medios › Añadir medios**): fíjate en que ahora se crea también una versión **WebP**.

**D. Yoast SEO.** Instala y activa **Yoast SEO**. Pulsa **Iniciar configuración** y completa el asistente (organización: Biblioteca del barrio). Comprueba que el aviso de los robots ha desaparecido.

**E. Optimizar la entrada.** Edita «Abrimos el rincón de lectura del parque». En el panel de Yoast:

1. **Frase clave objetivo**: `rincón de lectura`.
2. Añade un **enlace interno** a la página Actividades de invierno y un párrafo más (por ejemplo, qué libros hay y cómo colaborar).
3. En **Apariencia en buscadores**, escribe la **meta descripción**.
4. Pulsa **Guardar** y mira cómo cambia el semáforo.

**F. El sitemap.** Abre `/sitemap_index.xml` en la web (añádelo a la dirección de la portada): es lo que enviarías a Search Console.

## 10. Ejercicio

Con una web publicada (la tuya, la de tu centro o la de un comercio del barrio):

1. Mide la página de inicio con **PageSpeed Insights** en móvil. Apunta la nota y las tres Core Web Vitals.
2. Apunta las **tres primeras recomendaciones** y explica con tus palabras qué significan.
3. Busca en Google el nombre de la web. ¿Qué **título** y qué **descripción** aparecen? Escribe unos mejores.
4. Propón **tres mejoras** de rendimiento y **tres de SEO** que podrías hacer en WordPress.

## 11. Resumen

- Core Web Vitals: **LCP** ≤ 2,5 s, **INP** ≤ 200 ms, **CLS** ≤ 0,1. Mide con **PageSpeed Insights**, en móvil.
- Las **imágenes** pesan más que nada: reduce, comprime, **WebP**, nombre y texto alternativo.
- **Caché**: la del hosting o **un** plugin; vacíala si no ves un cambio.
- Hosting, PHP al día, pocos plugins y tema ligero.
- **SEO**: contenido útil, títulos ordenados, enlaces internos, URL legibles.
- Desmarca **«Pedir a los motores de búsqueda que no indexen»** al publicar.
- **Search Console**: verifica la web y envía el **sitemap**.
- **Yoast SEO**: frase clave, **título SEO**, **meta descripción** y análisis, sin obsesionarse con el verde.

## 12. Autoevaluación

1. ¿Qué mide el LCP y qué valor se considera bueno?
2. Vas a subir una foto de 5 MB hecha con el móvil. ¿Qué haces antes?
3. ¿Por qué no conviene tener dos plugins de caché?
4. Publicas una web y no aparece en Google después de semanas. ¿Qué ajuste revisas primero?
5. ¿Para qué sirve enviar el sitemap a Search Console?
6. ¿Qué es la meta descripción y qué pasa si no la escribes?

<details>
<summary>Ver las respuestas</summary>

1. Cuánto tarda en verse el elemento principal de la página; bueno es 2,5 segundos o menos.
2. Reducirla (1200-2000 píxeles de ancho), comprimirla o pasarla a WebP, y darle un nombre de archivo descriptivo. Después, escribir su texto alternativo.
3. Porque hacen lo mismo de formas distintas, chocan entre sí y pueden romper la web o mostrar páginas viejas.
4. Ajustes › Lectura › «Pedir a los motores de búsqueda que no indexen este sitio»: tiene que estar desmarcada.
5. Para darle a Google la lista de páginas de la web, de modo que las encuentre y las indexe antes.
6. El texto que aparece bajo el título en los resultados de búsqueda. Si no la escribes, Google elige un trozo de la página.

</details>

---

Fuentes: [Web Vitals (web.dev)](https://web.dev/articles/vitals) · [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/) · [Performance Lab](https://wordpress.org/plugins/performance-lab/) · [WP Super Cache](https://wordpress.org/plugins/wp-super-cache/) · [Google Search Console](https://search.google.com/search-console/about)
