# Reciclaje Cartago — Plataforma Ciudadana de Gestión de Residuos y Centros de Acopio

Aplicación web desarrollada en **PHP**, **Bootstrap 5**, **CSS personalizado** y **JavaScript** orientada a facilitar el acceso a información sobre centros de acopio fijos, campañas mensuales de recolección, preparación de residuos valorizables, solicitudes de recolección y educación ambiental en el **cantón de Cartago, Costa Rica**.

---

## Características principales

* **Inicio (`index.php`)**
  * *Hero* de acceso rápido con métricas del catálogo y accesos directos a centros fijos, campañas mensuales y guía de materiales.
  * Carrusel dinámico con centros y campañas en rotación y ficha de acceso directo.
  * Guía interactiva por pestañas para consultar qué se recibe, qué evitar y consejos prácticos por tipo de residuo (`Papel y cartón`, `Plásticos #1 y #2`, `Vidrio`, `Aluminio y hojalata`).
  * Comprobador interactivo **¿Está listo tu material para llevar?** para validar condiciones de limpieza y entrega antes de salir de casa.
  * Mapa interactivo de Cartago con marcadores/bolitas clicables y actualización en vivo de la información del punto seleccionado.
  * Cinta verde de contacto, notas destacadas del blog y cinta continua animada de centros/campañas con pausa al pasar el cursor.

* **Directorio de Puntos de Acopio (`puntos-acopio.php`)**
  * Búsqueda por nombre, distrito o dirección y filtrado por tipo de establecimiento (`Centros Fijos Permanentes` y `Campañas Mensuales / Móviles`), además de botones de vista rápida.
  * Mapa interactivo ampliado del cantón de Cartago (con referencia de ubicación en Costa Rica) conectado a `public/css/mapa.css` y `public/js/mapa.js`.
  * Tarjetas informativas con horario, teléfono, materiales aceptados y enlace a la ficha técnica de cada punto.

* **Ficha Técnica del Punto (`punto-acopio.php`)**
  * Detalle completo de ubicación, distrito, horario, contacto, enlace a Google Maps, llamada/WhatsApp (cuando aplica), materiales aceptados y sus condiciones específicas de entrega.

* **Solicitudes y Contacto (`contacto.php` + `public/css/contacto.css`)**
  * Modo **Solicitud de recolección a domicilio** con validación de campos obligatorios (nombre, teléfono de 8 dígitos, distrito de Cartago con aviso de cobertura, dirección/señas, selección múltiple de materiales, cantidad, unidad, franja horaria), generación de folio y resumen listo para copiar o enviar por correo.
  * Modo **Reportar punto o sugerencia** para notificar actualizaciones de horarios/centros o enviar comentarios sobre la plataforma.

* **Blog y Guías Verdes (`blog.php` y `articulo.php`)**
  * Catálogo de guías educativas sobre separación en el hogar, aceite usado, residuos electrónicos (RAEE), compostaje, plásticos, pilas, moda circular, economía circular y voluntariado comunitario.
  * Buscador y filtros por categoría en `blog.php`, junto con una barra lateral de lecturas destacadas, etiquetas rápidas y acceso al directorio.
  * Vista de lectura completa en `articulo.php` con puntos clave, copia de enlace, navegación entre artículos y guías relacionadas.

* **Modo Claro y Modo Oscuro**
  * Soporte de tema claro y oscuro mediante `data-bs-theme` y estilos adaptados en las vistas y hojas de estilo.

---

## Estructura del proyecto

```text
.
├── config/
│   └── database.php            # Conexión PDO a la base de datos
├── models/
│   └── PuntoAcopio.php         # Consultas de puntos activos, materiales y filtros
├── public/
│   ├── css/
│   │   ├── styles.css          # Estilos globales, variables verdes y cinta continua
│   │   ├── contacto.css        # Estilos de la vista de solicitudes y contacto
│   │   └── mapa.css            # Estilos del mapa interactivo de Cartago y bolitas
│   ├── img/                    # Imágenes institucionales y de artículos del blog
│   └── js/
│       ├── main.js             # Scripts generales del sitio y formulario de reportes
│       └── mapa.js             # Interactividad del mapa y selección de puntos
├── views/
│   └── layouts/
│       ├── header.php          # Encabezado, navegación principal y selector de tema
│       └── footer.php          # Pie de página institucional
├── index.php                   # Página principal
├── puntos-acopio.php           # Directorio y mapa interactivo de centros/campañas
├── punto-acopio.php            # Ficha técnica individual de un punto de acopio
├── blog.php                    # Listado filtrable de artículos y guías verdes
├── articulo.php                # Lectura detallada de cada artículo
└── contacto.php                # Solicitudes de recolección y reportes ciudadanos