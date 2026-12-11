# Migración de páginas de servicio

La versión 1.3.0 añade una migración explícita para `/envios-internacionales/` y `/contacto/`. Preserva la URL y reutiliza la página publicada si ya existe. Su editor contiene contenedores, encabezados, textos, botones e imágenes de Elementor. El formulario y el rastreo reutilizan sus validaciones actuales en el widget dinámico **Formulario de Trafitambos**.

| Cambio | Archivos |
| --- | --- |
| Conversión, respaldo y reversión | `native-services.php` |
| Renderizado de formularios dinámicos | `native-service-widget.php`, `service-view.php` |
| Estilos de los elementos nativos | `assets/native-services.css`, `assets/service.css` |
| Enlaces, documentos y selección de plantilla | `catalog-view.php`, `elementor-layouts.php`, `trafitambo-landing.php` |

## Aplicación y revisión

Trabaja en una copia de pruebas con Elementor activo, la función **Contenedor** habilitada, PHP con DOM y WP-CLI. Antes de aplicar guarda un respaldo de esa instalación. WordPress conserva además una copia de los metadatos sustituidos por la migración.

```sh
wp trafitambo servicios inspeccionar envios-internacionales
wp trafitambo servicios inspeccionar contacto
wp trafitambo servicios migrar envios-internacionales
wp trafitambo servicios migrar contacto
```

Abre las dos páginas en **Páginas → Editar con Elementor**. Cada título, texto, imagen y botón se puede seleccionar desde el navegador de elementos. La imagen incluye un campo de texto alternativo. El contenido y los ajustes se guardan en la base. Los metadatos SEO se administran en la página con Yoast y las URL canónicas se obtienen de WordPress. [Datos de Elementor](https://developers.elementor.com/docs/data-structure/)

## Reversión

```sh
wp trafitambo servicios revertir envios-internacionales
wp trafitambo servicios revertir contacto
```

La reversión restaura los metadatos previos. Una página creada durante la migración vuelve a borrador. Una página existente conserva su ID y su estado publicado. El documento nativo se conserva en una copia de sus datos por si se vuelve a aplicar la migración. Repetir `migrar` sobre una página ya migrada devuelve su ID.

## Validación

En la copia local, las medidas y posiciones de los encabezados, imágenes, botones y formularios coincidieron antes y después de la migración a 1,200 y 390 px. Las dos páginas conservaron sus URL, mostraron una sola canónica en el dominio de la instalación y recuperaron los metadatos originales al revertir. Se verificó el editor de Elementor y la carga de la integración de Yoast. La revisión de las puntuaciones de legibilidad y SEO sigue pendiente.
