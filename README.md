# Challenge-Based — Biblioteca Académica

Aplicación web CRUD para la gestión de una biblioteca académica, desarrollada como parte del reto **"Del prompt a una aplicación web funcional"**.

## Descripción

El sistema administra **libros** (entidad fuerte) y sus **ejemplares físicos** (entidad débil con relación identificadora). Permite crear, consultar, actualizar y eliminar registros, además de buscar, filtrar, paginar y visualizar el resultado de una consulta SQL con `JOIN` directamente en la interfaz.

**Temática:** biblioteca académica.
**Repositorio:** <https://github.com/JLVL-2005/Challenge-Based>

## Estado del proyecto

| Fase | Contenido | Estado |
|---|---|---|
| 1 | Prompt maestro, iteraciones, modelo ER y script SQL | ✅ Completada |
| 2 | Aplicación CRUD (PHP, Bootstrap 5, JS) | ⏳ Pendiente |
| 3 | Pruebas, capturas, README final, ZIP y PDF | ⏳ Pendiente |

## Tecnologías

- HTML5 y CSS3
- Bootstrap 5
- PHP 7.3+
- JavaScript
- MySQL 8 / MariaDB
- Apache 2.4
- Entorno local de referencia: AppServ (Apache 2.4.41, PHP 7.3.10, MySQL 8.0.17)

## Estructura del repositorio

```text
Challenge-Based/
├── database/
│   ├── generar_sql.php     # Generador reproducible de los datos iniciales
│   └── schema.sql          # Creación de BD, tablas, FK e INSERTS
├── docs/
│   ├── MODELO_ER.md        # Entidades, atributos, llaves y relaciones
│   └── PROMPT.md           # Prompt maestro e iteraciones
├── README.md
└── .gitignore
```

Las carpetas `config/`, `includes/`, `public/`, `assets/`, `screenshots/` y `tests/` se agregarán en la fase 2.

## Base de datos

- **Base:** `biblioteca_crud`
- **Entidad fuerte:** `libros` → 100 registros.
- **Entidad débil:** `ejemplares` → 60 registros.
- **Llave primaria de `ejemplares`:** `(id_libro, num_ejemplar)`.
- **Llave foránea:** `ejemplares.id_libro → libros.id_libro` con `ON DELETE CASCADE` y `ON UPDATE CASCADE`.

El detalle completo está en [`docs/MODELO_ER.md`](docs/MODELO_ER.md).

## Instalación de la base de datos (avance)

1. Iniciar el servicio MySQL de AppServ.
2. Importar el script desde la consola:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

   O desde phpMyAdmin: **Importar → seleccionar `database/schema.sql` → Continuar**.

3. Verificar:

   ```sql
   USE biblioteca_crud;
   SELECT COUNT(*) FROM libros;      -- 100
   SELECT COUNT(*) FROM ejemplares;  -- 60
   ```

**Validación realizada:** el script se importó correctamente en una instancia MySQL 8.0.17 aislada. Resultados: 100 libros, 60 ejemplares y 60 filas en la consulta `JOIN`. Los ISBN son 100 y todos únicos.

La aplicación web y sus instrucciones de ejecución se documentarán al completar la fase 2.

## Documentación del reto

- [Prompt maestro e iteraciones](docs/PROMPT.md)
- [Modelo entidad-relación](docs/MODELO_ER.md)

## Autor

**JLVL-2005**
Repositorio independiente, sin forks ni plantillas.
