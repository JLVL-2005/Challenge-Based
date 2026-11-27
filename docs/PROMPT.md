# Ingeniería de prompts: del prompt a una aplicación web funcional

## Herramienta utilizada

- **Herramienta:** OpenCode (agente de código asistido por IA generativa).
- **Modelo:** Big Pickle.
- **Repositorio de trabajo:** `JLVL-2005/Challenge-Based` (independiente, público).
- **Fecha de la sesión:** 2026-11-27.
- **Temática elegida:** biblioteca académica (gestión de libros y ejemplares).

> Nota: las iteraciones siguientes reconstruyen el proceso de refinamiento del prompt. La **versión final** es la que rige la implementación de la aplicación y los demás entregables.

---

## 1. Versión inicial (v1): prompt crudo

```text
Haz una aplicación web en PHP y MySQL para gestionar libros de una biblioteca.
Que tenga un CRUD: crear, consultar, editar y borrar. Usa Bootstrap.
```

### Errores y omisiones detectados en v1

| Problema | Consecuencia |
|---|---|
| No define el rol de la IA ni el contexto del problema | Respuesta genérica, sin criterio pedagógico ni técnico |
| No especifica versión de Bootstrap ni tecnologías obligatorias (HTML5, CSS3, JS, Apache) | Riesgo de usar framework distinto al pedido |
| "CRUD" sin detalle de búsqueda, filtros, paginación ni confirmación | Incumple requerimientos funcionales |
| Formulario sin número mínimo de campos | No se garantizan los 8 campos exigidos |
| No menciona base de datos relacional con entidad fuerte/débil | No habría relación identificadora ni JOIN demostrable |
| No pide validación, seguridad ni mensajes de estado | Aplicación vulnerable y sin feedback al usuario |
| No pide temas, idiomas, README ni entregables | Imposible evaluar varios rubros |

---

## 2. Iteración 2: incorporación de requerimientos tecnológicos y funcionales

```text
Actúa como desarrollador web senior. Construye una aplicación de biblioteca con
HTML5, CSS3, Bootstrap 5, PHP, JavaScript, MySQL y Apache. El CRUD debe permitir
crear, listar, editar y eliminar registros; el borrado debe pedir confirmación.
Incluye búsqueda por título, filtros por categoría, paginación de 10 registros y
un formulario con al menos 8 campos. Muestra mensajes de éxito, error y advertencia.
```

### Cambios obtenidos

- Se fijó el stack tecnológico completo y la versión de Bootstrap.
- Aparecieron la paginación, la búsqueda, los filtros y la confirmación.
- Se definió el mínimo de 8 campos y los tres tipos de mensajes.

### Errores que aún quedaban

- La base de datos seguía siendo una sola tabla: **no había entidad débil** y, por tanto, **no había relación identificadora**.
- El `JOIN` no se pedía explícitamente dentro de la interfaz (solo podía quedar en el gestor de BD).
- "Validar" se mencionaba de forma ambigua: no distinguía cliente y servidor.
- No se pedía prepared statements, CSRF ni escape de salida.
- No se pedía selector de tema/paleta ni selector de idioma, menos aún su persistencia.
- No se indicaba formato de entrega ni estructura de archivos.

---

## 3. Iteración 3: modelo de datos, seguridad e interfaz

```text
Actúa como ingeniero web full-stack. Diseña e implementa una aplicación de
biblioteca con HTML5, CSS3, Bootstrap 5, PHP, JavaScript, MySQL y Apache.
Base de datos: entidad fuerte libros (id_libro autogenerado + 9 atributos) y
entidad débil ejemplares cuya llave primaria es (id_libro, num_ejemplar), con
FK hacia libros y ON DELETE CASCADE. Inserta 100 libros y 60 ejemplares ficticios.
Muestra en pantalla una consulta SQL con JOIN entre libros y ejemplares.
Usa Prepared Statements para todas las consultas, htmlspecialchars en la salida
y un token CSRF en los formularios. Valida en cliente y en servidor.
Incluye dos paletas de color (claro y oscuro) y traducción español/inglés de
menús, botones, etiquetas y mensajes, conservando la selección al navegar.
```

### Cambios obtenidos

- Apareció el **modelo ER correcto**: entidad fuerte, entidad débil y PK compuesta.
- Se exigieron cantidades concretas de registros y un `JOIN` **visible en la web**.
- Se hicieron explícitas las defensas contra inyección SQL, XSS y CSRF.
- Se incorporaron los dos temas y los dos idiomas con persistencia.

### Errores que aún quedaban

- No se indicaba **dónde** guardar las credenciales (fuera del público) ni cómo.
- No se definían reglas de validación concretas (longitudes, formatos, rangos).
- No se pedía un árbol de archivos, por lo que el código podía quedar desorganizado.
- No se enumeraban criterios de aceptación verificables para la demostración.
- No se pedía README, ZIP, capturas ni historial de commits.

---

## 4. Versión final: prompt maestro

```text
ROL
Actúa como ingeniero web full-stack y diseñador de bases de datos relacionales,
con experiencia en PHP 7.x, Apache 2.4, MySQL 8, Bootstrap 5 y buenas prácticas
de seguridad. Eres además un instructor que entrega código explicable y legible
para que un estudiante pueda defenderlo ante un docente.

CONTEXTO Y PROBLEMÁTICA
Un estudiante debe demostrar, en una actividad de "Del prompt a una aplicación
web funcional", que sabe convertir instrucciones precisas en una aplicación CRUD
completa. La institución evalúa tanto el producto como el proceso de ingeniería
de prompts, el modelado de datos, la seguridad y la claridad de la documentación.

OBJETIVO
Construir una aplicación web funcional para gestionar el catálogo de una
biblioteca académica: libros y sus ejemplares físicos. La aplicación debe ser
capaz de crear, consultar, actualizar y eliminar registros, además de buscar,
filtrar, paginar y mostrar resultados de un JOIN directamente en la interfaz.

TECNOLOGÍAS OBLIGATORIAS
- HTML5 y CSS3.
- Bootstrap 5.
- PHP 7.3 o superior (sin frameworks PHP; código procedural organizado).
- JavaScript (validación de cliente y comportamiento de la interfaz).
- MySQL 8 / MariaDB.
- Servidor web Apache (perfil AppServ del estudiante).
- El entorno local ya dispone de Apache 2.4.41, PHP 7.3.10 y MySQL 8.0.17.

REQUERIMIENTOS FUNCIONALES
1. Crear nuevos registros de libros mediante formulario de 9 campos (sin contar
   la llave primaria autogenerada): título, autor, editorial, año de publicación,
   ISBN, categoría, idioma, ubicación y estado.
2. Consultar y visualizar registros existentes en tabla Bootstrap responsiva.
3. Actualizar la información almacenada reutilizando el mismo formulario.
4. Eliminar registros mediante ventana/confirmación explícita.
5. Buscar por título, autor o ISBN.
6. Filtrar por categoría, idioma y estado.
7. Paginar los resultados (10 registros por página) con enlaces conservando
   búsqueda, filtros, tema e idioma.
8. Validar información en cliente (JavaScript) y en servidor (PHP), con reglas
   explícitas: campos obligatorios, longitudes, año entre 1450 y el año actual,
   ISBN de 13 dígitos y lista cerrada de estados.
9. Mostrar mensajes de éxito, error y advertencia con estilos Bootstrap.
10. Visualizar en la interfaz, en una sección propia, una consulta SQL con JOIN
    entre libros y ejemplares (título, autor, número de ejemplar y estado).

ESTRUCTURA DE LA BASE DE DATOS
- Entidad fuerte: libros(id_libro PK AUTO_INCREMENT, titulo, autor, editorial,
  anio_publicacion, isbn UNIQUE, categoria, idioma, ubicacion, estado).
- Entidad débil: ejemplares(id_libro, num_ejemplar, codigo_barras UNIQUE,
  fecha_adquisicion, estado, observaciones), cuya llave primaria es compuesta
  (id_libro, num_ejemplar): es una relación IDENTIFICADORA porque un ejemplar
  no existe sin su libro.
- FK: ejemplares.id_libro -> libros.id_libro, ON DELETE CASCADE ON UPDATE CASCADE.
- Al menos 100 registros en libros y 50 en ejemplares, con datos ficticios,
  variados y coherentes con una biblioteca académica.
- Tipos de datos adecuados, InnoDB, utf8mb4 e índices en columnas de búsqueda.

REQUERIMIENTOS DE DISEÑO E INTERFAZ
- Diseño responsivo para computadora, tableta y teléfono (grid Bootstrap).
- Barra de navegación con enlaces a catálogo, ejemplares/JOIN y ayuda.
- Formularios y tablas construidos con componentes Bootstrap 5.
- Iconografía representativa de crear, consultar, editar, eliminar, buscar y
  filtrar (Bootstrap Icons o SVG inline sin dependencias extra).
- Ventanas de confirmación para la eliminación.
- Interfaz intuitiva, consistente y legible.
- Selector de tema con dos paletas: claro principal y oscuro. El cambio aplica
  a TODA la interfaz y se conserva durante la navegación (sesión/cookie).
- Selector de idioma español/inglés que traduzca menús, botones, formularios,
  encabezados, etiquetas, mensajes y notificaciones SIN modificar el código
  fuente (diccionario de traducciones) y que se conserve al navegar.

RESTRICCIONES TÉCNICAS Y DE SEGURIDAD
- Validar en cliente y repetir TODA la validación en servidor.
- Usar consultas preparadas (mysqli o PDO) en cada operación SQL: prohibido
  concatenar valores del usuario en la consulta.
- Escapar toda salida HTML con htmlspecialchars(..., ENT_QUOTES, 'UTF-8').
- Generar un token CSRF por sesión y verificarlo en las tres operaciones de
  modificación (crear, actualizar, eliminar) con hash_equals.
- Credenciales de conexión en config/config.php, FUERA del directorio público
  (public/). Nunca subir credenciales reales al repositorio; usar valores de
  ejemplo y un archivo .env.example.
- No usar eval, no incluir archivos desde parámetros del usuario y no mostrar
  errores crudos de MySQL al usuario final.

FORMATO DE ENTREGA DEL CÓDIGO GENERADO
- Estructura de carpetas: config/, includes/, public/, database/, docs/,
  assets/, screenshots/, tests/.
- Un archivo PHP por responsabilidad (conexión, traducciones, tema, CSRF,
  validación, cada caso del CRUD) y un único punto de entrada público.
- Comentarios breves en español en las partes no evidentes.
- README.md con requisitos, pasos de instalación, importación del SQL, puesta
  en marcha en Apache y lista de entregables.
- Historial de cambios mediante commits descriptivos en GitHub.

CRITERIOS DE ACEPTACIÓN
- [ ] El SQL crea BD, tablas, FK y contiene INSERTS con >=100 libros y >=50 ejemplares.
- [ ] Alta, consulta, edición y borrado con confirmación funcionan.
- [ ] Búsqueda, tres filtros y paginación funcionan simultáneamente.
- [ ] Formulario tiene 9 campos y valida en cliente y servidor.
- [ ] Éxito, error y advertencia se muestran con estilos distintos.
- [ ] La sección JOIN se ve en la web y no solo en el gestor de BD.
- [ ] Relación identificadora y FK están documentadas y aplicadas.
- [ ] Temas claro/oscuro e idiomas ES/EN se conservan al navegar.
- [ ] Prepared statements, escape de salida, CSRF y credenciales fuera de public/.
- [ ] README, capturas y ZIP están presentes antes de la entrega final.
```

### Mejoras respecto a la iteración 3

- Se fijó un **rol** y un **contexto** verificables, no solo una lista de tareas.
- Se convirtieron los requerimientos en una **checklist cerrada** y observable.
- Se indicó el **formato de entrega** y la estructura de carpetas, de modo que el código quede defendible.
- Se concretaron las reglas de validación y las medidas de seguridad (incluido `hash_equals` y la ubicación de `config/`).
- Se explicó la razón de la relación identificadora, no solo su sintaxis SQL.

---

## 5. Resumen de iteraciones

| Iteración | Cambio principal | Error resuelto | Resultado |
|---|---|---|---|
| v1 | Prompt mínimo de CRUD | — | Insuficiente: faltaban casi todos los rubros |
| v2 | Stack, búsqueda, filtros, paginación, confirmación | Funcionalidad básica incompleta | CRUD correcto pero sin modelo ER ni seguridad |
| v3 | ER, JOIN visible, 100/50 registros, seguridad, temas e idiomas | BD plana y falta de defensa ante ataques | Producto casi completo, sin normas de entrega |
| v4 (final) | Rol, contexto, checklist, árbol de archivos, credenciales y criterios de aceptación | Ambigüedad y falta de verificabilidad | Prompt maestro listo para implementar y evaluar |
