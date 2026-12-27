# Anexo B. Chuleta de WP-CLI

Las órdenes del curso y unas pocas más, agrupadas por lo que quieres hacer. La explicación está en la [lección 21](../lecciones/21-herramientas-de-desarrollo/). Hay una [versión en una hoja A4](B-wp-cli.pdf) para imprimir.

**Versión:** WP-CLI 3.0.1, con WordPress 7.2 (27 de diciembre de 2026).

> **Antes de cambiar nada en un sitio real:** haz una copia con `wp db export` y guárdala fuera de la web, porque contiene todos los datos. WP-CLI casi nunca pregunta si estás seguro.

## Cómo se lee una orden

```bash
wp post create --post_title='Hola' --post_status=publish --user=admin
#  ↑    ↑       ↑ opciones
#  tema acción
```

| Opción | Para qué |
|---|---|
| `--fields=ID,post_title` | Elegir columnas |
| `--format=json` | Cambiar el formato: `table`, `csv`, `json`, `yaml`, `count` |
| `--porcelain` | Recibir solo el número de lo que has creado |
| `--dry-run` | Simular sin cambiar nada. No todas las órdenes la tienen |
| `--user=admin` | Actuar como esa persona. Sin ella, lo creado queda sin autor |
| `--context=cli` | Evitar el error de `wp plugin` y `wp theme` en Playground |

## Mirar

| Orden | Qué enseña |
|---|---|
| `wp help post create` | La ayuda de cualquier orden |
| `wp cli version` | La versión de WP-CLI |
| `wp core version` | La versión de WordPress |
| `wp core check-update` | Si hay una versión nueva de WordPress |
| `wp core verify-checksums` | Si alguien ha cambiado archivos del núcleo |
| `wp site-health status` | El resumen de Salud del sitio |
| `wp plugin list` · `wp theme list` | Qué hay instalado, su versión y si se puede actualizar |
| `wp post-type list` | Los tipos de contenido registrados |

En Playground, `verify-checksums` avisa siempre: allí los archivos del núcleo no son idénticos a los originales. Úsalo en un hosting.

## Plugins y temas

| Orden | Qué hace |
|---|---|
| `wp plugin install query-monitor --activate` | Instala y activa |
| `wp plugin activate query-monitor` | Activa |
| `wp plugin deactivate query-monitor` | Desactiva |
| `wp plugin uninstall query-monitor` | Borra el plugin y, si está previsto, **sus datos**. Hay que desactivarlo antes |
| `wp plugin delete query-monitor` | Borra solo los archivos |
| `wp plugin update --all --dry-run` | Enseña qué se actualizaría |
| `wp plugin update --all` | Actualiza todos |
| `wp theme activate twentytwentyfive` | Cambia de tema |
| `wp core update` | Actualiza WordPress |

En Playground, `wp plugin delete` y `wp plugin uninstall` fallan con *unreachable*. Borra el plugin desde la pantalla **Plugins**.

## Contenido

| Orden | Qué hace |
|---|---|
| `wp post list --post_type=page --fields=ID,post_title` | Lista las páginas |
| `wp post create --post_title='Hola' --post_status=publish --user=admin` | Crea una entrada |
| `wp post delete 12` | La manda a la papelera. Con `--force`, la borra del todo |
| `wp post meta list 12` | Enseña sus metadatos |
| `wp term list category` | Lista las categorías |
| `wp post term add 12 category noticias` | Le pone una categoría |
| `wp media regenerate --only-missing --yes` | Crea los tamaños de imagen que falten |

## Personas

| Orden | Qué hace |
|---|---|
| `wp user list --fields=ID,user_login,roles` | Lista las cuentas y sus roles |
| `wp user create marisa marisa@example.com --role=author` | Crea una cuenta. Enseña la contraseña una sola vez |
| `wp user set-role marisa editor` | Cambia el rol |
| `wp user delete marisa --reassign=1` | Borra la cuenta y pasa su contenido a la persona 1 |

## Ajustes y mantenimiento

| Orden | Qué hace |
|---|---|
| `wp option get blogname` | Lee un ajuste |
| `wp option update blogdescription 'Libros y café'` | Lo cambia |
| `wp option list --search='agenda_*'` | Busca ajustes por su nombre |
| `wp rewrite flush` | Rehace los enlaces permanentes: arregla muchos 404 |
| `wp cache flush` | Vacía la caché de objetos |
| `wp transient delete --expired` | Borra los *transients* caducados |
| `wp cron event list` | Las tareas programadas |
| `wp maintenance-mode activate` | Cierra la web por obras. Se abre con `deactivate` |

## Base de datos y mudanzas

| Orden | Qué hace |
|---|---|
| `wp db export copia.sql` | Hace la copia |
| `wp db import copia.sql` | La recupera. **Sustituye** lo que haya |
| `wp search-replace 'http://biblioteca.local' 'https://mibiblioteca.es' --skip-columns=guid --dry-run` | Cuenta lo que cambiaría |

Para cambiarlo de verdad, repite la última orden sin `--dry-run`. En Playground, `wp db export` no funciona: allí se usa **Export**.

## Crear y traducir

| Orden | Qué hace |
|---|---|
| `wp scaffold plugin mi-plugin --skip-tests` | El esqueleto de un plugin |
| `wp scaffold child-theme mi-hijo --parent_theme=twentytwentyfive` | El esqueleto de un tema hijo |
| `wp i18n make-pot . languages/mi-plugin.pot --exclude=src` | Reúne los textos |
| `wp i18n update-po languages/mi-plugin.pot` | Lleva los textos nuevos a las traducciones |
| `wp i18n make-mo languages` · `wp i18n make-php languages` | Prepara las traducciones para PHP |
| `wp i18n make-json languages` | Las prepara para JavaScript |
| `wp plugin check mi-plugin` | Pasa Plugin Check, si está instalado |

Las órdenes `wp i18n` se ejecutan dentro de la carpeta del plugin.

## Qué cambia en WP-CLI 3

Si encuentras un tutorial o un script anterior a diciembre de 2026:

- `wp plugin update` y `wp theme update` **se saltan** las carpetas que llevan Git. Así no pisan tu trabajo.
- `wp plugin status` y `wp theme status` están en retirada: usa `list` o `get`.
- `wp cli update` no pasa a otra versión mayor si no añades `--major`.
- `wp search-replace` se salta los datos que contienen objetos de PHP, y avisa. Lee los avisos.
- Necesita PHP 7.2.24 o superior.

---

Fuentes: [Todas las órdenes](https://developer.wordpress.org/cli/commands/) · [Novedades de WP-CLI 3.0.0](https://make.wordpress.org/cli/2026/12/01/wp-cli-v3-0-0-release-notes/)

[Volver a los anexos](README.md)
