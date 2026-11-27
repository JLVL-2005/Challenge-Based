<?php
declare(strict_types=1);

/**
 * Genera database/schema.sql con la estructura y los datos iniciales
 * de la base de datos "biblioteca_crud".
 *
 * Uso: php database/generar_sql.php
 */

$categorias = [
    'Tecnología' => [
        'Fundamentos de redes de computadoras',
        'Administración de servidores Linux',
        'Desarrollo web con PHP y MySQL',
        'Seguridad informática aplicada',
        'Arquitectura de software moderno',
        'Bases de datos relacionales en la práctica',
        'Programación en JavaScript',
        'Infraestructura de redes y protocolos',
        'Computación en la nube',
        'Automatización con scripts',
    ],
    'Literatura' => [
        'La sombra del faro',
        'El jardín de las horas',
        'Cartas desde el sur',
        'La casa de los espejos',
        'Cuentos de la ciudad invisible',
        'El tren de medianoche',
        'Voces en la niebla',
        'La memoria del agua',
        'El último verano en Lisboa',
        'Relatos de un viajero inmóvil',
    ],
    'Ciencia' => [
        'Biología celular esencial',
        'Genética para principiantes',
        'Ecología y medio ambiente',
        'Microbiología general',
        'Anatomía comparada',
        'Evolución y biodiversidad',
        'Laboratorio de química orgánica',
        'Bioquímica aplicada',
        'Neurociencia básica',
        'Botánica sistemática',
    ],
    'Historia' => [
        'Historia antigua del Mediterráneo',
        'La Edad Media en Europa',
        'Revoluciones del siglo XIX',
        'Historia de América Latina',
        'El mundo en la Guerra Fría',
        'Civilizaciones precolombinas',
        'Historia de la imprenta',
        'Movimientos sociales del siglo XX',
        'Arqueología y patrimonio',
        'Historia local y archivos',
    ],
    'Matemáticas' => [
        'Álgebra lineal aplicada',
        'Cálculo diferencial',
        'Estadística para ciencias sociales',
        'Geometría analítica',
        'Matemáticas discretas',
        'Probabilidad y azar',
        'Ecuaciones diferenciales',
        'Investigación de operaciones',
        'Teoría de números',
        'Modelos matemáticos',
    ],
    'Física' => [
        'Física mecánica',
        'Electricidad y magnetismo',
        'Termodinámica',
        'Óptica moderna',
        'Física cuántica introductoria',
        'Astronomía observacional',
        'Acústica y sonido',
        'Física de materiales',
        'Relatividad para estudiantes',
        'Laboratorio de física experimental',
    ],
    'Arte' => [
        'Historia del arte universal',
        'Pintura del Renacimiento',
        'Fotografía documental',
        'Diseño gráfico contemporáneo',
        'Arquitectura sostenible',
        'Música y sociedad',
        'Cine latinoamericano',
        'Escultura moderna',
        'Museos y curaduría',
        'Teoría del color',
    ],
    'Economía' => [
        'Economía general',
        'Microeconomía aplicada',
        'Macroeconomía contemporánea',
        'Finanzas personales',
        'Administración de empresas',
        'Marketing digital',
        'Contabilidad básica',
        'Comercio internacional',
        'Economía circular',
        'Gestión de proyectos',
    ],
    'Lenguas' => [
        'Gramática española avanzada',
        'Inglés técnico',
        'Redacción académica',
        'Literatura comparada',
        'Lingüística general',
        'Traducción e interpretación',
        'Francés básico',
        'Latín y cultura clásica',
        'Comunicación oral',
        'Semiótica y lenguaje',
    ],
    'Educación' => [
        'Métodos de investigación',
        'Pedagogía y didáctica',
        'Evaluación del aprendizaje',
        'Gestión educativa',
        'Psicología del aprendizaje',
        'Orientación vocacional',
        'Tecnologías educativas',
        'Ética profesional',
        'Bibliotecología y documentación',
        'Seminario de titulación',
    ],
];

$autores = [
    'Elena Marín', 'Javier Ortega', 'Lucía Ferrer', 'Diego Salazar',
    'Marta Ruiz', 'Andrés Vega', 'Clara Medina', 'Pablo Herrera',
    'Sofía Navarro', 'Hugo Beltrán', 'Valeria Ríos', 'Mateo Aguilar',
    'Irene Costa', 'Raúl Pardo', 'Nora Villalba', 'Óscar Lozano',
    'Alba Serrano', 'Emilio Castaño', 'Daniela Peña', 'Sergio Mora',
];

$editoriales = [
    'Ediciones Aurora', 'Editorial Técnica', 'Grupo Horizonte',
    'Casa del Libro Académico', 'Ediciones del Sur', 'Editorial Nexus',
    'Biblioteca Universal', 'Editorial Norte',
];

$idiomas = ['Español', 'Español', 'Español', 'Español', 'Inglés', 'Inglés', 'Francés', 'Portugués', 'Alemán'];

$ubicaciones = [];
foreach (['A', 'B', 'C', 'D', 'E'] as $pasillo) {
    foreach ([1, 2] as $estante) {
        $ubicaciones[] = 'Pasillo ' . $pasillo . ' - Estante ' . $estante;
    }
}

$estadosLibro = ['Disponible', 'Disponible', 'Disponible', 'Prestado', 'Reservado', 'En reparación'];
$estadosEjemplar = ['Disponible', 'Disponible', 'Prestado', 'Reservado', 'En reparación', 'Extraviado'];
$observaciones = [null, 'Sin observaciones', 'Revisado en inventario 2026', 'Requiere encuadernación', 'Donación institucional'];

function isbn13(int $secuencia): string
{
    $base = '978' . str_pad((string) (100000000 + $secuencia), 9, '0', STR_PAD_LEFT);
    $suma = 0;
    for ($i = 0; $i < 12; $i++) {
        $suma += (int) $base[$i] * ($i % 2 === 0 ? 1 : 3);
    }
    $digito = (10 - ($suma % 10)) % 10;

    return $base . (string) $digito;
}

function sqlValue($valor): string
{
    if ($valor === null) {
        return 'NULL';
    }
    if (is_int($valor)) {
        return (string) $valor;
    }

    return "'" . str_replace("'", "''", (string) $valor) . "'";
}

function buildInsert(string $tabla, array $columnas, array $filas, int $tamanoLote = 20): string
{
    $bloques = [];
    foreach (array_chunk($filas, $tamanoLote) as $lote) {
        $valores = [];
        foreach ($lote as $fila) {
            $valores[] = '  (' . implode(', ', array_map('sqlValue', $fila)) . ')';
        }
        $bloques[] = 'INSERT INTO ' . $tabla . ' (' . implode(', ', $columnas) . ") VALUES\n"
            . implode(",\n", $valores) . ';';
    }

    return implode("\n\n", $bloques);
}

$libros = [];
$id = 0;
foreach ($categorias as $categoria => $titulos) {
    foreach ($titulos as $titulo) {
        $id++;
        $libros[] = [
            $id,
            $titulo,
            $autores[($id * 7) % count($autores)],
            $editoriales[($id * 5) % count($editoriales)],
            1995 + (($id * 11) % 31),
            isbn13($id),
            $categoria,
            $idiomas[($id - 1) % count($idiomas)],
            $ubicaciones[($id * 3) % count($ubicaciones)],
            $estadosLibro[($id * 3) % count($estadosLibro)],
        ];
    }
}

if (count($libros) !== 100) {
    fwrite(STDERR, "Error: se esperaban 100 libros y se generaron " . count($libros) . ".\n");
    exit(1);
}

$ejemplares = [];
$secuencia = 0;
for ($idLibro = 1; $idLibro <= 30; $idLibro++) {
    for ($numEjemplar = 1; $numEjemplar <= 2; $numEjemplar++) {
        $secuencia++;
        $anio = 2017 + ($secuencia % 9);
        $mes = 1 + ($secuencia % 12);
        $dia = 1 + (($secuencia * 3) % 27);
        $ejemplares[] = [
            $idLibro,
            $numEjemplar,
            'EJ-' . str_pad((string) $secuencia, 5, '0', STR_PAD_LEFT),
            sprintf('%04d-%02d-%02d', $anio, $mes, $dia),
            $estadosEjemplar[$secuencia % count($estadosEjemplar)],
            $observaciones[$secuencia % count($observaciones)],
        ];
    }
}

if (count($ejemplares) !== 60) {
    fwrite(STDERR, "Error: se esperaban 60 ejemplares y se generaron " . count($ejemplares) . ".\n");
    exit(1);
}

$sql = <<<'SQL'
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

SQL;

$sql .= buildInsert('libros', [
    'id_libro', 'titulo', 'autor', 'editorial', 'anio_publicacion',
    'isbn', 'categoria', 'idioma', 'ubicacion', 'estado',
], $libros);

$sql .= "\n\n";

$sql .= buildInsert('ejemplares', [
    'id_libro', 'num_ejemplar', 'codigo_barras', 'fecha_adquisicion',
    'estado', 'observaciones',
], $ejemplares);

$sql .= <<<'SQL'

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
SQL;

$destino = __DIR__ . DIRECTORY_SEPARATOR . 'schema.sql';
$resultado = file_put_contents($destino, $sql . "\n");
if ($resultado === false) {
    fwrite(STDERR, "No se pudo escribir el archivo schema.sql.\n");
    exit(1);
}

echo "schema.sql generado correctamente.\n";
echo "Libros: " . count($libros) . "\n";
echo "Ejemplares: " . count($ejemplares) . "\n";
echo "Ruta: " . $destino . "\n";
