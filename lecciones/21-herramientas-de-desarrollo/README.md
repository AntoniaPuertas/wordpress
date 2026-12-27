# Lección 21: Herramientas: WP-CLI, wp-env, Node/npm y Git

*Tutorial de WordPress · Bloque 5: Fundamentos para desarrollar · Versión de referencia: WordPress 7.2 «Vince» (capturas tomadas el 11 de diciembre de 2026 en Playground con PHP 8.4)*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-21.json) · [solución](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-21-solucion.json) · [proyecto para tu ordenador](../../playground/codigo/leccion-21/biblioteca-practicas/) · [índice del curso](../../README.md)

## Objetivos

Hasta ahora has trabajado con clics: el escritorio de WordPress y los paneles de Playground. Para crear temas y plugins (bloques 6 y 7) vas a usar las mismas herramientas que los equipos profesionales. Al acabar sabrás:

- Qué es la **terminal** y cómo se lee una orden.
- Manejar un WordPress con **WP-CLI**: plugins, entradas, usuarios, ajustes, buscar y reemplazar, y crear el esqueleto de un plugin.
- Para qué sirven **Node.js** y **npm**, qué son `package.json`, `node_modules` y `package-lock.json`.
- Levantar un WordPress local para tu plugin con **wp-env**.
- Guardar el historial de tu código con **Git** y subirlo a **GitHub**.

Duración: 150 minutos (parte A en Playground, parte B en tu ordenador). Necesitas: el enlace de Playground de la práctica (la Biblioteca al terminar la lección 20). Para la parte B, un ordenador donde puedas instalar programas.

## 1. Cuatro herramientas y una terminal

![Las cuatro herramientas](img/01-cuatro-herramientas.png)

La **terminal** (también *consola* o *línea de órdenes*) es una ventana donde escribes una orden y pulsas Intro. En Windows es **Terminal** o **PowerShell**; en macOS, **Terminal**; en Linux, la que traiga tu escritorio. Tres órdenes básicas te bastan para moverte:

| Orden | Qué hace |
|---|---|
| `pwd` | Dice en qué carpeta estás |
| `ls` (en PowerShell también vale) | Lista los archivos de la carpeta. `ls -A` muestra también los ocultos, como `.gitignore` |
| `cd carpeta` / `cd ..` | Entra en una carpeta / sube a la carpeta de arriba |

Una orden tiene siempre la misma forma: **programa**, **qué hacer** y **opciones**:

```bash
wp   post list   --post_type=page --fields=ID,post_title
#│   │           └ opciones: empiezan por --
#│   └ comando y subcomando
#└ programa
```

> **Truco:** las flechas ↑ y ↓ recuperan las órdenes anteriores y la tecla Tab completa nombres de archivos. Si una orden no termina, **Ctrl + C** la detiene.

## 2. WP-CLI: WordPress desde la terminal

**WP-CLI** es la interfaz de línea de órdenes de WordPress. Hace lo mismo que el escritorio (y más), pero escribiendo. Ventajas: es rápido, se puede repetir y se puede automatizar (un script, un blueprint, una tarea programada). La versión vigente es **WP-CLI 3.0.1**, la primera gran versión desde 2018 (publicada el 1 de diciembre de 2026). Necesita PHP 7.2.24 o superior y trae comandos nuevos como `wp block` y `wp site-health`.

**Dónde lo tienes:**

- **Playground**: en **Developer Tools › Terminal › WP-CLI**. Es lo que usarás en la parte A.
- **wp-env**: con `wp-env run cli wp …` (apartado 4).
- **LocalWP**: botón **Open site shell** de cada sitio.
- **Hosting**: muchos lo traen instalado; entras por SSH y escribes `wp`.
- **Tu ordenador** (macOS o Linux): `brew install wp-cli`, o descarga el archivo `wp-cli.phar` desde [wp-cli.org](https://wp-cli.org/#installing) y sigue sus tres pasos. En Windows es más cómodo usarlo dentro de wp-env.

![La terminal de Playground con WP-CLI](img/02-terminal-wp-cli.png)

1. **Developer Tools**, en la barra de Playground.
2. **Terminal**.
3. Pestaña **WP-CLI** (la otra, PHP, ejecuta código PHP suelto).
4. Escribe la orden y pulsa **Intro** (o **Run**).
5. El resultado. `wp cli version` dice qué WP-CLI tienes: aquí, 3.0.1.

### Los comandos que más usarás

| Para… | Orden |
|---|---|
| Ver la ayuda | `wp help` · `wp help post create` |
| Versión de WordPress | `wp core version` · `wp core update` |
| Plugins | `wp plugin list` · `wp plugin install hello-dolly --activate` · `wp plugin deactivate …` · `wp plugin delete …` |
| Temas | `wp theme list` · `wp theme activate twentytwentyfive` |
| Entradas y páginas | `wp post list --post_type=page` · `wp post create --post_title='…' --post_status=publish` · `wp post delete 12` |
| Usuarios | `wp user list` · `wp user create marisa marisa@example.com --role=author` |
| Ajustes (tabla `wp_options`) | `wp option get blogname` · `wp option update blogdescription '…'` |
| Buscar y reemplazar en la base de datos | `wp search-replace 'antiguo' 'nuevo' --dry-run` |
| Base de datos | `wp db export copia.sql` · `wp db import copia.sql` |
| Enlaces permanentes y caché | `wp rewrite flush` · `wp cache flush` |
| Crear esqueletos | `wp scaffold plugin mi-plugin` · `wp scaffold child-theme mi-hijo --parent_theme=twentytwentyfive` |

Opciones útiles en casi todos los comandos:

- `--fields=ID,post_title` elige columnas; `--format=json` (o `csv`, `count`, `yaml`) cambia el formato.
- `--porcelain` devuelve solo el dato importante (por ejemplo, el ID de lo que acabas de crear).
- `--dry-run` simula sin cambiar nada.
- `--user=admin` ejecuta la orden como ese usuario. Sin ella, WP-CLI no es nadie: una entrada creada así queda **sin autor**.

![wp plugin list](img/03-plugin-list.png)

1. `wp plugin list`.
2. Las columnas: nombre (el *slug*, la carpeta del plugin), estado, si hay actualización, versión y actualizaciones automáticas.
3. Tu plugin de prácticas, en la versión 1.3.0 de la lección 20.

> **Cuidado:** WP-CLI no pregunta «¿estás seguro?» casi nunca. En un sitio real, haz una copia antes (`wp db export`) y usa `--dry-run` cuando exista.

### wp-cli.yml: la configuración de WP-CLI

WP-CLI busca un archivo **`wp-cli.yml`** en la carpeta donde lo ejecutas (y en las de encima). Ahí puedes fijar opciones para no repetirlas: la ruta de WordPress (`path: web/wp`), la dirección (`url: https://…`) o, como en Playground, el **contexto**.

En WP-CLI 3.0 la opción `--context` vale `auto` por defecto: los comandos `wp plugin` y `wp theme` cargan WordPress como si fueran el escritorio. En el Playground del navegador eso falla:

![El error sin wp-cli.yml](img/07-error-contexto.png)

1. `wp plugin list --context=auto` (lo que pasaría sin configuración).
2. *Failed opening required … Context/Admin.php*: no puede cargar el modo escritorio.

Por eso el sitio de práctica trae este `wp-cli.yml`:

![wp-cli.yml en Developer Tools › Files](img/08-wp-cli-yml.png)

1. El archivo, en la raíz de WordPress (`/wordpress`).
2. `context: cli`. Las líneas que empiezan por `#` son comentarios.

Si abres otro Playground sin este archivo, añade `--context=cli` a las órdenes de plugins y temas. En tu ordenador o en un hosting no suele hacer falta.

## 3. Node.js y npm

**Node.js** ejecuta JavaScript fuera del navegador: en tu ordenador, como un programa más. **npm** viene con Node e instala **paquetes** (código de otras personas) desde [npmjs.com](https://www.npmjs.com/). WordPress publica allí sus herramientas: `@wordpress/env` (wp-env), `@wordpress/scripts` y `@wordpress/create-block` (lección 34).

Instala la versión **LTS** (*Long Term Support*, con soporte largo). El 11 de diciembre de 2026 es **Node.js 26.15.0 «Lithium»**, con **npm 11.21.3**. Desde 2027 Node pasa a una versión mayor al año, y todas serán LTS.

![La página de descarga de Node.js](img/10-nodejs-descarga.png)

1. La versión: **v26.15.0 LTS**.
2. Con **nvm** (un gestor de versiones de Node, recomendado en macOS y Linux): `nvm install 26`. En Windows, elige el instalador (.msi) en esa misma página.
3. Comprueba la instalación con `node -v` y `npm -v`.

### package.json, node_modules y package-lock.json

Un proyecto que usa npm tiene un **`package.json`**: su nombre, sus *scripts* (atajos para órdenes largas) y sus dependencias. El del plugin de prácticas:

```json
{
	"name": "biblioteca-practicas",
	"version": "1.4.0",
	"private": true,
	"scripts": {
		"start": "wp-env start",
		"start:sin-docker": "wp-env start --runtime=playground",
		"stop": "wp-env stop",
		"wp": "wp-env run cli wp"
	},
	"devDependencies": {
		"@wordpress/env": "^12.3.0"
	}
}
```

- **`devDependencies`**: paquetes que necesitas **para desarrollar**, no para que el plugin funcione. `^12.3.0` significa «la 12.3.0 o una 12.x más nueva».
- **`npm install`** lee `package.json` y descarga todo en la carpeta **`node_modules/`**. También crea **`package-lock.json`**, con las versiones exactas que se instalaron: así todo el equipo instala lo mismo.
- **`npm run start`** ejecuta el script `start`. Para pasarle opciones, ponlas detrás de `--`: `npm run wp -- plugin list`.
- **`npx paquete`** ejecuta un paquete sin instalarlo de forma global: `npx wp-env --version`.

![npm install en el proyecto](img/11-npm-install.png)

`node_modules` ocupa mucho (aquí, 381 paquetes y unos 600 MB, porque wp-env trae PHP para Playground) y se puede regenerar con `npm install`: **nunca se sube a Git**. `package.json` y `package-lock.json`, sí.

> **Avisos de npm:** `npm install` puede avisar de *vulnerabilities* en las herramientas de desarrollo. No se publican con tu plugin; revísalos con `npm audit`, pero **no** ejecutes `npm audit fix --force`, que puede romper el proyecto. Si ves `EBADENGINE`, tu Node es demasiado antiguo: instala la LTS.

## 4. wp-env: un WordPress local para tu plugin

**wp-env** (`@wordpress/env` **12.3**, del 2 de diciembre de 2026) crea un WordPress de desarrollo con una sola orden, a partir de un archivo **`.wp-env.json`**. Lo mantiene el equipo de WordPress y es el que usarás en los bloques 6 y 7.

![Cómo funciona wp-env](img/12-wp-env.png)

**Requisitos:** Node.js y Git, y **Docker**: [Docker Desktop](https://docs.docker.com/desktop/) (Windows, macOS, Linux), Colima (macOS), Rancher Desktop (Windows) o Docker Engine (Linux). Docker tiene que estar en marcha antes de `wp-env start`.

```json
{
	"$schema": "https://schemas.wp.org/trunk/wp-env.json",
	"core": null,
	"phpVersion": "8.4",
	"plugins": [ "." ],
	"config": {
		"WP_DEBUG_LOG": true
	}
}
```

- `"core": null`: la última versión estable de WordPress.
- `"plugins": [ "." ]`: la carpeta actual es un plugin; se **monta** (no se copia) y se activa. Lo que guardas en tu editor se ve al recargar.
- `"config"`: constantes de `wp-config.php`. `WP_DEBUG` ya viene activado.
- Otros campos: `"themes"`, `"port"` (8888 por defecto), `"mappings"`, `"multisite"`, `"phpmyadmin"`.

| Orden | Qué hace |
|---|---|
| `wp-env start` | Crea o arranca el sitio en **http://localhost:8888** (usuario **admin**, contraseña **password**) |
| `wp-env start --update` | Aplica los cambios de `.wp-env.json` y actualiza lo descargado, sin borrar contenido |
| `wp-env status` | Dirección, puertos y estado |
| `wp-env run cli wp plugin list` | Ejecuta WP-CLI dentro del contenedor `cli` |
| `wp-env stop` | Lo para (los datos se conservan) |
| `wp-env reset` | Vacía la base de datos |
| `wp-env destroy` | Lo borra todo, contenido incluido |

**Sin Docker:** wp-env tiene dos motores **experimentales**: `wp-env start --runtime=playground` (WordPress Playground en tu ordenador) y `--runtime=php` (usa el PHP instalado y SQLite). Ninguno admite `wp-env run`. Otra opción para pruebas rápidas es Playground CLI: `npx @wp-playground/cli@latest start` dentro de la carpeta del plugin o del tema (detecta qué es, lo monta y abre el navegador).

## 5. Git y GitHub

**Git** guarda el **historial** de tu código: cada cambio, quién lo hizo, cuándo y por qué. Si algo se rompe, vuelves atrás. **GitHub** guarda una copia en internet para compartirla, trabajar en equipo y publicar (como el repositorio de este curso). La versión estable es **Git 2.56.1**; en diciembre de 2026 sale la 2.98 y en primavera de 2027, **Git 3.0**.

Instálalo desde [git-scm.com](https://git-scm.com/downloads) (en Windows, *Git for Windows*; en macOS, `xcode-select --install` o `brew install git`). Después, una sola vez:

```bash
git config --global user.name "Tu Nombre"
git config --global user.email "tu@correo.es"
git config --global init.defaultBranch main
```

![Las zonas de Git](img/13-git-zonas.png)

| Orden | Qué hace |
|---|---|
| `git init` | Convierte la carpeta en un repositorio (crea `.git`) |
| `git status` | Qué ha cambiado y en qué zona está |
| `git add archivo` / `git add .` | Prepara cambios para el próximo commit |
| `git commit -m "Mensaje"` | Guarda la foto con un mensaje |
| `git diff` | Qué líneas has cambiado (aún sin preparar) |
| `git log --oneline` | El historial, una línea por commit |
| `git restore archivo` | Descarta los cambios no guardados de un archivo |
| `git switch -c rama` | Crea una rama y se cambia a ella |
| `git clone URL` | Descarga un repositorio de GitHub |
| `git push` / `git pull` | Sube / baja commits de GitHub |

**`.gitignore`** dice qué no debe entrar nunca en Git. El del proyecto de prácticas:

```gitignore
# Dependencias de npm: se reinstalan con «npm install».
node_modules/

# Ajustes locales de wp-env que no se comparten.
.wp-env.override.json
```

> **Buenos commits:** pequeños y con un mensaje que explique el *qué* («Aviso del escritorio: añade la hora del club de lectura»), no «cambios» ni «arreglos». Nunca subas contraseñas ni claves.

## 6. Práctica guiada, parte A: WP-CLI en Playground

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-21.json). Se abre en el escritorio de la Biblioteca. Pulsa **Developer Tools › Terminal** y elige la pestaña **WP-CLI** (imagen 02). Escribe cada orden y pulsa Intro.

> Si en la barra de Playground aparece «Autosave failed», no afecta a la práctica: solo indica que el navegador no ha podido guardar una copia del sitio.

**A. Mira qué hay.**

```bash
wp cli version
wp core version
wp plugin list
wp theme list
wp user list --fields=ID,user_login,roles
```

Compara `wp plugin list` (imagen 03) con **Plugins** del escritorio: es la misma información.

**B. Crea una noticia.**

```bash
wp post create --post_title='Mercadillo solidario de libros' --post_status=publish --post_category=noticias --user=admin --porcelain
```

Con `--porcelain` solo verás el **ID** de la entrada nueva (por ejemplo, `1710`). Comprueba que está la primera:

```bash
wp post list --category_name=noticias --fields=ID,post_title,post_date
```

![La noticia nueva en la lista](img/04-post-list.png)

1. La orden.
2. La entrada recién creada, con su ID.

Escribe `/noticias/` en la barra de direcciones de Playground y pulsa Intro: ahí está. ¿Qué pasa si la creas sin `--user=admin`? Pruébalo con otro título y mira la columna Autor en **Entradas**.

**C. Cambia un ajuste.**

```bash
wp option get blogdescription
wp option update blogdescription 'Libros, actividades y café cerca de casa'
```

Recarga la web: el lema nuevo aparece en el pie de página.

**D. Una usuaria nueva.**

```bash
wp user create marisa marisa@example.com --role=author --display_name='Marisa Gómez'
```

WP-CLI responde con el ID y una contraseña generada. Compruébalo con `wp user list`.

**E. Instala, desactiva y borra un plugin.**

```bash
wp plugin install hello-dolly --activate
wp plugin deactivate hello-dolly
wp plugin delete hello-dolly
```

Si la última orden responde *unreachable*, es un fallo de Playground: borra el plugin desde la pantalla **Plugins**. En un hosting funciona.

Entre orden y orden, recarga **Plugins** en el escritorio y mira cómo cambia.

**F. Buscar y reemplazar, sin riesgo.** Imagina que la biblioteca cambia de nombre. Antes de tocar nada, simula:

```bash
wp search-replace 'Biblioteca del barrio' 'Biblioteca municipal del barrio' --dry-run --report-changed-only
```

![Simulación de buscar y reemplazar](img/06-search-replace.png)

1. `--dry-run` simula; `--report-changed-only` muestra solo las tablas con cambios.
2. Dónde aparece el texto: 1 ajuste (el título del sitio, `blogname`), 2 metadatos y 5 contenidos.
3. *8 replacements to be made*: 8 cambios **por hacer**. No ha cambiado nada.

Es la herramienta que usaste en la lección 16 con Better Search Replace, y la que se usa para cambiar el dominio de una web. **No** la ejecutes sin `--dry-run` en esta práctica.

**G. El esqueleto de un plugin.**

```bash
wp scaffold plugin biblioteca-avisos --plugin_name='Biblioteca – Avisos' --skip-tests
wp plugin activate biblioteca-avisos
```

Abre **Developer Tools › Files** › `wp-content › plugins › biblioteca-avisos`:

![El plugin creado con wp scaffold](img/09-scaffold.png)

1. Los archivos creados: el PHP principal, `readme.txt` (para el directorio de WordPress.org), `.gitignore`, `.editorconfig`, `.distignore` y `composer.json`.
2. La cabecera del plugin (lección 17), con textos de ejemplo para rellenar.
3. Aquí empieza tu código. Verás la anatomía completa de un plugin en la lección 28.

**H. El porqué de wp-cli.yml.** En **Files**, abre `/wordpress/wp-cli.yml` (imagen 08). Después ejecuta `wp plugin list --context=auto` y verás el error de la imagen 07.

### La solución, hecha con un blueprint

Abre la [solución en Playground](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-21-solucion.json). Se abre en Noticias:

![La noticia creada desde el blueprint](img/05-noticias-mercadillo.png)

1. La entrada «Mercadillo solidario de libros», con un texto.

No la ha creado nadie a mano: los blueprints tienen un paso `wp-cli` que ejecuta órdenes al preparar el sitio. Este es el final del [blueprint de la solución](../../playground/leccion-21-solucion.json):

```json
{
	"step": "wp-cli",
	"command": "wp option update blogdescription 'Libros, actividades y café cerca de casa'"
},
{
	"step": "wp-cli",
	"command": "wp user create marisa marisa@example.com --role=author --display_name='Marisa Gómez'"
}
```

Esa es la gran ventaja de WP-CLI: lo que escribes una vez se puede repetir siempre igual.

## 7. Práctica guiada, parte B: en tu ordenador

En esta parte instalas las herramientas y trabajas con el plugin de prácticas como en un proyecto real. Si no puedes instalar programas, léela y vuelve a ella cuando puedas: la necesitarás en el bloque 6.

**A. Instala y comprueba.** Instala Node.js LTS, Git y Docker Desktop (apartados 3 a 5). Abre la terminal y escribe:

```bash
node -v      # v26.15.0 o una 26 posterior
npm -v       # 11.x
git --version
docker --version
```

**B. Descarga el proyecto.** Clona el repositorio del curso y copia la carpeta del plugin fuera de él:

```bash
cd ~
git clone --depth 1 https://github.com/AntoniaPuertas/wordpress.git curso-wordpress
cp -r curso-wordpress/playground/codigo/leccion-21/biblioteca-practicas biblioteca-practicas
cd biblioteca-practicas
ls -A
```

En PowerShell, la copia es `Copy-Item -Recurse curso-wordpress\playground\codigo\leccion-21\biblioteca-practicas biblioteca-practicas`. Verás cuatro archivos: el plugin (versión 1.4.0), `.wp-env.json`, `package.json` y `.gitignore`.

**C. Instala las dependencias.**

```bash
npm install
```

Aparecen `node_modules/` y `package-lock.json` (imagen 11).

**D. Tu primer commit.**

```bash
git init
git status
git add .
git commit -m "Primera versión del plugin de prácticas"
```

`git status` lista los archivos sin seguimiento… pero no `node_modules`: lo ignora gracias a `.gitignore`.

![git init, status, add y commit](img/14-git.png)

**E. Arranca WordPress.** Con Docker en marcha:

```bash
npm run start
```

La primera vez tarda unos minutos (descarga WordPress y las imágenes de Docker). Abre **http://localhost:8888/wp-admin** y entra con **admin** / **password**. En el escritorio verás el aviso del plugin: «Recuerda: el club de lectura vuelve el jueves 7 de enero». El WordPress de wp-env está en inglés; para ponerlo en español: `npm run wp -- language core install es_ES --activate`. Sin Docker, prueba `npm run start:sin-docker` (experimental).

Usa WP-CLI dentro de wp-env (solo con Docker):

```bash
npm run wp -- plugin list
npm run wp -- option get blogname
```

**F. Cambia, revisa y guarda.** Abre `biblioteca-practicas.php` en tu editor (por ejemplo, Visual Studio Code). En la función `biblioteca_aviso_escritorio()`, cambia el texto por «…el jueves 7 de enero a las 18:30.» Guarda y recarga el escritorio: el cambio se ve al momento, porque wp-env **monta** tu carpeta. Ahora:

```bash
git status
git diff
git commit -am "Aviso del escritorio: añade la hora del club de lectura"
git log --oneline
```

`git diff` muestra en rojo la línea antigua y en verde la nueva (imagen 14, derecha). `-am` prepara y guarda a la vez los archivos que Git ya conocía.

**G. Para el entorno.**

```bash
npm run stop
```

**H. (Opcional) Súbelo a GitHub.** Crea un repositorio vacío en [github.com/new](https://github.com/new) y sigue las órdenes que te propone (`git remote add origin …` y `git push -u origin main`). GitHub no acepta tu contraseña en la terminal: inicia sesión con GitHub Desktop, con la herramienta `gh auth login` o con una clave SSH.

## 8. Ejercicio

1. En Playground, crea con **una sola orden** una página «Préstamo interbibliotecario», publicada, hija de «Servicios». Pista: `wp post list --post_type=page --fields=ID,post_title` para saber el ID de Servicios; después, `wp post create` con `--post_type=page`, `--post_parent=ID` y `--user=admin`.
2. Cuenta con WP-CLI cuántas entradas publicadas hay en total, sin tabla. Pista: `--format=count`.
3. Exporta la lista de usuarios en JSON con los campos `user_login` y `user_email`. ¿Qué devuelve `--format=csv`?
4. En tu ordenador, cambia `.wp-env.json` para instalar también Query Monitor (`"plugins": [ ".", "https://downloads.wordpress.org/plugin/query-monitor.zip" ]`), aplica el cambio con `wp-env start --update` y haz un commit. ¿Por qué no hace falta ignorar el plugin descargado en `.gitignore`?
5. Crea la rama `horario-verano` (`git switch -c horario-verano`), añade una fila al horario del plugin, haz un commit y vuelve a `main` (`git switch main`). ¿Sigue la fila en el archivo? ¿Y en la web?

## 9. Resumen

- La **terminal** ejecuta órdenes con la forma *programa comando opciones*.
- **WP-CLI 3.0** maneja WordPress con órdenes: `wp plugin`, `wp post`, `wp user`, `wp option`, `wp search-replace` (siempre antes con `--dry-run`) y `wp scaffold`. `--porcelain`, `--fields` y `--format` cambian la salida; `--user` dice quién actúa.
- **`wp-cli.yml`** guarda la configuración de WP-CLI. En Playground hace falta `context: cli`.
- **Node.js 26 LTS** ejecuta JavaScript fuera del navegador; **npm** instala paquetes según `package.json`. `node_modules` no se sube a Git; `package-lock.json`, sí.
- **wp-env 12** levanta WordPress en Docker para tu carpeta: `wp-env start`, **localhost:8888**, admin/password.
- **Git** guarda el historial: `status`, `add`, `commit`, `diff`, `log`. **GitHub** guarda una copia en internet.

## 10. Autoevaluación

1. ¿Qué hace `--dry-run` en `wp search-replace` y por qué conviene usarlo siempre primero?
2. Creas una entrada con `wp post create` y sale sin autor. ¿Qué opción olvidaste?
3. ¿Para qué sirve `--porcelain`?
4. ¿Qué diferencia hay entre `dependencies` y `devDependencies` en `package.json`? ¿En cuál va wp-env?
5. ¿Por qué `node_modules` va en `.gitignore` y `package-lock.json` no?
6. Has cambiado `.wp-env.json`. ¿Qué orden aplica el cambio sin borrar el contenido?
7. Ordena estas órdenes para guardar un cambio: `git commit`, `git status`, `git add`.
8. En un Playground sin `wp-cli.yml`, `wp theme list` da un error de *Context/Admin.php*. ¿Cómo lo arreglas sin crear el archivo?

<details>
<summary>Ver las respuestas</summary>

1. Simula el reemplazo y dice cuántos cambios haría y dónde, sin tocar la base de datos. Un reemplazo mal escrito puede estropear miles de filas a la vez, y no se deshace.
2. `--user=admin` (o `--post_author=1`). WP-CLI no inicia sesión como nadie.
3. Para que la orden devuelva solo el dato esencial, normalmente el ID de lo creado. Es útil para usarlo en la orden siguiente o en un script.
4. `dependencies` son lo que el proyecto necesita para funcionar; `devDependencies`, lo que solo necesitas mientras desarrollas. wp-env va en `devDependencies`.
5. `node_modules` es enorme y se regenera con `npm install`. `package-lock.json` es pequeño y garantiza que todo el mundo instala las mismas versiones.
6. `wp-env start --update` (en el proyecto de prácticas, `npm run start -- --update`).
7. `git status` → `git add` → `git commit` (y `git status` otra vez para comprobar).
8. Añadiendo `--context=cli` a la orden: `wp theme list --context=cli`.

</details>

---

Fuentes: [WP-CLI](https://wp-cli.org/) · [Comandos de WP-CLI](https://developer.wordpress.org/cli/commands/) · [Notas de WP-CLI 3.0.0](https://make.wordpress.org/cli/2026/12/01/wp-cli-v3-0-0-release-notes/) · [Configuración de WP-CLI (wp-cli.yml)](https://make.wordpress.org/cli/handbook/references/config/) · [@wordpress/env](https://developer.wordpress.org/block-editor/reference-guides/packages/packages-env/) · [Get started with wp-env](https://developer.wordpress.org/block-editor/getting-started/devenv/get-started-with-wp-env/) · [Descarga de Node.js](https://nodejs.org/es/download) · [Calendario de versiones de Node.js](https://nodejs.org/en/about/previous-releases) · [Documentación de npm](https://docs.npmjs.com/) · [Git](https://git-scm.com/doc) · [Pasos de blueprint: wp-cli](https://wordpress.github.io/wordpress-playground/blueprints/steps)
