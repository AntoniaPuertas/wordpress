# Lección 4: Ajustes básicos, usuarios y roles

*Tutorial de WordPress · Bloque 1: Fundamentos · Versión de referencia: WordPress 7.2*

> **Materiales:** [presentación (PDF)](presentacion.pdf) · [chuleta para imprimir (PDF)](chuleta.pdf) · [índice del curso](../../README.md)

> **Capturas:** algunas son de WordPress 7.1. En la 7.2 cambian los iconos y algún detalle, pero los pasos en WordPress son los mismos.

## Objetivos

Al terminar esta lección tendrás tu sitio configurado y sabrás dar acceso a otras personas con el permiso justo.

- Configurar el título, el idioma, la zona horaria y el formato de fecha.
- Elegir qué muestra la página de inicio.
- Elegir una estructura de enlaces permanentes clara y buena para el SEO.
- Conocer los cinco roles de usuario y crear usuarios nuevos.

**Duración:** 60 minutos. **Necesitas:** tu sitio de Playground o tu entorno local.

## 1. Ajustes generales

En *Ajustes › Generales* están los datos básicos del sitio. Es lo primero que conviene revisar tras instalar WordPress.

1. **Título del sitio:** el nombre que aparece en la cabecera y en la pestaña del navegador.
2. **Descripción corta:** una frase que explica de qué trata el sitio. Algunos temas la muestran bajo el título.
3. **Icono del sitio:** la imagen de la pestaña del navegador. Debe ser cuadrada y de al menos 512 × 512 píxeles.
4. **Correo de administración:** recibe los avisos del sitio. Si lo cambias, WordPress pide confirmarlo.
5. **Miembros y perfil por defecto:** permite que cualquiera se registre y con qué rol. Déjalo desmarcado salvo que lo necesites.
6. **Idioma del sitio:** el idioma del panel y de los textos del tema.
7. **Zona horaria:** elige una ciudad (por ejemplo, Madrid) para que las fechas de publicación sean correctas.

Más abajo están el formato de fecha, el de hora y el día en que empieza la semana. Termina siempre con **Guardar cambios**, al final de la página.

![Ajustes generales](img/01-generales.png)

*Figura 1. Ajustes generales.*

> Las direcciones de WordPress y del sitio (URL) no se tocan salvo que sepas lo que haces: un error aquí puede dejar el sitio inaccesible.

En el menú *Ajustes* verás también **Conectores**, una pantalla nueva de WordPress 7. No la necesitamos todavía.

## 2. Ajustes de lectura

En *Ajustes › Lectura* decides qué ve el visitante al entrar en tu web.

1. **Tu página de inicio muestra:** *Tus últimas entradas* (un blog) o *Una página estática*, como la portada de una empresa. Con página estática eliges cuál es la de inicio y cuál la del blog.
2. **Número de entradas por página:** cuántas entradas aparecen en el blog y en los archivos antes de pasar a la página siguiente.
3. **Visibilidad en los motores de búsqueda:** la misma casilla de la instalación. Debe estar **desmarcada** cuando publiques el sitio.
4. **Guardar cambios.**

![Ajustes de lectura](img/02-lectura.png)

*Figura 2. Ajustes de lectura.*

Las opciones de *feed* deciden cuántas entradas y cuánto texto se envían a los lectores de noticias (RSS).

## 3. Enlaces permanentes

Un **enlace permanente** (*permalink*) es la dirección fija de cada entrada o página. Se elige en *Ajustes › Enlaces permanentes* y conviene decidirlo **antes de publicar contenido**, porque cambiarlo después rompe los enlaces que ya se hayan compartido.

1. **Simple:** `misitio.com/?p=123`. No dice nada del contenido; evítalo.
2. **Día y nombre:** `misitio.com/2026/12/04/mi-entrada/`. Es la opción que trae WordPress al instalarse.
3. **Nombre de la entrada:** `misitio.com/mi-entrada/`. Corta, clara y recomendada para la mayoría de sitios.
4. **Estructura personalizada:** combina etiquetas como `%category%` y `%postname%`.

![Enlaces permanentes](img/03-enlaces-permanentes.png)

*Figura 3. Ajustes de los enlaces permanentes.*

**Recomendación del curso:** elige *Nombre de la entrada* y guarda los cambios. La propia pantalla explica que incluir `%postname%` hace los enlaces más comprensibles y ayuda al posicionamiento en buscadores.

## 4. Usuarios y roles

Cada persona que entra al panel tiene su propio usuario, y cada usuario tiene un **rol** (WordPress lo llama *perfil*) que decide qué puede hacer. La regla de oro: **da a cada persona el rol más bajo que le permita hacer su trabajo**.

| Rol | Qué puede hacer | Ejemplo |
| --- | --- | --- |
| Administrador | Todo: ajustes, temas, plugins, usuarios y contenido | La persona responsable del sitio |
| Editor | Publicar y editar cualquier entrada o página, y moderar comentarios | Jefe de redacción |
| Autor | Publicar y editar sus propias entradas y subir imágenes | Redactor habitual |
| Colaborador | Escribir y editar sus entradas, pero no publicarlas ni subir archivos | Colaborador externo |
| Suscriptor | Solo gestionar su perfil | Lector registrado |

### La lista de usuarios

En *Usuarios › Todos los usuarios* ves a todas las personas con acceso. Desde aquí puedes añadir usuarios (1), cambiar el rol de varios a la vez con *Cambiar perfil a…* (2) y consultar el rol de cada uno en la columna *Perfil* (3).

![Lista de usuarios](img/04-usuarios.png)

*Figura 4. Lista de usuarios.*

### Añadir un usuario

1. **Nombre de usuario:** obligatorio y no se puede cambiar después.
2. **Correo electrónico:** obligatorio; cada usuario necesita uno distinto.
3. **Contraseña:** usa *Generar contraseña* para crear una segura.
4. **Enviar aviso al usuario:** le manda un correo con los datos de su cuenta.
5. **Perfil:** elige el rol.
6. Pulsa **Añadir usuario**.

![Añadir usuario](img/05-anadir-usuario.png)

*Figura 5. Formulario para añadir un usuario.*

## 5. Práctica guiada

Hazla en tu sitio de pruebas. Tardarás unos 20 minutos.

- [ ] En *Ajustes › Generales*, pon el título «Biblioteca del barrio» y una descripción corta.
- [ ] Comprueba que el idioma es Español y la zona horaria, Madrid. Guarda los cambios.
- [ ] En *Ajustes › Enlaces permanentes*, elige *Nombre de la entrada* y guarda.
- [ ] Abre la entrada *¡Hola, mundo!* en la portada y comprueba que su dirección termina en `/hola-mundo/`.
- [ ] En *Usuarios › Añadir usuario*, crea a «laura» con el rol Editor y a «pablo» con el rol Colaborador (correos de ejemplo: laura@example.com y pablo@example.com).
- [ ] Cierra sesión y entra como «pablo»: comprueba qué menús ves y que no puedes publicar.

## 6. Ejercicio

La biblioteca abrirá su web con este equipo. Decide el rol de cada persona y justifícalo en una línea:

1. La directora, que se encarga de todo el sitio.
2. Un bibliotecario que revisa y publica las noticias de todos.
3. Una voluntaria que escribe reseñas de libros, pero alguien debe revisarlas antes de publicarlas.
4. Los socios que quieren recibir avisos y comentar.

Después, configura en *Ajustes › Lectura* una página estática de inicio. Si aún no tienes páginas, usa la *Página de ejemplo*.

## Resumen

- *Ajustes › Generales*: título, descripción, idioma, zona horaria y formato de fecha.
- *Ajustes › Lectura*: blog o página estática en la portada; visibilidad en buscadores.
- *Ajustes › Enlaces permanentes*: elige *Nombre de la entrada* antes de publicar contenido.
- Hay cinco roles: Administrador, Editor, Autor, Colaborador y Suscriptor.
- Da a cada persona el rol más bajo que le permita hacer su trabajo.

## Autoevaluación

1. ¿Dónde cambias la zona horaria del sitio?
2. ¿Qué opción de *Lectura* usarías para la web de una empresa con portada fija?
3. ¿Por qué conviene elegir los enlaces permanentes antes de publicar?
4. ¿Qué diferencia hay entre un Autor y un Colaborador?
5. ¿Qué rol darías a alguien que solo debe comentar?

<details>
<summary>Soluciones</summary>

1. En *Ajustes › Generales › Zona horaria*.
2. *Tu página de inicio muestra › Una página estática*.
3. Porque cambiarlos después rompe los enlaces que ya se han compartido.
4. El Autor puede publicar sus entradas y subir archivos; el Colaborador no.
5. Suscriptor.

</details>

## Fuentes

- Capturas tomadas en WordPress 7.1.5 (Playground) el 4 de diciembre de 2026.
- [Documentación de WordPress: roles y capacidades](https://wordpress.org/documentation/article/roles-and-capabilities/)
- [Documentación de WordPress: enlaces permanentes](https://wordpress.org/documentation/article/customize-permalinks/)
