=== Agenda del barrio ===
Contributors: bibliotecadelbarrio
Tags: events, calendar, dashboard
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Las próximas actividades de tu asociación, biblioteca o centro, en el escritorio y en tu web.

== Description ==

Una agenda sencilla para asociaciones, bibliotecas y centros. Escribes cada actividad una vez y sale en todas partes, por orden de fecha. Las que ya han pasado desaparecen solas.

* Un menú «Agenda» para crear actividades, con su día y su lugar. Cada una tiene su página.
* Un bloque y un shortcode para mostrar las próximas en cualquier página.
* Una caja en el escritorio con lo que viene.
* Un enlace para duplicar las actividades que se repiten.
* Una pantalla de ajustes: cuántas se ven, si sale el lugar y qué se lee cuando no hay ninguna.
* API REST y hooks para otras webs y otros plugins.

El plugin no recoge datos personales, no usa cookies y no se conecta a ningún servicio externo.

Es el proyecto de las lecciones 28 a 36 del [tutorial de WordPress](https://github.com/AntoniaPuertas/wordpress).

= Bloque =

En el editor, busca «Agenda del barrio». En el panel lateral se eligen el título, la cantidad de actividades y el lugar.

= Shortcode =

`[agenda_barrio]` muestra las próximas actividades. Atributos, todos opcionales:

* `cantidad`: cuántas actividades. Por defecto, las de Agenda › Ajustes.
* `lugar`: solo las de ese lugar, escrito igual que en Agenda › Lugares.
* `titulo`: un título encima de la lista.

Ejemplo: `[agenda_barrio cantidad="2" lugar="Sala de estudio" titulo="Club de lectura"]`

= API REST =

* `GET /wp-json/agenda-barrio/v1/actividades`: las próximas actividades. Es pública. Parámetros opcionales: `cantidad` (de 1 a 20) y `lugar`.
* `POST /wp-json/agenda-barrio/v1/actividades/ID`: cambia el día de una actividad. Parámetro: `fecha`, como AAAA-MM-DD, o vacía para quitarla. Hay que tener permiso para editar esa actividad.

= Hooks =

* Filtro `agenda_barrio_actividades`: la lista de actividades, antes de ordenarla y recortarla. Cada una lleva `fecha`, `titulo`, `lugar` y, si tiene página, `enlace`.
* Acción `agenda_barrio_antes_de_la_lista`: encima de la lista del bloque y del shortcode. Recibe las actividades.
* Acción `agenda_barrio_despues_de_la_lista`: debajo de la lista del bloque y del shortcode. Recibe las actividades.

= Código fuente =

El código legible del bloque está en la carpeta `src`. WordPress usa la carpeta `build`, que se crea con `npm install` y `npm run build`.

= Traducciones =

El plugin está escrito en español y trae la traducción al inglés de Estados Unidos (en_US). Para añadir otro idioma, parte de `languages/agenda-barrio.pot`.

== Installation ==

1. En Plugins › Añadir plugin › Subir plugin, elige el archivo ZIP e instálalo.
2. Actívalo.
3. En Agenda › Añadir actividad, crea la primera. Ponle día en el panel lateral.
4. En la página donde quieras la agenda, añade el bloque «Agenda del barrio».

== Frequently Asked Questions ==

= He creado una actividad y no sale en la lista =

Comprueba que está publicada, que tiene día y que ese día no ha pasado.

= La página de una actividad da un error 404 =

Entra en Ajustes › Enlaces permanentes y pulsa «Guardar cambios».

= ¿Qué pasa con las actividades si borro el plugin? =

Se borran los ajustes, pero las actividades se quedan en la base de datos, aunque dejan de verse. Si vuelves a instalarlo, reaparecen.

== Changelog ==

= 1.0.0 =
* Primera versión estable.
* Nuevo: el archivo LICENSE y las instrucciones de instalación.
* Corregido: la pantalla de ajustes no decía que también se aplican al bloque.

= 0.8.0 =
* Nuevo: el plugin se puede traducir. Incluye la traducción al inglés.
* Nuevo: la caja del escritorio dice cuántas actividades hay previstas.
* Cambio: las fechas se escriben con el orden de cada idioma.

= 0.7.0 =
* Nuevo: el bloque «Agenda del barrio», con título, cantidad y lugar.
* Cambio: hace falta WordPress 6.9 o posterior.

= 0.6.0 =
* Nuevo: la agenda en la API REST, para leerla desde otras webs y aplicaciones.
* Nuevo: el día se cambia desde la lista de actividades.

= 0.5.0 =
* Nuevo: el enlace «Duplicar» en la lista de actividades. La copia es un borrador sin día.

= 0.4.0 =
* Nuevo: la pantalla Agenda › Ajustes, con la cantidad de actividades, el lugar y el texto de la agenda vacía.
* Nuevo: el enlace «Ajustes» en la pantalla Plugins.

= 0.3.0 =
* Nuevo: las actividades se crean en el menú «Agenda», con su día y su lugar.
* Nuevo: cada actividad tiene su página, enlazada desde la lista.
* Cambio: las actividades pasadas dejan de mostrarse.

= 0.2.0 =
* Nuevo: el shortcode `[agenda_barrio]`, con los atributos `cantidad`, `lugar` y `titulo`.
* Nuevo: un filtro y dos acciones para que otros plugins amplíen la agenda.

= 0.1.0 =
* Primera versión: la caja «Agenda del barrio» en el escritorio.

== Upgrade Notice ==

= 1.0.0 =
Primera versión estable. No cambia nada en tus actividades ni en tus ajustes.
