# Lección 14: Seguridad, copias de seguridad y actualizaciones

*Tutorial de WordPress · Bloque 4: Administración · Versión de referencia: WordPress 7.2, UpdraftPlus 1.26 y Two Factor 0.17*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-14.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Una web de WordPress no se termina el día que se publica: hay que cuidarla. Al acabar sabrás:

- Explicar **por qué se hackean** las webs de WordPress y qué riesgos dependen de ti.
- **Actualizar** el núcleo, los plugins, los temas y las traducciones en el orden correcto.
- Leer la pantalla **Salud del sitio** y decidir qué arreglar primero.
- Hacer **copias de seguridad** con UpdraftPlus, guardarlas fuera del servidor y saber **restaurarlas**.
- Proteger los **accesos**: contraseñas, roles mínimos, usuarios sin uso y **verificación en dos pasos**.
- Aplicar las **buenas prácticas** del servidor y tener un **plan** por si te hackean.

Duración: 90 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 13, con algunas cosas «olvidadas» para que las arregles).

## 1. Por qué se hackean las webs

WordPress mueve una parte enorme de la web, así que es un objetivo muy atractivo. Pero el núcleo casi nunca es el problema: según el informe de Patchstack sobre 2025, **el 91 % de las vulnerabilidades nuevas estaban en plugins** y el 9 % en temas; en el núcleo solo se publicaron 6, todas de prioridad baja. Ese año se registraron **11 334 vulnerabilidades**, un 42 % más que el anterior, y casi la mitad (46 %) **no tenía parche** cuando se hizo pública. Además, los ataques masivos empiezan **en cuestión de horas** después de publicarse un fallo.

Las causas más habituales de un hackeo son:

| Causa | Qué hacer |
|---|---|
| Plugins y temas **desactualizados** | Actualizar pronto (apartado 2) |
| Plugins y temas **abandonados** o que no se usan | Borrarlos (apartado 7) |
| Plugins o temas **piratas** (*nulled*) | No usarlos nunca: suelen traer código malicioso |
| **Contraseñas débiles** o repetidas | Gestor de contraseñas y verificación en dos pasos (apartado 5) |
| Demasiados **administradores** | Rol mínimo para cada persona (lección 4) |
| Hosting o PHP **anticuados** | Hosting serio, PHP con soporte y HTTPS (apartado 7) |

> **Idea clave:** la seguridad no es un plugin, es una **rutina**: copia → actualizar → revisar. Y la copia de seguridad es lo que te salva cuando todo lo demás falla.

## 2. Actualizaciones

WordPress avisa de las actualizaciones con un número junto a **Escritorio › Actualizaciones**, **Plugins** y la barra superior. En **Escritorio › Actualizaciones** lo tienes todo junto: el núcleo, los plugins, los temas y las traducciones.

![Escritorio › Actualizaciones](img/01-actualizaciones.png)

1. **Versión actual** de WordPress y fecha de la última comprobación (*Comprobar de nuevo* fuerza la consulta).
2. Tipo de **actualizaciones automáticas del núcleo**: todas las versiones, o solo las de mantenimiento y seguridad (7.1.**x**).
3. **Actualizar plugins**: actualiza los plugins que marques.
4. Cada plugin indica la versión que tienes, la nueva y si es **compatible** con tu WordPress.

![Temas y traducciones](img/02-temas.png)

1. Aviso: al actualizar un tema se pierden los cambios hechos **en sus archivos** (por eso se usan temas hijos, lección 22).
2. **Actualizar temas**.
3. Tema con versión nueva. Abajo aparece **Traducciones**, que se actualizan con un solo botón.

### Tipos de versión del núcleo

- **Mayores** (7.1 → 7.2): funciones nuevas, tres al año aproximadamente. La 7.2 se publicó el 8 de diciembre de 2026.
- **De mantenimiento y seguridad** (7.1.4 → 7.1.5): corrigen fallos. WordPress las instala **solo**, salvo que lo desactives.

### Actualizaciones automáticas de plugins y temas

En **Plugins** hay una columna **Actualizaciones automáticas** con un enlace por plugin (lo mismo en cada tema de **Apariencia › Temas**).

![Plugins con actualización pendiente](img/04-plugins.png)

1. Filtros: **Actualización disponible**, **Actualización automática activada** y **desactivada**.
2. Aviso de versión nueva con el enlace **actualízalo ahora**.
3. **Activar las actualizaciones automáticas** de un plugin.
4. Plugin que ya se actualiza solo (Contact Form 7, desde la lección 12).

¿Automáticas o a mano? Una regla práctica:

- **Automáticas:** plugins sencillos y muy fiables (antispam, formularios, SEO), las traducciones y las versiones de seguridad del núcleo.
- **A mano, con copia antes:** los plugins grandes de los que depende el diseño o la tienda (Elementor, WooCommerce) y las versiones mayores del núcleo.

### El orden seguro

1. **Copia de seguridad** (apartado 4).
2. **Plugins**, de uno en uno los importantes.
3. **Temas**.
4. **Núcleo**.
5. **Revisa** la web: portada, una entrada, el formulario de contacto, la tienda.

> **Consejo:** si la actualización es grande, pruébala antes en una **copia de la web**: un Playground, WordPress Studio o el entorno de pruebas (*staging*) de tu hosting.

> **Si algo falla:** WordPress tiene un **modo de recuperación**: cuando un plugin provoca un error grave, envía un correo al administrador con un enlace para entrar y desactivarlo. Si no puedes entrar, renombra la carpeta del plugin en `wp-content/plugins` por FTP o desde el panel del hosting.

## 3. Salud del sitio

**Herramientas › Salud del sitio** revisa tu instalación y te da una lista de tareas.

![Salud del sitio](img/03-salud.png)

1. **Estado general**: *Bien* o *Necesita mejoras*.
2. **Errores críticos**: arréglalos primero (aquí, un plugin sin actualizar y un registro de errores que podría ser público).
3. **Mejoras recomendadas**, con una etiqueta (*Seguridad*, *Rendimiento*). Cada una se despliega y explica qué hacer.

La pestaña **Información** muestra los datos técnicos: versión de WordPress y de PHP, servidor, base de datos, constantes de `wp-config.php`, plugins y temas. Es lo que te pedirá el soporte del hosting o de un plugin (botón **Copiar la información del sitio al portapapeles**).

> **En Playground** saldrán avisos que en un hosting real no verás (módulos de PHP, eventos programados, API REST). Fíjate en los de **Seguridad**.

## 4. Copias de seguridad

Una copia de seguridad completa tiene **dos partes**:

- **Archivos** (`wp-content`): plugins, temas y la carpeta `uploads` con las imágenes y documentos.
- **Base de datos**: entradas, páginas, usuarios, ajustes, comentarios, formularios.

El núcleo no hace falta copiarlo: se descarga de nuevo. Pero sí `wp-config.php` si tiene ajustes propios.

### La regla 3-2-1

- **3** copias de tus datos,
- en **2** soportes distintos,
- y **1** fuera de tu servidor (en la nube o en tu ordenador).

Una copia que está en el mismo servidor que la web **no sirve** si el servidor se cae o lo hackean.

¿Cada cuánto? Según lo que cambie la web: la **base de datos**, a diario si se publica a menudo o hay tienda; los **archivos**, cada semana. Y siempre **antes de actualizar**. Guarda varias copias (no solo la última): el hackeo puede llevar días ahí sin que lo notes.

### UpdraftPlus

UpdraftPlus es el plugin de copias más usado (más de 4 millones de instalaciones). La versión gratuita hace copias programadas, las sube a la nube y las restaura.

![UpdraftPlus › Copia de seguridad / Restaurar](img/05-updraft.png)

1. Avisos: en **Playground** el programador de tareas está desactivado, así que **no puede hacer copias**. En un hosting real no aparecen.
2. **Hacer ahora una copia de seguridad**: copia manual (marca base de datos y archivos).
3. **Copias de seguridad existentes**: la lista de copias, con los botones **Restaurar**, **Borrar** y descargar cada parte.

![UpdraftPlus › Ajustes](img/06-updraft-ajustes.png)

1. Pestaña **Ajustes**.
2. **Programación**: archivos semanal y base de datos diaria, y cuántas copias **conservar**.
3. **Almacenamiento remoto**: elige uno (Google Drive, Dropbox, FTP, correo…). Después de guardar, aparece **Acceder con Google** para dar permiso.
4. **Guardar cambios**.

Más abajo se eligen las partes a copiar (Plugins, Temas, Subidas, Otros) y las exclusiones. Deja todo marcado.

### Restaurar

En **Copia de seguridad / Restaurar › Copias de seguridad existentes**, pulsa **Restaurar** en la copia buena, marca qué partes recuperar (base de datos, plugins, temas, subidas, otros) y sigue el asistente. Si la web está tan rota que no puedes entrar:

1. Instala un WordPress limpio (el hosting lo hace con un clic).
2. Instala UpdraftPlus.
3. **Subir archivos de copia de seguridad** (o conecta el almacenamiento remoto y pulsa **Volver a explorar**).
4. **Restaurar**.

> **Una copia que nunca has restaurado es una esperanza, no una copia.** Prueba a restaurar de vez en cuando en una web de pruebas.

### Las copias del hosting

Muchos hostings hacen copias diarias. Son un buen **segundo** soporte, pero comprueba cuántos días guardan, si las puedes restaurar tú y si están en otro servidor. No sustituyen a tu copia fuera del hosting.

## 5. Usuarios y accesos

- **Contraseñas largas y únicas**, guardadas en un **gestor de contraseñas** (Bitwarden, 1Password, el del navegador). WordPress propone una segura al crear el usuario.
- **Rol mínimo** (lección 4): quien escribe es Autor o Colaborador; administradores, los imprescindibles.
- **Borra los usuarios que ya no colaboran**. Al borrar, WordPress te deja **atribuir su contenido** a otro usuario.
- No uses **admin** como nombre de usuario: es el primero que se prueba en los ataques.
- **Limita los intentos de acceso** (lo hacen Wordfence, el hosting o plugins como Limit Login Attempts Reloaded).

![Usuarios con la columna Two-Factor](img/07-usuarios.png)

1. Un **Editor** que ya no colabora (*voluntario2024*): hay que borrarlo.
2. Columna **Two-Factor**, que añade el plugin del mismo nombre: aquí nadie la tiene activada.

### Verificación en dos pasos

Con la verificación en dos pasos (2FA), además de la contraseña hace falta un código que solo tienes tú. Aunque roben la contraseña, no pueden entrar. El plugin **Two Factor**, mantenido por colaboradores de WordPress, la añade al perfil de cada usuario: **Usuarios › Perfil › Opciones de Two-Factor**.

![Opciones de Two-Factor en el perfil](img/08-two-factor.png)

1. **Contraseñas de aplicación**: para programas que se conectan a la web (apps, la API). No sirven para entrar al escritorio.
2. **Opciones de Two-Factor**.
3. **Aplicación Authenticator** (recomendado): escanea el código QR con una app (Google Authenticator, Microsoft Authenticator, Authy…) y escribe el código que genera para **Verificar**.

![Métodos de respaldo y método principal](img/09-two-factor-respaldo.png)

1. **Códigos de recuperación**: genéralos y guárdalos en el gestor de contraseñas; te salvan si pierdes el móvil.
2. **Método principal**: el que se pedirá al entrar.
3. **Actualizar perfil**.

El método **Correo electrónico** envía el código por email (más cómodo, menos seguro). El **Método simulado** es solo para pruebas: no lo actives en una web real.

## 6. Plugins de seguridad

Un plugin de seguridad añade un **cortafuegos** (bloquea peticiones maliciosas), un **análisis de malware** (compara tus archivos con los originales) y **protección del acceso** (límite de intentos, 2FA, CAPTCHA). El más usado es **Wordfence** (más de 5 millones de instalaciones; versión gratuita muy completa). Alternativas: Solid Security, All-In-One Security o la protección que incluya tu hosting.

- Instala **uno solo**: varios a la vez chocan entre sí y ralentizan la web.
- Si usas Wordfence, puedes activar su propia 2FA en lugar del plugin Two Factor.
- Un plugin de seguridad **no sustituye** a las actualizaciones ni a las copias.

## 7. Buenas prácticas del servidor

- **HTTPS** con certificado (gratis con Let's Encrypt en casi todos los hostings).
- **PHP con soporte**: mira la versión en Salud del sitio › Información y súbela desde el panel del hosting (después de una copia).
- **Quita lo que no usas**: plugins desactivados y temas inactivos (deja solo el activo y, si quieres, uno por defecto de reserva).
- **Desactiva el editor de archivos** del escritorio (Herramientas › Editor de archivos de temas y de plugins) añadiendo a `wp-config.php`:

```php
define( 'DISALLOW_FILE_EDIT', true );
```

- **No muestres los errores** en la web: `WP_DEBUG` y `WP_DEBUG_DISPLAY` a `false` en el sitio publicado.
- Descarga plugins y temas solo del **directorio oficial** o de la web del autor.

## 8. Si te hackean

Señales: la web redirige a otra, aparecen usuarios o páginas que no has creado, Google avisa de que el sitio no es seguro o el hosting la suspende.

1. **Que no cunda el pánico.** Avisa al hosting: muchos ayudan a limpiar.
2. **Cambia todas las contraseñas**: WordPress, hosting, FTP, base de datos y correo.
3. **Restaura una copia limpia** de antes del ataque.
4. **Actualiza todo** y borra lo que no se use; revisa los usuarios.
5. Pasa el **análisis** de Wordfence (o el del hosting) y pide la revisión a Google en Search Console si te marcó.
6. Averigua **por dónde entraron** (normalmente, un plugin desactualizado) para que no se repita.

## 9. Caso Elementor

En una web con Elementor (lección 13), el diseño depende del plugin. Antes de actualizar: **copia**, actualiza **Elementor y Elementor Pro juntos**, revisa las páginas más importantes en escritorio y móvil, y vacía la caché de Elementor si algo se ve raro (barra superior › Editar con Elementor › Vaciar archivos y datos).

## 10. Práctica guiada

Abre el [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-14.json). Se abre en **Escritorio › Actualizaciones**: la Biblioteca tiene un plugin y un tema sin actualizar, un tema que no se usa y un usuario antiguo.

**A. Salud del sitio.** Ve a **Herramientas › Salud del sitio** y apunta los errores críticos y las mejoras de *Seguridad*.

**B. Actualizar.** En **Escritorio › Actualizaciones**, marca **Akismet** y pulsa **Actualizar plugins**. Después, en **Plugins**, pulsa **Activar las actualizaciones automáticas** en Akismet. Actualiza también las **traducciones**.

**C. Copias de seguridad.** En **Plugins › Añadir plugin**, busca **UpdraftPlus**, instálalo y actívalo (en el asistente, pulsa *Exit setup*). En **Ajustes › UpdraftPlus › Ajustes**: archivos **Weekly**, base de datos **Daily**, conservar 2 copias, almacenamiento **Google Drive** y **Guardar cambios**. (En Playground no se puede conectar a Google ni hacer la copia: el programador está desactivado. En tu web real, sí.)

**D. Restaurar.** Lee de nuevo el apartado *Restaurar*. Como práctica equivalente, usa la copia de Playground (lección 2): abre el sitio sin `mode=seamless` para ver el menú de Playground, usa **Export › Download as .zip**, borra una entrada y después importa el .zip (**Import**) para comprobar que la entrada vuelve.

**E. Verificación en dos pasos.** Instala y activa **Two Factor**. En **Usuarios › Perfil › Opciones de Two-Factor**, activa **Aplicación Authenticator**, escanea el QR con la app del móvil, escribe el código y pulsa **Verificar**. Activa también **Códigos de recuperación** y genéralos. Pulsa **Actualizar perfil**. Cierra sesión y vuelve a entrar: te pedirá el código.

**F. Limpieza.** En **Usuarios**, borra a **voluntario2024** y atribuye su contenido a *laura*. En **Apariencia › Temas**, borra **Twenty Twenty-Four** (inactivo). Vuelve a **Salud del sitio**: ¿han bajado los avisos?

## 11. Ejercicio

Escribe el **plan de mantenimiento mensual** de la Biblioteca del barrio (media página):

1. Qué copias se hacen, cada cuánto, cuántas se conservan y dónde se guardan (regla 3-2-1).
2. Qué se actualiza automáticamente y qué a mano, y en qué orden.
3. Quién tiene acceso, con qué rol y si usa 2FA.
4. Qué revisas cada mes (Salud del sitio, usuarios, plugins sin uso, una prueba de restauración cada trimestre).
5. A quién llamas y qué haces si la web aparece hackeada.

## 12. Resumen

- El 91 % de las vulnerabilidades está en **plugins**: actualízalos y quita los que no uses.
- Orden seguro: **copia → plugins → temas → núcleo → revisar**.
- **Salud del sitio** te dice qué arreglar primero.
- Copia de **archivos y base de datos**, regla **3-2-1**, siempre una **fuera del servidor**.
- **UpdraftPlus** programa, sube a la nube y **restaura**. Prueba a restaurar.
- **Contraseñas únicas**, **rol mínimo**, borra usuarios sin uso y activa la **verificación en dos pasos**.
- Un solo plugin de seguridad (**Wordfence**), HTTPS, PHP con soporte y `DISALLOW_FILE_EDIT`.
- Si te hackean: contraseñas, **copia limpia**, actualizar y averiguar por dónde entraron.

## 13. Autoevaluación

1. ¿Dónde están la mayoría de las vulnerabilidades de WordPress?
2. ¿En qué orden actualizas una web y qué haces antes?
3. ¿Qué dos partes tiene una copia de seguridad completa?
4. Explica la regla 3-2-1.
5. ¿Para qué sirven los códigos de recuperación de Two Factor?
6. ¿Por qué conviene borrar los plugins y temas que no se usan, aunque estén desactivados?

<details>
<summary>Ver las respuestas</summary>

1. En los plugins (el 91 % de las nuevas en 2025, según Patchstack); el núcleo casi no tiene.
2. Copia de seguridad; después plugins, temas y núcleo; y por último revisar la web.
3. Los archivos (`wp-content`: plugins, temas, subidas) y la base de datos.
4. Tres copias, en dos soportes distintos, y una de ellas fuera del servidor.
5. Para entrar si pierdes el método principal (por ejemplo, el móvil con la app). Cada código sirve una sola vez.
6. Porque su código sigue en el servidor y, si tiene un fallo, se puede atacar igual; además, desactivados no reciben tu atención ni sus actualizaciones.

</details>

---

Fuentes: [Patchstack, State of WordPress Security in 2026](https://patchstack.com/whitepaper/state-of-wordpress-security-in-2026/) · [UpdraftPlus](https://wordpress.org/plugins/updraftplus/) · [Two Factor](https://wordpress.org/plugins/two-factor/) · [Wordfence](https://wordpress.org/plugins/wordfence/) · [Hardening WordPress](https://developer.wordpress.org/advanced-administration/security/hardening/)
