# Checklist de Verificación y Guía de Evidencias (Fases 4 y 5)

## 1. Checklist Técnico de Cumplimiento (Rúbrica Unidad 3)

### Criterio 1: Modelado de Datos (`sql/schema.sql`)
* [x] Base de datos `biblioteca_db` con cotejamiento `utf8mb4_unicode_ci`.
* [x] **3 tablas relacionadas:** `categorias` (1) ↔ `libros` (N) con llave foránea explícita (`fk_libros_categoria`) y `usuarios`.
* [x] **Datos iniciales:** 5 categorías, 12 libros de ejemplo (supera el mínimo de 10) y 2 usuarios (`admin` y `alumno` con contraseña `password`).
* [x] Diagrama Entidad-Relación y justificación de normalización incluidos en `docs/DIAGRAMA_ER.md`.

### Criterio 2: Dominio de PHP y Lógica de Servidor (`config/` y `api/`)
* [x] Conexión PDO reutilizable en `config/conexion.php` con manejo de `PDOException`.
* [x] **5 funciones propias** en `config/funciones.php`: `obtenerLibros()`, `obtenerCategorias()`, `contarLibros()`, `validarDatosLibro()`, `requerirSesion()`.
* [x] Estructuras de control: `if/else` para validaciones y permisos, `switch` para ordenamiento dinámico, y `foreach` para iterar registros y exportarlos a CSV.
* [x] **Sesiones (`$_SESSION`):** Login y logout funcionales con `password_hash()` / `password_verify()` y protección de rutas de escritura (`POST`, `PUT`, `DELETE`).
* [x] **Cookies (`$_COOKIE`):** Cookie `ultimo_usuario` (recordar usuario en login) y cookie `vista_preferida` (alternar entre vista Grid y Lista).

### Criterio 3: Integración Full-Stack y Seguridad
* [x] Interfaz responsiva con **Bootstrap 5** + interactividad asíncrona con **jQuery 3.7.1**.
* [x] **CRUD Completo:**
  * **Create:** Modal "+ Nuevo Libro" con validación cliente/servidor y control de ISBN duplicado (HTTP 409).
  * **Read:** Listado dinámico con tarjetas de estadísticas, búsqueda con *debounce* (300 ms) y filtros combinados.
  * **Update:** Modal "Editar" precargado con los datos del libro + botón rápido "Prestar / Devolver".
  * **Delete:** Confirmación antes de eliminar y actualización inmediata sin recargar la página.
* [x] Seguridad: Prevención de XSS mediante `escaparHtml()` y prevención de SQL Injection mediante sentencias preparadas PDO.

---

## 2. Guion Rápido para tus Evidencias (Pruebas, Capturas y Video de 3 min)

Sigue estos pasos en tu computadora para tomar las capturas y grabar tu video en menos de 10 minutos:

### A. Pruebas de Seguridad (Para Captura de Pantalla - Fase 4)
1. **Prueba de Inyección SQL:** En la barra de búsqueda escribe exactamente:
   `' OR 1=1 --`
   *Resultado esperado:* El contador mostrará `"Mostrando 0 libro(s)"` porque PDO trata la cadena literalmente y no ejecuta el `OR 1=1`. Toma captura de pantalla.
2. **Prueba de Control de Acceso sin Sesión:** Sin iniciar sesión (o tras cerrar sesión), intenta abrir `api/libros.php` por método POST desde Thunder Client/Postman o verifica que los botones de **Editar / Eliminar / Prestar** desaparecen y el botón **+ Nuevo Libro** exige login. Toma captura.

### B. Prueba con un Compañero (Fase 4)
1. Abre la terminal en tu Mac/PC y consulta tu IP local (`ipconfig getifaddr en0` en Mac o `ipconfig` en Windows).
2. Pídele a un compañero conectado al mismo Wi-Fi que entre a `http://TU_IP_LOCAL/catalogo_libros_u3/`.
3. Pídele que inicie sesión (`alumno` / `password`), busque un libro, registre uno nuevo, lo edite y lo elimine. Toma captura y anota sus comentarios.

### C. Guion para el Video de Máximo 3 Minutos (QuickTime `Cmd + Shift + 5`)
* **0:00 – 0:30:** Muestra `phpMyAdmin` con las 3 tablas (`categorias`, `libros`, `usuarios`) y abre `http://localhost/catalogo_libros_u3/`.
* **0:30 – 1:10:** Prueba búsqueda en tiempo real, filtros por categoría/estado, cambio de vista Grid/Lista (Cookie) y descarga de CSV.
* **1:10 – 1:50:** Inicia sesión con `admin` / `password`, muestra cómo se habilitan los botones de edición y registra un libro nuevo (**Create**).
* **1:50 – 2:30:** Edita el libro recién creado (**Update**), cambia su estado a *Prestado* y luego elimínalo (**Delete**).
* **2:30 – 3:00:** Haz la prueba de SQL Injection (`' OR 1=1 --`) en el buscador y cierra sesión (**Logout**).
