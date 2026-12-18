=== Agenda del barrio ===
Contributors: bibliotecadelbarrio
Tags: events, calendar, dashboard
Requires at least: 6.7
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Las próximas actividades de tu asociación, biblioteca o centro, en el escritorio y en tu web.

== Description ==

Añade al escritorio una caja con las próximas actividades y un shortcode para mostrarlas en cualquier página. Es el plugin que se construye en las lecciones 28 a 36 del tutorial de WordPress.

== Shortcode ==

`[agenda_barrio]` muestra las próximas actividades. Atributos, todos opcionales:

* `cantidad`: cuántas actividades. Por defecto, las de los ajustes.
* `lugar`: solo las de ese lugar, escrito igual que en la lista.
* `titulo`: un título encima de la lista.

Ejemplo: `[agenda_barrio cantidad="2" lugar="Sala de estudio" titulo="Club de lectura"]`

== Hooks ==

* Filtro `agenda_barrio_actividades`: la lista de actividades, antes de ordenarla y recortarla.
* Acción `agenda_barrio_antes_de_la_lista`: encima de la lista del shortcode. Recibe las actividades.
* Acción `agenda_barrio_despues_de_la_lista`: debajo de la lista del shortcode. Recibe las actividades.

== Changelog ==

= 0.2.0 =
* Nuevo: el shortcode `[agenda_barrio]`, con los atributos `cantidad`, `lugar` y `titulo`.
* Nuevo: un filtro y dos acciones para que otros plugins amplíen la agenda.

= 0.1.0 =
* Primera versión: la caja «Agenda del barrio» en el escritorio.
