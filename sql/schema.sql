DROP DATABASE IF EXISTS biblioteca_db;
CREATE DATABASE biblioteca_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE biblioteca_db;

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(80) NOT NULL UNIQUE,
  descripcion VARCHAR(255) NOT NULL,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE libros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(180) NOT NULL,
  autor VARCHAR(120) NOT NULL,
  categoria_id INT NOT NULL,
  anio_publicacion SMALLINT NOT NULL,
  isbn VARCHAR(20) NOT NULL UNIQUE,
  editorial VARCHAR(100) NOT NULL,
  paginas SMALLINT NOT NULL DEFAULT 100,
  sinopsis TEXT NOT NULL,
  disponible TINYINT(1) NOT NULL DEFAULT 1, 
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_libros_categoria
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin', 'estudiante') NOT NULL DEFAULT 'estudiante',
  fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO categorias (id, nombre, descripcion) VALUES
(1, 'Ingeniería y Tecnología', 'Desarrollo de software, arquitectura, redes, algoritmos y sistemas embebidos.'),
(2, 'Teología y Filosofía', 'Estudios bíblicos, historia de la iglesia, ética y cosmovisión.'),
(3, 'Ciencias de la Salud', 'Medicina, nutrición, enfermería y bienestar integral.'),
(4, 'Educación y Pedagogía', 'Didáctica, gestión educativa y formación docente.'),
(5, 'Literatura y Humanidades', 'Obras clásicas universales y literatura latinoamericana.');

INSERT INTO libros (titulo, autor, categoria_id, anio_publicacion, isbn, editorial, paginas, sinopsis, disponible) VALUES
('Clean Code', 'Robert C. Martin', 1, 2008, '978-0132350884', 'Prentice Hall', 464, 'Manual de buenas prácticas para escribir código legible, mantenible y profesional.', 1),
('Designing Data-Intensive Applications', 'Martin Kleppmann', 1, 2017, '978-1449373320', 'O''Reilly Media', 611, 'Análisis profundo de arquitecturas distribuidas, replicación, particionamiento y consistencia.', 1),
('The Pragmatic Programmer', 'David Thomas y Andrew Hunt', 1, 2019, '978-0135957059', 'Addison-Wesley', 352, 'Consejos prácticos y filosofías de desarrollo para evolucionar como ingeniero de software.', 1),
('Introduction to Algorithms', 'Thomas H. Cormen', 1, 2022, '978-0262046305', 'MIT Press', 1312, 'Texto de referencia sobre estructuras de datos, grafos, programación dinámica y complejidad.', 0),
('Computer Networking: A Top-Down Approach', 'James F. Kurose', 1, 2021, '978-0136681557', 'Pearson', 800, 'Explicación de protocolos de red desde la capa de aplicación hasta la capa física.', 1),
('Eloquent JavaScript', 'Marijn Haverbeke', 1, 2024, '978-1718504103', 'No Starch Press', 456, 'Introducción moderna a JavaScript, programación asíncrona y manipulación del DOM.', 0),
('El Conflicto de los Siglos', 'Elena G. de White', 2, 2015, '978-1611611205', 'ACES', 720, 'Panorama histórico y profético sobre la lucha entre el bien y el mal desde la caída de Jerusalén.', 1),
('El Deseado de Todas las Gentes', 'Elena G. de White', 2, 2012, '978-1575548517', 'Pacific Press', 832, 'Biografía espiritual y análisis profundo de la vida, ministerio y enseñanzas de Jesucristo.', 1),
('El Ministerio de Curación', 'Elena G. de White', 3, 2014, '978-1611610987', 'ACES', 416, 'Principios integrales de salud física, mental y espiritual aplicados al servicio comunitario.', 1),
('Fisiología Médica', 'Arthur C. Guyton y John E. Hall', 3, 2021, '978-8491139393', 'Elsevier', 1152, 'Tratado fundamental sobre el funcionamiento de los sistemas del cuerpo humano.', 0),
('La Educación', 'Elena G. de White', 4, 2013, '978-1611611106', 'ACES', 320, 'Filosofía educativa centrada en el desarrollo armonioso de las facultades físicas, mentales y espirituales.', 1),
('Cien años de soledad', 'Gabriel García Márquez', 5, 1967, '978-0307474728', 'Diana', 496, 'Crónica de la familia Buendía en el pueblo ficticio de Macondo a lo largo de siete generaciones.', 1);

INSERT INTO usuarios (nombre, usuario, password_hash, rol) VALUES
('Administrador Biblioteca', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Estudiante UM', 'alumno', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'estudiante');