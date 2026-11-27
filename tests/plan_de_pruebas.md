# Plan de pruebas

Este documento resume la lista de comprobación usada durante el desarrollo. Los resultados detallados están en [`docs/PRUEBAS.md`](../docs/PRUEBAS.md).

## Base de datos

- [x] Importar `database/schema.sql` sin errores.
- [x] Verificar 100 libros y 60 ejemplares.
- [x] Verificar 100 ISBN únicos.
- [x] Verificar 60 filas en el `JOIN`.
- [x] Verificar `ON DELETE CASCADE`.
- [x] Verificar rechazo de FK inválida.

## CRUD

- [x] Crear libro.
- [x] Consultar catálogo.
- [x] Editar libro.
- [x] Eliminar con confirmación.
- [x] Cancelar eliminación.
- [x] Buscar por título, autor e ISBN.
- [x] Filtrar por categoría, idioma y estado.
- [x] Paginar resultados.
- [x] Consultar ejemplares con `JOIN`.
- [x] Mostrar el SQL ejecutado.

## Validación

- [x] Campos obligatorios.
- [x] Rango de año.
- [x] Formato y dígito verificador del ISBN.
- [x] ISBN duplicado.
- [x] Categoría e idioma permitidos.
- [x] Estado permitido.

## Seguridad

- [x] Escape XSS en títulos y observaciones.
- [x] Token CSRF en alta, edición y eliminación.
- [x] Rechazo de eliminación sin token.
- [x] Rechazo de eliminación por GET.
- [x] Consultas preparadas contra inyección SQL.
- [x] Credenciales fuera de `public/`.

## Interfaz

- [x] Tema claro/oscuro persistente.
- [x] Idioma ES/EN persistente.
- [x] Navbar responsiva.
- [x] Tabla responsiva.
- [x] Modal de eliminación.
- [x] Mensajes de éxito, error y advertencia.
