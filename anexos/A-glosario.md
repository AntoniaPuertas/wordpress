# Anexo A. Glosario

Los 92 términos que más se repiten en el curso, en orden alfabético. El número lleva a la lección donde se explica cada uno.

## A

| Término | Qué es | Lección |
|---|---|---|
| **Acción** | Hook que avisa de un momento para que hagas algo. No devuelve nada | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| **Actualización** | Versión nueva de WordPress, un tema o un plugin. Haz una copia antes | [14](../lecciones/14-seguridad-copias-y-actualizaciones/) |
| **Adjunto** | Cada archivo de la biblioteca de medios. En la base de datos es una entrada más | [7](../lecciones/07-biblioteca-de-medios/), [18](../lecciones/18-arquitectura-y-plantillas/) |
| **Ajuste** | Dato que se guarda en la tabla `wp_options` y configura el sitio o un plugin | [4](../lecciones/04-ajustes-usuarios-y-roles/), [31](../lecciones/31-pagina-de-ajustes/) |
| **API REST** | La puerta por la que otros programas leen y cambian el contenido del sitio, en JSON | [33](../lecciones/33-api-rest-y-endpoints/) |
| **Atributo** | En un shortcode o un bloque, cada dato que se puede elegir: cantidad, lugar, título | [29](../lecciones/29-shortcodes-y-hooks/), [34](../lecciones/34-bloques-create-block/) |

## B

| Término | Qué es | Lección |
|---|---|---|
| **Biblioteca de medios** | El sitio donde se guardan imágenes, documentos, audio y vídeo | [7](../lecciones/07-biblioteca-de-medios/) |
| **Bloque** | Cada pieza del contenido: un párrafo, una imagen, un botón | [6](../lecciones/06-editor-de-bloques/) |
| **Bloque dinámico** | Bloque que se calcula con PHP cada vez que alguien abre la página | [34](../lecciones/34-bloques-create-block/) |
| **Bloque sincronizado** | Patrón que cambia en todas partes cuando lo editas una vez | [6](../lecciones/06-editor-de-bloques/) |
| **Blueprint** | Archivo JSON que le dice a Playground cómo preparar un sitio | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **Bucle de consulta** | El bloque que muestra una lista de entradas | [20](../lecciones/20-the-loop-y-wp-query/) |

## C

| Término | Qué es | Lección |
|---|---|---|
| **Caché** | Copia ya preparada que se entrega más rápido. Si no ves un cambio, vacíala | [15](../lecciones/15-rendimiento-y-seo/) |
| **Callback** | Tu función, la que se ejecuta cuando llega el hook | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| **Candado** | La línea del principio de un archivo PHP que impide abrirlo directamente: `defined( 'ABSPATH' ) \|\| exit;` | [28](../lecciones/28-anatomia-de-un-plugin/) |
| **Capacidad** | Permiso concreto: `edit_posts`, `manage_options`. Los roles son grupos de capacidades | [4](../lecciones/04-ajustes-usuarios-y-roles/), [32](../lecciones/32-seguridad-en-plugins/) |
| **Categoría** | Clasifica las entradas por temas. Puede tener otras dentro | [5](../lecciones/05-entradas-paginas-y-taxonomias/) |
| **CMS** | Programa para crear y gestionar una web sin escribir código. WordPress es uno | [1](../lecciones/01-que-es-wordpress/) |
| **Commit** | Cada foto del proyecto que guardas en Git, con un mensaje que explica el cambio | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **Contexto** | Cómo carga WP-CLI a WordPress: como el escritorio (`admin`) o como la terminal (`cli`) | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **Core Web Vitals** | Las tres medidas de Google: LCP (carga), INP (respuesta) y CLS (saltos) | [15](../lecciones/15-rendimiento-y-seo/) |
| **CSS adicional** | El sitio del editor donde añades CSS sin tocar archivos | [17](../lecciones/17-php-html-css-js/) |

## D

| Término | Qué es | Lección |
|---|---|---|
| **Datos serializados** | Texto que guarda varios valores y la longitud de cada uno. No se cambia a mano | [16](../lecciones/16-local-a-produccion/) |
| **Dominio** | El nombre de la web: `mibiblioteca.es` | [1](../lecciones/01-que-es-wordpress/) |
| **Dominio de texto** | El nombre que une los textos de un plugin o un tema con sus traducciones | [35](../lecciones/35-internacionalizacion/) |

## E

| Término | Qué es | Lección |
|---|---|---|
| **Editor del sitio** | Donde se editan plantillas, cabecera, pie y estilos en un tema de bloques | [10](../lecciones/10-editor-del-sitio/) |
| **Encolar** | Pedir a WordPress que cargue un CSS o un JavaScript, con `wp_enqueue_style()` o `wp_enqueue_script()` | [26](../lecciones/26-functions-php/) |
| **Endpoint** | Una ruta de la API REST con un método | [33](../lecciones/33-api-rest-y-endpoints/) |
| **Enlace permanente** | La dirección fija de cada entrada o página | [4](../lecciones/04-ajustes-usuarios-y-roles/) |
| **Entrada** | Contenido con fecha, como una noticia. Se ordena en el blog | [5](../lecciones/05-entradas-paginas-y-taxonomias/) |
| **Escapar** | Preparar un dato justo antes de mostrarlo, para que no se convierta en código | [32](../lecciones/32-seguridad-en-plugins/) |
| **Escritorio** | La zona privada desde la que se administra el sitio, en `/wp-admin/`. También se llama *backend* | [3](../lecciones/03-instalacion-y-escritorio/) |
| **Estilos globales** | Los colores, las letras y los espacios de todo el sitio | [10](../lecciones/10-editor-del-sitio/) |
| **Etiqueta** | Palabra clave de una entrada. No tiene orden ni niveles | [5](../lecciones/05-entradas-paginas-y-taxonomias/) |
| **Extracto** | Resumen corto de una entrada | [20](../lecciones/20-the-loop-y-wp-query/) |

## F

| Término | Qué es | Lección |
|---|---|---|
| **Filtro** | Hook que te da un dato para que lo cambies y lo **devuelvas** | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| **Frontend** | La parte pública de la web, la que ven las visitas | [1](../lecciones/01-que-es-wordpress/) |

## G

| Término | Qué es | Lección |
|---|---|---|
| **Git** | Programa que guarda la historia de los archivos de un proyecto | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **GPL** | La licencia de WordPress: puedes usar, cambiar y compartir el código | [1](../lecciones/01-que-es-wordpress/), [27](../lecciones/27-proyecto-tema-distribuible/) |

## H

| Término | Qué es | Lección |
|---|---|---|
| **Hook** | Punto del código de WordPress donde puedes enganchar tu función | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| **Hosting** | El ordenador, siempre encendido, donde vive la web | [1](../lecciones/01-que-es-wordpress/), [16](../lecciones/16-local-a-produccion/) |

## I

| Término | Qué es | Lección |
|---|---|---|
| **Imagen destacada** | La que representa a una entrada en las listas | [7](../lecciones/07-biblioteca-de-medios/), [20](../lecciones/20-the-loop-y-wp-query/) |
| **Internacionalizar** | Preparar los textos para que se puedan traducir. Se abrevia *i18n* | [35](../lecciones/35-internacionalizacion/) |

## J

| Término | Qué es | Lección |
|---|---|---|
| **Jerarquía de plantillas** | El orden en que WordPress busca la plantilla de cada página | [18](../lecciones/18-arquitectura-y-plantillas/) |
| **JSON** | Forma de escribir datos que entienden personas y programas. `theme.json` la usa | [23](../lecciones/23-tema-de-bloques-desde-cero/), [33](../lecciones/33-api-rest-y-endpoints/) |
| **JSX** | El lenguaje, mezcla de JavaScript y HTML, con el que se escribe el editor de un bloque | [34](../lecciones/34-bloques-create-block/) |

## L

| Término | Qué es | Lección |
|---|---|---|
| **Limpiar** | Quitar de un dato lo que no debería traer, antes de guardarlo. En inglés, *sanitize* | [32](../lecciones/32-seguridad-en-plugins/) |

## M

| Término | Qué es | Lección |
|---|---|---|
| **Metadato** | Dato extra de una entrada, como la fecha de una actividad. Vive en `wp_postmeta` | [18](../lecciones/18-arquitectura-y-plantillas/), [30](../lecciones/30-tipos-de-contenido-y-taxonomias/) |
| **Migrar** | Llevar un sitio a otra dirección o a otro hosting | [16](../lecciones/16-local-a-produccion/) |

## N

| Término | Qué es | Lección |
|---|---|---|
| **Node.js y npm** | El programa que ejecuta JavaScript en tu ordenador y su instalador de paquetes | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **Núcleo** | Los archivos propios de WordPress. No se tocan nunca | [18](../lecciones/18-arquitectura-y-plantillas/) |

## P

| Término | Qué es | Lección |
|---|---|---|
| **Página** | Contenido fijo, sin fecha: «Contacto», «Horario» | [5](../lecciones/05-entradas-paginas-y-taxonomias/) |
| **Parte de plantilla** | Trozo que se repite en varias plantillas, como la cabecera o el pie | [10](../lecciones/10-editor-del-sitio/), [24](../lecciones/24-plantillas-y-partes-de-plantilla/) |
| **Patrón** | Grupo de bloques ya diseñado, listo para insertar | [6](../lecciones/06-editor-de-bloques/), [25](../lecciones/25-patrones-y-variaciones-de-estilo/) |
| **Plantilla** | El molde de un tipo de página: la portada, una entrada, el error 404 | [10](../lecciones/10-editor-del-sitio/), [24](../lecciones/24-plantillas-y-partes-de-plantilla/) |
| **Playground** | WordPress completo que funciona dentro del navegador | [2](../lecciones/02-entornos-de-trabajo/) |
| **Plugin** | Añade funciones a WordPress. Se puede quitar sin perder el diseño | [12](../lecciones/12-plugins-esenciales/), [28](../lecciones/28-anatomia-de-un-plugin/) |
| **Plugin Check** | El plugin oficial que revisa otros plugins | [32](../lecciones/32-seguridad-en-plugins/), [36](../lecciones/36-proyecto-plugin-publicable/) |
| **POT, PO y MO** | La lista de textos, su traducción a un idioma y la versión que lee WordPress | [35](../lecciones/35-internacionalizacion/) |
| **Preajuste** | Color, tamaño o espacio que el tema ofrece en el editor | [23](../lecciones/23-tema-de-bloques-desde-cero/) |
| **Prefijo** | El principio de todos tus nombres, `agenda_barrio_`, para no chocar con otros | [28](../lecciones/28-anatomia-de-un-plugin/) |
| **Prioridad** | El número que decide el orden dentro de un hook. Por defecto, 10 | [19](../lecciones/19-hooks-acciones-y-filtros/) |
| **Producción** | La web de verdad, la que ven las visitas | [16](../lecciones/16-local-a-produccion/) |

## Q

| Término | Qué es | Lección |
|---|---|---|
| **Query Monitor** | Plugin que enseña qué hace WordPress en cada página: consultas, hooks, plantilla | [18](../lecciones/18-arquitectura-y-plantillas/) |

## R

| Término | Qué es | Lección |
|---|---|---|
| **Repositorio** | La carpeta de un proyecto con toda su historia de Git | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **Rol** | Lo que puede hacer una persona: Administrador, Editor, Autor, Colaborador o Suscriptor | [4](../lecciones/04-ajustes-usuarios-y-roles/) |
| **Ruta** | En la API REST, la dirección: `/agenda-barrio/v1/actividades` | [33](../lecciones/33-api-rest-y-endpoints/) |

## S

| Término | Qué es | Lección |
|---|---|---|
| **Sello** | El código que demuestra que una petición sale de tu página. En inglés, *nonce* | [32](../lecciones/32-seguridad-en-plugins/) |
| **SEO** | Lo que ayuda a que los buscadores encuentren y entiendan la web | [15](../lecciones/15-rendimiento-y-seo/) |
| **Settings API** | Las funciones de WordPress para crear pantallas de ajustes | [31](../lecciones/31-pagina-de-ajustes/) |
| **Shortcode** | Texto entre corchetes, `[agenda_barrio]`, que se cambia por lo que devuelve tu función | [29](../lecciones/29-shortcodes-y-hooks/) |
| **Sitemap** | La lista de páginas que se entrega a los buscadores | [15](../lecciones/15-rendimiento-y-seo/) |
| **Slug** | La versión de un nombre para direcciones y carpetas: minúsculas, sin tildes y con guiones | [5](../lecciones/05-entradas-paginas-y-taxonomias/), [28](../lecciones/28-anatomia-de-un-plugin/) |

## T

| Término | Qué es | Lección |
|---|---|---|
| **Tabla** | Cada parte de la base de datos: `wp_posts`, `wp_options` | [18](../lecciones/18-arquitectura-y-plantillas/) |
| **Taxonomía** | Forma de clasificar contenido. Las categorías y las etiquetas son dos | [30](../lecciones/30-tipos-de-contenido-y-taxonomias/) |
| **Tema** | El diseño de la web | [9](../lecciones/09-temas-bloques-y-clasicos/) |
| **Tema clásico** | Tema hecho con PHP. Usa Personalizar, Menús y Widgets | [9](../lecciones/09-temas-bloques-y-clasicos/) |
| **Tema de bloques** | Tema hecho con bloques. Se edita entero en el editor del sitio | [9](../lecciones/09-temas-bloques-y-clasicos/), [23](../lecciones/23-tema-de-bloques-desde-cero/) |
| **Tema hijo** | Tema que hereda de otro y solo guarda lo que cambia | [22](../lecciones/22-tema-hijo/) |
| **Texto alternativo** | La descripción de una imagen, para quien no la ve | [7](../lecciones/07-biblioteca-de-medios/) |
| **The Loop** | El bucle que recorre las entradas de una consulta y las muestra una a una | [20](../lecciones/20-the-loop-y-wp-query/) |
| **theme.json** | El archivo con los ajustes y los estilos de un tema de bloques | [23](../lecciones/23-tema-de-bloques-desde-cero/) |
| **Tipo de contenido** | Clase de contenido: entrada, página o una tuya, como «actividad» | [30](../lecciones/30-tipos-de-contenido-y-taxonomias/) |
| **Transient** | Dato con fecha de caducidad | [28](../lecciones/28-anatomia-de-un-plugin/) |

## V

| Término | Qué es | Lección |
|---|---|---|
| **Variación de estilo** | Otra combinación de colores y letras para el mismo tema | [10](../lecciones/10-editor-del-sitio/), [25](../lecciones/25-patrones-y-variaciones-de-estilo/) |
| **Versión semántica** | Tres números, `1.2.3`: algo se rompe, algo nuevo, algo arreglado | [36](../lecciones/36-proyecto-plugin-publicable/) |
| **Vista de lista** | El esquema con todos los bloques de una página | [6](../lecciones/06-editor-de-bloques/) |

## W

| Término | Qué es | Lección |
|---|---|---|
| **WP-CLI** | WordPress desde la terminal, con órdenes que empiezan por `wp` | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **wp-config.php** | El archivo con los datos de conexión y los ajustes de base del sitio | [18](../lecciones/18-arquitectura-y-plantillas/) |
| **wp-content** | La carpeta con lo tuyo: temas, plugins y archivos subidos | [18](../lecciones/18-arquitectura-y-plantillas/) |
| **wp-env** | Un WordPress en tu ordenador para probar un plugin o un tema | [21](../lecciones/21-herramientas-de-desarrollo/) |
| **WP_Query** | La clase con la que pides entradas a la base de datos | [20](../lecciones/20-the-loop-y-wp-query/) |

---

¿Falta un término? En inglés está el [glosario oficial de WordPress](https://wordpress.org/documentation/article/glossary/).

[Volver a los anexos](README.md)
