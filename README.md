# Challenge-Based — Biblioteca Académica

Aplicación web CRUD para la gestión de una biblioteca académica, desarrollada como parte del reto **"Del prompt a una aplicación web funcional"**.

**Repositorio:** <https://github.com/JLVL-2005/Challenge-Based>

> Este repositorio contiene una aplicación web PHP. **No incluye archivos ejecutables `.exe`**: se ejecuta con Apache/PHP y MySQL, que ya forman parte de AppServ.

## Descripción

El sistema administra **libros** (entidad fuerte) y sus **ejemplares físicos** (entidad débil con relación identificadora). Permite crear, consultar, actualizar y eliminar registros, además de buscar, filtrar, paginar y visualizar el resultado de una consulta SQL con `JOIN` directamente en la interfaz.

**Temática:** biblioteca académica.

## Estado del proyecto

| Fase | Contenido | Estado |
|---|---|---|
| 1 | Prompt maestro, iteraciones, modelo ER y script SQL | ✅ Completada |
| 2 | Aplicación CRUD (PHP, Bootstrap 5, JS, MySQL) | ✅ Completada y probada |
| 3 | Pruebas, capturas, README y guía editable | ✅ Completada |
| 4 | Exportación final a PDF y ZIP de entrega | ⏳ A cargo del autor |

## Capturas

| Catálogo | Formulario |
|---|---|
| ![Catálogo](docs/capturas/01-catalogo.png) | ![Formulario](docs/capturas/02-formulario.png) |

| Ejemplares y JOIN | Acerca del proyecto |
|---|---|
| ![Ejemplares](docs/capturas/03-ejemplares-join.png) | ![Acerca](docs/capturas/04-acerca.png) |

| Tema oscuro | Idioma inglés |
|---|---|
| ![Tema oscuro](docs/capturas/05-modo-oscuro.png) | ![Inglés](docs/capturas/06-ingles.png) |

## Diseño

- **Estilo plano:** esquinas rectas, colores sólidos, sin degradados ni sombras.
- **Tipografía ligera:** peso 300 para el texto general y jerarquía en títulos.
- **Acentos visuales:** bordes laterales y superiores en color teal y ámbar.
- **Temas claro/oscuro** e **idiomas ES/EN** persistentes.
- Componentes Bootstrap adaptados: botones, tarjetas, tablas, formularios, modales y paginación.

## Tecnologías

- HTML5 y CSS3
- Bootstrap 5.3.3 y Bootstrap Icons 1.11.3 (locales, sin CDN)
- PHP 7.3+ con PDO
- JavaScript
- MySQL 8 / MariaDB
- Apache 2.4
- Entorno local de referencia: AppServ (Apache 2.4.41, PHP 7.3.10, MySQL 8.0.17)

## Estructura del repositorio

```text
Challenge-Based/
├── config/
│   ├── config.example.php      # Plantilla de configuración
│   └── config.local.php        # Credenciales reales (ignorado por Git)
├── database/
│   ├── crear_usuario.example.sql
│   ├── generar_sql.php
│   └── schema.sql
├── docs/
│   ├── capturas/               # Evidencias visuales
│   ├── MODELO_ER.md
│   ├── PROMPT.md
│   └── PRUEBAS.md
├── includes/
│   ├── bootstrap.php
│   ├── db.php
│   ├── footer.php
│   ├── functions.php
│   ├── header.php
│   ├── i18n.php
│   └── init.php
├── public/                     # Única carpeta expuesta por Apache
│   ├── assets/
│   ├── acerca.php
│   ├── ejemplares.php
│   ├── idioma.php
│   ├── index.php
│   ├── libro_eliminar.php
│   ├── libro_form.php
│   ├── libros.php
│   └── tema.php
├── tests/
│   └── plan_de_pruebas.md
├── .gitignore
└── README.md
```

## Requerimientos cubiertos

| Requerimiento | Implementación |
|---|---|
| CRUD completo | Alta, consulta, edición y eliminación con confirmación |
| Búsqueda y filtros | Título/autor/ISBN, categoría, idioma y estado |
| Paginación | 10 registros por página, conservando filtros |
| Formulario de 8+ campos | 9 campos con validación en cliente y servidor |
| JOIN visible | Sección **Ejemplares** con el SQL ejecutado |
| Entidad fuerte y débil | `libros` y `ejemplares` con PK compuesta |
| Integridad referencial | FK con `ON DELETE CASCADE` y `ON UPDATE CASCADE` |
| Diseño responsivo | Navbar, tarjetas, tablas y modales Bootstrap |
| Temas claro/oscuro | Persistente en sesión y cookie |
| Idiomas ES/EN | Diccionario persistente en sesión y cookie |
| Seguridad | PDO preparado, escape XSS, CSRF y credenciales fuera de `public/` |

## Base de datos

- **Base:** `biblioteca_crud`
- **Entidad fuerte:** `libros` → 100 registros.
- **Entidad débil:** `ejemplares` → 60 registros.
- **Llave primaria de `ejemplares`:** `(id_libro, num_ejemplar)`.
- **Llave foránea:** `ejemplares.id_libro → libros.id_libro`.

El detalle completo está en [`docs/MODELO_ER.md`](docs/MODELO_ER.md).

### Importar la base

1. Iniciar MySQL desde el panel de AppServ.
2. Importar `database/schema.sql` desde phpMyAdmin o por consola:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

3. Verificar:

   ```sql
   USE biblioteca_crud;
   SELECT COUNT(*) FROM libros;      -- 100
   SELECT COUNT(*) FROM ejemplares;  -- 60
   ```

### Crear el usuario de la aplicación

No uses `root` en la aplicación. Edita `database/crear_usuario.example.sql`, cambia `CAMBIA_ESTA_CLAVE` por una contraseña segura y ejecútalo en phpMyAdmin.

El script crea `biblioteca_app` con permisos únicamente de `SELECT`, `INSERT`, `UPDATE` y `DELETE` sobre `biblioteca_crud`.

> **Nota para PHP 7.3:** se usa `mysql_native_password` porque el `mysqlnd` de AppServ 2019 no soporta `caching_sha2_password` de MySQL 8. Si actualizas a PHP 8+, puedes cambiar el plugin.

## Configuración de la aplicación

1. Copia la plantilla:

   ```bash
   copy config\config.example.php config\config.local.php
   ```

2. Edita `config/config.local.php` con los datos reales:

   ```php
   'host' => '127.0.0.1',
   'port' => 3306,
   'database' => 'biblioteca_crud',
   'username' => 'biblioteca_app',
   'password' => 'TU_CONTRASEÑA',
   ```

3. `config/config.local.php` está en `.gitignore`; **nunca se sube al repositorio**.

## Ejecución

### Opción A: servidor integrado de PHP (rápida)

Desde la raíz del proyecto:

```bash
php -S 127.0.0.1:8080 -t public
```

Abrir: <http://127.0.0.1:8080/libros.php>

### Opción B: Apache con Alias (recomendada para la entrega)

Agrega al final de `C:\AppServ\Apache24\conf\httpd.conf` (o en `httpd-vhosts.conf`):

```apache
Alias /biblioteca "C:/Users/petaa/OneDrive/Documents/Proyecto predeterminado/Challenge-Based/public"
<Directory "C:/Users/petaa/OneDrive/Documents/Proyecto predeterminado/Challenge-Based/public">
    Options -Indexes +FollowSymLinks
    AllowOverride All
    Require all granted
</Directory>
```

Reinicia Apache desde el panel de AppServ y abre:

```text
http://localhost/biblioteca/libros.php
```

El Alias apunta únicamente a `public/`, por lo que `config/`, `includes/` y `database/` no quedan expuestos.

## Seguridad aplicada

- **Inyección SQL:** PDO con consultas preparadas y parámetros vinculados.
- **XSS:** escape de salida con `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **CSRF:** token por sesión en todos los formularios POST y verificación en el servidor.
- **Eliminación:** solo por `POST`, con confirmación en modal y token CSRF.
- **Credenciales:** `config/config.local.php` fuera de `public/` e ignorado por Git.
- **Errores:** mensajes amigables al usuario; detalles técnicos solo en `error_log`.
- **Usuario de BD:** permisos mínimos, sin `DROP`, `ALTER` ni administración.

## Pruebas

El plan y los resultados están en [`docs/PRUEBAS.md`](docs/PRUEBAS.md). Se validó:

- Alta, edición y eliminación con mensajes de éxito.
- Rechazo de ISBN inválido y de registros duplicados.
- Escape de un título con `<script>` (XSS).
- Bloqueo de eliminación sin token CSRF.
- Búsqueda combinada con filtros y paginación.
- Consulta `JOIN` visible y ejecutada.
- Persistencia de tema oscuro e idioma inglés.
- Búsqueda con intento de inyección SQL sin errores expuestos.

## Documentación del reto

- [Prompt maestro e iteraciones](docs/PROMPT.md)
- [Modelo entidad-relación](docs/MODELO_ER.md)
- [Plan y resultados de pruebas](docs/PRUEBAS.md)

## Autor

**José Luis Vidrio Lizaola — JLVL-2005**

Repositorio independiente, sin forks ni plantillas.
