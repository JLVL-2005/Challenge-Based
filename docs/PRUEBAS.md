# Plan y resultados de pruebas

**Proyecto:** Challenge-Based — Biblioteca Académica  
**Fecha:** 27 de noviembre de 2026  
**Entorno:** Windows, AppServ (Apache 2.4.41, PHP 7.3.10, MySQL 8.0.17)  
**URL de prueba:** `http://127.0.0.1:8080/` con `php -S 127.0.0.1:8080 -t public`

## 1. Pruebas de base de datos

| # | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| BD-01 | Importar `database/schema.sql` | Sin errores, BD `biblioteca_crud` creada | ✅ |
| BD-02 | Contar libros | 100 registros | ✅ 100 |
| BD-03 | Contar ejemplares | 60 registros | ✅ 60 |
| BD-04 | Verificar ISBN únicos | 100 ISBN distintos | ✅ 100 |
| BD-05 | Ejecutar `JOIN` libros-ejemplares | 60 filas | ✅ 60 |
| BD-06 | Borrar un libro con ejemplares | Los ejemplares se eliminan en cascada | ✅ |
| BD-07 | Insertar ejemplar con libro inexistente | Rechazado por la FK | ✅ |

## 2. Pruebas funcionales del CRUD

| # | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| CRUD-01 | Abrir catálogo | 100 libros, 10 por página | ✅ |
| CRUD-02 | Crear libro con datos válidos | Mensaje de éxito y registro en BD | ✅ |
| CRUD-03 | Editar título y estado | Mensaje de éxito y cambios en BD | ✅ |
| CRUD-04 | Eliminar con confirmación y token | Mensaje de éxito y registro eliminado | ✅ |
| CRUD-05 | Cancelar eliminación en el modal | No se elimina nada | ✅ |
| CRUD-06 | Buscar por título, autor o ISBN | Resultados coincidentes | ✅ |
| CRUD-07 | Filtrar por categoría, idioma y estado | Resultados filtrados | ✅ |
| CRUD-08 | Navegar a la página 2 | Muestra registros 11–20 | ✅ |
| CRUD-09 | Ver ejemplares con `JOIN` | 60 filas combinadas | ✅ |
| CRUD-10 | Ver el SQL ejecutado | Consulta visible en la interfaz | ✅ |

## 3. Pruebas de validación

| # | Entrada | Resultado esperado | Resultado |
|---|---|---|---|
| VAL-01 | Título vacío | Rechazado en cliente y servidor | ✅ |
| VAL-02 | Año menor a 1450 | Rechazado | ✅ |
| VAL-03 | Año mayor al actual | Rechazado | ✅ |
| VAL-04 | ISBN con menos de 13 dígitos | Rechazado con mensaje | ✅ |
| VAL-05 | ISBN con dígito verificador incorrecto | Rechazado con mensaje | ✅ |
| VAL-06 | ISBN duplicado | Rechazado con mensaje | ✅ |
| VAL-07 | Categoría fuera de la lista | Rechazado | ✅ |
| VAL-08 | Estado fuera de la lista | Rechazado | ✅ |

## 4. Pruebas de seguridad

| # | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| SEG-01 | Título con `<script>alert("x")</script>` | Se muestra escapado, no se ejecuta | ✅ |
| SEG-02 | Eliminar sin token CSRF | Bloqueado; el registro permanece | ✅ |
| SEG-03 | Enviar formulario con token alterado | Bloqueado | ✅ |
| SEG-04 | Buscar `' OR 1=1 --` | Sin error SQL y sin alterar la consulta | ✅ |
| SEG-05 | Acceder a `config/config.local.php` desde el navegador | No accesible (fuera de `public/`) | ✅ |
| SEG-06 | Intentar borrar por GET | Rechazado; solo se acepta POST | ✅ |

## 5. Pruebas de interfaz

| # | Prueba | Resultado esperado | Resultado |
|---|---|---|---|
| UI-01 | Tema oscuro | Cambia y se conserva al navegar | ✅ |
| UI-02 | Tema claro | Cambia y se conserva al navegar | ✅ |
| UI-03 | Idioma inglés | Traduce y se conserva al navegar | ✅ |
| UI-04 | Idioma español | Traduce y se conserva al navegar | ✅ |
| UI-05 | Navbar y menú móvil | Se colapsa y despliega | ✅ |
| UI-06 | Tabla en pantalla pequeña | Columnas secundarias ocultas | ✅ |
| UI-07 | Modal de eliminación | Muestra título y advierte de la cascada | ✅ |
| UI-08 | Mensajes flash | Éxito, error y advertencia visibles | ✅ |

## 6. Evidencia

- Capturas en [`docs/capturas/`](capturas/).
- Script SQL en [`database/schema.sql`](../database/schema.sql).
- Modelo ER en [`docs/MODELO_ER.md`](MODELO_ER.md).
- Guía editable en `docs/Guia_Proyecto_Biblioteca.docx`.

## 7. Observaciones

1. El PHP 7.3 de AppServ requiere que el usuario de MySQL use `mysql_native_password`.
2. El servidor integrado de PHP se usó para las pruebas automatizadas; Apache se configura con un `Alias` que expone únicamente `public/`.
3. Las pruebas de “buscar redes con estado Disponible” y “buscar EJ-00001 en la página 1” fallaron en el primer script por expectativas incorrectas: el libro de redes está prestado y EJ-00001 no está en la primera página. Se corrigieron las expectativas; la aplicación no requirió cambios.
