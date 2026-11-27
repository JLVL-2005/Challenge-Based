# Modelo entidad-relación: Biblioteca académica

## 1. Entidades

### Entidad fuerte: `libros`

Representa cada título del catálogo. Existe por sí mismo y su llave primaria es autogenerada.

| Atributo | Tipo | Restricción |
|---|---|---|
| `id_libro` | `INT UNSIGNED` | **PK**, `AUTO_INCREMENT` |
| `titulo` | `VARCHAR(150)` | `NOT NULL` |
| `autor` | `VARCHAR(120)` | `NOT NULL` |
| `editorial` | `VARCHAR(100)` | `NOT NULL` |
| `anio_publicacion` | `SMALLINT UNSIGNED` | `NOT NULL`, `CHECK` entre 1450 y 2026 |
| `isbn` | `CHAR(13)` | `NOT NULL`, `UNIQUE` |
| `categoria` | `VARCHAR(60)` | `NOT NULL`, indexada |
| `idioma` | `VARCHAR(30)` | `NOT NULL`, indexada |
| `ubicacion` | `VARCHAR(60)` | `NOT NULL` |
| `estado` | `ENUM(...)` | `NOT NULL`, valor por defecto `Disponible` |

### Entidad débil: `ejemplares`

Representa las copias físicas de un libro. **No existe sin el libro**: su llave primaria incorpora la llave del libro del que depende.

| Atributo | Tipo | Restricción |
|---|---|---|
| `id_libro` | `INT UNSIGNED` | **PK** (parte 1), **FK** → `libros.id_libro` |
| `num_ejemplar` | `SMALLINT UNSIGNED` | **PK** (parte 2) |
| `codigo_barras` | `VARCHAR(30)` | `NOT NULL`, `UNIQUE` |
| `fecha_adquisicion` | `DATE` | `NOT NULL` |
| `estado` | `ENUM(...)` | `NOT NULL`, valor por defecto `Disponible` |
| `observaciones` | `VARCHAR(255)` | `NULL` |

## 2. Relación identificadora

```text
LIBROS (1) ───────< (N) EJEMPLARES
   │                      │
   └── id_libro ──────────┘  (FK que forma parte de la PK del ejemplar)
```

- **Cardinalidad:** un libro tiene uno o muchos ejemplares; un ejemplar pertenece a exactamente un libro.
- **Participación:** total del lado de `ejemplares` (no puede existir un ejemplar huérfano).
- **Relación identificadora:** la PK de `ejemplares` es `(id_libro, num_ejemplar)`. El atributo `num_ejemplar` solo es único dentro de su libro (el ejemplar 1 de un libro no choca con el ejemplar 1 de otro).
- **Integridad referencial:** `FOREIGN KEY (id_libro) REFERENCES libros(id_libro) ON DELETE CASCADE ON UPDATE CASCADE`.

## 3. Diagrama ER

```mermaid
erDiagram
    LIBROS ||--o{ EJEMPLARES : "se materializa en"

    LIBROS {
        int id_libro PK "AUTO_INCREMENT"
        varchar titulo "NOT NULL"
        varchar autor "NOT NULL"
        varchar editorial "NOT NULL"
        smallint anio_publicacion "NOT NULL, CHECK 1450-2026"
        char isbn UK "NOT NULL, 13 digitos"
        varchar categoria "NOT NULL, indexada"
        varchar idioma "NOT NULL, indexada"
        varchar ubicacion "NOT NULL"
        varchar estado "ENUM, NOT NULL"
    }

    EJEMPLARES {
        int id_libro PK, FK "FK -> LIBROS.id_libro"
        smallint num_ejemplar PK "Unico por libro"
        varchar codigo_barras UK "NOT NULL"
        date fecha_adquisicion "NOT NULL"
        varchar estado "ENUM, NOT NULL"
        varchar observaciones "NULL"
    }
```

## 4. Esquema relacional resultante

```text
LIBROS(id_libro PK, titulo, autor, editorial, anio_publicacion, isbn UK,
       categoria, idioma, ubicacion, estado)

EJEMPLARES(id_libro PK/FK, num_ejemplar PK, codigo_barras UK,
           fecha_adquisicion, estado, observaciones)

FK: EJEMPLARES.id_libro → LIBROS.id_libro (ON DELETE CASCADE, ON UPDATE CASCADE)
```

El esquema está en **tercera forma normal (3NF)**: cada tabla tiene una llave primaria definida, los atributos dependen de la llave completa y no existen dependencias transitivas entre atributos no clave.

## 5. Volumen de datos

| Tabla | Registros | Distribución |
|---|---|---|
| `libros` | **100** | 10 categorías × 10 títulos |
| `ejemplares` | **60** | 2 ejemplares para cada uno de los primeros 30 libros |

Los datos son ficticios, variados y coherentes: autores, editoriales, años, idiomas, ubicaciones, estados, códigos de barras y fechas de adquisición.

## 6. Consulta JOIN que se mostrará en la aplicación

```sql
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
```

Esta consulta se ejecutará desde PHP y su resultado se renderizará en una tabla Bootstrap dentro de la aplicación, no solo en el gestor de base de datos.

## 7. Reglas de negocio

1. Un libro puede tener de 0 a N ejemplares; un ejemplar siempre pertenece a un libro.
2. El ISBN es único a nivel de catálogo.
3. El código de barras es único a nivel físico.
4. Al eliminar un libro se eliminan sus ejemplares (cascada), por lo que la interfaz debe advertirlo antes de confirmar.
5. El estado del libro describe la disponibilidad del título; el estado del ejemplar describe la copia física concreta.
