=== Agenda del barrio ===
Contributors: bibliotecadelbarrio
Tags: events, calendar, block, shortcode, community
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A simple list of upcoming activities for associations, libraries and community centers.

== Description ==

Write each activity once and it shows up everywhere, sorted by date. Past activities disappear on their own.

* An "Agenda" menu to create activities, each with its day, its place and its own page.
* A block and a shortcode to show the upcoming activities on any page.
* A dashboard box with what comes next.
* A link to duplicate activities that happen again.
* REST API and hooks for other sites and plugins.

This plugin does not collect personal data, does not use cookies and does not connect to any external service.

= Source code =

The readable source of the block is in the `src` folder. WordPress uses the `build` folder, created with `npm install` and `npm run build`.

== Installation ==

1. Install the plugin from Plugins > Add Plugin and activate it.
2. Go to Agenda > Add activity, create the first one and set its day in the sidebar.
3. Add the "Agenda del barrio" block to the page where you want the list.

== Frequently Asked Questions ==

= What happens to my activities if I delete the plugin? =

The settings are deleted. The activities stay in the database and come back if you install the plugin again.

== Changelog ==

= 1.0.0 =
* First stable release.
