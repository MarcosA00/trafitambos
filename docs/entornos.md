# Instalación entre entornos

## Repositorio y artefactos

El ZIP se genera desde un commit de Git. La rama `staging` se usa para validar en `p.trafitambo.com.mx`. La rama `main` identifica las versiones aprobadas para `trafitambo.com.mx`. En GitHub, el flujo **Validar y empaquetar Trafitambo Landing** adjunta un ZIP por commit. El mismo empaquetado se puede ejecutar desde Windows, macOS o Linux con Git y Node.

```sh
node scripts/package-plugin.cjs staging
node scripts/package-plugin.cjs main
```

El comando indica el archivo creado en `dist/`. Se puede pasar un SHA completo en lugar de una rama. El ZIP contiene una sola carpeta `trafitambo-landing/` con su PHP, CSS, JavaScript, fuentes e imágenes.

Si hay un repositorio privado que ya administra el equipo, usa su URL como remoto `origin`. La validación de GitHub Actions funciona sin secretos. Conserva los permisos de publicación y administración dentro de cada instalación de WordPress.

## Actualización de archivos

1. Guarda el respaldo de la instalación destino y conserva el ZIP de la versión anterior.
2. Verifica el dominio del panel y la rama del paquete. En WordPress, abre **Plugins → Añadir plugin → Subir plugin**.
3. Instala el ZIP y elige **Reemplazar el actual con el subido**. Verifica el número de versión antes de confirmar.
4. Abre **Herramientas → Diseños de Trafitambos** para revisar las plantillas, y comprueba Inicio, el catálogo, una ficha, Envíos y Contacto en escritorio y móvil. Verifica la ficha verde en el personalizador y la vista de carrito y pago en un pedido de pruebas.

## Datos de WordPress

El repositorio distribuye archivos. El diseño guardado en Elementor, la configuración de Yoast, los productos y las opciones de WooCommerce residen en la base de cada entorno. La biblioteca de medios se conserva con `wp-content/uploads`. Elementor guarda la estructura editable en los metadatos de WordPress. [Formato y almacenamiento de datos de Elementor](https://developers.elementor.com/docs/data-structure/)

Al actualizar código se conserva la base destino. Para migrar una instalación completa, lleva su volcado SQL, los archivos de medios y la versión correspondiente del plugin. Si se cambia de dominio, utiliza una herramienta de migración de WordPress que respete los datos serializados. Mantén la base, archivos de configuración, caché y respaldos fuera de Git. Para el respaldo privado del proyecto sigue `AGENTS.md`.

Si necesitas retroceder una versión de archivos, reinstala el ZIP anterior. Si una migración de WordPress también modificó datos, aplica la reversión de esa migración o recupera su respaldo previo en una copia antes de restaurarlo en el entorno destino.
