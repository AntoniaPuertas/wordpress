# Lección 1: Qué es WordPress

*Tutorial de WordPress · Bloque 1: Fundamentos · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [índice del curso](../../README.md)

## Objetivos

Al terminar esta lección sabrás qué es WordPress, por qué se usa tanto y qué versión te conviene.

- Explicar qué es un gestor de contenidos (CMS).
- Distinguir la parte pública de un sitio (frontend) del panel de administración (backend).
- Diferenciar WordPress.org de WordPress.com y elegir la opción adecuada.
- Reconocer las piezas de WordPress: núcleo, temas, plugins y bloques.

**Duración:** 45 minutos. **Necesitas:** un navegador y conexión a internet.

## 1. Qué es un CMS y qué es WordPress

Un **CMS** (sistema de gestión de contenidos) es un programa que permite crear y actualizar una web sin escribir código. Separa el contenido (textos, imágenes) del diseño, así que puedes cambiar uno sin tocar el otro.

**WordPress** es el CMS más usado del mundo. Según W3Techs, a 4 de diciembre de 2026 lo usa el **38,2 % de todas las webs** y el **57,2 % de las webs que usan un CMS conocido**. Su cuota ha bajado algo desde 2025, pero sigue muy por delante del resto.

| Dato | Valor |
| --- | --- |
| Nacimiento | 2003, creado por Mike Little y Matt Mullenweg a partir de otro programa, b2/cafelog |
| Licencia | Software libre: GPL versión 2 o posterior |
| Quién lo desarrolla | Una comunidad mundial de voluntarios y empresas |
| Versión actual | 7.2 «Vince», publicada el 8 de diciembre de 2026 |
| Precio del programa | Gratis |

**Las cuatro libertades del software libre:** puedes usar WordPress para lo que quieras, estudiar cómo funciona y modificarlo, compartir copias y compartir tus versiones modificadas.

**Qué se puede hacer con WordPress:** blogs, webs de empresa, tiendas online (con el plugin WooCommerce), portfolios, periódicos digitales, cursos online y webs de asociaciones, entre otros.

## 2. Las dos caras de un sitio: frontend y backend

Todo sitio hecho con WordPress tiene dos partes que verás a lo largo del curso.

- **Frontend (portada):** la web que ven los visitantes. Su aspecto depende del tema activo.
- **Backend (panel de administración):** la zona privada donde tú creas contenido y configuras el sitio. Se entra por la dirección del sitio seguida de `/wp-admin`.

![Portada y panel del mismo sitio](img/03-frontend-backend.png)

*Figura 1. El mismo sitio visto desde fuera (izquierda) y desde el panel (derecha).*

Lo que escribes en el panel aparece en la portada: la entrada *¡Hola, mundo!* del panel es la misma que se ve en el blog público.

## 3. WordPress.org frente a WordPress.com

Los dos usan el mismo programa, pero son cosas distintas: **WordPress.org** te da el programa para que lo instales donde quieras; **WordPress.com** es un servicio de pago de la empresa Automattic que te lo da ya instalado y alojado.

### WordPress.org: el programa libre

En [es.wordpress.org](https://es.wordpress.org/) encuentras los directorios de temas y plugins (1), el botón para descargar WordPress (2) y la descripción del proyecto como plataforma de código abierto (3).

![Portada de WordPress.org](img/01-wordpress-org.png)

*Figura 2. Portada de WordPress.org en español.*

### WordPress.com: el servicio alojado

En [wordpress.com/es](https://wordpress.com/es/) ves los planes y precios (1), el acceso para crear una cuenta (2) y su propuesta: alojamiento gestionado y asistencia (3).

![Portada de WordPress.com](img/02-wordpress-com.png)

*Figura 3. Portada de WordPress.com en español.*

|  | WordPress.org | WordPress.com |
| --- | --- | --- |
| Qué es | El programa, para descargar e instalar | Un servicio con WordPress ya instalado |
| Coste | Gratis; pagas el hosting y el dominio aparte | Plan gratuito y planes de pago (Personal desde 4 US$/mes en pago anual) |
| Plugins y temas propios | Todos | Desde el plan Personal |
| Dominio propio | El que contrates | Desde el plan Personal (gratis el primer año en pago anual) |
| Mantenimiento | Lo haces tú o tu hosting | Lo hace WordPress.com |
| Control | Total | Limitado según el plan |

**En este curso usamos WordPress.org**, porque permite instalar temas y plugins propios, que es el objetivo final del tutorial. Los precios de WordPress.com son los publicados en diciembre de 2026 y pueden cambiar.

## 4. Las piezas de WordPress

Un sitio WordPress se construye combinando cuatro piezas. Las verás todas en el curso.

| Pieza | Qué hace | Ejemplo | Se ve en |
| --- | --- | --- | --- |
| Núcleo | El programa base: usuarios, contenido, panel | WordPress 7.2 | Lecciones 3 y 4 |
| Tema | Decide el aspecto del sitio | Ipsum, Twenty Twenty-Five | Bloques 3 y 6 |
| Plugin | Añade funciones nuevas | WooCommerce, para vender | Bloques 4 y 7 |
| Bloque | Cada elemento de contenido: párrafo, imagen, botón | Párrafo, Imagen | Bloque 2 |

### El editor de bloques

En WordPress cada párrafo, imagen o vídeo es un **bloque**. Así se ve una entrada abierta en el editor:

1. **Contenido:** el título y los bloques de la entrada.
2. **Añadir bloque (+):** inserta párrafos, imágenes, botones y más.
3. **Panel de ajustes:** estado, fecha, autor, categorías y etiquetas.
4. **Guardar:** guarda o publica los cambios.

![Editor de bloques](img/04-editor.png)

*Figura 4. El editor de bloques con la entrada de ejemplo.*

## 5. Práctica guiada

Haz estos pasos con tu navegador. Tardarás unos 15 minutos.

- [ ] Abre [es.wordpress.org](https://es.wordpress.org/) y localiza los menús *Temas* y *Plugins*.
- [ ] Entra en *Plugins* y busca «WooCommerce»: anota cuántas instalaciones activas tiene.
- [ ] Abre [wordpress.com/es](https://wordpress.com/es/) y entra en *Precios*: anota qué plan permite instalar plugins.
- [ ] Abre tu sitio de pruebas en [playground.wordpress.net/?language=es\_ES](https://playground.wordpress.net/?language=es_ES).
- [ ] Pasa del panel a la portada con *Mi sitio › Visitar el sitio*, y vuelve.
- [ ] Abre la entrada *¡Hola, mundo!* desde *Entradas* y localiza las cuatro zonas del editor.

## 6. Ejercicio

Tres personas te piden consejo. Para cada una, elige WordPress.org o WordPress.com y justifica tu respuesta en dos líneas:

1. Una panadería que quiere una web sencilla con horario y contacto, sin ocuparse de nada técnico.
2. Una agencia que creará temas y plugins a medida para sus clientes.
3. Un estudiante que quiere un blog personal gratis para practicar.

## Resumen

- Un CMS permite crear y mantener una web sin programar.
- WordPress es el CMS más usado: el 38,2 % de todas las webs en diciembre de 2026.
- Es software libre (GPL) desde 2003 y lo desarrolla una comunidad mundial.
- El frontend es lo que ve el visitante; el backend, el panel donde lo gestionas.
- WordPress.org es el programa libre; WordPress.com, un servicio que lo aloja por ti.
- Un sitio se construye con núcleo, tema, plugins y bloques.

## Autoevaluación

1. ¿Qué significa CMS y para qué sirve?
2. ¿Qué diferencia hay entre frontend y backend?
3. ¿Qué opción necesitas para instalar el plugin que quieras sin pagar un plan: WordPress.org o WordPress.com gratuito?
4. ¿Qué pieza de WordPress cambia el aspecto del sitio?
5. ¿Qué te permite hacer la licencia GPL?

<details>
<summary>Soluciones</summary>

1. Sistema de gestión de contenidos: crear y actualizar una web sin escribir código.
2. El frontend es la web pública; el backend, el panel privado de administración.
3. WordPress.org, instalado en tu propio hosting.
4. El tema.
5. Usar, estudiar, modificar y compartir WordPress, también tus versiones modificadas.

</details>

## Fuentes

- [W3Techs: uso de WordPress](https://w3techs.com/technologies/details/cm-wordpress), consultado el 4 de diciembre de 2026.
- [WordPress.org: Acerca de](https://wordpress.org/about/).
- [WordPress.com: precios](https://wordpress.com/pricing/), consultado el 4 de diciembre de 2026.
