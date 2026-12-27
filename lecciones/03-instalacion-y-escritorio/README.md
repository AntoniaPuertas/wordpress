# Lección 3: Instalación y primer recorrido por el escritorio

*Tutorial de WordPress · Bloque 1: Fundamentos · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección tendrás un WordPress funcionando y sabrás moverte por su panel de administración.

- Elegir dónde instalar WordPress: en el navegador, en tu ordenador o en un hosting.
- Completar la instalación de «cinco minutos» y entender cada campo del formulario.
- Acceder al panel desde la pantalla de acceso.
- Reconocer las tres zonas del escritorio: barra de herramientas, menú lateral y área de trabajo.
- Personalizar el escritorio y tu perfil, y pasar del panel al sitio público.

**Duración:** 60 minutos. **Necesitas:** un navegador actualizado y conexión a internet. No hace falta instalar nada en el ordenador.

## 1. Dónde instalar WordPress

Para aprender, la opción más rápida es **WordPress Playground**, que ejecuta un WordPress completo dentro del navegador en unos segundos. Lo usaremos en todo el curso.

| Opción | Qué es | Cuándo usarla | Coste |
| --- | --- | --- | --- |
| WordPress Playground | Un WordPress real que funciona en el navegador, sin servidor | Para practicar y hacer pruebas; los cambios se pierden al cerrar si no los guardas | Gratis |
| Entorno local (WordPress Studio, LocalWP) | Un programa que instala WordPress en tu ordenador | Para crear un proyecto antes de publicarlo y para desarrollar temas y plugins (bloques 5 a 7) | Gratis |
| Hosting | Un servidor en internet con tu dominio | Para publicar el sitio y que cualquiera pueda visitarlo | De pago |

**Cómo abrir tu sitio de prácticas:** entra en [playground.wordpress.net/?language=es\_ES](https://playground.wordpress.net/?language=es_ES). En unos segundos tendrás un WordPress en español con la sesión ya iniciada.

Si instalas WordPress en un hosting, el servidor debe cumplir los requisitos actuales: se recomienda PHP 8.4 o superior y MySQL 8.4 o MariaDB 10.11 o superior. Muchos hostings incluyen un instalador de «un clic» que hace por ti los pasos de la sección siguiente.

> **Antes del formulario, la base de datos.** En un hosting, el asistente pide primero los datos de conexión a la base de datos: nombre de la base de datos, usuario, contraseña, servidor (normalmente `localhost`) y prefijo de tablas (`wp_` por defecto). Te los da el panel de tu hosting. Con esos datos WordPress crea el archivo `wp-config.php`. Playground y los entornos locales hacen este paso automáticamente.

## 2. La instalación de los cinco minutos

Una vez creada la conexión con la base de datos, WordPress te pide dos cosas: el idioma y los datos básicos del sitio. Los números rojos de las capturas coinciden con los pasos del texto.

### Paso 1: elige el idioma

En la lista, selecciona **Español** (1) y pulsa **Continuar** (2). Esta pantalla aparece en inglés porque todavía no se ha elegido idioma.

![Selección del idioma de instalación](img/01-idioma.png)

*Figura 1. Selección del idioma de instalación.*

### Paso 2: rellena la información necesaria

1. **Título del sitio:** el nombre que verán los visitantes. Puedes cambiarlo más tarde en *Ajustes › Generales*.
2. **Nombre de usuario:** con él entrarás al panel. No uses `admin`, porque es el primero que prueban los ataques. Este dato **no se puede cambiar** después.
3. **Contraseña:** WordPress propone una segura. Guárdala en un gestor de contraseñas antes de seguir.
4. **Tu correo electrónico:** aquí llegan los avisos del sitio y el enlace para recuperar la contraseña. Compruébalo bien.
5. **Visibilidad en los motores de búsqueda:** márcala solo mientras el sitio esté en construcción. Si la dejas marcada, Google tendrá dificultades para encontrar tu web.
6. Pulsa **Instalar WordPress**.

![Formulario de instalación](img/02-formulario-instalacion.png)

*Figura 2. Formulario de instalación con datos de ejemplo.*

### Paso 3: confirmación

En unos segundos aparece la pantalla **«¡Lo lograste!»**, con tu nombre de usuario y el botón **Acceder**. Tu WordPress ya está instalado.

## 3. Acceder al panel

Al panel de administración se entra siempre por la dirección de tu sitio seguida de `/wp-admin` (por ejemplo, `https://misitio.com/wp-admin`). Si no has iniciado sesión, WordPress te lleva a la pantalla de acceso, `wp-login.php`.

1. Escribe tu **nombre de usuario o correo electrónico**.
2. Escribe tu **contraseña**. El icono del ojo la muestra para comprobar que está bien escrita.
3. Marca **Recuérdame** solo en tu propio ordenador: mantiene la sesión abierta durante dos semanas.
4. Pulsa **Acceder**.
5. Si no recuerdas la contraseña, usa **¿Has olvidado tu contraseña?** y recibirás un enlace en tu correo.

![Pantalla de acceso](img/03-acceso.png)

*Figura 3. Pantalla de acceso de WordPress.*

En Playground la sesión ya está iniciada. Para ver esta pantalla, cierra la sesión desde *admin › Salir*; Playground te mostrará sus datos de prueba para volver a entrar.

## 4. Recorrido por el escritorio

El escritorio es la primera pantalla tras acceder y tiene tres zonas fijas que se repiten en todo el panel.

1. **Barra de herramientas** (arriba): accesos rápidos al sitio y a tu cuenta.
2. **Menú lateral** (izquierda): todas las secciones de administración.
3. **Área de trabajo** (centro): cambia según la sección que abras.

![Las tres zonas del escritorio](img/04-escritorio-zonas.png)

*Figura 4. Las tres zonas del escritorio.*

### La barra de herramientas

1. **Logotipo de WordPress:** enlaces a información y documentación de WordPress.
2. **Mi sitio:** el nombre de tu web; al pasar el ratón aparece *Visitar el sitio*.
3. **Ctrl+K:** abre la paleta de comandos para buscar cualquier pantalla o acción escribiendo.
4. **Comentarios:** el número indica los comentarios pendientes de moderar.
5. **Añadir:** crea con un clic una entrada, un medio, una página o un usuario.
6. **admin:** tu nombre de usuario, con el menú de tu cuenta.

![Barra de herramientas](img/05-barra-herramientas.png)

*Figura 5. La barra de herramientas ampliada.*

Al pasar el ratón por *admin* se abre el menú de usuario: **Editar perfil** (1) y **Salir** (2) para cerrar la sesión.

![Menú de usuario](img/06-menu-usuario.png)

*Figura 6. Menú de usuario.*

### El menú lateral

Cada elemento del menú (1) abre una sección; al pulsarlo se despliega su submenú (2). Muchas pantallas tienen un botón de acción junto al título, como **Añadir entrada** (3). **Cerrar menú** (4) lo reduce a iconos para ganar espacio.

![Menú lateral](img/07-menu-lateral.png)

*Figura 7. Menú lateral con el submenú de Entradas desplegado.*

| Sección | Para qué sirve | Lección |
| --- | --- | --- |
| Escritorio | Resumen del sitio y actualizaciones | Esta |
| Entradas | Artículos del blog, con categorías y etiquetas | 5 |
| Medios | Imágenes, vídeos y documentos | 7 |
| Páginas | Contenido fijo: Inicio, Contacto, Quiénes somos | 5 |
| Comentarios | Moderar lo que escriben los visitantes | 8 |
| Apariencia | Temas, editor del sitio y fuentes | 9 y 10 |
| Plugins | Añadir funciones al sitio | 12 |
| Usuarios | Cuentas y roles | 4 |
| Herramientas | Importar, exportar y salud del sitio | 14 y 16 |
| Ajustes | Configuración general del sitio | 4 |

### Los paneles del escritorio

El área de trabajo del escritorio se organiza en paneles (también llamados *widgets*). Puedes moverlos con las flechas o arrastrándolos por el título.

1. **Estado de salud del sitio:** avisa de problemas de seguridad y rendimiento.
2. **De un vistazo:** cuántas entradas, páginas y comentarios tienes, y qué versión de WordPress y qué tema usas.
3. **Borrador rápido:** apunta una idea para una entrada sin salir del escritorio.

![Paneles del escritorio](img/09-widgets.png)

*Figura 8. Algunos paneles del escritorio.*

### Opciones de pantalla

El botón **Opciones de pantalla** (2), arriba a la derecha, despliega un panel (1) con casillas para mostrar u ocultar paneles. Aparece en muchas pantallas y cada usuario tiene su propia configuración. En **Ajustes adicionales** puedes impedir que los paneles se muevan por error: desmarca *Permitir reorganizar los elementos de la pantalla*.

![Opciones de pantalla](img/08-opciones-pantalla.png)

*Figura 9. Opciones de pantalla desplegadas.*

### Tu perfil

En *Usuarios › Perfil* configuras tu cuenta. Tres ajustes útiles desde el primer día:

1. **Esquema de color de la administración:** cambia los colores del panel.
2. **Barra de herramientas:** muéstrala u ocúltala cuando visitas el sitio.
3. **Idioma:** el panel puede estar en un idioma distinto al del sitio.

Más abajo, en la misma pantalla, se cambian el nombre público, el correo y la contraseña.

![Perfil](img/10-perfil.png)

*Figura 10. Opciones personales del perfil.*

### Del panel al sitio público

Pulsa **Mi sitio** para ver la web como la ven tus visitantes. Mientras tengas la sesión iniciada verás la barra de herramientas (1), con **Editar el sitio** (2), que abre el editor del sitio. Para volver al panel, pasa el ratón por Mi sitio y elige Escritorio. El contenido (3) es la entrada de ejemplo *¡Hola, mundo!* que crea la instalación.

![Sitio público](img/11-sitio-publico.png)

*Figura 11. El sitio público con la sesión iniciada.*

## 5. Práctica guiada

Haz estos pasos en tu sitio de Playground. Tardarás unos 15 minutos.

- [ ] Abre [playground.wordpress.net/?language=es\_ES](https://playground.wordpress.net/?language=es_ES) y espera a que cargue el escritorio.
- [ ] Identifica las tres zonas del escritorio y señálaselas a tu compañero.
- [ ] Pulsa **Ctrl+K** (en Mac, **Cmd+K**), escribe «perfil» y abre tu perfil desde la paleta de comandos.
- [ ] Cambia el esquema de color a *Océano* y pulsa **Actualizar perfil** al final de la página.
- [ ] En el escritorio, abre **Opciones de pantalla** y oculta el panel *Eventos y noticias de WordPress*.
- [ ] Pulsa **Cerrar menú** y vuelve a abrirlo.
- [ ] Visita el sitio público desde **Mi sitio › Visitar el sitio** y vuelve al escritorio.
- [ ] Cierra la sesión con **admin › Salir** y vuelve a entrar.

## 6. Ejercicio

En un Playground nuevo, deja el escritorio preparado para un sitio llamado «Biblioteca del barrio»:

1. Cambia el título del sitio en *Ajustes › Generales*.
2. En tu perfil, pon tu nombre y apellidos y elige que se muestre tu nombre completo en público.
3. Deja en el escritorio solo los paneles *De un vistazo* y *Borrador rápido*.
4. Con el Borrador rápido, guarda una idea de entrada titulada «Horario de Navidad».
5. Haz una captura del escritorio final y entrégala.

## Resumen

- WordPress se puede usar en el navegador (Playground), en tu ordenador (Studio, LocalWP) o en un hosting.
- La instalación pide idioma, título, usuario, contraseña y correo; el usuario no se puede cambiar después.
- Al panel se entra por `/wp-admin`, que redirige a `wp-login.php` si no has iniciado sesión.
- El escritorio tiene barra de herramientas, menú lateral y área de trabajo.
- Opciones de pantalla y el perfil son ajustes personales: no afectan a otros usuarios.

## Autoevaluación

1. ¿Qué opción usarías para publicar un sitio que todo el mundo pueda visitar: Playground, un entorno local o un hosting?
2. ¿Por qué no conviene usar `admin` como nombre de usuario?
3. ¿Qué pasa si dejas marcada la casilla de visibilidad en los motores de búsqueda al publicar el sitio?
4. ¿En qué dirección escribes para llegar al panel de administración?
5. ¿Dónde ocultas un panel del escritorio que no usas?

<details>
<summary>Soluciones</summary>

1. Un hosting: es el único que publica el sitio en internet.
2. Porque es el primer nombre que prueban los ataques automáticos para adivinar contraseñas.
3. WordPress pide a los buscadores que no indexen el sitio y apenas aparecerá en los resultados.
4. En la dirección del sitio seguida de `/wp-admin`.
5. En el botón *Opciones de pantalla*, desmarcando su casilla.

</details>
