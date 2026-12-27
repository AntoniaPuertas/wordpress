# Lección 12: Plugins esenciales y cómo elegirlos

*Tutorial de WordPress · Bloque 4: Administración · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [sitio de práctica en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-12.json) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Con esta lección empieza el bloque 4, dedicado a mantener una web en marcha. Al acabar sabrás:

- Explicar qué es un **plugin** y en qué se diferencia de un tema.
- Manejar la pantalla **Plugins**: activar, desactivar, borrar y actualizar.
- Buscar plugins en el **directorio oficial** desde el escritorio.
- **Elegir** un plugin fiable revisando su ficha.
- Instalar y configurar un plugin real: un **formulario de contacto** para la Biblioteca.
- Conocer los **plugins esenciales** de cada tipo y los riesgos de instalar demasiados.

Duración: 75 minutos. Necesitas: el enlace de Playground de la práctica guiada (la Biblioteca al terminar la lección 11).

## 1. Qué es un plugin

Un **plugin** es un paquete de código que añade una función a WordPress: un formulario de contacto, copias de seguridad, una tienda online o un mapa. El **tema** decide cómo se ve la web; los **plugins** deciden qué puede hacer.

> **Idea clave:** cada plugin es código de otra persona que se ejecuta en tu web. Instala solo los que necesites, de autores fiables, y mantenlos actualizados. Menos plugins significa menos fallos, menos riesgos y una web más rápida.

Si cambias de tema, los plugins siguen funcionando. Si desactivas un plugin, desaparece su función, pero el resto de la web sigue en pie.

## 2. La pantalla Plugins

*Figura 1. Plugins › Plugins instalados, con Contact Form 7 ya activo.*

![Pantalla Plugins](img/01-plugins.png)

1. **Añadir plugin** abre el buscador del directorio oficial.
2. Los filtros: **Todos**, **Activo**, **Inactivo** y **Actualizaciones automáticas desactivadas**.
3. Un plugin **activo** tiene fondo azul claro y los enlaces **Ajustes** y **Desactivar**.
4. Un plugin **inactivo** muestra **Activar** y **Borrar**. Hello Dolly viene de ejemplo con WordPress y no sirve para nada en una web real.
5. **Activar las actualizaciones automáticas**: WordPress instalará las versiones nuevas del plugin sin que tengas que hacerlo tú.
6. Muchos plugins añaden su **propio menú** al escritorio. Contact Form 7 añade **Contacto** (no lo confundas con la página Contacto).

## 3. Buscar en el directorio de plugins

El **directorio de plugins** de WordPress.org reúne más de 81 000 plugins gratuitos, que el equipo de WordPress revisa antes de publicarlos. Desde el escritorio puedes buscar e instalar sin salir de tu web.

*Figura 2. Plugins › Añadir plugin.*

![Pantalla Añadir plugins](img/02-anadir.png)

1. **Subir plugin** instala un archivo .zip que hayas descargado (por ejemplo, un plugin de pago).
2. Pestañas **Destacados**, **Populares**, **Recomendados** y **Favoritos**.
3. El **buscador**: escribe lo que necesitas, no el nombre de un plugin («formulario de contacto», «copias de seguridad»).
4. Cada tarjeta resume los datos que ayudan a elegir: valoraciones, última actualización, instalaciones activas y compatibilidad.

*Figura 3. Resultados de buscar «formulario de contacto».*

![Resultados de la búsqueda](img/03-busqueda.png)

1. La búsqueda devuelve cientos de resultados: hay que saber elegir.
2. **Instalar ahora** descarga el plugin en tu web (todavía no lo activa).
3. **Más detalles** abre la ficha completa.
4. Contact Form 7: más de 10 millones de instalaciones activas, actualizado hace 2 semanas y compatible con tu versión.

## 4. Cómo elegir un plugin

Antes de instalar, abre **Más detalles** y revisa la ficha.

*Figura 4. La ficha de Contact Form 7.*

![Ficha del plugin](img/04-ficha.png)

1. Pestañas **Descripción**, **Instalación**, **FAQ**, **Registro de cambios**, **Capturas de pantalla** y **Valoraciones**.
2. Versión de WordPress y de PHP que **necesita** y versión con la que es **compatible**.
3. **Puntuación** media y número de valoraciones.
4. **Instalar ahora**, también desde la ficha.

Usa esta lista de comprobación:

| Mira… | Buena señal | Mala señal |
| --- | --- | --- |
| Última actualización | En los últimos meses | Hace más de un año |
| Compatible con | Tu versión de WordPress | Versiones antiguas o «no probado» |
| Instalaciones activas | Miles o millones | Muy pocas, salvo que sea nuevo y de un autor conocido |
| Valoraciones | 4 o 5 estrellas con muchas opiniones | Pocas opiniones o quejas recientes |
| Soporte | El foro responde a las dudas | Preguntas sin respuesta |
| Versión gratuita | Hace lo que necesitas | Todo lo útil es de pago |

> **Cuidado:** no instales nunca plugins de pago «gratis» descargados de webs no oficiales (los llamados *nulled*). Suelen llevar código malicioso. Descarga solo del directorio oficial o de la web del autor.

## 5. Instalar y activar

Instalar y activar son **dos pasos**. Instalar copia los archivos en tu web; activar pone el plugin en marcha.

*Figura 5. Después de instalar, el botón cambia a Activar.*

![Botón Activar](img/05-activar.png)

1. Pulsa **Activar**. WordPress te lleva a la pantalla Plugins con el aviso «Plugin activado» (figura 1).

Algunos plugins son **complementos** de otro.

*Figura 6. Complementos que necesitan otro plugin.*

![Se necesitan plugins adicionales](img/06-dependencias.png)

1. En la tarjeta aparece **Se necesitan plugins adicionales** y el nombre del plugin principal (aquí, Flamingo).
2. El botón **Instalar ahora** está desactivado hasta que el plugin principal esté instalado y activo.

## 6. Usar el plugin: el formulario de contacto

Cada plugin se configura a su manera. Contact Form 7 crea al activarse un formulario de ejemplo y su propio menú.

*Figura 7. Contacto › Escritorio de Contact Form 7.*

![Escritorio de Contact Form 7](img/07-cf7-escritorio.png)

1. El menú **Contacto**: Escritorio, Formularios de contacto, Añadir formulario de contacto e Integración.
2. **Formulario de contacto 1**, creado automáticamente.
3. Contact Form 7 **no guarda los mensajes**: los envía por correo. Para tener una copia en el escritorio recomienda otro plugin, **Flamingo**.

*Figura 8. El editor del formulario.*

![Editar formulario de contacto](img/08-cf7-formulario.png)

1. El **título** del formulario. Solo lo ves tú: ponle un nombre claro, como «Contacto de la Biblioteca».
2. Pestañas **Formulario**, **Correo** (a quién llegan los mensajes), **Mensajes** (textos de aviso) y **Ajustes adicionales**.
3. Botones para añadir campos: texto, correo electrónico, teléfono, fecha, casillas…
4. La **plantilla del formulario**. Cada campo es una etiqueta entre corchetes, como `[email* your-email]`. El asterisco indica que es obligatorio.
5. **Guardar**.

Para mostrar el formulario, edita la página **Contacto** e inserta el bloque **Contact Form 7** (escribe `/contact form` en un bloque vacío).

*Figura 9. El bloque Contact Form 7 en la página Contacto.*

![Bloque Contact Form 7](img/09-bloque-formulario.png)

1. El bloque que añade el plugin.
2. **Selecciona un formulario de contacto**: elige «Contacto de la Biblioteca» y guarda la página.

*Figura 10. El formulario en la web.*

![Formulario en la página Contacto](img/10-contacto-web.png)

1. Los campos del formulario, con el estilo del tema.
2. El botón **Enviar**.

> **Consejo:** en Playground los correos no salen de verdad. En un hosting real, prueba siempre el formulario enviándote un mensaje. Si no llega, el problema suele ser el correo del servidor y se arregla con un plugin SMTP (por ejemplo, WP Mail SMTP).

## 7. Plugins esenciales por necesidad

No hace falta instalarlos todos. Elige **uno por necesidad**, y solo si la web lo necesita. Datos del directorio a 6 de diciembre de 2026:

| Necesidad | Plugins habituales | Instalaciones activas | Se ve en |
| --- | --- | --- | --- |
| Formularios | Contact Form 7, WPForms | 10+ millones, 5+ millones | Esta lección |
| Antispam | Akismet (gratis para webs personales) | 5+ millones | Esta lección |
| Copias de seguridad | UpdraftPlus | 4+ millones | Lección 14 |
| Seguridad | Wordfence Security | 5+ millones | Lección 14 |
| SEO | Yoast SEO, Rank Math | 10+ millones, 4+ millones | Lección 15 |
| Caché y velocidad | LiteSpeed Cache (según el hosting) | 7+ millones | Lección 15 |
| Migrar la web | All-in-One WP Migration | 5+ millones | Lección 16 |
| Duplicar entradas y páginas | Yoast Duplicate Post | 3+ millones | Ejercicio |
| Maquetador visual | Elementor | 10+ millones | Lección 13 |

> **Cuidado:** dos plugins que hacen lo mismo (dos de caché, dos de SEO, dos de seguridad) suelen chocar entre sí. Nunca tengas dos activos del mismo tipo.

## 8. Mantener los plugins

- **Actualizar**: cuando hay versión nueva, la pantalla Plugins lo avisa y el menú Escritorio › Actualizaciones muestra un número. Actualiza pronto: muchas versiones corrigen fallos de seguridad. Haz antes una copia de seguridad (lección 14).
- **Actualizaciones automáticas**: actívalas en los plugins de confianza.
- **Desactivar** apaga el plugin pero conserva sus archivos y ajustes. Es el primer paso para encontrar un fallo: si la web falla tras instalar algo, desactiva los plugins de uno en uno hasta dar con el culpable.
- **Borrar** solo aparece en plugins inactivos. Elimina los archivos y, en muchos casos, sus datos. Borra lo que no uses: un plugin inactivo también puede tener fallos de seguridad.

## 9. Práctica guiada

Abre el sitio de la lección (la Biblioteca al terminar la lección 11): [Abrir la Biblioteca del barrio en Playground](https://playground.wordpress.net/?mode=seamless&blueprint-url=https://raw.githubusercontent.com/AntoniaPuertas/wordpress/main/playground/leccion-12.json). Se abre en la pantalla Plugins.

**Parte A · Recorrer la pantalla**

1. Observa el plugin **Hello Dolly**: está inactivo. Fíjate en los enlaces Activar y Borrar.

**Parte B · Buscar y elegir**

2. Pulsa **Añadir plugin** y escribe «formulario de contacto» en el buscador.
3. En la tarjeta de **Contact Form 7**, pulsa **Más detalles**. Anota la versión, la última actualización, la compatibilidad y las instalaciones activas.
4. Compara con la tarjeta de otro plugin de la lista. ¿Cuál elegirías y por qué?

**Parte C · Instalar y activar**

5. Cierra la ficha y pulsa **Instalar ahora** en Contact Form 7. Espera a que el botón cambie a **Activar** y púlsalo.
6. Comprueba que aparece el menú **Contacto** en el escritorio.

**Parte D · Configurar el formulario**

7. **Contacto › Formularios de contacto** › «Formulario de contacto 1».
8. Cambia el título por «Contacto de la Biblioteca» y pulsa **Guardar**.

**Parte E · Mostrar el formulario**

9. **Páginas** › **Contacto**. Haz clic al final del párrafo, pulsa Intro y escribe `/contact form`. Elige **Contact Form 7**.
10. En el bloque, selecciona «Contacto de la Biblioteca» y pulsa **Guardar**.
11. Pulsa **Ver la página** en la barra superior y comprueba el formulario.

**Parte F · Limpiar**

12. Vuelve a **Plugins** y **borra Hello Dolly** (Borrar › Aceptar).
13. Activa las **actualizaciones automáticas** de Contact Form 7.

## 10. Ejercicio

1. Busca e instala **Flamingo** (del mismo autor que Contact Form 7). Envía un mensaje desde el formulario y búscalo en el escritorio, en **Flamingo › Mensajes entrantes**.
2. Añade un campo **teléfono** opcional al formulario «Contacto de la Biblioteca» y comprueba que se ve en la web.
3. Instala **Yoast Duplicate Post** y duplica la página Contacto. Después, borra la copia.
4. Revisa la ficha de dos plugins de copias de seguridad y escribe cuál elegirías con la lista de comprobación del apartado 4. **No los instales todavía**: lo harás en la lección 14.
5. Desactiva Yoast Duplicate Post y bórralo. ¿Qué diferencia notas entre desactivar y borrar?

<details>
<summary>Ver la solución</summary>

- Plugins › Añadir plugin › «Flamingo» › Instalar ahora › Activar. En la página Contacto, rellena y envía el formulario. Flamingo añade su propio menú con **Libreta de direcciones** y **Mensajes entrantes**. Guarda una copia de cada mensaje aunque el correo no llegue a salir (como ocurre en Playground).
- Contacto › Formularios de contacto › «Contacto de la Biblioteca». Coloca el cursor antes de `[submit "Enviar"]`, pulsa el botón **teléfono**; en la ventana que se abre deja sin marcar la casilla de campo obligatorio e inserta la etiqueta. Rodea la etiqueta con `<label> Teléfono (opcional) … </label>` como los demás campos y guarda.
- Tras activar Yoast Duplicate Post, en Páginas aparecen los enlaces **Clonar** y **Nuevo borrador** al pasar el ratón por cada página. La copia se crea como borrador; muévela a la papelera.
- Por ejemplo, UpdraftPlus: actualización reciente, más de 4 millones de instalaciones activas, compatible y con muy buenas valoraciones.
- Desactivar quita los enlaces Clonar y Nuevo borrador, pero el plugin sigue en la lista. Borrar lo elimina de la lista y de la web.

</details>

## 11. Resumen

- Un **plugin** añade funciones; el **tema** decide el aspecto.
- **Plugins › Añadir plugin** busca en el directorio oficial. Busca por necesidad, no por nombre.
- Antes de instalar, revisa la ficha: **última actualización**, **compatibilidad**, **instalaciones activas**, **valoraciones** y **soporte**.
- Instalar y **activar** son dos pasos distintos.
- Muchos plugins añaden su propio menú; los formularios se insertan con un **bloque**.
- Un plugin por necesidad. Nunca dos del mismo tipo activos a la vez.
- **Actualiza** pronto, **desactiva** para buscar fallos y **borra** lo que no uses.

## 12. Autoevaluación

1. ¿Qué diferencia hay entre un tema y un plugin?
2. Nombra cuatro datos de la ficha de un plugin que te ayudan a decidir si es fiable.
3. ¿Qué diferencia hay entre instalar y activar un plugin?
4. Tras instalar un plugin, la web muestra un error. ¿Qué haces primero?
5. ¿Por qué no conviene tener dos plugins de caché activos?
6. ¿Qué diferencia hay entre desactivar y borrar un plugin?

<details>
<summary>Ver las respuestas</summary>

1. El tema decide cómo se ve la web; un plugin añade funciones. Si cambias de tema, los plugins siguen funcionando.
2. Por ejemplo: la última actualización, la compatibilidad con tu versión de WordPress, las instalaciones activas, las valoraciones y si el foro de soporte responde.
3. Instalar copia los archivos en la web; activar pone el plugin en marcha. Un plugin instalado pero inactivo no hace nada.
4. Desactivar el plugin que acabas de instalar. Si el error desaparece, ya sabes quién lo causaba.
5. Porque hacen lo mismo de formas distintas y suelen chocar entre sí, lo que puede romper la web o hacerla más lenta.
6. Desactivar lo apaga, pero conserva archivos y ajustes para volver a activarlo. Borrar elimina los archivos y, a menudo, sus datos.

</details>
