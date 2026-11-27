-- ============================================================
-- Proyecto: Challenge-Based | Biblioteca académica
-- Base de datos: biblioteca_crud
-- Motor: MySQL 8.0+ / MariaDB 10.4+
-- Codificación: utf8mb4
-- ============================================================
-- Contenido:
--   1. Creación de la base de datos.
--   2. Tabla fuerte: libros.
--   3. Tabla débil: ejemplares (relación identificadora).
--   4. Índices y restricciones de integridad.
--   5. Datos iniciales: 100 libros y 60 ejemplares.
--   6. Consulta JOIN de verificación.
--
-- Importación desde consola:
--   mysql -u root -p < database/schema.sql
--
-- Importación desde phpMyAdmin:
--   Importar > seleccionar schema.sql > Continuar
-- ============================================================

CREATE DATABASE IF NOT EXISTS biblioteca_crud
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE biblioteca_crud;

SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS ejemplares;
DROP TABLE IF EXISTS libros;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------
-- Entidad fuerte: libros
-- ------------------------------------------------------------
CREATE TABLE libros (
    id_libro INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(120) NOT NULL,
    editorial VARCHAR(100) NOT NULL,
    anio_publicacion SMALLINT UNSIGNED NOT NULL,
    isbn CHAR(13) NOT NULL,
    categoria VARCHAR(60) NOT NULL,
    idioma VARCHAR(30) NOT NULL,
    ubicacion VARCHAR(60) NOT NULL,
    estado ENUM('Disponible', 'Prestado', 'Reservado', 'En reparación') NOT NULL DEFAULT 'Disponible',
    PRIMARY KEY (id_libro),
    UNIQUE KEY uq_libros_isbn (isbn),
    KEY idx_libros_titulo (titulo),
    KEY idx_libros_autor (autor),
    KEY idx_libros_categoria (categoria),
    KEY idx_libros_idioma (idioma),
    KEY idx_libros_estado (estado),
    CONSTRAINT chk_libros_anio CHECK (anio_publicacion BETWEEN 1450 AND 2026)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Entidad débil: ejemplares
-- La PK compuesta (id_libro, num_ejemplar) implementa la
-- relación identificadora con libros.
-- ------------------------------------------------------------
CREATE TABLE ejemplares (
    id_libro INT UNSIGNED NOT NULL,
    num_ejemplar SMALLINT UNSIGNED NOT NULL,
    codigo_barras VARCHAR(30) NOT NULL,
    fecha_adquisicion DATE NOT NULL,
    estado ENUM('Disponible', 'Prestado', 'Reservado', 'En reparación', 'Extraviado') NOT NULL DEFAULT 'Disponible',
    observaciones VARCHAR(255) NULL,
    PRIMARY KEY (id_libro, num_ejemplar),
    UNIQUE KEY uq_ejemplares_codigo (codigo_barras),
    KEY idx_ejemplares_estado (estado),
    CONSTRAINT fk_ejemplares_libro
        FOREIGN KEY (id_libro) REFERENCES libros (id_libro)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Datos iniciales
-- ------------------------------------------------------------
INSERT INTO libros (id_libro, titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado) VALUES
  (1, 'Fundamentos de redes de computadoras', 'Pablo Herrera', 'Editorial Nexus', 2006, '9781000000016', 'Tecnología', 'Español', 'Pasillo B - Estante 2', 'Prestado'),
  (2, 'Administración de servidores Linux', 'Nora Villalba', 'Grupo Horizonte', 2017, '9781000000023', 'Tecnología', 'Español', 'Pasillo D - Estante 1', 'Disponible'),
  (3, 'Desarrollo web con PHP y MySQL', 'Javier Ortega', 'Editorial Norte', 1997, '9781000000030', 'Tecnología', 'Español', 'Pasillo E - Estante 2', 'Prestado'),
  (4, 'Seguridad informática aplicada', 'Sofía Navarro', 'Ediciones del Sur', 2008, '9781000000047', 'Tecnología', 'Español', 'Pasillo B - Estante 1', 'Disponible'),
  (5, 'Arquitectura de software moderno', 'Óscar Lozano', 'Editorial Técnica', 2019, '9781000000054', 'Tecnología', 'Inglés', 'Pasillo C - Estante 2', 'Prestado'),
  (6, 'Bases de datos relacionales en la práctica', 'Lucía Ferrer', 'Biblioteca Universal', 1999, '9781000000061', 'Tecnología', 'Inglés', 'Pasillo E - Estante 1', 'Disponible'),
  (7, 'Programación en JavaScript', 'Hugo Beltrán', 'Casa del Libro Académico', 2010, '9781000000078', 'Tecnología', 'Francés', 'Pasillo A - Estante 2', 'Prestado'),
  (8, 'Infraestructura de redes y protocolos', 'Alba Serrano', 'Ediciones Aurora', 2021, '9781000000085', 'Tecnología', 'Portugués', 'Pasillo C - Estante 1', 'Disponible'),
  (9, 'Computación en la nube', 'Diego Salazar', 'Editorial Nexus', 2001, '9781000000092', 'Tecnología', 'Alemán', 'Pasillo D - Estante 2', 'Prestado'),
  (10, 'Automatización con scripts', 'Valeria Ríos', 'Grupo Horizonte', 2012, '9781000000108', 'Tecnología', 'Español', 'Pasillo A - Estante 1', 'Disponible'),
  (11, 'La sombra del faro', 'Emilio Castaño', 'Editorial Norte', 2023, '9781000000115', 'Literatura', 'Español', 'Pasillo B - Estante 2', 'Prestado'),
  (12, 'El jardín de las horas', 'Marta Ruiz', 'Ediciones del Sur', 2003, '9781000000122', 'Literatura', 'Español', 'Pasillo D - Estante 1', 'Disponible'),
  (13, 'Cartas desde el sur', 'Mateo Aguilar', 'Editorial Técnica', 2014, '9781000000139', 'Literatura', 'Español', 'Pasillo E - Estante 2', 'Prestado'),
  (14, 'La casa de los espejos', 'Daniela Peña', 'Biblioteca Universal', 2025, '9781000000146', 'Literatura', 'Inglés', 'Pasillo B - Estante 1', 'Disponible'),
  (15, 'Cuentos de la ciudad invisible', 'Andrés Vega', 'Casa del Libro Académico', 2005, '9781000000153', 'Literatura', 'Inglés', 'Pasillo C - Estante 2', 'Prestado'),
  (16, 'El tren de medianoche', 'Irene Costa', 'Ediciones Aurora', 2016, '9781000000160', 'Literatura', 'Francés', 'Pasillo E - Estante 1', 'Disponible'),
  (17, 'Voces en la niebla', 'Sergio Mora', 'Editorial Nexus', 1996, '9781000000177', 'Literatura', 'Portugués', 'Pasillo A - Estante 2', 'Prestado'),
  (18, 'La memoria del agua', 'Clara Medina', 'Grupo Horizonte', 2007, '9781000000184', 'Literatura', 'Alemán', 'Pasillo C - Estante 1', 'Disponible'),
  (19, 'El último verano en Lisboa', 'Raúl Pardo', 'Editorial Norte', 2018, '9781000000191', 'Literatura', 'Español', 'Pasillo D - Estante 2', 'Prestado'),
  (20, 'Relatos de un viajero inmóvil', 'Elena Marín', 'Ediciones del Sur', 1998, '9781000000207', 'Literatura', 'Español', 'Pasillo A - Estante 1', 'Disponible');

INSERT INTO libros (id_libro, titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado) VALUES
  (21, 'Biología celular esencial', 'Pablo Herrera', 'Editorial Técnica', 2009, '9781000000214', 'Ciencia', 'Español', 'Pasillo B - Estante 2', 'Prestado'),
  (22, 'Genética para principiantes', 'Nora Villalba', 'Biblioteca Universal', 2020, '9781000000221', 'Ciencia', 'Español', 'Pasillo D - Estante 1', 'Disponible'),
  (23, 'Ecología y medio ambiente', 'Javier Ortega', 'Casa del Libro Académico', 2000, '9781000000238', 'Ciencia', 'Inglés', 'Pasillo E - Estante 2', 'Prestado'),
  (24, 'Microbiología general', 'Sofía Navarro', 'Ediciones Aurora', 2011, '9781000000245', 'Ciencia', 'Inglés', 'Pasillo B - Estante 1', 'Disponible'),
  (25, 'Anatomía comparada', 'Óscar Lozano', 'Editorial Nexus', 2022, '9781000000252', 'Ciencia', 'Francés', 'Pasillo C - Estante 2', 'Prestado'),
  (26, 'Evolución y biodiversidad', 'Lucía Ferrer', 'Grupo Horizonte', 2002, '9781000000269', 'Ciencia', 'Portugués', 'Pasillo E - Estante 1', 'Disponible'),
  (27, 'Laboratorio de química orgánica', 'Hugo Beltrán', 'Editorial Norte', 2013, '9781000000276', 'Ciencia', 'Alemán', 'Pasillo A - Estante 2', 'Prestado'),
  (28, 'Bioquímica aplicada', 'Alba Serrano', 'Ediciones del Sur', 2024, '9781000000283', 'Ciencia', 'Español', 'Pasillo C - Estante 1', 'Disponible'),
  (29, 'Neurociencia básica', 'Diego Salazar', 'Editorial Técnica', 2004, '9781000000290', 'Ciencia', 'Español', 'Pasillo D - Estante 2', 'Prestado'),
  (30, 'Botánica sistemática', 'Valeria Ríos', 'Biblioteca Universal', 2015, '9781000000306', 'Ciencia', 'Español', 'Pasillo A - Estante 1', 'Disponible'),
  (31, 'Historia antigua del Mediterráneo', 'Emilio Castaño', 'Casa del Libro Académico', 1995, '9781000000313', 'Historia', 'Español', 'Pasillo B - Estante 2', 'Prestado'),
  (32, 'La Edad Media en Europa', 'Marta Ruiz', 'Ediciones Aurora', 2006, '9781000000320', 'Historia', 'Inglés', 'Pasillo D - Estante 1', 'Disponible'),
  (33, 'Revoluciones del siglo XIX', 'Mateo Aguilar', 'Editorial Nexus', 2017, '9781000000337', 'Historia', 'Inglés', 'Pasillo E - Estante 2', 'Prestado'),
  (34, 'Historia de América Latina', 'Daniela Peña', 'Grupo Horizonte', 1997, '9781000000344', 'Historia', 'Francés', 'Pasillo B - Estante 1', 'Disponible'),
  (35, 'El mundo en la Guerra Fría', 'Andrés Vega', 'Editorial Norte', 2008, '9781000000351', 'Historia', 'Portugués', 'Pasillo C - Estante 2', 'Prestado'),
  (36, 'Civilizaciones precolombinas', 'Irene Costa', 'Ediciones del Sur', 2019, '9781000000368', 'Historia', 'Alemán', 'Pasillo E - Estante 1', 'Disponible'),
  (37, 'Historia de la imprenta', 'Sergio Mora', 'Editorial Técnica', 1999, '9781000000375', 'Historia', 'Español', 'Pasillo A - Estante 2', 'Prestado'),
  (38, 'Movimientos sociales del siglo XX', 'Clara Medina', 'Biblioteca Universal', 2010, '9781000000382', 'Historia', 'Español', 'Pasillo C - Estante 1', 'Disponible'),
  (39, 'Arqueología y patrimonio', 'Raúl Pardo', 'Casa del Libro Académico', 2021, '9781000000399', 'Historia', 'Español', 'Pasillo D - Estante 2', 'Prestado'),
  (40, 'Historia local y archivos', 'Elena Marín', 'Ediciones Aurora', 2001, '9781000000405', 'Historia', 'Español', 'Pasillo A - Estante 1', 'Disponible');

INSERT INTO libros (id_libro, titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado) VALUES
  (41, 'Álgebra lineal aplicada', 'Pablo Herrera', 'Editorial Nexus', 2012, '9781000000412', 'Matemáticas', 'Inglés', 'Pasillo B - Estante 2', 'Prestado'),
  (42, 'Cálculo diferencial', 'Nora Villalba', 'Grupo Horizonte', 2023, '9781000000429', 'Matemáticas', 'Inglés', 'Pasillo D - Estante 1', 'Disponible'),
  (43, 'Estadística para ciencias sociales', 'Javier Ortega', 'Editorial Norte', 2003, '9781000000436', 'Matemáticas', 'Francés', 'Pasillo E - Estante 2', 'Prestado'),
  (44, 'Geometría analítica', 'Sofía Navarro', 'Ediciones del Sur', 2014, '9781000000443', 'Matemáticas', 'Portugués', 'Pasillo B - Estante 1', 'Disponible'),
  (45, 'Matemáticas discretas', 'Óscar Lozano', 'Editorial Técnica', 2025, '9781000000450', 'Matemáticas', 'Alemán', 'Pasillo C - Estante 2', 'Prestado'),
  (46, 'Probabilidad y azar', 'Lucía Ferrer', 'Biblioteca Universal', 2005, '9781000000467', 'Matemáticas', 'Español', 'Pasillo E - Estante 1', 'Disponible'),
  (47, 'Ecuaciones diferenciales', 'Hugo Beltrán', 'Casa del Libro Académico', 2016, '9781000000474', 'Matemáticas', 'Español', 'Pasillo A - Estante 2', 'Prestado'),
  (48, 'Investigación de operaciones', 'Alba Serrano', 'Ediciones Aurora', 1996, '9781000000481', 'Matemáticas', 'Español', 'Pasillo C - Estante 1', 'Disponible'),
  (49, 'Teoría de números', 'Diego Salazar', 'Editorial Nexus', 2007, '9781000000498', 'Matemáticas', 'Español', 'Pasillo D - Estante 2', 'Prestado'),
  (50, 'Modelos matemáticos', 'Valeria Ríos', 'Grupo Horizonte', 2018, '9781000000504', 'Matemáticas', 'Inglés', 'Pasillo A - Estante 1', 'Disponible'),
  (51, 'Física mecánica', 'Emilio Castaño', 'Editorial Norte', 1998, '9781000000511', 'Física', 'Inglés', 'Pasillo B - Estante 2', 'Prestado'),
  (52, 'Electricidad y magnetismo', 'Marta Ruiz', 'Ediciones del Sur', 2009, '9781000000528', 'Física', 'Francés', 'Pasillo D - Estante 1', 'Disponible'),
  (53, 'Termodinámica', 'Mateo Aguilar', 'Editorial Técnica', 2020, '9781000000535', 'Física', 'Portugués', 'Pasillo E - Estante 2', 'Prestado'),
  (54, 'Óptica moderna', 'Daniela Peña', 'Biblioteca Universal', 2000, '9781000000542', 'Física', 'Alemán', 'Pasillo B - Estante 1', 'Disponible'),
  (55, 'Física cuántica introductoria', 'Andrés Vega', 'Casa del Libro Académico', 2011, '9781000000559', 'Física', 'Español', 'Pasillo C - Estante 2', 'Prestado'),
  (56, 'Astronomía observacional', 'Irene Costa', 'Ediciones Aurora', 2022, '9781000000566', 'Física', 'Español', 'Pasillo E - Estante 1', 'Disponible'),
  (57, 'Acústica y sonido', 'Sergio Mora', 'Editorial Nexus', 2002, '9781000000573', 'Física', 'Español', 'Pasillo A - Estante 2', 'Prestado'),
  (58, 'Física de materiales', 'Clara Medina', 'Grupo Horizonte', 2013, '9781000000580', 'Física', 'Español', 'Pasillo C - Estante 1', 'Disponible'),
  (59, 'Relatividad para estudiantes', 'Raúl Pardo', 'Editorial Norte', 2024, '9781000000597', 'Física', 'Inglés', 'Pasillo D - Estante 2', 'Prestado'),
  (60, 'Laboratorio de física experimental', 'Elena Marín', 'Ediciones del Sur', 2004, '9781000000603', 'Física', 'Inglés', 'Pasillo A - Estante 1', 'Disponible');

INSERT INTO libros (id_libro, titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado) VALUES
  (61, 'Historia del arte universal', 'Pablo Herrera', 'Editorial Técnica', 2015, '9781000000610', 'Arte', 'Francés', 'Pasillo B - Estante 2', 'Prestado'),
  (62, 'Pintura del Renacimiento', 'Nora Villalba', 'Biblioteca Universal', 1995, '9781000000627', 'Arte', 'Portugués', 'Pasillo D - Estante 1', 'Disponible'),
  (63, 'Fotografía documental', 'Javier Ortega', 'Casa del Libro Académico', 2006, '9781000000634', 'Arte', 'Alemán', 'Pasillo E - Estante 2', 'Prestado'),
  (64, 'Diseño gráfico contemporáneo', 'Sofía Navarro', 'Ediciones Aurora', 2017, '9781000000641', 'Arte', 'Español', 'Pasillo B - Estante 1', 'Disponible'),
  (65, 'Arquitectura sostenible', 'Óscar Lozano', 'Editorial Nexus', 1997, '9781000000658', 'Arte', 'Español', 'Pasillo C - Estante 2', 'Prestado'),
  (66, 'Música y sociedad', 'Lucía Ferrer', 'Grupo Horizonte', 2008, '9781000000665', 'Arte', 'Español', 'Pasillo E - Estante 1', 'Disponible'),
  (67, 'Cine latinoamericano', 'Hugo Beltrán', 'Editorial Norte', 2019, '9781000000672', 'Arte', 'Español', 'Pasillo A - Estante 2', 'Prestado'),
  (68, 'Escultura moderna', 'Alba Serrano', 'Ediciones del Sur', 1999, '9781000000689', 'Arte', 'Inglés', 'Pasillo C - Estante 1', 'Disponible'),
  (69, 'Museos y curaduría', 'Diego Salazar', 'Editorial Técnica', 2010, '9781000000696', 'Arte', 'Inglés', 'Pasillo D - Estante 2', 'Prestado'),
  (70, 'Teoría del color', 'Valeria Ríos', 'Biblioteca Universal', 2021, '9781000000702', 'Arte', 'Francés', 'Pasillo A - Estante 1', 'Disponible'),
  (71, 'Economía general', 'Emilio Castaño', 'Casa del Libro Académico', 2001, '9781000000719', 'Economía', 'Portugués', 'Pasillo B - Estante 2', 'Prestado'),
  (72, 'Microeconomía aplicada', 'Marta Ruiz', 'Ediciones Aurora', 2012, '9781000000726', 'Economía', 'Alemán', 'Pasillo D - Estante 1', 'Disponible'),
  (73, 'Macroeconomía contemporánea', 'Mateo Aguilar', 'Editorial Nexus', 2023, '9781000000733', 'Economía', 'Español', 'Pasillo E - Estante 2', 'Prestado'),
  (74, 'Finanzas personales', 'Daniela Peña', 'Grupo Horizonte', 2003, '9781000000740', 'Economía', 'Español', 'Pasillo B - Estante 1', 'Disponible'),
  (75, 'Administración de empresas', 'Andrés Vega', 'Editorial Norte', 2014, '9781000000757', 'Economía', 'Español', 'Pasillo C - Estante 2', 'Prestado'),
  (76, 'Marketing digital', 'Irene Costa', 'Ediciones del Sur', 2025, '9781000000764', 'Economía', 'Español', 'Pasillo E - Estante 1', 'Disponible'),
  (77, 'Contabilidad básica', 'Sergio Mora', 'Editorial Técnica', 2005, '9781000000771', 'Economía', 'Inglés', 'Pasillo A - Estante 2', 'Prestado'),
  (78, 'Comercio internacional', 'Clara Medina', 'Biblioteca Universal', 2016, '9781000000788', 'Economía', 'Inglés', 'Pasillo C - Estante 1', 'Disponible'),
  (79, 'Economía circular', 'Raúl Pardo', 'Casa del Libro Académico', 1996, '9781000000795', 'Economía', 'Francés', 'Pasillo D - Estante 2', 'Prestado'),
  (80, 'Gestión de proyectos', 'Elena Marín', 'Ediciones Aurora', 2007, '9781000000801', 'Economía', 'Portugués', 'Pasillo A - Estante 1', 'Disponible');

INSERT INTO libros (id_libro, titulo, autor, editorial, anio_publicacion, isbn, categoria, idioma, ubicacion, estado) VALUES
  (81, 'Gramática española avanzada', 'Pablo Herrera', 'Editorial Nexus', 2018, '9781000000818', 'Lenguas', 'Alemán', 'Pasillo B - Estante 2', 'Prestado'),
  (82, 'Inglés técnico', 'Nora Villalba', 'Grupo Horizonte', 1998, '9781000000825', 'Lenguas', 'Español', 'Pasillo D - Estante 1', 'Disponible'),
  (83, 'Redacción académica', 'Javier Ortega', 'Editorial Norte', 2009, '9781000000832', 'Lenguas', 'Español', 'Pasillo E - Estante 2', 'Prestado'),
  (84, 'Literatura comparada', 'Sofía Navarro', 'Ediciones del Sur', 2020, '9781000000849', 'Lenguas', 'Español', 'Pasillo B - Estante 1', 'Disponible'),
  (85, 'Lingüística general', 'Óscar Lozano', 'Editorial Técnica', 2000, '9781000000856', 'Lenguas', 'Español', 'Pasillo C - Estante 2', 'Prestado'),
  (86, 'Traducción e interpretación', 'Lucía Ferrer', 'Biblioteca Universal', 2011, '9781000000863', 'Lenguas', 'Inglés', 'Pasillo E - Estante 1', 'Disponible'),
  (87, 'Francés básico', 'Hugo Beltrán', 'Casa del Libro Académico', 2022, '9781000000870', 'Lenguas', 'Inglés', 'Pasillo A - Estante 2', 'Prestado'),
  (88, 'Latín y cultura clásica', 'Alba Serrano', 'Ediciones Aurora', 2002, '9781000000887', 'Lenguas', 'Francés', 'Pasillo C - Estante 1', 'Disponible'),
  (89, 'Comunicación oral', 'Diego Salazar', 'Editorial Nexus', 2013, '9781000000894', 'Lenguas', 'Portugués', 'Pasillo D - Estante 2', 'Prestado'),
  (90, 'Semiótica y lenguaje', 'Valeria Ríos', 'Grupo Horizonte', 2024, '9781000000900', 'Lenguas', 'Alemán', 'Pasillo A - Estante 1', 'Disponible'),
  (91, 'Métodos de investigación', 'Emilio Castaño', 'Editorial Norte', 2004, '9781000000917', 'Educación', 'Español', 'Pasillo B - Estante 2', 'Prestado'),
  (92, 'Pedagogía y didáctica', 'Marta Ruiz', 'Ediciones del Sur', 2015, '9781000000924', 'Educación', 'Español', 'Pasillo D - Estante 1', 'Disponible'),
  (93, 'Evaluación del aprendizaje', 'Mateo Aguilar', 'Editorial Técnica', 1995, '9781000000931', 'Educación', 'Español', 'Pasillo E - Estante 2', 'Prestado'),
  (94, 'Gestión educativa', 'Daniela Peña', 'Biblioteca Universal', 2006, '9781000000948', 'Educación', 'Español', 'Pasillo B - Estante 1', 'Disponible'),
  (95, 'Psicología del aprendizaje', 'Andrés Vega', 'Casa del Libro Académico', 2017, '9781000000955', 'Educación', 'Inglés', 'Pasillo C - Estante 2', 'Prestado'),
  (96, 'Orientación vocacional', 'Irene Costa', 'Ediciones Aurora', 1997, '9781000000962', 'Educación', 'Inglés', 'Pasillo E - Estante 1', 'Disponible'),
  (97, 'Tecnologías educativas', 'Sergio Mora', 'Editorial Nexus', 2008, '9781000000979', 'Educación', 'Francés', 'Pasillo A - Estante 2', 'Prestado'),
  (98, 'Ética profesional', 'Clara Medina', 'Grupo Horizonte', 2019, '9781000000986', 'Educación', 'Portugués', 'Pasillo C - Estante 1', 'Disponible'),
  (99, 'Bibliotecología y documentación', 'Raúl Pardo', 'Editorial Norte', 1999, '9781000000993', 'Educación', 'Alemán', 'Pasillo D - Estante 2', 'Prestado'),
  (100, 'Seminario de titulación', 'Elena Marín', 'Ediciones del Sur', 2010, '9781000001006', 'Educación', 'Español', 'Pasillo A - Estante 1', 'Disponible');

INSERT INTO ejemplares (id_libro, num_ejemplar, codigo_barras, fecha_adquisicion, estado, observaciones) VALUES
  (1, 1, 'EJ-00001', '2018-02-04', 'Disponible', 'Sin observaciones'),
  (1, 2, 'EJ-00002', '2019-03-07', 'Prestado', 'Revisado en inventario 2026'),
  (2, 1, 'EJ-00003', '2020-04-10', 'Reservado', 'Requiere encuadernación'),
  (2, 2, 'EJ-00004', '2021-05-13', 'En reparación', 'Donación institucional'),
  (3, 1, 'EJ-00005', '2022-06-16', 'Extraviado', NULL),
  (3, 2, 'EJ-00006', '2023-07-19', 'Disponible', 'Sin observaciones'),
  (4, 1, 'EJ-00007', '2024-08-22', 'Disponible', 'Revisado en inventario 2026'),
  (4, 2, 'EJ-00008', '2025-09-25', 'Prestado', 'Requiere encuadernación'),
  (5, 1, 'EJ-00009', '2017-10-01', 'Reservado', 'Donación institucional'),
  (5, 2, 'EJ-00010', '2018-11-04', 'En reparación', NULL),
  (6, 1, 'EJ-00011', '2019-12-07', 'Extraviado', 'Sin observaciones'),
  (6, 2, 'EJ-00012', '2020-01-10', 'Disponible', 'Revisado en inventario 2026'),
  (7, 1, 'EJ-00013', '2021-02-13', 'Disponible', 'Requiere encuadernación'),
  (7, 2, 'EJ-00014', '2022-03-16', 'Prestado', 'Donación institucional'),
  (8, 1, 'EJ-00015', '2023-04-19', 'Reservado', NULL),
  (8, 2, 'EJ-00016', '2024-05-22', 'En reparación', 'Sin observaciones'),
  (9, 1, 'EJ-00017', '2025-06-25', 'Extraviado', 'Revisado en inventario 2026'),
  (9, 2, 'EJ-00018', '2017-07-01', 'Disponible', 'Requiere encuadernación'),
  (10, 1, 'EJ-00019', '2018-08-04', 'Disponible', 'Donación institucional'),
  (10, 2, 'EJ-00020', '2019-09-07', 'Prestado', NULL);

INSERT INTO ejemplares (id_libro, num_ejemplar, codigo_barras, fecha_adquisicion, estado, observaciones) VALUES
  (11, 1, 'EJ-00021', '2020-10-10', 'Reservado', 'Sin observaciones'),
  (11, 2, 'EJ-00022', '2021-11-13', 'En reparación', 'Revisado en inventario 2026'),
  (12, 1, 'EJ-00023', '2022-12-16', 'Extraviado', 'Requiere encuadernación'),
  (12, 2, 'EJ-00024', '2023-01-19', 'Disponible', 'Donación institucional'),
  (13, 1, 'EJ-00025', '2024-02-22', 'Disponible', NULL),
  (13, 2, 'EJ-00026', '2025-03-25', 'Prestado', 'Sin observaciones'),
  (14, 1, 'EJ-00027', '2017-04-01', 'Reservado', 'Revisado en inventario 2026'),
  (14, 2, 'EJ-00028', '2018-05-04', 'En reparación', 'Requiere encuadernación'),
  (15, 1, 'EJ-00029', '2019-06-07', 'Extraviado', 'Donación institucional'),
  (15, 2, 'EJ-00030', '2020-07-10', 'Disponible', NULL),
  (16, 1, 'EJ-00031', '2021-08-13', 'Disponible', 'Sin observaciones'),
  (16, 2, 'EJ-00032', '2022-09-16', 'Prestado', 'Revisado en inventario 2026'),
  (17, 1, 'EJ-00033', '2023-10-19', 'Reservado', 'Requiere encuadernación'),
  (17, 2, 'EJ-00034', '2024-11-22', 'En reparación', 'Donación institucional'),
  (18, 1, 'EJ-00035', '2025-12-25', 'Extraviado', NULL),
  (18, 2, 'EJ-00036', '2017-01-01', 'Disponible', 'Sin observaciones'),
  (19, 1, 'EJ-00037', '2018-02-04', 'Disponible', 'Revisado en inventario 2026'),
  (19, 2, 'EJ-00038', '2019-03-07', 'Prestado', 'Requiere encuadernación'),
  (20, 1, 'EJ-00039', '2020-04-10', 'Reservado', 'Donación institucional'),
  (20, 2, 'EJ-00040', '2021-05-13', 'En reparación', NULL);

INSERT INTO ejemplares (id_libro, num_ejemplar, codigo_barras, fecha_adquisicion, estado, observaciones) VALUES
  (21, 1, 'EJ-00041', '2022-06-16', 'Extraviado', 'Sin observaciones'),
  (21, 2, 'EJ-00042', '2023-07-19', 'Disponible', 'Revisado en inventario 2026'),
  (22, 1, 'EJ-00043', '2024-08-22', 'Disponible', 'Requiere encuadernación'),
  (22, 2, 'EJ-00044', '2025-09-25', 'Prestado', 'Donación institucional'),
  (23, 1, 'EJ-00045', '2017-10-01', 'Reservado', NULL),
  (23, 2, 'EJ-00046', '2018-11-04', 'En reparación', 'Sin observaciones'),
  (24, 1, 'EJ-00047', '2019-12-07', 'Extraviado', 'Revisado en inventario 2026'),
  (24, 2, 'EJ-00048', '2020-01-10', 'Disponible', 'Requiere encuadernación'),
  (25, 1, 'EJ-00049', '2021-02-13', 'Disponible', 'Donación institucional'),
  (25, 2, 'EJ-00050', '2022-03-16', 'Prestado', NULL),
  (26, 1, 'EJ-00051', '2023-04-19', 'Reservado', 'Sin observaciones'),
  (26, 2, 'EJ-00052', '2024-05-22', 'En reparación', 'Revisado en inventario 2026'),
  (27, 1, 'EJ-00053', '2025-06-25', 'Extraviado', 'Requiere encuadernación'),
  (27, 2, 'EJ-00054', '2017-07-01', 'Disponible', 'Donación institucional'),
  (28, 1, 'EJ-00055', '2018-08-04', 'Disponible', NULL),
  (28, 2, 'EJ-00056', '2019-09-07', 'Prestado', 'Sin observaciones'),
  (29, 1, 'EJ-00057', '2020-10-10', 'Reservado', 'Revisado en inventario 2026'),
  (29, 2, 'EJ-00058', '2021-11-13', 'En reparación', 'Requiere encuadernación'),
  (30, 1, 'EJ-00059', '2022-12-16', 'Extraviado', 'Donación institucional'),
  (30, 2, 'EJ-00060', '2023-01-19', 'Disponible', NULL);
-- ============================================================
-- Verificación de volumen de datos
-- ============================================================
-- Debe devolver 100.
SELECT COUNT(*) AS total_libros FROM libros;

-- Debe devolver 60.
SELECT COUNT(*) AS total_ejemplares FROM ejemplares;

-- Consulta JOIN que la aplicación mostrará en pantalla.
SELECT
    l.id_libro,
    l.titulo,
    l.autor,
    l.categoria,
    e.num_ejemplar,
    e.codigo_barras,
    e.estado AS estado_ejemplar
FROM libros AS l
INNER JOIN ejemplares AS e ON e.id_libro = l.id_libro
ORDER BY l.titulo ASC, e.num_ejemplar ASC;

-- ============================================================
-- Fin del script
-- ============================================================
