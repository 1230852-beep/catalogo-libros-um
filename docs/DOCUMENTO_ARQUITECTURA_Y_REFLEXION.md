# Documento de Arquitectura, Transferencia y Reflexión Final
**Materia:** Técnicas para el Desarrollo de Frontend · Unidad 3  
**Institución:** Universidad de Montemorelos · Ingeniería en Sistemas Computacionales  
**Proyecto:** Catálogo Web Full-Stack de Biblioteca Universitaria  

---

## 1. Capa de Arquitectura (Cliente → Servidor → Base de Datos)

### Diagrama de Comunicación de 3 Capas

```text
+-----------------------------------+       HTTP GET / POST / PUT / DELETE       +-----------------------------------+
|       CAPA DE PRESENTACIÓN        |  --------------------------------------->  |          CAPA DE LÓGICA           |
|  HTML5 + Bootstrap 5 + jQuery 3.7 |       (JSON / Parámetros / Cookies)        |   PHP 8.x + Sesiones + Funciones  |
|        (Navegador Web)            |  <---------------------------------------  |  (api/libros.php, api/auth.php)   |
+-----------------------------------+           Respuestas JSON / CSV            +-----------------------------------+
                                                                                                   |
                                                                                      PDO + Sentencias Preparadas
                                                                                      (SELECT JOIN, INSERT, UPDATE)
                                                                                                   |
                                                                                                   v
                                                                                 +-----------------------------------+
                                                                                 |           CAPA DE DATOS           |
                                                                                 |      MySQL / MariaDB (InnoDB)     |
                                                                                 |  Tablas: categorias, libros,      |
                                                                                 |          usuarios (biblioteca_db) |
                                                                                 +-----------------------------------+
```

### Rol de cada capa y decisiones técnicas
* **Capa de Presentación (`index.html`, `css/styles.css`, `js/app.js`):** Construida con Bootstrap 5 para garantizar una maquetación responsiva desde móviles hasta escritorio, y jQuery 3.7 para gestionar eventos asíncronos (`$.ajax`), búsqueda con *debounce*, ventanas modales y renderizado dinámico del DOM sin recargar la página.
* **Capa de Lógica (`api/libros.php`, `api/auth.php`, `config/funciones.php`):** Implementada en PHP 8. Procesa las solicitudes HTTP REST, valida los datos de entrada del lado del servidor, controla el acceso mediante `$_SESSION` y persiste preferencias de interfaz mediante `$_COOKIE`.
* **Capa de Datos (`sql/schema.sql`, `config/conexion.php`):** Base de datos relacional MySQL/MariaDB con integridad referencial (`FOREIGN KEY`) entre `libros` y `categorias`, además de almacenamiento seguro de credenciales con `password_hash()`.

### Justificación técnica
* **¿Por qué PDO y no `mysqli`?** PDO ofrece una capa de abstracción orientada a objetos consistente, manejo nativo de excepciones (`PDOException`), retorno directo de arreglos asociativos (`FETCH_ASSOC`) y portabilidad entre motores SQL (MySQL, MariaDB, PostgreSQL) sin reescribir las consultas.
* **¿Por qué sentencias preparadas y no SQL concatenado?** Al separar la estructura de la consulta SQL de los parámetros enviados por el usuario (`prepare()` + `execute()`), el motor de base de datos trata cualquier entrada (como `' OR 1=1 --`) estrictamente como texto literal y nunca como código ejecutable, neutralizando ataques de Inyección SQL (SQLi).
* **Función de cada archivo PHP:**
  * `config/conexion.php`: Establece la conexión única PDO con soporte `utf8mb4` y desactiva la emulación de sentencias preparadas.
  * `config/funciones.php`: Encapsula las funciones reutilizables (`obtenerLibros()`, `obtenerCategorias()`, `contarLibros()`, `validarDatosLibro()`, `requerirSesion()`).
  * `api/auth.php`: Gestiona inicio/cierre de sesión (`$_SESSION`), verificación de contraseñas (`password_verify`) y lectura/escritura de cookies (`ultimo_usuario`, `vista_preferida`).
  * `api/libros.php`: Expone los endpoints REST (`GET`, `POST`, `PUT`, `DELETE`) y la exportación a CSV.

---

## 2. Capa de Transferencia del Patrón CRUD

El patrón arquitectónico desarrollado en este catálogo es directamente transferible a un **Sistema de Telemetría para Sensores IoT (ESP32)** en un laboratorio de ingeniería:

* **Tablas necesarias:**
  1. `dispositivos` (`id` PK, `nombre`, `ubicacion`, `mac_address` UNIQUE, `activo`).
  2. `lecturas_sensores` (`id` PK, `dispositivo_id` FK, `temperatura`, `humedad`, `voltaje_bateria`, `fecha_lectura`).
* **Operaciones CRUD aplicadas:**
  * **Create (`POST`):** El microcontrolador ESP32 envía lecturas vía HTTP POST en formato JSON a un endpoint PHP (`api/lecturas.php`), que las inserta en MySQL usando PDO.
  * **Read (`GET`):** Un panel web con Bootstrap y jQuery consulta las últimas lecturas filtradas por dispositivo o rango de fechas.
  * **Update (`PUT`):** Un administrador actualiza el estado (`activo/inactivo`) o la ubicación de un nodo sensor desde el navegador.
  * **Delete (`DELETE`):** Purga de lecturas de prueba o eliminación de dispositivos dados de baja.

---

## 3. Capa de Integración del Curso (U1 + U2 + U3)

Durante las 15 semanas del semestre cada unidad aportó una pieza indispensable:
1. **Unidad 1 (Bootstrap):** Permitió estructurar una interfaz limpia, accesible y adaptable a cualquier pantalla sin escribir cientos de líneas de CSS manual.
2. **Unidad 2 (jQuery):** Transformó una página estática en una aplicación reactiva mediante eventos delegados, validación inmediata, modales interactivos y llamadas AJAX asíncronas.
3. **Unidad 3 (PHP + MySQL):** Dotó al sistema de memoria persistente, reglas de negocio en el servidor, seguridad contra XSS/SQLi y control de acceso mediante sesiones y cookies.

* **Reto principal y mejora futura:** El mayor desafío fue sincronizar los estados de sesión y las respuestas JSON entre jQuery y PHP sin recargar la vista. Si iniciara el proyecto nuevamente, implementaría desde el principio un enrutador frontal único y paginación del lado del servidor para escalar a decenas de miles de registros.

---

## 4. Capa Reflexiva-Valoral (Servicio Comunitario)

En consonancia con la filosofía educativa de la Universidad de Montemorelos de formar profesionales para el servicio útil, este mismo stack tecnológico (Bootstrap + jQuery + PHP + MySQL) puede aplicarse para crear un **Sistema de Gestión de Dispensario Médico y Banco de Medicamentos Comunitario** en Montemorelos, Nuevo León:

* **Beneficiarios:** Familias de escasos recursos y voluntarios de brigadas médicas comunitarias.
* **Problema que resuelve:** Evitar el desabasto o caducidad de medicamentos donados, llevando un control en tiempo real de existencias, dosis disponibles y entregas a pacientes registrados.
* **Solución técnica:** Una interfaz web sencilla en tabletas/teléfonos (Bootstrap + jQuery) conectada a una base de datos relacional (`medicamentos`, `categorias`, `entregas`, `voluntarios` en PHP + MySQL) que permita consultar disponibilidad en segundos y generar reportes CSV de inventario para futuras campañas de salud.

---

## 5. Declaración de Uso de Inteligencia Artificial

En cumplimiento con las políticas de integridad académica de la asignatura y la autorización del docente para el uso de herramientas de IA como apoyo en el desarrollo:
* **Herramienta utilizada:** Gemini (Google).
* **Propósito:** Asistencia en la refactorización del esquema relacional a 3 tablas (`categorias`, `libros`, `usuarios`), estructuración modular de funciones PHP con PDO, integración de sesiones/cookies (`api/auth.php`), migración de la interfaz a Bootstrap 5 y revisión de documentación técnica.
* **Validación:** Todo el código fue revisado, probado en entorno local (Apache/PHP + MySQL/phpMyAdmin) y verificado funcionalmente en cada operación CRUD y prueba de seguridad.
