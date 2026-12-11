# Trafitambos

El repositorio contiene el código de **Trafitambo Landing**, la extensión que aporta el diseño y las funciones propias del sitio WordPress de Multiseñal. Cada instalación mantiene su propia base, biblioteca multimedia, acceso a WooCommerce y configuración de Elementor y Yoast.

| Rama | Instalación |
| --- | --- |
| `staging` | [Sitio de pruebas](https://p.trafitambo.com.mx/) |
| `main` | [Producción](https://trafitambo.com.mx/) |

Trabaja en una rama `codex/...` desde `staging`. Integra los cambios a `staging`, instala el ZIP del commit en el sitio de pruebas y comprueba el resultado. Cuando apruebes esa versión, incorpora el mismo cambio a `main` y usa el ZIP del commit aprobado para producción. GitHub valida el código y genera el ZIP de cada commit. La instalación se ejecuta desde WordPress. [Documentación de GitHub Actions](https://docs.github.com/actions)

Para empaquetar y entregar una versión desde Git, consulta [Instalación entre entornos](docs/entornos.md). Para revisar la arquitectura actual y el alcance de la migración a Elementor y Yoast, consulta [Inventario de vistas](docs/inventario-wordpress.md).
