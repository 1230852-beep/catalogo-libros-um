# Diagrama Entidad-Relación y Justificación de Normalización (Fase 1)

## 1. Diagrama Entidad-Relación (Mermaid)

```mermaid
erDiagram
    CATEGORIAS ||--o{ LIBROS : "clasifica (1:N)"
    USUARIOS {
        int id PK "AUTO_INCREMENT"
        varchar nombre "NOT NULL"
        varchar usuario "UNIQUE, NOT NULL"
        varchar password_hash "NOT NULL (bcrypt)"
        enum rol "'admin' | 'estudiante'"
        timestamp fecha_registro
    }
    CATEGORIAS {
        int id PK "AUTO_INCREMENT"
        varchar nombre "UNIQUE, NOT NULL"
        varchar descripcion "NOT NULL"
        timestamp fecha_creacion
    }
    LIBROS {
        int id PK "AUTO_INCREMENT"
        varchar titulo "NOT NULL"
        varchar autor "NOT NULL"
        int categoria_id FK "REFERENCES categorias(id)"
        smallint anio_publicacion "NOT NULL"
        varchar isbn "UNIQUE, NOT NULL"
        varchar editorial "NOT NULL"
        smallint paginas "DEFAULT 100"
        text sinopsis "NOT NULL"
        tinyint disponible "1=Sala, 0=Prestado"
        timestamp fecha_registro
    }
```

## 2. Representación Textual de Tablas y Llaves

```text
+----------------------+         1:N         +---------------------------+
|     categorias       |--------------------<|          libros           |
+----------------------+                     +---------------------------+
| PK id (INT)          |                     | PK id (INT)               |
|    nombre (VARCHAR)  |                     |    titulo (VARCHAR)       |
|    descripcion       |                     |    autor (VARCHAR)        |
|    fecha_creacion    |                     | FK categoria_id (INT)     |
+----------------------+                     |    anio_publicacion       |
                                             |    isbn (VARCHAR, UNIQUE) |
+----------------------+                     |    editorial (VARCHAR)    |
|      usuarios        |                     |    paginas (SMALLINT)     |
+----------------------+                     |    sinopsis (TEXT)        |
| PK id (INT)          |                     |    disponible (TINYINT)   |
|    nombre (VARCHAR)  |                     |    fecha_registro         |
|    usuario (UNIQUE)  |                     +---------------------------+
|    password_hash     |
|    rol (ENUM)        |
|    fecha_registro    |
+----------------------+
```

## 3. Justificación de la Normalización

* **¿Por qué necesitamos más de 1 tabla y no 1 sola?**
  Si guardáramos el nombre y descripción de la categoría como texto repetido dentro de cada registro de la tabla `libros`, incurriríamos en redundancia de datos y anomalías de actualización: renombrar una categoría (por ejemplo, cambiar *"Ingeniería y Tecnología"* a *"Ingeniería y Sistemas"*) obligaría a modificar cientos o miles de filas, con riesgo de inconsistencias tipográficas. Al separar `categorias` y relacionarla mediante la llave foránea `categoria_id` (`1:N`), el nombre de la categoría se almacena una sola vez y cualquier cambio se refleja automáticamente en todos sus libros asociados.
* **¿Qué problema resolvería una cuarta tabla si el sistema creciera?**
  Si la biblioteca creciera para gestionar el historial real de préstamos de cada estudiante, agregaríamos una tabla intermedia `prestamos` (`id`, `libro_id` FK, `usuario_id` FK, `fecha_prestamo`, `fecha_devolucion_estimada`, `fecha_devolucion_real`), modelando una relación `N:M` entre `usuarios` y `libros` con trazabilidad histórica completa.
