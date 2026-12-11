# Exportación SQL para el sitio de pruebas

Al completar cambios del proyecto, actualiza `.backups/trafitambos.sql` con `node .backups/export-trafitambos.cjs`. Si la base de WordPress recibió cambios, pasa como primer argumento un volcado reciente de esa misma instalación. Sin argumento, el exportador usa el volcado de Local del sitio trafitambos o el último respaldo guardado si ese volcado ya no existe.

El SQL guarda el estado de la base. El diseño y los recursos se trasladan con la carpeta `wp-content/plugins/trafitambo-landing`. Conserva el respaldo en `.backups` y evita publicarlo junto al sitio.
