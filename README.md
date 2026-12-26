# E&M Metal Industry, sitio web

HTML, CSS y JavaScript, sin framework ni compilación. Para verlo, abre `index.html`.

## Estructura

| Ruta | Qué es |
|---|---|
| `index.html` | Inicio: hero con video, buscador, categorías, carrusel de favoritos |
| `catalogo.html` | Catálogo con filtros, orden y paginación |
| `aplicaciones.html` | Índice de aplicaciones |
| `aplicacion/aplicacion-*.html` | Una página por aplicación (6) |
| `productos/serie-*.html` | Una ficha por producto (24) |
| `favoritos.html`, `nosotros.html`, `contacto.html` | Resto de páginas |
| `css/site.css` | Todos los estilos |
| `js/config.js` | **Correo, horario y asesores de WhatsApp** |
| `js/productos.js` | Datos que usan el catálogo y los filtros |
| `js/plantillas.js` | Tarjeta de producto e íconos |
| `js/sitio.js` | Menú, hero, carruseles, favoritos y WhatsApp |
| `js/catalogo.js`, `js/producto.js`, `js/favoritos.js` | Lógica de cada página |
| `js/visor3d.js` | Modelo 3D ya empaquetado (Three.js, licencia MIT). Se carga al abrir el modelo |
| `js/fuente-3d/` | Código fuente del visor 3D. El sitio no lo carga; no hace falta subirlo |
| `img/marca/` | Logos e isotipos |
| `img/aplicaciones/` | Fotos de cada aplicación |
| `img/productos/` | Fotos de cada ficha (`serie-*-1.webp` a `-3.webp`) |
| `video/` | Videos e imágenes del hero |
| `fonts/` | Poppins y Barlow Condensed (licencia OFL) |

## Antes de publicar

1. Cambiar nombres y teléfonos de los asesores, correo y horario en `js/config.js`. Son de muestra.
2. El horario también está escrito en el pie de cada página HTML.
3. Revisar dirección y textos en `contacto.html` y `nosotros.html`.
4. Confirmar los productos: series, referencias y medidas son del catálogo de Steinco.
5. Reemplazar las imágenes de `img/productos/serie-*.webp` (modelos 3D) por fotos reales, con el mismo nombre.
6. Quitar del pie la línea "Prototipo: productos, asesores…".

## Cambiar un producto

Los datos están en dos lugares: `js/productos.js` (catálogo y filtros) y su ficha `productos/serie-*.html`.
Las tarjetas del inicio y de "También te puede servir" también están escritas en el HTML.

## Pasar a Laravel

- Encabezado, pie y panel de WhatsApp se repiten en todas las páginas: van en un layout Blade.
- Las 24 fichas comparten estructura: una sola vista `producto.blade.php` y una tabla `productos` con los campos de `js/productos.js`.
- `css`, `js`, `img`, `fonts`, `video`, `productos` y `aplicacion` van en `public/`.
- Favoritos se guarda en el navegador del visitante (localStorage).
