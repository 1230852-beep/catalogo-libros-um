# Catálogo de Libros Full-Stack | Biblioteca UM (Unidad 3)

Sistema web CRUD completo desarrollado con **HTML5, Bootstrap 5, jQuery 3.7, PHP 8 (PDO) y MySQL/MariaDB** para la materia *Técnicas para el Desarrollo de Frontend* (Universidad de Montemorelos).

## Estructura del Repositorio

```text
catalogo_libros_u3/
├── index.html                                   # Interfaz principal Bootstrap 5 + jQuery
├── .gitignore                                   # Archivos ignorados por Git
├── README.md                                    # Documentación general del repositorio
├── css/
│   └── styles.css                               # Estilos personalizados
├── js/
│   └── app.js                                   # Lógica AJAX, CRUD, sesiones y cookies
├── config/
│   ├── conexion.php                             # Conexión segura PDO
│   └── funciones.php                            # Funciones propias y estructuras de control
├── api/
│   ├── auth.php                                 # Login, logout, $_SESSION y $_COOKIE
│   └── libros.php                               # API REST CRUD (GET, POST, PUT, DELETE) + CSV
├── sql/
│   └── schema.sql                               # Base de datos relacional (3 tablas + datos)
└── docs/
    ├── DIAGRAMA_ER.md                           # Diagrama Entidad-Relación (Fase 1)
    ├── CHECKLIST_Y_PRUEBAS_FASE4_5.md           # Checklist de verificación y guía de evidencias
    └── DOCUMENTO_ARQUITECTURA_Y_REFLEXION.md    # Documento final de 4 capas (Fase 5)
```
Video de evidencia: https://drive.google.com/drive/folders/1vSRU-m3c_-reRGp0YeLsGvCH9YwrKzKp?usp=sharing
## Instalación Rápida (MAMP / XAMPP / Docker)

1. Copia la carpeta `catalogo_libros_u3` dentro de `htdocs/` (XAMPP/MAMP).
2. Abre **phpMyAdmin** e importa el archivo `sql/schema.sql`.
3. Verifica usuario/contraseña de MySQL en `config/conexion.php` (`''` en XAMPP, `'root'` en MAMP).
4. Abre `http://localhost/catalogo_libros_u3/` en tu navegador.
5. **Credenciales de prueba:** Usuario `admin` o `alumno` · Contraseña: `password`.
