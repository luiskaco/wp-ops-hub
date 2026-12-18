# Documentación Técnica: Modern WP Migrator

Herramienta completa, modernizada y sin restricciones para la migración, exportación e importación de sitios WordPress.

---

## 1. Visión General

**Modern WP Migrator** es una bifurcación optimizada para entornos modernos de desarrollo y producción:
- **Límite de subida de 500 GB:** Desbloquea la restricción artificial tradicional de 512 MB para importar backups `.wpress` de gran envergadura directamente desde el navegador.
- **Restauración nativa en 1 clic:** Permite restaurar copias de seguridad directamente desde la lista de backups en el panel de WordPress.
- **Compatibilidad verificada:** exportación completa ejecutada con **PHP 8.3, 8.4 y 8.5** sobre WordPress 7.1 sin avisos ni errores; sintaxis revisada de PHP 7.4 a 8.5 en la integración continua.
- **Sin telemetría ni publicidad:** Código limpio, sin avisos comerciales, llamadas de seguimiento externas ni botones bloqueados. Desde 7.113.3 se eliminó también el formulario de *feedback* que enviaba el correo y el mensaje del usuario a servmask.com.
- **Procesamiento por fragmentos (Chunks de 512 KB):** Evita errores de agotamiento de memoria (`memory_limit`) o tiempo de ejecución en servidores compartidos.

---

## 2. Características Principales

| Característica | Detalle Técnico |
|---|---|
| **Interfaz Modernizada (2026 UI)** | Pestañas de navegación instantánea, drag & drop de alta visibilidad y tarjetas diagnósticas |
| **Formato de archivo** | Archivos comprimidos `.wpress` estándar |
| **Límite de subida** | 500 GB (prácticamente ilimitado) |
| **Búsqueda y reemplazo** | Reemplazo serializado automático de dominios y rutas |
| **Filtros de exclusión** | Permite omitir spam, revisiones, medios o plugins al exportar |
| **Restauración directa** | 1 clic desde la lista de respaldos |
| **Compatibilidad PHP** | PHP 7.4 hasta PHP 8.5 (0 errores de sintaxis) |

---

## 3. Instalación y Uso

1. Copia la carpeta `modern-wp-migrator` en `wp-content/plugins/`.
2. Activa el plugin desde **Plugins > Plugins Instalados**.
3. En el menú lateral aparecerá la sección **Modern WP Migrator**:
   - **Exportar:** Genera un archivo `.wpress` con toda la base de datos, temas, plugins y subidas.
   - **Importar:** Arrastra y suelta un archivo `.wpress` para restaurar o migrar el sitio.
   - **Copias de seguridad:** Administra y restaura backups existentes con un solo clic.

---

## 4. Compatibilidad con All-in-One WP Migration

Este plugin es un fork y conserva las clases `Ai1wm_*`, las constantes `AI1WM_*` y el dominio de traducción del original. **No pueden estar activos a la vez.** Desde 7.113.3, `modern-wp-migrator.php` comprueba al cargar si `AI1WM_PLUGIN_BASENAME` o `Ai1wm_Main_Controller` ya existen; si es así, no carga el resto del plugin y muestra un aviso de administrador, en lugar de provocar un error fatal por redeclaración.

Las correcciones de seguridad del código original **no llegan solas**: hay que revisarlas y traerlas a mano. El número `7.113.x` indica la base de la que partió el fork, no que esté al día con el original.

## 5. Historial de cambios

| Versión | Fecha | Cambio |
|---|---|---|
| `7.113.7` | 2026-12-18 | **Seguridad:** la clave secreta de la importación se compara en tiempo constante (`hash_equals`). |
| `7.113.6` | 2026-12-11 | **Seguridad:** las descargas de backups y de archivos sueltos se envían como adjunto binario (`nosniff`), sin que el navegador interprete su contenido. |
| `7.113.5` | 2026-11-19 | Rediseño del panel de admin. Sin cambios de lógica. |
| `7.113.4` | 2026-11-05 | Compatibilidad declarada PHP 7.4–8.5 y prueba de exportación (`tests/modern-wp-migrator/export-smoke.php`). |
| `7.113.3` | 2026-11-05 | Eliminado el formulario y el envío de feedback a servmask.com. Sin error fatal si All-in-One WP Migration ya está activo. |
| `7.113.1 – 7.113.2` | 2026-11-03 | Compatibilidad con Plugin Update Checker en el monorepo. |
| `7.113.0` | 2026-11-02 | Integración en el repositorio. |
