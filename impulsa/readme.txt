=== Impulsa ===
Contributors: impulsa
Requires at least: 6.6
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.2.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Tema para empresas de ingeniería civil y construcción, con portada por secciones.

== Instalación ==

1. Apariencia › Temas › Añadir nuevo › Subir tema › selecciona impulsa.zip › Instalar › Activar.
2. Ajustes › Enlaces permanentes › Guardar (una vez), para que funcionen las URLs de /proyectos/.
3. Ajustes › Lectura › “Una página estática”: elige una página como portada y otra como página de entradas (Blog).
   (La portada del tema se muestra igualmente aunque no lo hagas.)
4. Apariencia › Personalizar › Identidad del sitio: sube tu logo (SVG o PNG con fondo transparente, versión clara).
5. Apariencia › Personalizar › Opciones de Impulsa: textos, enlaces, colores y qué secciones mostrar.
6. Apariencia › Menús:
   - “Menú principal”: admite submenús de un nivel (p. ej. Servicios › Edificaciones, Obras viales…).
     Un elemento “Enlace personalizado” con URL “#” abre su submenú al hacer clic.
   - “Pie · Empresa”, “Pie · Servicios”, “Pie · Legal”: el nombre del menú se usa como título de la columna.
7. Apariencia › Widgets › “Pie · Franja de certificaciones”: certificaciones ISO, registros, sellos de calidad.

== Portada editable (secciones como bloques) ==

Apariencia › Portada editable › “Crear portada editable”. Crea la página “Inicio” hecha con secciones,
copiando los textos que tengas en Personalizar, y la pone como portada. Opcionalmente convierte los
proyectos y testimonios de ejemplo en entradas reales (menús “Proyectos” y “Testimonios”).

Después, en Páginas › Inicio:
* Clic en una sección → sus textos y elementos se editan en el panel derecho (pestaña “Bloque”).
* Listas (columnas, etapas, proyectos, cifras, filas, logos, testimonios): Añadir, flechas para ordenar,
  icono de copia para duplicar, papelera para quitar.
* “+” › Secciones Impulsa: Hero con plano, Servicios, Proceso de obra, Proyectos ejecutados, Cifras,
  ¿Qué necesita tu proyecto?, Testimonios, Muro de clientes, Imagen y texto, Banda de llamada a la acción
  y Sección libre (admite cualquier bloque: texto, imágenes, columnas, video…).
* Las secciones se mueven con las flechas de su barra y se quitan con ⋮ › Eliminar. Se pueden repetir.
* Proyectos y Testimonios: “Automático” muestra los publicados en su menú; “Escribirlos aquí” usa la
  lista del propio bloque.
* Cada sección tiene “Apariencia y enlace”: fondo y un ID para enlazarla desde el menú (#proyectos).
* Las secciones también sirven en cualquier otra página (página a todo el ancho).

Con la portada en bloques, Personalizar conserva colores, cabecera, banda final y pie.

== Proyectos y bloque Clúster ==

Cada proyecto es una página con su propia dirección, imagen destacada, ficha y contenido:
* Menú “Proyectos” › Añadir proyecto: título, contenido (texto, galería de fotos…), imagen destacada,
  extracto (frase bajo el título) y caja “Detalles” (cifra clave, tipo de obra, cliente, ubicación, año).
* También sirve una página normal: crea una página “Proyectos” u “Obras” y, dentro de ella
  (Atributos de página › Superior), una página por obra. Rellena su “Ficha de proyecto” para que tenga
  el diseño de proyecto.

La página de cada proyecto muestra la imagen destacada como cabecera, la ficha, el contenido y
“Otros proyectos” al final.

Bloque “Clúster” (el mismo de Inforcivil/Orbital, con el mismo nombre: los clústeres creados allí
funcionan aquí). Muestra tarjetas con la imagen destacada que enlazan a cada página. Fuentes:
Proyectos (elegidos a mano), Todos los proyectos, Páginas hijas, Páginas, Entradas, Categorías,
Etiquetas y Enlaces personalizados. Columnas, destacados, orden, títulos, imagen y enlaces en el panel
derecho; en cada tarjeta se puede cambiar la imagen, el título o el enlace.

La sección “Proyectos ejecutados” de la portada lleva un Clúster dentro (por defecto: todos los
proyectos). Haz clic en las tarjetas y en “Cambiar fuente” para elegir otros.

== Contenido ==

* Proyectos (menú lateral “Proyectos”): título = nombre de la obra; imagen destacada = foto de la obra;
  caja “Detalles” = tipo de obra (define el dibujo si no hay foto), cliente o modalidad, cifra clave
  (8.4 km, 1,200 m³, 4 pisos…), qué indica la cifra, ubicación y año de entrega. El orden se controla con “Orden”.
  Con 2 o 5 proyectos en portada, el primero se muestra en formato ancho para que la cuadrícula quede completa.
* Testimonios (menú “Testimonios”): título = nombre; contenido = cita; imagen destacada = foto; “Detalles” = cargo y empresa.
* Mientras no publiques proyectos o testimonios, la portada muestra contenido de ejemplo
  (o conviértelo en contenido real desde Apariencia › Portada editable).
* Plantilla de página “Lienzo”: solo cabecera y pie, para páginas de servicio hechas con bloques.

== Portada ==

Hero con plano de elevación (ejes, cotas y cajetín editables en Personalizar › Portada: Hero),
Servicios (5 columnas), Proceso de obra (4 etapas), Proyectos ejecutados, ¿Qué necesita tu proyecto?,
Testimonios, Clientes, Trabaja con nosotros y banda final de cotización. Cada sección se puede ocultar.

== Clientes / logos ==

Personalizar › Portada: Clientes. Una línea por cliente con el formato:
Nombre | https://tusitio.com/wp-content/uploads/logo.svg
Sin URL se muestra el nombre como texto. En el hero los logos se muestran en blanco; en el muro, en gris.

== Créditos ==

* Tipografía Archivo (SIL Open Font License), vía Google Fonts.
* Iconos SVG propios del tema (GPL).
