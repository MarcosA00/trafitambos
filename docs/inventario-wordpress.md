# Inventario de Trafitambo Landing

## Rutas y componentes

| Vista | Ruta pública actual | Origen |
| --- | --- | --- |
| Inicio | `/` | Página asignada como portada y bloques en `index.html` |
| Catálogo | `/?linea=todos` | `catalog-view.php`, `catalog.php`, `catalog-filters.php` |
| Filtros por familia | `/?linea=todos&familia=solares`, `verde` o `estandar` | Catálogo compartido, con compatibilidad 301 para las URL antiguas |
| Trafitambo Verde | `/producto/trafitambo-verde/` | `green-product.php`, `green-product-seo.php` |
| 112 S | `/?linea=solares/base-de-llanta-solar` | `catalog-view.php`, `solar-detail-info.php` |
| Otros modelos solares | `/?linea=solares/{modelo}` | `trafitambo-solar`, `trafitambo-luminoso`, `trafitambo-117-solar`, `premium-solar`, `flecha-solar` |
| Modelos estándar | `/?linea=estandar/{modelo}` | `dos-reflejantes`, `clasico`, `trafisit-105`, `r-trafisit-122`, `azul`, `amarillo`, `tres-reflejantes` |
| Luz sincronizada | `/#luz-sincronizada` | Sección de Inicio |
| Envíos y rastreo | `/envios-internacionales/` | `service-view.php`, `service-actions.php` |
| Contacto | `/contacto/` | `service-view.php`, `service-actions.php` |
| Carrito y pago | Permalinks de WooCommerce | `purchase.php`, `checkout.php` y páginas de WooCommerce |

El plugin resuelve `linea` y las rutas especiales antes de elegir el documento. El catálogo utiliza los SKU para enlazar el inventario, los precios y las variaciones de WooCommerce. Envíos resuelve el estado de un pedido con WooCommerce y Contacto envía el formulario con WordPress. El tema comercial se monta en `template.php` y `wp-view.php`. El backup local registra Inicio como página `119`. Los diseños de las demás vistas se guardan en la biblioteca de Elementor.

## Widgets actuales

| Vista | Widgets de Trafitambos |
| --- | --- |
| Inicio | Portada del 112 S, Celda solar, Base de llanta, Modelos solares, Luz intermitente, Experiencia Multiseñal y Fabricación |
| Catálogo | Catálogo y filtros |
| Trafitambo Verde | Portada y características, Galería y cotización |
| Fichas | Demostración y ficha del 112 S, Ficha de producto |
| Envíos | Portada de envíos, Rastreo de pedidos |
| Contacto | Portada de contacto, Formulario y atención al cliente |

`elementor-layouts.php` vincula los documentos mediante `_trafitambo_layout_route`. Cada widget usa `layout_route` para obtener contenido fuente, conserva controles editables en `_elementor_data` y utiliza el renderizador original. `elementor-layout-widget.php` declara estos controles. El shortcode `[trafitambo_inicio]` permite abrir la portada en instalaciones con la configuración anterior.

Los títulos, textos y algunas imágenes se pueden cambiar desde **Herramientas → Diseños de Trafitambos**. El orden, la visibilidad responsive y los ajustes de cada bloque se administran en su documento. En esta arquitectura los elementos que viven dentro de un widget personalizado se editan con sus controles, y los metadatos SEO de las rutas virtuales dependen de las reglas de `template.php`. La ficha verde tiene su propio bloque de metas para evitar duplicados con Yoast.

## Equivalencias para la migración nativa

| Contenido original | Destino | Dependencia que debe conservarse |
| --- | --- | --- |
| Encabezados y párrafos | Heading y Text Editor | Jerarquía semántica, contraste, tipografía y anclajes |
| Enlaces comerciales | Button o Text Editor | URL y anclas, foco por teclado y clases visuales |
| Imagen editorial | Image | Texto alternativo, proporción y recorte |
| Estructura de secciones | Containers | Anchos, breakpoint, columnas y contexto sticky |
| Especificaciones del 112 S | Accordion, si conserva el comportamiento | Orden, fichas oficiales y accesibilidad |
| Video por scroll, bandas reflejantes y luz sincronizada | Widgets especializados | `landing.js`, `solar-detail.js`, clips y selectores de fase |
| Cards del producto Verde y carruseles con transición | Widgets especializados | `green-product.js`, galería y anclas de secciones |
| Productos, filtros y formularios | Widgets dinámicos | `catalog-filters.js`, `commerce.js`, consultas de WooCommerce y validación del servidor |

Al migrar un documento, identifica primero cualquier página o producto de WooCommerce que ya tenga su ruta. Conserva su ID, SEO, revisiones y datos comerciales. Usa un permalink para las nuevas páginas y una redirección individual si cambia la URL pública. Los enlaces de familias siguen apuntando al catálogo general con el filtro activado y Luz sincronizada sigue enlazada como sección de Inicio. [Datos nativos de Elementor](https://developers.elementor.com/docs/data-structure/)

La validación nativa requiere abrir cada documento y comprobar que Yoast analiza el contenido editorial guardado en sus widgets. Los componentes dinámicos con texto propio pueden necesitar la API de análisis si ese texto visible queda fuera de la integración. [API de análisis de contenido de Yoast](https://developer.yoast.com/customization/yoast-seo/adding-custom-data-analysis/)

La primera migración nativa cubre Envíos y Contacto y está documentada en [Migración de páginas de servicio](migracion-servicios.md).
